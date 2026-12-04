<?php
class LoginAttempt
{
    private static function key(string $username): string
    {
        return hash('sha256', strtolower($username) . '|' . Request::ip());
    }

    public static function tooMany(string $username): bool
    {
        $count = Database::query(
            'SELECT COUNT(*) FROM login_attempts
             WHERE attempt_key = ? AND attempted_at > NOW() - INTERVAL ' . (int) LOCK_MINUTES . ' MINUTE',
            [self::key($username)]
        )->fetchColumn();

        return $count >= MAX_LOGIN_ATTEMPTS;
    }

    public static function record(string $username): void
    {
        Database::query('INSERT INTO login_attempts (attempt_key, attempted_at) VALUES (?, NOW())', [self::key($username)]);
    }

    public static function clear(string $username): void
    {
        Database::query('DELETE FROM login_attempts WHERE attempt_key = ?', [self::key($username)]);
    }
}
