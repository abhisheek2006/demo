<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Article
{
    /** @return array<int,array<string,mixed>> */
    public static function published(): array
    {
        return Database::instance()->select(
            "SELECT * FROM articles WHERE status = 'published' ORDER BY published_at DESC, id DESC"
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function allForAdmin(): array
    {
        return Database::instance()->select('SELECT * FROM articles ORDER BY updated_at DESC, id DESC');
    }

    /** @return array<string,mixed>|null */
    public static function find(int $id): ?array
    {
        return Database::instance()->first('SELECT * FROM articles WHERE id = :id', ['id' => $id]);
    }

    /** @return array<string,mixed>|null */
    public static function findPublishedBySlug(string $slug): ?array
    {
        return Database::instance()->first(
            "SELECT * FROM articles WHERE slug = :slug AND status = 'published' LIMIT 1",
            ['slug' => $slug]
        );
    }

    public static function slugExists(string $slug, int $exceptId = 0): bool
    {
        return (int) Database::instance()->value(
            'SELECT COUNT(*) FROM articles WHERE slug = :slug AND id <> :id',
            ['slug' => $slug, 'id' => $exceptId]
        ) > 0;
    }

    /** @param array<string,mixed> $data */
    public static function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        return Database::instance()->insert('articles', $data + [
            'published_at' => $data['status'] === 'published' ? $now : null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /** @param array<string,mixed> $data */
    public static function update(int $id, array $data): int
    {
        $old = self::find($id);
        $publishedAt = $data['status'] === 'published'
            ? ((string) ($old['published_at'] ?? '') ?: date('Y-m-d H:i:s'))
            : null;
        return Database::instance()->update('articles', $data + [
            'published_at' => $publishedAt,
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = :id', ['id' => $id]);
    }

    public static function delete(int $id): int
    {
        return Database::instance()->delete('articles', 'id = :id', ['id' => $id]);
    }
}
