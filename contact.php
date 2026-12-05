<?php
declare(strict_types=1);

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function respond(int $status, bool $ok, string $message, ?string $field = null): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }

    http_response_code($status);
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message, 'field' => $field]);
        exit;
    }

    header('Content-Type: text/html; charset=utf-8');
    $title = $ok ? 'Thank you' : 'Your enquiry';
    $safeMessage = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . $title . ' | Prime Fit Ltd</title>'
        . '<link rel="stylesheet" href="assets/css/styles.css"></head>'
        . '<body><main class="container response-page"><h1>' . $title . '</h1>'
        . '<p>' . $safeMessage . '</p><a class="button" href="index.html#contact">'
        . 'Return to Prime Fit</a></main></body></html>';
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, false, 'Please send your enquiry using the website form.');
}

if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 30000) {
    respond(413, false, 'Your message is too long. Please keep it below 5,000 characters.', 'message');
}

foreach (['name', 'email', 'message', 'website'] as $key) {
    if (isset($_POST[$key]) && !is_string($_POST[$key])) {
        respond(422, false, 'Please check the form and try again.');
    }
}

if (trim($_POST['website'] ?? '') !== '') {
    respond(422, false, 'Your enquiry could not be accepted. Please contact us through Instagram.');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

$nameLength = preg_match_all('/./us', $name);
if ($nameLength === false || $nameLength < 1 || $nameLength > 120 || preg_match('/[\r\n\x00]/', $name)) {
    respond(422, false, 'Please enter your name, using up to 120 characters.', 'name');
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(422, false, 'Please enter a valid email address.', 'email');
}
$messageLength = preg_match_all('/./us', $message);
if ($messageLength === false || $messageLength < 1 || $messageLength > 5000 || strpos($message, "\0") !== false) {
    respond(422, false, 'Please enter a message of up to 5,000 characters.', 'message');
}

$configPath = __DIR__ . '/contact-config.php';
if (!is_file($configPath)) {
    respond(503, false, 'Enquiries are temporarily unavailable. Please contact us through Instagram.');
}
$config = require $configPath;
$recipient = $config['to'] ?? '';
$sender = $config['from'] ?? '';

if (!filter_var($recipient, FILTER_VALIDATE_EMAIL) || !filter_var($sender, FILTER_VALIDATE_EMAIL)) {
    respond(503, false, 'Enquiries are temporarily unavailable. Please contact us through Instagram.');
}

if (!function_exists('mail')) {
    respond(503, false, 'Enquiries are temporarily unavailable. Please contact us through Instagram.');
}

// A session lock prevents concurrent repeat submissions from the same browser.
ini_set('session.use_strict_mode', '1');
session_name('prime_fit_enquiry');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (!session_start()) {
    respond(503, false, 'Your enquiry could not be sent. Please try again later.');
}
if (time() - (int) ($_SESSION['last_success'] ?? 0) < 60) {
    header('Retry-After: 60');
    respond(429, false, 'Please wait one minute before sending another enquiry.');
}

$subject = 'Prime Fit website enquiry';
$body = "Name: " . $name . "\nEmail: " . $email . "\n\n" . $message;
$headers = [
    'From' => 'Prime Fit Ltd <' . $sender . '>',
    'Reply-To' => $email,
    'Content-Type' => 'text/plain; charset=UTF-8',
    'MIME-Version' => '1.0',
];

if (!@mail($recipient, $subject, $body, $headers)) {
    respond(502, false, 'Your enquiry could not be sent. Please try again or contact us through Instagram.');
}

$_SESSION['last_success'] = time();
respond(200, true, 'Thank you. Your enquiry has been sent.');
