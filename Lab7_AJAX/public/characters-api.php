<?php
// Проксі: браузер звертається до свого сервера, PHP — до API ВНТУ.
// Це дозволяє уникнути проблеми міждоменних AJAX-запитів (CORS).
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function fail(string $message): never {
    http_response_code(502);
    echo json_encode(['message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}
$context = stream_context_create(['http' => ['timeout' => 5, 'follow_location' => 0]]);
$url = 'http://lab.vntu.org/api-server/lab7.php';
$raw = @file_get_contents('https://lab.vntu.org/api-server/lab7.php', false, $context, 0, 2000000);
if ($raw === false) $raw = @file_get_contents($url, false, $context, 0, 2000000);
if ($raw === false) fail('API ВНТУ не відповідає. Натисніть «Оновити дані» пізніше.');
$data = json_decode($raw, true);
if (!is_array($data)) fail('API повернув некоректний JSON.');
// Підтримка масиву записів або об’єкта, який містить такий масив.
foreach (['data', 'characters', 'results', 'items'] as $key) {
    if (isset($data[$key]) && is_array($data[$key])) { $data = $data[$key]; break; }
}
if (isset($data['name'], $data['affiliation'])) $data = [$data];
$rows = [];
foreach ($data as $item) {
    if (is_array($item) && isset($item['name'], $item['affiliation']) && is_scalar($item['name']) && is_scalar($item['affiliation'])) {
        $rows[] = ['name' => (string) $item['name'], 'affiliation' => (string) $item['affiliation']];
    }
}
if ($data && !$rows) fail('Формат відповіді API відрізняється від очікуваного.');
echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
