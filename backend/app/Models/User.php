<?php
class User
{
    public static function findByUsername(string $username): ?array
    {
        return Database::query('SELECT id, username, password FROM users WHERE username = ?', [$username])
            ->fetch() ?: null;
    }

    public static function create(string $username, string $password): void
    {
        Database::query(
            'INSERT INTO users (username, password) VALUES (?, ?)',
            [$username, password_hash($password, PASSWORD_DEFAULT)]
        );
    }
}
