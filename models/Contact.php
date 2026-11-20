<?php

class Contact
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        return $this->db->query('SELECT id, name, email, phone, created_at FROM contacts ORDER BY id DESC')->fetchAll();
    }

    public function find(int $id)
    {
        $statement = $this->db->prepare('SELECT id, name, email, phone, created_at FROM contacts WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch();
    }

    public function create(array $contact): void
    {
        $statement = $this->db->prepare('INSERT INTO contacts (name, email, phone) VALUES (:name, :email, :phone)');
        $statement->execute($contact);
    }

    public function update(int $id, array $contact): void
    {
        $statement = $this->db->prepare('UPDATE contacts SET name = :name, email = :email, phone = :phone WHERE id = :id');
        $statement->execute($contact + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    public static function validate(array $contact): array
    {
        $errors = [];
        if (!mb_check_encoding($contact['name'], 'UTF-8')
            || mb_strlen($contact['name'], 'UTF-8') < 2
            || mb_strlen($contact['name'], 'UTF-8') > 100
            || preg_match('/[\x00-\x1F\x7F]/u', $contact['name'])) {
            $errors['name'] = 'Enter a name between 2 and 100 characters, without control characters.';
        }
        if (strlen($contact['email']) > 254 || !filter_var($contact['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address, up to 254 characters.';
        }
        $digits = preg_replace('/[^0-9]/', '', $contact['phone']);
        if (strlen($contact['phone']) > 25 || !preg_match('/^\+?[0-9() .-]+$/D', $contact['phone'])
            || strlen($digits) < 7 || strlen($digits) > 15) {
            $errors['phone'] = 'Use 7 to 15 digits. A leading +, spaces, parentheses, dots and hyphens are allowed.';
        }
        return $errors;
    }
}
