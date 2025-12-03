<?php
// Настройки
$db_host = "localhost";
$db_user = "mikele063";
$db_pass = "Mikele0013";
$db_name = "u1345284_default";
$api_key = "ad2b9fe2-ef89-45ee-8fac-9c91f4a5b1df";

// Получаем адрес из GET-параметра
$raw_address = trim($_GET['address'] ?? '');

// Проверка адреса
if (empty($raw_address)) {
    header('Content-Type: application/json');
    die(json_encode(['error' => 'Адрес не указан']));
}

// Нормализация адреса (улучшенная версия)
function normalizeAddress($address) {
    // Приводим к нижнему регистру
    $normalized = mb_strtolower(trim($address), 'UTF-8');
   
    // Удаляем все знаки пунктуации (кроме букв, цифр и пробелов)
    $normalized = preg_replace('/[^\p{L}\p{N}\s]/u', '', $normalized);
   
    // Заменяем множественные пробелы на один
    $normalized = preg_replace('/\s+/', ' ', $normalized);
   
    // Стандартизируем сокращения
    $replacements = [
        'ул ' => 'улица ',
        'пр-кт ' => 'проспект ',
        'д ' => 'дом ',
        'пер ' => 'переулок ',
        'ш ' => 'шоссе ',
    ];
   
    $normalized = str_replace(array_keys($replacements), array_values($replacements), $normalized);
   
    return trim($normalized);
}

$normalized_address = normalizeAddress($raw_address);
$address_hash = md5($normalized_address);

// Подключение к БД
$db = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($db->connect_error) {
    header('Content-Type: application/json');
    die(json_encode(['error' => 'Ошибка подключения к БД']));
}

/**
 * Получает координаты из кеша или API Яндекса
 */
function getCoordinates($raw_address, $normalized_address, $address_hash, $apiKey, $db) {
    // Поиск в кеше
    $stmt = $db->prepare("SELECT latitude, longitude FROM yandex_geocache WHERE address_hash = ?");
    if (!$stmt) {
        throw new Exception("Ошибка подготовки запроса: " . $db->error);
    }
   
    $stmt->bind_param("s", $address_hash);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (!is_null($row['latitude'])) {
            return [
                'lat' => $row['latitude'],
                'lon' => $row['longitude'],
                'source' => 'cache'
            ];
        }
    }
   
    // Rate Limiting
    static $lastRequestTime = 0;
    $now = microtime(true);
    if ($now - $lastRequestTime < 0.5) { // 2 запроса в секунду
        usleep(500000 - ($now - $lastRequestTime) * 1000000);
    }
    $lastRequestTime = $now;
   
    // Запрос к API (используем оригинальный адрес)
    $coords = requestYandexAPI($raw_address, $apiKey, $db);
    // В функции getCoordinates(), перед вставкой добавьте:
if (empty($normalized_address)) {
    $normalized_address = normalizeAddress($raw_address);
    if (empty($normalized_address)) {
        $normalized_address = ''; // или обработайте ошибку
    }
}
    // Сохранение в БД
    $stmt = $db->prepare("
        INSERT INTO yandex_geocache
        (address, normalized_address, address_hash, latitude, longitude)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        latitude = VALUES(latitude),
        longitude = VALUES(longitude),
        request_count = request_count + 1
    ");
   
    if (!$stmt) {
        throw new Exception("Ошибка подготовки запроса: " . $db->error);
    }
   
    $stmt->bind_param("sssdd", $raw_address, $normalized_address, $address_hash, $coords['lat'], $coords['lon']);
    if (!$stmt->execute()) {
        throw new Exception("Ошибка выполнения запроса: " . $stmt->error);
    }
   
    return [
        'lat' => $coords['lat'],
        'lon' => $coords['lon'],
        'source' => 'api'
    ];
}

/**
 * Запрос к API Яндекса
 */
function requestYandexAPI($address, $apiKey, $db) {
    $url = sprintf(
        "https://geocode-maps.yandex.ru/1.x/?apikey=%s&geocode=%s&format=json",
        urlencode($apiKey),
        urlencode($address)
    );

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 3,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_ENCODING => 'gzip'
    ]);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        throw new Exception("API Error: " . curl_error($ch));
    }

    $data = json_decode($response, true);
    $pos = $data['response']['GeoObjectCollection']['featureMember'][0]['GeoObject']['Point']['pos'] ?? null;

    if (!$pos) {
        // Сохраняем факт неудачного запроса
        $normalized = normalizeAddress($address);
        $hash = md5($normalized);
        $stmt = $db->prepare("INSERT INTO yandex_geocache
                             (address, normalized_address, address_hash, latitude, longitude)
                             VALUES (?, ?, ?, NULL, NULL)");
        $stmt->bind_param("sss", $address, $normalized, $hash);
        $stmt->execute();
        throw new Exception("Адрес не найден: " . $address);
    }

    list($lon, $lat) = explode(' ', $pos);
    return ['lat' => $lat, 'lon' => $lon];
}

// Основной обработчик
try {
    $result = getCoordinates($raw_address, $normalized_address, $address_hash, $api_key, $db);
   
    header('Content-Type: application/json');
    echo json_encode([
        'address' => $raw_address,
        'normalized_address' => $normalized_address,
        'coordinates' => [
            'lat' => $result['lat'],
            'lon' => $result['lon']
        ],
        'source' => $result['source']
    ]);
   
} catch (Exception $e) {
    file_put_contents('geocoder_errors.log',
        date('[Y-m-d H:i:s]') . " {$raw_address} - {$e->getMessage()}" . PHP_EOL,
        FILE_APPEND);
   
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
        'address' => $raw_address,
        'normalized_address' => $normalized_address
    ]);
}

$db->close();
?>