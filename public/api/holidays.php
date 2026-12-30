<?php
// GET /api/holidays.php?country=BA&year=2027
require __DIR__ . '/../../vendor/autoload.php';

use App\Holiday;
use App\HolidayClient;

header('Content-Type: application/json');

$country = $_GET['country'] ?? 'BA';
$year = (int) ($_GET['year'] ?? date('Y'));

if (!is_string($country) || !isset(Holiday::COUNTRIES[$country])) {
    http_response_code(400);
    echo json_encode(['error' => 'Unknown country. Use one of: ' . implode(', ', array_keys(Holiday::COUNTRIES))]);
    exit;
}
if (!Holiday::isValidYear($year)) {
    http_response_code(400);
    echo json_encode(['error' => 'The year must be between 2000 and 2050.']);
    exit;
}

try {
    $raw = (new HolidayClient())->holidays($year, $country);
    echo json_encode(Holiday::summarize(Holiday::COUNTRIES[$country], $year, $raw));
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
}
