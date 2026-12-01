<?php
declare(strict_types=1);

const RECIPIENT = 'info@dataforgenigeria.com';
const DATA_DIR  = __DIR__ . '/../data/';
const CSV_FILE  = DATA_DIR . 'submissions.csv';

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method_not_allowed']);
    exit;
}

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$host   = $_SERVER['HTTP_HOST'] ?? '';
if ($origin && strcasecmp((string) parse_url($origin, PHP_URL_HOST), (string) $host) !== 0) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'forbidden']);
    exit;
}

$body = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($body)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'invalid_json']);
    exit;
}

if (!empty($body['website'])) {
    echo json_encode(['ok' => true]);
    exit;
}

$clean = function (string $v): string {
    return trim(str_replace(["\r", "\n"], ' ', strip_tags($v)));
};

$subject = $clean((string) ($body['subject'] ?? 'Website inquiry'));
$name    = $clean((string) ($body['name'] ?? ''));
$email   = filter_var((string) ($body['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$message = trim((string) ($body['message'] ?? ''));

$isNewsletter = (stripos($subject, 'Newsletter') !== false);
if (!$email || (!$isNewsletter && $name === '')) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'missing_fields']);
    exit;
}

if (!is_dir(DATA_DIR)) { mkdir(DATA_DIR, 0750, true); }
$row = [
    date('c'), $subject, $name, $email,
    $clean((string) ($body['company'] ?? '')),
    $clean((string) ($body['interest'] ?? '')),
    str_replace(["\r\n", "\n", "\r"], ' | ', $message),
    $_SERVER['REMOTE_ADDR'] ?? '',
];
$fp = fopen(CSV_FILE, 'ab');
if ($fp) {
    if (!file_exists(CSV_FILE) || filesize(CSV_FILE) === 0) {
        fputcsv($fp, ['date', 'subject', 'name', 'email', 'company', 'interest', 'message', 'ip']);
    }
    fputcsv($fp, $row);
    fclose($fp);
}

$domain  = preg_replace('/^www\./', '', (string) $host);
$headers = "From: DataForge Website <no-reply@{$domain}>\r\n"
         . "Reply-To: {$email}\r\n"
         . "Content-Type: text/plain; charset=UTF-8\r\n";
$text  = "New {$subject}\r\n\r\n";
$text .= 'Name: ' . ($name ?: 'Subscriber') . "\r\n";
$text .= "Email: {$email}\r\n";
if (!empty($body['company']))  { $text .= 'Company: ' . $clean((string) $body['company']) . "\r\n"; }
if (!empty($body['interest'])) { $text .= 'Interested in: ' . $clean((string) $body['interest']) . "\r\n"; }
$text .= "\r\nMessage:\r\n{$message}\r\n\r\n— Sent from the DataForge website";
$emailed = @mail(RECIPIENT, '[Website] ' . $subject, $text, $headers);

echo json_encode(['ok' => true, 'stored' => true, 'emailed' => (bool) $emailed]);
