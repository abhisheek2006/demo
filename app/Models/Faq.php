<?php
declare(strict_types=1);

namespace App\Models;

use App\Content\FaqData;
use App\Core\Database;
use Throwable;

/**
 * FAQ rows. Reads fall back to the bundled content when the database is not
 * available, so the FAQ page and its JSON-LD always work.
 */
final class Faq
{
    /** Questions intentionally retired from the public FAQ. */
    private const HIDDEN_PUBLIC_QUESTIONS = [
        'How do I book a consultation?',
        'Do I need a confirmed appointment, or can I walk in?',
        'How long does homoeopathic treatment take to show results?',
        'How many medicines will I be given?',
        'Do you offer home visits?',
        'What should I avoid while taking treatment?',
    ];

    /**
     * @return array<int,array<string,mixed>>
     */
    public static function published(?string $category = null): array
    {
        try {
            $db    = Database::instance();
            $params = [];
            $where  = 'is_published = 1';

            if ($category !== null && $category !== '') {
                $where .= ' AND category = :category';
                $params['category'] = $category;
            }

            $rows = $db->select(
                'SELECT id, question, answer, category, sort_order, is_published, created_at, updated_at
                 FROM faqs WHERE ' . $where . ' ORDER BY sort_order ASC, id ASC',
                $params
            );

            // A successful database read is authoritative, including an empty
            // result. This lets admins remove every FAQ without bundled rows
            // silently reappearing on the public page.
            return array_values(array_filter($rows, static function (array $row): bool {
                $question = trim((string) ($row['question'] ?? ''));

                return strcasecmp($question, 'Do you accept insurance?') !== 0
                    && !in_array($question, self::HIDDEN_PUBLIC_QUESTIONS, true);
            }));
        } catch (Throwable) {
            // Fall through to bundled content.
        }

        $rows = FaqData::all();
        if ($category !== null && $category !== '') {
            $rows = array_values(array_filter($rows, static fn (array $r): bool => $r['category'] === $category));
        }

        return $rows;
    }

    /**
     * Grouped by category for the accordion UI.
     *
     * @return array<string,array<int,array<string,mixed>>>
     */
    public static function grouped(): array
    {
        $grouped = [];

        foreach (self::published() as $row) {
            $grouped[(string) ($row['category'] ?? 'General')][] = $row;
        }

        return $grouped;
    }

    /**
     * @return array<int,array{question:string,answer:string}>
     */
    public static function forSchema(): array
    {
        $out = [];

        foreach (self::published() as $row) {
            $out[] = [
                'question' => (string) $row['question'],
                'answer'   => (string) $row['answer'],
            ];
        }

        return $out;
    }

    /** @return array<int,array<string,mixed>> */
    public static function all(): array
    {
        try {
            return Database::instance()->select('SELECT * FROM faqs ORDER BY category ASC, sort_order ASC, id ASC');
        } catch (Throwable) {
            return FaqData::all();
        }
    }

    /** Return only persisted FAQ rows; admin actions require a database id. */
    public static function allForAdmin(): array
    {
        return Database::instance()->select(
            'SELECT * FROM faqs ORDER BY category ASC, sort_order ASC, id ASC'
        );
    }

    /**
     * Copy the bundled FAQ set into the database once, preserving existing
     * edits and ensuring later deletions are not undone by another page load.
     */
    public static function importBundledOnce(): int
    {
        $db = Database::instance();

        return $db->transaction(static function (Database $db): int {
            $marker = $db->value(
                'SELECT setting_value FROM app_settings WHERE setting_key = :key LIMIT 1',
                ['key' => 'faq_bundled_import_v1']
            );
            if ($marker !== null) {
                return 0;
            }

            $aliases = [
                'is homoeopathy safe without side effects?' => 'is homoeopathy safe?',
                'can i stop my allopathic medicines once i feel better?' => 'can i take homoeopathic medicines alongside allopathic medication, or should i stop my current medicines?',
            ];
            $known = [];
            foreach ($db->select('SELECT question FROM faqs') as $row) {
                $question = mb_strtolower(trim((string) ($row['question'] ?? '')));
                $known[$aliases[$question] ?? $question] = true;
            }

            $now = date('Y-m-d H:i:s');
            $imported = 0;
            foreach (FaqData::all() as $row) {
                $question = mb_strtolower(trim((string) $row['question']));
                if (isset($known[$question])) {
                    continue;
                }
                $db->insert('faqs', [
                    'question' => $row['question'],
                    'answer' => $row['answer'],
                    'category' => $row['category'],
                    'sort_order' => $row['sort_order'],
                    'is_published' => $row['is_published'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $known[$question] = true;
                $imported++;
            }

            $db->insert('app_settings', [
                'setting_key' => 'faq_bundled_import_v1',
                'setting_value' => 'completed',
                'updated_at' => $now,
            ]);

            return $imported;
        });
    }

    /** @return array<string,mixed>|null */
    public static function find(int $id): ?array
    {
        try {
            return Database::instance()->first('SELECT * FROM faqs WHERE id = :id', ['id' => $id]);
        } catch (Throwable) {
            return null;
        }
    }

    /** @param array<string,mixed> $data */
    public static function create(array $data): int
    {
        return Database::instance()->insert('faqs', [
            'question'     => $data['question'],
            'answer'       => $data['answer'],
            'category'     => $data['category'] ?? 'General',
            'sort_order'   => (int) ($data['sort_order'] ?? 0),
            'is_published' => (int) ($data['is_published'] ?? 1),
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);
    }

    /** @param array<string,mixed> $data */
    public static function update(int $id, array $data): int
    {
        return Database::instance()->update('faqs', [
            'question'     => $data['question'],
            'answer'       => $data['answer'],
            'category'     => $data['category'] ?? 'General',
            'sort_order'   => (int) ($data['sort_order'] ?? 0),
            'is_published' => (int) ($data['is_published'] ?? 1),
            'updated_at'   => date('Y-m-d H:i:s'),
        ], 'id = :id', ['id' => $id]);
    }

    public static function delete(int $id): int
    {
        return Database::instance()->delete('faqs', 'id = :id', ['id' => $id]);
    }

    public static function countAll(): int
    {
        try {
            return (int) Database::instance()->value('SELECT COUNT(*) FROM faqs');
        } catch (Throwable) {
            return count(FaqData::all());
        }
    }

    /** @return string[] */
    public static function categories(): array
    {
        $categories = FaqData::categories();

        foreach (self::all() as $row) {
            $category = trim((string) ($row['category'] ?? ''));
            if ($category !== '' && !in_array($category, $categories, true)) {
                $categories[] = $category;
            }
        }

        return $categories !== [] ? $categories : FaqData::categories();
    }
}
