<?php
/**
 * CycleMood - Multi-User JSON API Endpoint
 */

declare(strict_types=1);

session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

require_once __DIR__ . '/db.php';

function jsonResponse(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function getRequestPayload(): array
{
    $raw = file_get_contents('php://input');
    if ($raw !== false && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }
    }
    return $_POST ?: [];
}

function currentUserId(): ?int
{
    $uid = $_SESSION['user_id'] ?? null;
    return ($uid !== null && (int)$uid > 0) ? (int)$uid : null;
}

function requireAuthUserId(): int
{
    $uid = currentUserId();
    if ($uid === null) {
        jsonResponse([
            'ok' => false,
            'unauthenticated' => true,
            'message' => 'Silakan masuk atau daftar akun terlebih dahulu.',
        ], 401);
    }
    return $uid;
}

function recalculateCycleLengths(PDO $pdo, int $userId): void
{
    $stmt = $pdo->prepare("SELECT id, start_date FROM cycles WHERE user_id = ? ORDER BY start_date ASC, id ASC");
    $stmt->execute([$userId]);
    $cycles = $stmt->fetchAll();

    $updateStmt = $pdo->prepare("UPDATE cycles SET cycle_length = ? WHERE id = ? AND user_id = ?");

    $prevDate = null;
    foreach ($cycles as $row) {
        $currDate = new DateTimeImmutable($row['start_date']);
        if ($prevDate === null) {
            $updateStmt->execute([null, $row['id'], $userId]);
        } else {
            $diffDays = (int)$prevDate->diff($currDate)->format('%r%a');
            $updateStmt->execute([$diffDays > 0 ? $diffDays : null, $row['id'], $userId]);
        }
        $prevDate = $currDate;
    }
}

function computeSummary(array $settings, array $cycles, array $logs, array $checklist): array
{
    $lengths = [];
    foreach ($cycles as $c) {
        if ($c['cycle_length'] !== null && (int)$c['cycle_length'] > 0) {
            $lengths[] = (int)$c['cycle_length'];
        }
    }

    $defaultLength = max(15, min(60, (int)($settings['default_cycle_length'] ?? 28)));
    $avgLength = count($lengths) > 0
        ? (int)round(array_sum($lengths) / count($lengths))
        : $defaultLength;

    $today = new DateTimeImmutable('today');
    $lastCycle = count($cycles) > 0 ? $cycles[count($cycles) - 1] : null;

    $lastCycleStart = $lastCycle ? $lastCycle['start_date'] : null;
    $nextPredictedDate = null;
    $nextPredictedEnd = null;
    $daysUntilNext = null;
    $currentCycleDay = null;
    $fertileDay = null;
    $fertileStart = null;
    $fertileEnd = null;

    if ($lastCycleStart !== null) {
        $lastStartDt = new DateTimeImmutable($lastCycleStart);
        $nextDt = $lastStartDt->modify("+{$avgLength} days");
        $nextPredictedDate = $nextDt->format('Y-m-d');
        $nextPredictedEnd = $nextDt->modify('+4 days')->format('Y-m-d');
        $daysUntilNext = (int)$today->diff($nextDt)->format('%r%a');

        $dayDiff = (int)$lastStartDt->diff($today)->format('%r%a');
        $currentCycleDay = $dayDiff >= 0 ? ($dayDiff + 1) : 1;

        $fertileDay = $nextDt->modify('-14 days')->format('Y-m-d');
        $fertileStart = $nextDt->modify('-16 days')->format('Y-m-d');
        $fertileEnd = $nextDt->modify('-12 days')->format('Y-m-d');
    }

    $reminderDays = max(1, (int)($settings['reminder_days_before'] ?? 3));
    $isReminderActive = ($daysUntilNext !== null && $daysUntilNext <= $reminderDays && $daysUntilNext >= 0);

    $moodCounts = [];
    $totalMoods = 0;
    $symptomCounts = [];

    foreach ($logs as $log) {
        $m = trim((string)($log['mood'] ?? ''));
        if ($m !== '') {
            $moodCounts[$m] = ($moodCounts[$m] ?? 0) + 1;
            $totalMoods++;
        }

        $conds = trim((string)($log['physical_condition'] ?? ''));
        if ($conds !== '') {
            foreach (explode(',', $conds) as $part) {
                $p = trim($part);
                if ($p !== '') {
                    $symptomCounts[$p] = ($symptomCounts[$p] ?? 0) + 1;
                }
            }
        }
    }

    arsort($moodCounts);
    arsort($symptomCounts);

    $topMood = null;
    $topMoodPct = 0;
    if ($totalMoods > 0) {
        $topMood = array_key_first($moodCounts);
        $topMoodPct = (int)round(($moodCounts[$topMood] / $totalMoods) * 100);
    }

    $cycleTrend = [];
    $monthNamesId = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    foreach ($cycles as $c) {
        if ($c['cycle_length'] !== null) {
            $dt = new DateTimeImmutable($c['start_date']);
            $mNum = (int)$dt->format('n');
            $cycleTrend[] = [
                'label' => $monthNamesId[$mNum] ?? $dt->format('M'),
                'start_date' => $c['start_date'],
                'cycle_length' => (int)$c['cycle_length'],
            ];
        }
    }

    $checklistTotal = count($checklist);
    $checklistDone = 0;
    foreach ($checklist as $item) {
        if ((int)$item['is_checked'] === 1) {
            $checklistDone++;
        }
    }

    return [
        'today' => $today->format('Y-m-d'),
        'average_cycle_length' => $avgLength,
        'last_cycle_start' => $lastCycleStart,
        'next_predicted_date' => $nextPredictedDate,
        'next_predicted_end' => $nextPredictedEnd,
        'days_until_next' => $daysUntilNext,
        'current_cycle_day' => $currentCycleDay,
        'fertile_day' => $fertileDay,
        'fertile_window_start' => $fertileStart,
        'fertile_window_end' => $fertileEnd,
        'is_reminder_active' => $isReminderActive,
        'reminder_days_before' => $reminderDays,
        'mood_counts' => $moodCounts,
        'total_moods' => $totalMoods,
        'top_mood' => $topMood,
        'top_mood_pct' => $topMoodPct,
        'symptom_counts' => $symptomCounts,
        'cycle_trend' => $cycleTrend,
        'checklist_done' => $checklistDone,
        'checklist_total' => $checklistTotal,
        'is_stable' => count($lengths) >= 2 && (max($lengths) - min($lengths) <= 3),
    ];
}

function buildDashboardData(PDO $pdo, int $userId): array
{
    $uStmt = $pdo->prepare("SELECT id, full_name, nickname, email, avatar_path FROM users WHERE id = ?");
    $uStmt->execute([$userId]);
    $user = $uStmt->fetch() ?: [];

    $sStmt = $pdo->prepare("SELECT * FROM settings WHERE user_id = ?");
    $sStmt->execute([$userId]);
    $settings = $sStmt->fetch();
    if (!$settings) {
        initializeNewUserData($pdo, $userId, (string)($user['nickname'] ?? 'Pengguna'));
        $sStmt->execute([$userId]);
        $settings = $sStmt->fetch() ?: [];
    }

    $cStmt = $pdo->prepare("SELECT * FROM cycles WHERE user_id = ? ORDER BY start_date ASC, id ASC");
    $cStmt->execute([$userId]);
    $cyclesAsc = $cStmt->fetchAll();

    $lStmt = $pdo->prepare("SELECT * FROM daily_logs WHERE user_id = ? ORDER BY log_date DESC");
    $lStmt->execute([$userId]);
    $logs = $lStmt->fetchAll();

    $chkStmt = $pdo->prepare("SELECT * FROM prep_checklist WHERE user_id = ? ORDER BY id ASC");
    $chkStmt->execute([$userId]);
    $checklist = $chkStmt->fetchAll();

    $summary = computeSummary($settings, $cyclesAsc, $logs, $checklist);

    $safeSettings = $settings;
    if (isset($safeSettings['pin_code'])) {
        $safeSettings['has_pin'] = $safeSettings['pin_code'] !== '';
        unset($safeSettings['pin_code']);
    }
    if (empty($safeSettings['avatar_path']) && !empty($user['avatar_path'])) {
        $safeSettings['avatar_path'] = $user['avatar_path'];
    }

    return [
        'ok' => true,
        'authenticated' => true,
        'user' => $user,
        'summary' => $summary,
        'cycles' => array_reverse($cyclesAsc),
        'logs' => $logs,
        'checklist' => $checklist,
        'settings' => $safeSettings,
    ];
}

try {
    $pdo = getDB();
    $payload = getRequestPayload();
    $action = (string)($_GET['action'] ?? ($payload['action'] ?? 'dashboard'));

    switch ($action) {
        case 'check_session':
            $uid = currentUserId();
            if ($uid === null) {
                jsonResponse(['ok' => true, 'authenticated' => false]);
            }
            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'register':
            $fullName = trim((string)($payload['full_name'] ?? ''));
            $nickname = trim((string)($payload['nickname'] ?? ''));
            $email = strtolower(trim((string)($payload['email'] ?? '')));
            $password = (string)($payload['password'] ?? '');

            if ($fullName === '') {
                jsonResponse(['ok' => false, 'message' => 'Nama lengkap wajib diisi.'], 400);
            }
            if ($nickname === '') {
                $parts = preg_split('/\s+/', $fullName);
                $nickname = $parts[0] ?? $fullName;
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                jsonResponse(['ok' => false, 'message' => 'Format email tidak valid.'], 400);
            }
            if (strlen($password) < 6) {
                jsonResponse(['ok' => false, 'message' => 'Kata sandi minimal 6 karakter.'], 400);
            }

            $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $checkStmt->execute([$email]);
            if ($checkStmt->fetch()) {
                jsonResponse(['ok' => false, 'message' => 'Email sudah terdaftar. Silakan masuk.'], 409);
            }

            $pdo->beginTransaction();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insStmt = $pdo->prepare("
                INSERT INTO users (full_name, nickname, email, password_hash)
                VALUES (?, ?, ?, ?)
            ");
            $insStmt->execute([$fullName, $nickname, $email, $hash]);
            $newUserId = (int)$pdo->lastInsertId();

            initializeNewUserData($pdo, $newUserId, $nickname);
            $pdo->commit();

            session_regenerate_id(true);
            $_SESSION['user_id'] = $newUserId;

            jsonResponse(buildDashboardData($pdo, $newUserId));
            break;

        case 'login':
            $email = strtolower(trim((string)($payload['email'] ?? '')));
            $password = (string)($payload['password'] ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
                jsonResponse(['ok' => false, 'message' => 'Email dan kata sandi wajib diisi.'], 400);
            }

            $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, (string)$user['password_hash'])) {
                jsonResponse(['ok' => false, 'message' => 'Email atau kata sandi salah.'], 401);
            }

            $uid = (int)$user['id'];
            session_regenerate_id(true);
            $_SESSION['user_id'] = $uid;

            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'logout':
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
            }
            session_destroy();
            jsonResponse(['ok' => true, 'authenticated' => false]);
            break;

        case 'dashboard':
            $uid = requireAuthUserId();
            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'verify_pin':
            $uid = requireAuthUserId();
            $inputPin = trim((string)($payload['pin'] ?? ''));
            $stmt = $pdo->prepare("SELECT pin_enabled, pin_code FROM settings WHERE user_id = ?");
            $stmt->execute([$uid]);
            $settings = $stmt->fetch();
            if (!$settings || (int)$settings['pin_enabled'] === 0) {
                jsonResponse(['ok' => true, 'valid' => true]);
            }
            $isValid = hash_equals((string)$settings['pin_code'], $inputPin);
            if (!$isValid) {
                jsonResponse(['ok' => false, 'valid' => false, 'message' => 'PIN tidak sesuai, coba lagi ya.'], 401);
            }
            jsonResponse(['ok' => true, 'valid' => true]);
            break;

        case 'add_cycle':
            $uid = requireAuthUserId();
            $startDate = trim((string)($payload['start_date'] ?? ''));
            $endDate = trim((string)($payload['end_date'] ?? ''));

            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
                jsonResponse(['ok' => false, 'message' => 'Tanggal mulai tidak valid (format YYYY-MM-DD).'], 400);
            }
            if ($endDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
                jsonResponse(['ok' => false, 'message' => 'Tanggal selesai tidak valid (format YYYY-MM-DD).'], 400);
            }
            if ($endDate !== '' && $endDate < $startDate) {
                jsonResponse(['ok' => false, 'message' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.'], 400);
            }

            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO cycles (user_id, start_date, end_date) VALUES (?, ?, ?)");
            $stmt->execute([$uid, $startDate, $endDate !== '' ? $endDate : null]);

            recalculateCycleLengths($pdo, $uid);
            $resetStmt = $pdo->prepare("UPDATE prep_checklist SET is_checked = 0 WHERE user_id = ?");
            $resetStmt->execute([$uid]);
            $pdo->commit();

            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'delete_cycle':
            $uid = requireAuthUserId();
            $id = (int)($payload['id'] ?? 0);
            if ($id <= 0) {
                jsonResponse(['ok' => false, 'message' => 'ID siklus tidak valid.'], 400);
            }

            $pdo->beginTransaction();
            $stmt = $pdo->prepare("DELETE FROM cycles WHERE id = ? AND user_id = ?");
            $stmt->execute([$id, $uid]);
            recalculateCycleLengths($pdo, $uid);
            $pdo->commit();

            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'save_log':
            $uid = requireAuthUserId();
            $logDate = trim((string)($payload['log_date'] ?? date('Y-m-d')));
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $logDate)) {
                jsonResponse(['ok' => false, 'message' => 'Tanggal catatan tidak valid.'], 400);
            }

            $existingStmt = $pdo->prepare("SELECT * FROM daily_logs WHERE user_id = ? AND log_date = ?");
            $existingStmt->execute([$uid, $logDate]);
            $existing = $existingStmt->fetch() ?: [];

            $mood = array_key_exists('mood', $payload)
                ? trim((string)$payload['mood'])
                : ($existing['mood'] ?? null);
            $physical = array_key_exists('physical_condition', $payload)
                ? trim((string)$payload['physical_condition'])
                : ($existing['physical_condition'] ?? null);
            $note = array_key_exists('note', $payload)
                ? trim((string)$payload['note'])
                : ($existing['note'] ?? '');

            $hydrated = array_key_exists('hydrated', $payload)
                ? ((int)(bool)$payload['hydrated'])
                : (int)($existing['hydrated'] ?? 0);
            $sleptWell = array_key_exists('slept_well', $payload)
                ? ((int)(bool)$payload['slept_well'])
                : (int)($existing['slept_well'] ?? 0);
            $stretching = array_key_exists('stretching', $payload)
                ? ((int)(bool)$payload['stretching'])
                : (int)($existing['stretching'] ?? 0);
            $meTime = array_key_exists('me_time', $payload)
                ? ((int)(bool)$payload['me_time'])
                : (int)($existing['me_time'] ?? 0);

            $stmt = $pdo->prepare("
                INSERT INTO daily_logs (user_id, log_date, mood, physical_condition, note, hydrated, slept_well, stretching, me_time, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now', 'localtime'))
                ON CONFLICT(user_id, log_date) DO UPDATE SET
                    mood = excluded.mood,
                    physical_condition = excluded.physical_condition,
                    note = excluded.note,
                    hydrated = excluded.hydrated,
                    slept_well = excluded.slept_well,
                    stretching = excluded.stretching,
                    me_time = excluded.me_time,
                    updated_at = datetime('now', 'localtime')
            ");
            $stmt->execute([
                $uid,
                $logDate,
                $mood !== '' ? $mood : null,
                $physical !== '' ? $physical : null,
                $note,
                $hydrated,
                $sleptWell,
                $stretching,
                $meTime,
            ]);

            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'toggle_checklist':
            $uid = requireAuthUserId();
            $id = (int)($payload['id'] ?? 0);
            if ($id <= 0) {
                jsonResponse(['ok' => false, 'message' => 'ID checklist tidak valid.'], 400);
            }

            if (array_key_exists('is_checked', $payload)) {
                $newState = (int)(bool)$payload['is_checked'];
                $stmt = $pdo->prepare("UPDATE prep_checklist SET is_checked = ? WHERE id = ? AND user_id = ?");
                $stmt->execute([$newState, $id, $uid]);
            } else {
                $stmt = $pdo->prepare("UPDATE prep_checklist SET is_checked = CASE WHEN is_checked = 1 THEN 0 ELSE 1 END WHERE id = ? AND user_id = ?");
                $stmt->execute([$id, $uid]);
            }

            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'mark_all_ready':
            $uid = requireAuthUserId();
            $stmt = $pdo->prepare("UPDATE prep_checklist SET is_checked = 1 WHERE user_id = ?");
            $stmt->execute([$uid]);
            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'add_checklist_item':
            $uid = requireAuthUserId();
            $label = trim((string)($payload['item_label'] ?? ''));
            if ($label === '') {
                jsonResponse(['ok' => false, 'message' => 'Nama barang persiapan wajib diisi.'], 400);
            }
            $stmt = $pdo->prepare("INSERT INTO prep_checklist (user_id, item_label, is_checked) VALUES (?, ?, 0)");
            $stmt->execute([$uid, $label]);
            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'delete_checklist_item':
            $uid = requireAuthUserId();
            $id = (int)($payload['id'] ?? 0);
            if ($id <= 0) {
                jsonResponse(['ok' => false, 'message' => 'ID item tidak valid.'], 400);
            }
            $stmt = $pdo->prepare("DELETE FROM prep_checklist WHERE id = ? AND user_id = ?");
            $stmt->execute([$id, $uid]);
            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'upload_avatar':
            $uid = requireAuthUserId();
            if (!isset($_FILES['avatar']) || !is_array($_FILES['avatar'])) {
                jsonResponse(['ok' => false, 'message' => 'File foto profil tidak ditemukan.'], 400);
            }

            $file = $_FILES['avatar'];
            if ((int)($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                jsonResponse(['ok' => false, 'message' => 'Gagal mengunggah file gambar.'], 400);
            }

            $maxBytes = 2 * 1024 * 1024;
            if ((int)($file['size'] ?? 0) > $maxBytes) {
                jsonResponse(['ok' => false, 'message' => 'Ukuran foto maksimal 2 MB ya.'], 400);
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file((string)$file['tmp_name']);
            $allowedMimes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
                'image/gif'  => 'gif',
            ];

            if (!isset($allowedMimes[$mime])) {
                jsonResponse(['ok' => false, 'message' => 'Format foto harus JPG, PNG, WEBP, atau GIF.'], 400);
            }

            $avatarDir = __DIR__ . '/assets/avatars';
            if (!is_dir($avatarDir) && !mkdir($avatarDir, 0775, true) && !is_dir($avatarDir)) {
                jsonResponse(['ok' => false, 'message' => 'Folder penyimpanan avatar gagal dibuat.'], 500);
            }

            $ext = $allowedMimes[$mime];
            $filename = 'avatar_u' . $uid . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $targetPath = $avatarDir . '/' . $filename;

            if (!move_uploaded_file((string)$file['tmp_name'], $targetPath)) {
                jsonResponse(['ok' => false, 'message' => 'Gagal menyimpan foto profil.'], 500);
            }

            $relativePath = 'assets/avatars/' . $filename;
            $stmt = $pdo->prepare("UPDATE settings SET avatar_path = ? WHERE user_id = ?");
            $stmt->execute([$relativePath, $uid]);

            $uStmt = $pdo->prepare("UPDATE users SET avatar_path = ? WHERE id = ?");
            $uStmt->execute([$relativePath, $uid]);

            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        case 'update_settings':
            $uid = requireAuthUserId();
            $sStmt = $pdo->prepare("SELECT * FROM settings WHERE user_id = ?");
            $sStmt->execute([$uid]);
            $current = $sStmt->fetch();
            if (!$current) {
                jsonResponse(['ok' => false, 'message' => 'Pengaturan tidak ditemukan.'], 404);
            }

            $nickname = array_key_exists('nickname', $payload)
                ? trim((string)$payload['nickname'])
                : $current['nickname'];
            if ($nickname === '') {
                $nickname = 'Pengguna';
            }

            $defaultLen = array_key_exists('default_cycle_length', $payload)
                ? max(15, min(60, (int)$payload['default_cycle_length']))
                : (int)$current['default_cycle_length'];

            $reminderDays = array_key_exists('reminder_days_before', $payload)
                ? max(1, min(14, (int)$payload['reminder_days_before']))
                : (int)$current['reminder_days_before'];

            $pinEnabled = array_key_exists('pin_enabled', $payload)
                ? (int)(bool)$payload['pin_enabled']
                : (int)$current['pin_enabled'];

            $pinCode = array_key_exists('pin_code', $payload)
                ? preg_replace('/\D/', '', (string)$payload['pin_code'])
                : (string)$current['pin_code'];

            if ($pinEnabled === 1 && strlen($pinCode) !== 4) {
                if (strlen((string)$current['pin_code']) === 4 && !array_key_exists('pin_code', $payload)) {
                    $pinCode = (string)$current['pin_code'];
                } else {
                    jsonResponse(['ok' => false, 'message' => 'Kode PIN harus terdiri dari 4 digit angka.'], 400);
                }
            }
            if ($pinCode === '') {
                $pinCode = (string)$current['pin_code'];
            }

            $themeName = array_key_exists('theme_name', $payload)
                ? trim((string)$payload['theme_name'])
                : (string)$current['theme_name'];
            if (!in_array($themeName, ['pink', 'matcha'], true)) {
                $themeName = 'pink';
            }

            $language = array_key_exists('language', $payload)
                ? trim((string)$payload['language'])
                : (string)$current['language'];
            if (!in_array($language, ['id', 'en'], true)) {
                $language = 'id';
            }

            $stmt = $pdo->prepare("
                UPDATE settings
                SET nickname = ?,
                    default_cycle_length = ?,
                    reminder_days_before = ?,
                    pin_enabled = ?,
                    pin_code = ?,
                    theme_name = ?,
                    language = ?
                WHERE user_id = ?
            ");
            $stmt->execute([
                $nickname,
                $defaultLen,
                $reminderDays,
                $pinEnabled,
                $pinCode,
                $themeName,
                $language,
                $uid,
            ]);

            $uStmt = $pdo->prepare("UPDATE users SET nickname = ? WHERE id = ?");
            $uStmt->execute([$nickname, $uid]);

            jsonResponse(buildDashboardData($pdo, $uid));
            break;

        default:
            jsonResponse(['ok' => false, 'message' => 'Aksi API tidak dikenal.'], 404);
    }
} catch (Throwable $e) {
    jsonResponse([
        'ok' => false,
        'message' => 'Terjadi kesalahan server: ' . $e->getMessage(),
    ], 500);
}