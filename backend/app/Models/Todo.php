<?php
// Semua query dibatasi user_id supaya user tidak bisa mengakses milik orang lain
class Todo
{
    public static function allByUser(int $userId): array
    {
        return Database::query('SELECT id, title, is_done FROM todos WHERE user_id = ? ORDER BY id DESC', [$userId])
            ->fetchAll();
    }

    public static function find(int $id, int $userId): ?array
    {
        return Database::query('SELECT id, title, is_done FROM todos WHERE id = ? AND user_id = ?', [$id, $userId])
            ->fetch() ?: null;
    }

    public static function create(int $userId, string $title): int
    {
        Database::query('INSERT INTO todos (user_id, title) VALUES (?, ?)', [$userId, $title]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, int $userId, string $title, int $isDone): void
    {
        Database::query(
            'UPDATE todos SET title = ?, is_done = ? WHERE id = ? AND user_id = ?',
            [$title, $isDone, $id, $userId]
        );
    }

    public static function delete(int $id, int $userId): void
    {
        Database::query('DELETE FROM todos WHERE id = ? AND user_id = ?', [$id, $userId]);
    }
}
