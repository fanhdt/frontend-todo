<?php
// Yang disimpan di database hanya hash-nya, bukan token asli
class Token
{
    public static function create(int $userId): string
    {
        Database::query('DELETE FROM tokens WHERE expires_at <= NOW()');

        $token = bin2hex(random_bytes(32));
        Database::query(
            'INSERT INTO tokens (token_hash, user_id, expires_at) VALUES (?, ?, NOW() + INTERVAL ' . (int) TOKEN_DAYS . ' DAY)',
            [hash('sha256', $token), $userId]
        );
        return $token;
    }

    public static function findUser(string $token): ?array
    {
        return Database::query(
            'SELECT users.id, users.username FROM tokens
             JOIN users ON users.id = tokens.user_id
             WHERE tokens.token_hash = ? AND tokens.expires_at > NOW()',
            [hash('sha256', $token)]
        )->fetch() ?: null;
    }

    public static function delete(string $token): void
    {
        Database::query('DELETE FROM tokens WHERE token_hash = ?', [hash('sha256', $token)]);
    }
}
