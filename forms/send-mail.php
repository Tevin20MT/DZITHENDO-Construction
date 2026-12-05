<?php
declare(strict_types=1);

const RECIPIENT_EMAIL = 'dzithe27construction@gmail.com';

function render_response(int $status, string $title, string $message, string $form_url, bool $success = false): void
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    $safe_title = htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safe_message = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safe_form_url = htmlspecialchars($form_url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $safe_title ?> | Dzithendo Construction &amp; Plant Hire</title>
<link rel="stylesheet" href="../CSS/styles.css">
</head>
<body>
<header class="wrap">
<nav><a class="logo" href="../index.html">Dzithendo<small>Construction &amp; Plant Hire</small></a><a class="btn" href="../index.html">Home</a></nav>
</header>
<main>
<section><div class="wrap">
<div class="card form-response" role="<?= $success ? 'status' : 'alert' ?>">
<h2><?= $safe_title ?></h2>
<p><?= $safe_message ?></p>
<div class="cta">
<a class="btn" href="<?= $safe_form_url ?>">Return to form</a>
<a class="btn ghost" href="../index.html">Home</a>
</div>
<?php if (!$success): ?>
<p class="form-fallback">You can also contact us by <a href="tel:+27721444923">phone</a> or <a href="https://wa.me/27721444923">WhatsApp</a>.</p>
<?php endif; ?>
</div>
</div></section>
</main>
<footer class="site-footer"><div class="wrap">
<p>Dzithendo Construction &amp; Plant Hire · Musina, Limpopo · Midvaal, Gauteng</p>
<p>Designed by Matsogo Tau Projects (PTY) LTD</p>
</div></footer>
</body>
</html>
    <?php
    exit;
}

function post_text(string $key, int $max_length): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }

    $value = str_replace(["\r\n", "\r"], "\n", trim($value));
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value) ?? '';
    if (preg_match('//u', $value) !== 1) {
        return '';
    }

    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $max_length, 'UTF-8');
    }

    return preg_match('/^.{0,' . $max_length . '}/us', $value, $matches) === 1
        ? $matches[0]
        : '';
}

$form_type = post_text('form_type', 20);
$form_url = $form_type === 'quote' ? '../quote.html' : '../contact.html';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    render_response(405, 'Form submission required', 'Please submit this form from the website.', $form_url);
}

if (!in_array($form_type, ['contact', 'quote'], true)) {
    render_response(400, 'Invalid form request', 'Please return to the website and submit the form again.', '../contact.html');
}

if (post_text('website', 120) !== '') {
    render_response(400, 'Unable to submit request', 'Please use the website form to send your request.', $form_url);
}

$name = trim(preg_replace('/\s+/', ' ', post_text('name', 120)) ?? '');
$phone = trim(preg_replace('/\s+/', ' ', post_text('phone', 30)) ?? '');
$email = post_text('email', 254);
$service = post_text('service', 100);
$location = trim(preg_replace('/\s+/', ' ', post_text('location', 160)) ?? '');
$timeframe = post_text('when', 60);
$details = post_text('details', 5000);

if ($name === '' || $phone === '' || $service === '') {
    render_response(422, 'Missing required information', 'Please complete your name, phone number and service selection.', $form_url);
}

if (preg_match('/^[0-9+(). -]{7,30}$/', $phone) !== 1 || preg_match_all('/[0-9]/', $phone) < 7) {
    render_response(422, 'Check your phone number', 'Please enter a valid phone number so our team can contact you.', $form_url);
}

if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    render_response(422, 'Check your email address', 'Please enter a valid email address or leave the optional field empty.', $form_url);
}

$services = $form_type === 'quote'
    ? [
        'Road construction & maintenance',
        'Tiling & paving',
        'Building construction',
        'Bulk earthworks',
        'Plant hire (with operator)',
        'Civil engineering & infrastructure',
        'Electrical works',
        'Bulk water lines',
        'Maintenance & repairs',
        'Other',
    ]
    : [
        'Road construction & maintenance',
        'Tiling & paving',
        'Building construction',
        'Bulk earthworks',
        'Plant hire',
        'Other',
    ];

if (!in_array($service, $services, true)) {
    render_response(422, 'Select a service', 'Please choose one of the services listed on the form.', $form_url);
}

if ($form_type === 'quote') {
    $timeframes = ['As soon as possible', 'Within a month', 'Within 3 months', 'Just planning'];
    if ($location === '' || !in_array($timeframe, $timeframes, true)) {
        render_response(422, 'Complete the quote details', 'Please provide the project location and select a timeframe.', $form_url);
    }
}

$subject = $form_type === 'quote'
    ? 'New Dzithendo website quote request'
    : 'New Dzithendo website contact request';
$body_lines = [
    $form_type === 'quote' ? 'New quote request from the website' : 'New contact request from the website',
    'Name: ' . $name,
    'Phone: ' . $phone,
    'Email: ' . ($email !== '' ? $email : 'Not provided'),
    'Service: ' . $service,
];

if ($form_type === 'quote') {
    $body_lines[] = 'Project location: ' . $location;
    $body_lines[] = 'Timeframe: ' . $timeframe;
}

$body_lines[] = 'Project details:';
$body_lines[] = $details !== '' ? $details : 'Not provided';
$body = implode("\n", $body_lines);

$headers = [
    'From: Dzithendo Website <no-reply@dzithendo.co.za>',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
];
if ($email !== '') {
    $headers[] = 'Reply-To: ' . $email;
}

$mail_warning = null;
set_error_handler(static function (int $severity, string $message) use (&$mail_warning): bool {
    if ($severity === E_WARNING) {
        $mail_warning = $message;
        return true;
    }
    return false;
});
$sent = mail(RECIPIENT_EMAIL, $subject, $body, implode("\r\n", $headers));
restore_error_handler();

if (!$sent) {
    error_log('Dzithendo website form mail failed: ' . ($mail_warning ?? 'mail() returned false'));
    render_response(503, 'Request not sent', 'We could not send your request right now. Please try again or contact us by phone or WhatsApp.', $form_url);
}

render_response(200, 'Thank you', 'Your request has been sent to the Dzithendo team. We will be in touch soon.', $form_url, true);
