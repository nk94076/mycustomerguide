<?php
declare(strict_types=1);

/**
 * Small, idempotent migrations so a live site upgrades itself after `git pull`.
 * Runs automatically on admin page loads (cheap check of one settings row).
 */

const SCHEMA_VERSION = 3;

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

    if ($current < 3) {
        $add('users', 'role', "ENUM('admin','editor','author') NOT NULL DEFAULT 'author'");
        $add('users', 'is_active', 'TINYINT(1) NOT NULL DEFAULT 1');
        $add('users', 'last_login', 'DATETIME NULL');
        // Everyone who existed before roles were introduced was the site owner.
        if ((int)val("SELECT COUNT(*) FROM users WHERE role = 'admin'") === 0) {
            db()->exec("UPDATE users SET role = 'admin'");
        }
        db()->exec("CREATE TABLE IF NOT EXISTS pageviews (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            day DATE NOT NULL,
            ts DATETIME NOT NULL,
            path VARCHAR(255) NOT NULL,
            post_id INT UNSIGNED NULL,
            visitor CHAR(16) NOT NULL,
            is_new_visit TINYINT(1) NOT NULL DEFAULT 0,
            channel VARCHAR(30) NOT NULL DEFAULT 'Direct',
            source VARCHAR(60) NULL,
            referrer_host VARCHAR(190) NULL,
            utm_source VARCHAR(100) NULL,
            utm_medium VARCHAR(100) NULL,
            utm_campaign VARCHAR(150) NULL,
            device VARCHAR(10) NULL,
            browser VARCHAR(20) NULL,
            os VARCHAR(20) NULL,
            country CHAR(2) NULL,
            KEY idx_day (day),
            KEY idx_ts (ts),
            KEY idx_path_day (path(100), day),
            KEY idx_visitor_day (visitor, day)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    save_setting('schema_version', (string)SCHEMA_VERSION);
}
