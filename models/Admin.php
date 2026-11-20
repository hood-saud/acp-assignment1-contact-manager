<?php

class Admin
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByUsername(string $username)
    {
        $statement = $this->db->prepare('SELECT id, username, password_hash,
            (locked_until IS NOT NULL AND locked_until > UTC_TIMESTAMP()) AS is_locked
            FROM admins WHERE id = 1 AND username = :username');
        $statement->execute(['username' => $username]);
        return $statement->fetch();
    }

    public function resetExpiredLock(): void
    {
        $this->db->exec('UPDATE admins SET failed_attempts = 0, locked_until = NULL
            WHERE id = 1 AND locked_until <= UTC_TIMESTAMP()');
    }

    public function recordFailure(): void
    {
        $this->db->exec('UPDATE admins SET
            locked_until = CASE WHEN failed_attempts + 1 >= 5
                THEN DATE_ADD(UTC_TIMESTAMP(), INTERVAL 60 SECOND) ELSE NULL END,
            failed_attempts = failed_attempts + 1 WHERE id = 1');
    }

    public function resetFailures(): void
    {
        $this->db->exec('UPDATE admins SET failed_attempts = 0, locked_until = NULL WHERE id = 1');
    }
}
