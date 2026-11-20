<?php

require_once __DIR__ . '/../models/Contact.php';

class ContactController
{
    private Contact $contacts;

    public function __construct(PDO $db)
    {
        $this->contacts = new Contact($db);
    }

    public function index(): void
    {
        render('contacts/index', ['title' => 'Contacts', 'contacts' => $this->contacts->all()]);
    }

    public function create(): void
    {
        require_login();
        $contact = ['name' => '', 'email' => '', 'phone' => ''];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            check_csrf();
            $contact = $this->submittedContact();
            $errors = Contact::validate($contact);
            if (!$errors) {
                $this->contacts->create($contact);
                $_SESSION['message'] = 'Contact added.';
                redirect('contacts');
            }
            http_response_code(422);
        }
        render('contacts/form', compact('contact', 'errors') + [
            'title' => 'Add a contact', 'action' => 'index.php?page=create',
        ]);
    }

    public function edit(): void
    {
        require_login();
        $id = contact_id();
        $contact = $this->contacts->find($id);
        if (!$contact) {
            error_page(404, 'Contact not found.');
        }
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            check_csrf();
            $contact = $this->submittedContact();
            $errors = Contact::validate($contact);
            if (!$errors) {
                $this->contacts->update($id, $contact);
                $_SESSION['message'] = 'Contact updated.';
                redirect('contacts');
            }
            http_response_code(422);
        }
        render('contacts/form', compact('contact', 'errors') + [
            'title' => 'Edit contact', 'action' => 'index.php?page=edit&id=' . $id,
        ]);
    }

    public function delete(): void
    {
        require_login();
        $id = contact_id();
        $contact = $this->contacts->find($id);
        if (!$contact) {
            error_page(404, 'Contact not found.');
        }
        // GET shows confirmation. Only a verified POST actually deletes data.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            check_csrf();
            $this->contacts->delete($id);
            $_SESSION['message'] = 'Contact deleted.';
            redirect('contacts');
        }
        render('contacts/delete', compact('contact') + ['title' => 'Delete contact']);
    }

    private function submittedContact(): array
    {
        return [
            'name' => post_text('name'),
            'email' => post_text('email'),
            'phone' => post_text('phone'),
        ];
    }
}
