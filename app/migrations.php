<?php
declare(strict_types=1);

/**
 * Small, idempotent migrations so a live site upgrades itself after `git pull`.
 * Runs automatically on admin page loads (cheap check of one settings row).
 */

const SCHEMA_VERSION = 2;

function run_migrations(): void
{
    try {
        $current = (int)val("SELECT v FROM settings WHERE k = 'schema_version'");
    } catch (PDOException $ex) {
        $current = 0; // settings table missing → first upgrade
    }
    if ($current >= SCHEMA_VERSION) {
        return;
    }

    $add = function (string $table, string $column, string $definition): void {
        try {
            db()->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
        } catch (PDOException $ex) {
            if (($ex->errorInfo[1] ?? 0) !== 1060) { // 1060 = column already exists
                throw $ex;
            }
        }
    };

    if ($current < 1) {
        db()->exec("CREATE TABLE IF NOT EXISTS settings (
            k VARCHAR(64) NOT NULL PRIMARY KEY,
            v TEXT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    if ($current < 2) {
        $add('users', 'slug', 'VARCHAR(120) NULL');
        $add('users', 'job_title', 'VARCHAR(150) NULL');
        $add('users', 'avatar', 'VARCHAR(255) NULL');
        $add('users', 'expertise', 'TEXT NULL');
        $add('users', 'social', 'TEXT NULL');
        $add('posts', 'offers', 'TEXT NULL');
        $add('posts', 'faqs', 'TEXT NULL');
        $add('posts', 'how_tested', 'TEXT NULL');
        $add('posts', 'image_alt', 'VARCHAR(255) NULL');

        foreach (rows('SELECT id, name FROM users WHERE slug IS NULL OR slug = ""') as $u) {
            q('UPDATE users SET slug = ? WHERE id = ?', [unique_slug('users', slugify($u['name'])), $u['id']]);
        }
        if (!val("SELECT v FROM settings WHERE k = 'indexnow_key'")) {
            save_setting('indexnow_key', bin2hex(random_bytes(16)));
        }
    }

    save_setting('schema_version', (string)SCHEMA_VERSION);
}
