<?php
/**
 * PWA Analytics - API и Дашборд
 * Точка входа для всех запросов аналитики PWA
 */

// Инициализация
error_reporting(E_ALL & ~E_NOTICE);
ini_set('display_errors', 0);

// CORS для API
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Пути
define('__PWA_ROOT', dirname(__FILE__) . '/');
define('__SITE_ROOT', dirname(__FILE__, 2) . '/');

// Подключение конфигурации БД
require_once __SITE_ROOT . 'config/config.db.php';

// Настройки админа (можно вынести в конфиг)
define('PWA_ADMIN_LOGIN', 'kfadmin');
define('PWA_ADMIN_PASSWORD', 'KfPwa2024!Secure');
define('PWA_SESSION_LIFETIME', 86400); // 24 часа

// Подключение к БД
function getPDO() {
    global $DB;
    $env = defined('DB_ENVIRONMENT') ? DB_ENVIRONMENT : 'production';
    $cfg = $DB[$env];
    
    try {
        $pdo = new PDO(
            "mysql:host={$cfg['host']};dbname={$cfg['database']};charset=utf8mb4",
            $cfg['username'],
            $cfg['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        jsonResponse(['error' => 'Database connection failed'], 500);
    }
}

// JSON ответ
function jsonResponse($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Получение IP
function getClientIP() {
    $headers = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
    foreach ($headers as $header) {
        if (!empty($_SERVER[$header])) {
            $ip = explode(',', $_SERVER[$header])[0];
            $ip = trim($ip);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

// Генерация токена
function generateToken() {
    return bin2hex(random_bytes(32));
}

// Проверка авторизации
function checkAuth() {
    $token = $_COOKIE['pwa_admin_token'] ?? $_SERVER['HTTP_AUTHORIZATION'] ?? null;
    
    if (!$token) return false;
    
    $token = str_replace('Bearer ', '', $token);
    
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM pwa_admin_sessions WHERE token = ? AND expires_at > NOW()");
    $stmt->execute([$token]);
    
    return $stmt->fetch() !== false;
}

// Роутинг
$uri = $_SERVER['REQUEST_URI'];
$uri = parse_url($uri, PHP_URL_PATH);
$uri = str_replace('/pwa-analytics', '', $uri);
$uri = trim($uri, '/');

$method = $_SERVER['REQUEST_METHOD'];

// API роуты
if (strpos($uri, 'api/') === 0) {
    $action = str_replace('api/', '', $uri);
    
    switch ($action) {
        // Запись установки
        case 'install':
            if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
            
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input || empty($input['device_id'])) {
                jsonResponse(['error' => 'Invalid data'], 400);
            }
            
            $pdo = getPDO();
            
            // Проверяем существование
            $stmt = $pdo->prepare("SELECT id, visits_count FROM pwa_installs WHERE device_id = ?");
            $stmt->execute([$input['device_id']]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                // Обновляем существующую запись
                $stmt = $pdo->prepare("
                    UPDATE pwa_installs SET 
                        ip_address = ?,
                        status = 1,
                        last_active = NOW(),
                        visits_count = visits_count + 1,
                        updated_at = NOW()
                    WHERE device_id = ?
                ");
                $stmt->execute([getClientIP(), $input['device_id']]);
                jsonResponse(['success' => true, 'action' => 'updated', 'id' => $existing['id']]);
            } else {
                // Новая установка
                $stmt = $pdo->prepare("
                    INSERT INTO pwa_installs (
                        device_id, ip_address, user_agent, platform, browser, browser_version,
                        device_type, device_model, os_name, os_version, screen_width, screen_height,
                        language, timezone, referrer, page_url, install_source, last_active
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                $stmt->execute([
                    $input['device_id'],
                    getClientIP(),
                    $input['user_agent'] ?? $_SERVER['HTTP_USER_AGENT'] ?? null,
                    $input['platform'] ?? null,
                    $input['browser'] ?? null,
                    $input['browser_version'] ?? null,
                    $input['device_type'] ?? null,
                    $input['device_model'] ?? null,
                    $input['os_name'] ?? null,
                    $input['os_version'] ?? null,
                    $input['screen_width'] ?? null,
                    $input['screen_height'] ?? null,
                    $input['language'] ?? null,
                    $input['timezone'] ?? null,
                    $input['referrer'] ?? null,
                    $input['page_url'] ?? null,
                    $input['install_source'] ?? 'banner'
                ]);
                jsonResponse(['success' => true, 'action' => 'created', 'id' => $pdo->lastInsertId()]);
            }
            break;
            
        // Пинг активности
        case 'ping':
            if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
            
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input || empty($input['device_id'])) {
                jsonResponse(['error' => 'Invalid data'], 400);
            }
            
            $pdo = getPDO();
            
            // Обновляем last_active
            $stmt = $pdo->prepare("
                UPDATE pwa_installs SET 
                    last_active = NOW(),
                    ip_address = ?
                WHERE device_id = ?
            ");
            $stmt->execute([getClientIP(), $input['device_id']]);
            
            // Записываем активность
            $stmt = $pdo->prepare("
                INSERT INTO pwa_activity (device_id, ip_address, page_url) VALUES (?, ?, ?)
            ");
            $stmt->execute([
                $input['device_id'],
                getClientIP(),
                $input['page_url'] ?? null
            ]);
            
            jsonResponse(['success' => true]);
            break;
            
        // Авторизация
        case 'login':
            if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (empty($input['login']) || empty($input['password'])) {
                jsonResponse(['error' => 'Введите логин и пароль'], 400);
            }
            
            if ($input['login'] !== PWA_ADMIN_LOGIN || $input['password'] !== PWA_ADMIN_PASSWORD) {
                jsonResponse(['error' => 'Неверный логин или пароль'], 401);
            }
            
            $pdo = getPDO();
            $token = generateToken();
            $expiresAt = date('Y-m-d H:i:s', time() + PWA_SESSION_LIFETIME);
            
            $stmt = $pdo->prepare("
                INSERT INTO pwa_admin_sessions (token, ip_address, user_agent, expires_at)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$token, getClientIP(), $_SERVER['HTTP_USER_AGENT'] ?? '', $expiresAt]);
            
            setcookie('pwa_admin_token', $token, time() + PWA_SESSION_LIFETIME, '/pwa-analytics/', '', true, true);
            
            jsonResponse(['success' => true, 'token' => $token]);
            break;
            
        // Выход
        case 'logout':
            $token = $_COOKIE['pwa_admin_token'] ?? null;
            if ($token) {
                $pdo = getPDO();
                $stmt = $pdo->prepare("DELETE FROM pwa_admin_sessions WHERE token = ?");
                $stmt->execute([$token]);
                setcookie('pwa_admin_token', '', time() - 3600, '/pwa-analytics/');
            }
            jsonResponse(['success' => true]);
            break;
            
        // Получение статистики (требует авторизации)
        case 'stats':
            if (!checkAuth()) jsonResponse(['error' => 'Unauthorized'], 401);
            
            $pdo = getPDO();
            
            // Общая статистика
            $stats = [];
            
            // Всего установок
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM pwa_installs");
            $stats['total_installs'] = (int)$stmt->fetch()['total'];
            
            // Активных (были активны за последние 7 дней)
            $stmt = $pdo->query("SELECT COUNT(*) as active FROM pwa_installs WHERE last_active > DATE_SUB(NOW(), INTERVAL 7 DAY) AND status = 1");
            $stats['active_7days'] = (int)$stmt->fetch()['active'];
            
            // За сегодня
            $stmt = $pdo->query("SELECT COUNT(*) as today FROM pwa_installs WHERE DATE(created_at) = CURDATE()");
            $stats['today'] = (int)$stmt->fetch()['today'];
            
            // За неделю
            $stmt = $pdo->query("SELECT COUNT(*) as week FROM pwa_installs WHERE created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)");
            $stats['week'] = (int)$stmt->fetch()['week'];
            
            // За месяц
            $stmt = $pdo->query("SELECT COUNT(*) as month FROM pwa_installs WHERE created_at > DATE_SUB(NOW(), INTERVAL 30 DAY)");
            $stats['month'] = (int)$stmt->fetch()['month'];
            
            // По платформам
            $stmt = $pdo->query("SELECT platform, COUNT(*) as count FROM pwa_installs GROUP BY platform ORDER BY count DESC");
            $stats['by_platform'] = $stmt->fetchAll();
            
            // По устройствам
            $stmt = $pdo->query("SELECT device_type, COUNT(*) as count FROM pwa_installs GROUP BY device_type ORDER BY count DESC");
            $stats['by_device'] = $stmt->fetchAll();
            
            // По дням (последние 30 дней)
            $stmt = $pdo->query("
                SELECT DATE(created_at) as date, COUNT(*) as count 
                FROM pwa_installs 
                WHERE created_at > DATE_SUB(NOW(), INTERVAL 30 DAY)
                GROUP BY DATE(created_at) 
                ORDER BY date
            ");
            $stats['by_day'] = $stmt->fetchAll();
            
            jsonResponse($stats);
            break;
            
        // Список установок (требует авторизации)
        case 'installs':
            if (!checkAuth()) jsonResponse(['error' => 'Unauthorized'], 401);
            
            $pdo = getPDO();
            
            $page = max(1, (int)($_GET['page'] ?? 1));
            $limit = min(100, max(10, (int)($_GET['limit'] ?? 50)));
            $offset = ($page - 1) * $limit;
            
            $search = $_GET['search'] ?? '';
            $platform = $_GET['platform'] ?? '';
            $status = $_GET['status'] ?? '';
            
            $where = [];
            $params = [];
            
            if ($search) {
                $where[] = "(ip_address LIKE ? OR device_id LIKE ? OR device_model LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }
            
            if ($platform) {
                $where[] = "platform = ?";
                $params[] = $platform;
            }
            
            if ($status !== '') {
                $where[] = "status = ?";
                $params[] = (int)$status;
            }
            
            $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';
            
            // Общее количество
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM pwa_installs $whereSQL");
            $stmt->execute($params);
            $total = (int)$stmt->fetch()['total'];
            
            // Записи
            $stmt = $pdo->prepare("
                SELECT * FROM pwa_installs 
                $whereSQL 
                ORDER BY created_at DESC 
                LIMIT $limit OFFSET $offset
            ");
            $stmt->execute($params);
            $installs = $stmt->fetchAll();
            
            jsonResponse([
                'installs' => $installs,
                'total' => $total,
                'page' => $page,
                'pages' => ceil($total / $limit),
                'limit' => $limit
            ]);
            break;
            
        // Детали установки
        case (preg_match('/^install\/(\d+)$/', $action, $m) ? $action : null):
            if (!checkAuth()) jsonResponse(['error' => 'Unauthorized'], 401);
            
            $id = (int)$m[1];
            $pdo = getPDO();
            
            $stmt = $pdo->prepare("SELECT * FROM pwa_installs WHERE id = ?");
            $stmt->execute([$id]);
            $install = $stmt->fetch();
            
            if (!$install) jsonResponse(['error' => 'Not found'], 404);
            
            // Получаем историю активности
            $stmt = $pdo->prepare("
                SELECT * FROM pwa_activity 
                WHERE device_id = ? 
                ORDER BY created_at DESC 
                LIMIT 100
            ");
            $stmt->execute([$install['device_id']]);
            $install['activity'] = $stmt->fetchAll();
            
            jsonResponse($install);
            break;
            
        // Экспорт в CSV
        case 'export':
            if (!checkAuth()) jsonResponse(['error' => 'Unauthorized'], 401);
            
            $pdo = getPDO();
            $stmt = $pdo->query("SELECT * FROM pwa_installs ORDER BY created_at DESC");
            $installs = $stmt->fetchAll();
            
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="pwa_installs_' . date('Y-m-d') . '.csv"');
            
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            
            // Заголовки
            if (!empty($installs)) {
                fputcsv($output, array_keys($installs[0]), ';');
            }
            
            foreach ($installs as $row) {
                fputcsv($output, $row, ';');
            }
            
            fclose($output);
            exit;
            break;
            
        default:
            jsonResponse(['error' => 'Not found'], 404);
    }
    exit;
}

// Проверка авторизации для дашборда
$isLoggedIn = checkAuth();

// Страница логина или дашборда
if (!$isLoggedIn && $uri !== 'login') {
    // Показываем страницу логина
    require __PWA_ROOT . 'views/login.php';
} else {
    // Показываем дашборд
    require __PWA_ROOT . 'views/dashboard.php';
}

