<?php
/**
 * CycleMood - Database Connection, Multi-User Schema & Migration (SQLite)
 */

declare(strict_types=1);

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dbPath = __DIR__ . '/cyclemood.sqlite';
    $pdo = new PDO('sqlite:' . $dbPath, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    $pdo->exec('PRAGMA journal_mode = WAL;');
    $pdo->exec('PRAGMA foreign_keys = ON;');

    initSchema($pdo);
    migrateLegacySchema($pdo);

    return $pdo;
}

function initSchema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name TEXT NOT NULL,
            nickname TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            avatar_path TEXT DEFAULT NULL,
            created_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
        );

        CREATE TABLE IF NOT EXISTS cycles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL DEFAULT 1,
            start_date TEXT NOT NULL,
            end_date TEXT DEFAULT NULL,
            cycle_length INTEGER DEFAULT NULL,
            created_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
        );

        CREATE TABLE IF NOT EXISTS daily_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL DEFAULT 1,
            log_date TEXT NOT NULL,
            mood TEXT DEFAULT NULL,
            physical_condition TEXT DEFAULT NULL,
            note TEXT DEFAULT '',
            hydrated INTEGER NOT NULL DEFAULT 0,
            slept_well INTEGER NOT NULL DEFAULT 0,
            stretching INTEGER NOT NULL DEFAULT 0,
            me_time INTEGER NOT NULL DEFAULT 0,
            updated_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
            UNIQUE(user_id, log_date)
        );

        CREATE TABLE IF NOT EXISTS prep_checklist (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL DEFAULT 1,
            item_label TEXT NOT NULL,
            is_checked INTEGER NOT NULL DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL UNIQUE,
            nickname TEXT NOT NULL DEFAULT 'Pengguna',
            default_cycle_length INTEGER NOT NULL DEFAULT 28,
            reminder_days_before INTEGER NOT NULL DEFAULT 3,
            pin_enabled INTEGER NOT NULL DEFAULT 0,
            pin_code TEXT NOT NULL DEFAULT '1234',
            theme_name TEXT NOT NULL DEFAULT 'pink',
            language TEXT NOT NULL DEFAULT 'id',
            avatar_path TEXT DEFAULT NULL
        );
    ");
}

function hasColumn(PDO $pdo, string $table, string $column): bool
{
    $columns = $pdo->query("PRAGMA table_info({$table})")->fetchAll();
    foreach ($columns as $col) {
        if (($col['name'] ?? '') === $column) {
            return true;
        }
    }
    return false;
}

function migrateLegacySchema(PDO $pdo): void
{
    foreach (['cycles', 'daily_logs', 'prep_checklist'] as $tbl) {
        if (!hasColumn($pdo, $tbl, 'user_id')) {
            $pdo->exec("ALTER TABLE {$tbl} ADD COLUMN user_id INTEGER NOT NULL DEFAULT 1");
        }
    }

    if (!hasColumn($pdo, 'settings', 'user_id')) {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS settings_v2 (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL UNIQUE,
                nickname TEXT NOT NULL DEFAULT 'Pengguna',
                default_cycle_length INTEGER NOT NULL DEFAULT 28,
                reminder_days_before INTEGER NOT NULL DEFAULT 3,
                pin_enabled INTEGER NOT NULL DEFAULT 0,
                pin_code TEXT NOT NULL DEFAULT '1234',
                theme_name TEXT NOT NULL DEFAULT 'pink',
                language TEXT NOT NULL DEFAULT 'id',
                avatar_path TEXT DEFAULT NULL
            );
        ");
        $oldRows = $pdo->query("SELECT * FROM settings")->fetchAll();
        foreach ($oldRows as $row) {
            $uid = (int)($row['user_id'] ?? $row['id'] ?? 1);
            $stmt = $pdo->prepare("
                INSERT OR IGNORE INTO settings_v2
                (user_id, nickname, default_cycle_length, reminder_days_before, pin_enabled, pin_code, theme_name, language, avatar_path)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $uid,
                $row['nickname'] ?? 'Pengguna',
                (int)($row['default_cycle_length'] ?? 28),
                (int)($row['reminder_days_before'] ?? 3),
                (int)($row['pin_enabled'] ?? 0),
                $row['pin_code'] ?? '1234',
                $row['theme_name'] ?? 'pink',
                $row['language'] ?? 'id',
                $row['avatar_path'] ?? null,
            ]);
        }
        $pdo->exec("DROP TABLE settings");
        $pdo->exec("ALTER TABLE settings_v2 RENAME TO settings");
    }

    if (!hasColumn($pdo, 'settings', 'avatar_path')) {
        $pdo->exec("ALTER TABLE settings ADD COLUMN avatar_path TEXT DEFAULT NULL");
    }

    $idxList = $pdo->query("PRAGMA index_list(daily_logs)")->fetchAll();
    $hasCompositeUnique = false;
    foreach ($idxList as $idx) {
        $idxName = (string)($idx['name'] ?? '');
        if ($idxName === '') continue;
        $cols = $pdo->query("PRAGMA index_info(\"{$idxName}\")")->fetchAll();
        $colNames = array_map(fn($c) => $c['name'] ?? '', $cols);
        if ((int)($idx['unique'] ?? 0) === 1 && $colNames === ['user_id', 'log_date']) {
            $hasCompositeUnique = true;
            break;
        }
    }

    if (!$hasCompositeUnique) {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS daily_logs_v2 (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL DEFAULT 1,
                log_date TEXT NOT NULL,
                mood TEXT DEFAULT NULL,
                physical_condition TEXT DEFAULT NULL,
                note TEXT DEFAULT '',
                hydrated INTEGER NOT NULL DEFAULT 0,
                slept_well INTEGER NOT NULL DEFAULT 0,
                stretching INTEGER NOT NULL DEFAULT 0,
                me_time INTEGER NOT NULL DEFAULT 0,
                updated_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
                UNIQUE(user_id, log_date)
            );
        ");
        $pdo->exec("
            INSERT OR IGNORE INTO daily_logs_v2
            (id, user_id, log_date, mood, physical_condition, note, hydrated, slept_well, stretching, me_time, updated_at)
            SELECT id, user_id, log_date, mood, physical_condition, note, hydrated, slept_well, stretching, me_time, updated_at
            FROM daily_logs
        ");
        $pdo->exec("DROP TABLE daily_logs");
        $pdo->exec("ALTER TABLE daily_logs_v2 RENAME TO daily_logs");
    }
}

function initializeNewUserData(PDO $pdo, int $userId, string $nickname): void
{
    $stmt = $pdo->prepare("
        INSERT OR IGNORE INTO settings
        (user_id, nickname, default_cycle_length, reminder_days_before, pin_enabled, pin_code, theme_name, language, avatar_path)
        VALUES (?, ?, 28, 3, 0, '1234', 'pink', 'id', NULL)
    ");
    $stmt->execute([$userId, $nickname]);

    $defaultItems = [
        'Siapkan pouch perlengkapan (pembalut, obat)',
        'Kompres hangat',
        'Atur jadwal aktivitas ringan',
    ];
    $chkStmt = $pdo->prepare("INSERT INTO prep_checklist (user_id, item_label, is_checked) VALUES (?, ?, 0)");
    foreach ($defaultItems as $label) {
        $chkStmt->execute([$userId, $label]);
    }
}