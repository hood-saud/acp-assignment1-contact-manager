"""HTTP checks for a disposable LOCAL test database (Python 3, standard library).

Run: python tests/smoke_test.py http://127.0.0.1:8000
The script creates and deletes only its own temporary contacts. It deliberately
locks the test admin account for one minute at the end. Do not run on live data.
"""

import getpass
import html
import http.cookiejar
import os
import re
import sys
import unittest
import urllib.error
import urllib.parse
import urllib.request
import uuid


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None


class Client:
    def __init__(self):
        self.cookies = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(
            urllib.request.ProxyHandler({}),
            urllib.request.HTTPCookieProcessor(self.cookies), NoRedirect())

    def request(self, page="", data=None, method=None):
        payload = urllib.parse.urlencode(data).encode() if data is not None else None
        request = urllib.request.Request(BASE + page, data=payload, method=method)
        try:
            response = self.opener.open(request, timeout=10)
        except urllib.error.HTTPError as error:
            response = error
        return response.code, response.headers, response.read().decode("utf-8")

    def token(self, page="/index.php?page=login"):
        status, _, body = self.request(page)
        if status != 200:
            raise AssertionError("Expected form page, got HTTP " + str(status))
        return re.search(r'name="csrf_token" value="([a-f0-9]+)"', body).group(1)

    def session_id(self):
        return next((c.value for c in self.cookies if c.name == "contacts_session"), "")


class ContactManagerTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.client = Client()
        token = cls.client.token()
        old_session = cls.client.session_id()
        status, _, _ = cls.client.request("/index.php?page=login", {
            "username": USERNAME, "password": PASSWORD, "csrf_token": token})
        if status != 303:
            raise AssertionError("Use a valid test administrator, with no active lockout.")
        cls.previous_session = old_session
        cls.csrf = cls.client.token("/index.php?page=create")
        cls.created = []

    def test_01_public_listing(self):
        status, _, body = Client().request("/index.php")
        self.assertEqual(status, 200)
        self.assertNotIn('href="index.php?page=create"', body)

    def test_02_anonymous_write_routes(self):
        for route in ["create", "edit&id=1", "delete&id=1"]:
            for method in ["GET", "POST"]:
                with self.subTest(route=route, method=method):
                    status, headers, _ = Client().request("/index.php?page=" + route, method=method)
                    self.assertEqual(status, 303)
                    self.assertEqual(headers["Location"], "index.php?page=login")

    def test_03_session_rotation_and_old_session(self):
        self.assertNotEqual(self.previous_session, self.client.session_id())
        request = urllib.request.Request(BASE + "/index.php?page=create",
            headers={"Cookie": "contacts_session=" + self.previous_session})
        try:
            urllib.request.build_opener(urllib.request.ProxyHandler({}), NoRedirect()).open(request)
            self.fail("Old session must not retain administrator access")
        except urllib.error.HTTPError as error:
            self.assertEqual(error.code, 303)

    def test_04_security_headers_and_cookie(self):
        status, headers, _ = Client().request("/index.php?page=login")
        self.assertEqual(status, 200)
        self.assertIn("HttpOnly", headers["Set-Cookie"])
        self.assertIn("SameSite=Lax", headers["Set-Cookie"])
        self.assertEqual(headers["X-Content-Type-Options"], "nosniff")
        self.assertIn("frame-ancestors 'none'", headers["Content-Security-Policy"])
        self.assertEqual(headers["Cache-Control"], "no-store")

    def test_05_missing_and_foreign_csrf(self):
        for token in ["", "wrong", Client().token()]:
            with self.subTest(token_kind="foreign or missing"):
                status, _, _ = self.client.request("/index.php?page=create", {
                    "name": "Blocked", "email": "blocked@example.test", "phone": "0501234567", "csrf_token": token})
                self.assertEqual(status, 403)
        status, _, _ = Client().request("/index.php?page=login", {"username": USERNAME, "password": PASSWORD})
        self.assertEqual(status, 403)

    def test_06_validation(self):
        valid = {"name": "Valid Name", "email": "valid@example.test", "phone": "+966 50 123 4567", "csrf_token": self.csrf}
        cases = [("name", ""), ("name", "A"), ("name", "ع" * 101),
                 ("name", "Bad\x01Name"), ("email", "not-an-email"),
                 ("email", "x' OR 1=1 --"), ("email", "a" * 250 + "@example.test"),
                 ("phone", "123"), ("phone", "9" * 16), ("phone", "callme12345")]
        for key, value in cases:
            with self.subTest(field=key, value=value):
                status, _, _ = self.client.request("/index.php?page=create", dict(valid, **{key: value}))
                self.assertEqual(status, 422)
        array_input = dict(valid)
        del array_input["name"]
        array_input["name[]"] = "array"
        self.assertEqual(self.client.request("/index.php?page=create", array_input)[0], 422)

    def test_07_crud_escaping_and_sql_parameters(self):
        names = ["هود التجريبي", "<script>alert('xss')</script>", "Student'); DROP TABLE contacts; --"]
        for name in names:
            with self.subTest(name=name):
                email = "test-" + uuid.uuid4().hex + "@example.test"
                data = {"name": name, "email": email, "phone": "+966 50 123 4567", "csrf_token": self.csrf}
                self.assertEqual(self.client.request("/index.php?page=create", data)[0], 303)
                status, _, listing = self.client.request("/index.php")
                self.assertEqual(status, 200)
                row = next(row for row in re.findall(r"<tr>(.*?)</tr>", listing, re.S) if email in row)
                identifier = re.search(r"page=edit&amp;id=(\d+)", row).group(1)
                self.created.append(identifier)
                self.assertIn(html.escape(name).replace("&#x27;", "&#039;"), row)
                self.assertNotIn("<script>", row)
                self.assertEqual(self.client.request("/index.php?page=edit&id=" + identifier, dict(data, csrf_token="wrong"))[0], 403)
                self.assertEqual(self.client.request("/index.php?page=edit&id=" + identifier, dict(data, email="bad"))[0], 422)
                data["name"] = "Updated Test Contact"
                self.assertEqual(self.client.request("/index.php?page=edit&id=" + identifier, data)[0], 303)
                edit = self.client.request("/index.php?page=edit&id=" + identifier)[2]
                self.assertIn('value="Updated Test Contact"', edit)
                self.assertEqual(self.client.request("/index.php?page=delete&id=" + identifier)[0], 200)
                self.assertEqual(self.client.request("/index.php?page=edit&id=" + identifier)[0], 200)
                self.assertEqual(self.client.request("/index.php?page=delete&id=" + identifier, {"csrf_token": "wrong"})[0], 403)
                self.assertEqual(self.client.request("/index.php?page=delete&id=" + identifier, {"csrf_token": self.csrf})[0], 303)
                self.assertEqual(self.client.request("/index.php?page=edit&id=" + identifier)[0], 404)
                self.created.remove(identifier)

    def test_08_bad_routes_ids_and_methods(self):
        for identifier in ["0", "-1", "abc", "1 OR 1=1", "4294967296", "1.5"]:
            with self.subTest(identifier=identifier):
                route = "/index.php?page=edit&id=" + urllib.parse.quote(identifier)
                self.assertEqual(self.client.request(route)[0], 400)
        self.assertEqual(self.client.request("/index.php?page=edit&id[]=1")[0], 400)
        self.assertEqual(self.client.request("/index.php?page=edit&id=4294967295")[0], 404)
        self.assertEqual(self.client.request("/index.php?page=unknown")[0], 404)
        self.assertEqual(self.client.request("/index.php?page[]=contacts")[0], 404)
        self.assertEqual(self.client.request("/index.php?page=logout")[0], 405)
        self.assertEqual(self.client.request("/index.php", method="PUT")[0], 405)

    def test_09_internal_files_blocked(self):
        for path in ["/database/schema.sql", "/config/database.php", "/.git/config",
                     "/README.md", "/scripts/create_admin.php", "/models/Contact.php", "/tests/smoke_test.py"]:
            with self.subTest(path=path):
                self.assertIn(Client().request(path)[0], [403, 404])
        self.assertEqual(Client().request("/assets/style.css")[0], 200)

    def test_10_logout(self):
        client = Client()
        token = client.token()
        self.assertEqual(client.request("/index.php?page=login", {"username": USERNAME, "password": PASSWORD, "csrf_token": token})[0], 303)
        token = client.token("/index.php?page=create")
        self.assertEqual(client.request("/index.php?page=logout", {"csrf_token": "bad"})[0], 403)
        self.assertEqual(client.request("/index.php?page=logout", {"csrf_token": token})[0], 303)
        self.assertEqual(client.request("/index.php?page=create")[0], 303)

    def test_11_login_sql_injection_and_arrays(self):
        client = Client()
        token = client.token()
        for username in ["' OR 1=1 --", "unknown_user"]:
            self.assertEqual(client.request("/index.php?page=login", {"username": username, "password": PASSWORD, "csrf_token": token})[0], 401)
        self.assertEqual(client.request("/index.php?page=login", {"username[]": "admin", "password[]": "bad", "csrf_token": token})[0], 401)

    def test_12_account_lock_across_sessions(self):
        client = Client()
        token = client.token()
        for _ in range(5):
            self.assertEqual(client.request("/index.php?page=login", {"username": USERNAME, "password": "incorrect-password", "csrf_token": token})[0], 401)
        another = Client()
        token = another.token()
        self.assertEqual(another.request("/index.php?page=login", {"username": USERNAME, "password": PASSWORD, "csrf_token": token})[0], 401)

    @classmethod
    def tearDownClass(cls):
        for identifier in cls.created:
            cls.client.request("/index.php?page=delete&id=" + identifier, {"csrf_token": cls.csrf})
        cls.client.request("/index.php?page=logout", {"csrf_token": cls.csrf})


if __name__ == "__main__":
    BASE = (sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8000").rstrip("/")
    if urllib.parse.urlparse(BASE).hostname not in ["127.0.0.1", "localhost"]:
        raise SystemExit("Use a disposable local instance only.")
    USERNAME = os.environ.get("CONTACT_TEST_USERNAME") or input("Test admin username: ")
    PASSWORD = os.environ.get("CONTACT_TEST_PASSWORD") or getpass.getpass("Test admin password: ")
    unittest.main(argv=[sys.argv[0]], verbosity=2)
