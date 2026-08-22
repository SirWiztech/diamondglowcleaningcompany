<?php
/**
 * Diamond Glow Cleaning Company — booking handler
 * Receives the booking form (fetch/AJAX), validates it, emails the
 * business over Gmail SMTP via PHPMailer, and hands back a WhatsApp
 * confirmation link the customer can tap to message the business
 * directly. Always responds with JSON.
 */

declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/config.php';
require __DIR__ . '/lib/PHPMailer/Exception.php';
require __DIR__ . '/lib/PHPMailer/PHPMailer.php';
require __DIR__ . '/lib/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

function respond(bool $ok, array $data = [], int $code = 200): void
{
    http_response_code($code);
    echo json_encode(array_merge(['ok' => $ok], $data));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, ['error' => 'Invalid request method.'], 405);
}

// Simple honeypot — bots fill every field, humans never see this one.
if (!empty($_POST['company_website'] ?? '')) {
    respond(true, ['reference' => 'DG-' . strtoupper(substr(md5((string)microtime()), 0, 6))]);
}

function field(string $key, int $maxLen = 500): string
{
    $val = trim((string)($_POST[$key] ?? ''));
    $val = strip_tags($val);
    // Truncate without requiring the mbstring extension (not every host has it).
    if (function_exists('mb_substr')) {
        return mb_substr($val, 0, $maxLen);
    }
    return substr($val, 0, $maxLen);
}

$name        = field('name', 100);
$email       = field('email', 150);
$phone       = field('phone', 30);
$address     = field('address', 250);
$postcode    = field('postcode', 15);
$serviceType = field('service_type', 60);
$propertySize= field('property_size', 40);
$frequency   = field('frequency', 40);
$prefDate    = field('preferred_date', 20);
$prefTime    = field('preferred_time', 40);
$notes       = field('notes', 1000);
$extras      = isset($_POST['extras']) && is_array($_POST['extras'])
    ? array_map(fn($e) => strip_tags((string)$e), $_POST['extras'])
    : [];

$errors = [];
if ($name === '')        $errors['name'] = 'Please enter your name.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email.';
if ($phone === '')       $errors['phone'] = 'Please enter a phone number.';
if ($address === '')     $errors['address'] = 'Please enter the property address.';
if ($postcode === '')    $errors['postcode'] = 'Please enter a postcode.';
if ($serviceType === '') $errors['service_type'] = 'Please choose a service.';

if (!empty($errors)) {
    respond(false, ['error' => 'Please check the highlighted fields.', 'fields' => $errors], 422);
}

$reference = 'DG-' . strtoupper(date('ymd')) . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
$submittedAt = date('D, j M Y \a\t H:i');

$extrasList = empty($extras) ? 'None selected' : implode(', ', $extras);

// ---------- Build the email ----------
$rows = [
    'Reference'        => $reference,
    'Submitted'        => $submittedAt,
    'Name'             => $name,
    'Email'            => $email,
    'Phone'            => $phone,
    'Address'          => $address,
    'Postcode'         => strtoupper($postcode),
    'Service'          => $serviceType,
    'Property size'    => $propertySize ?: 'Not specified',
    'Frequency'        => $frequency ?: 'Not specified',
    'Preferred date'   => $prefDate ?: 'Not specified',
    'Preferred time'   => $prefTime ?: 'Not specified',
    'Extras'           => $extrasList,
    'Notes'            => $notes ?: '—',
];

$htmlRows = '';
foreach ($rows as $label => $value) {
    $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
    $safeValue = nl2br(htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'));
    $htmlRows .= "<tr><td style=\"padding:10px 16px;border-bottom:1px solid #E7E3D8;color:#6B7268;font:600 12px/1.4 'Courier New',monospace;text-transform:uppercase;letter-spacing:.06em;white-space:nowrap;vertical-align:top;\">{$safeLabel}</td><td style=\"padding:10px 16px;border-bottom:1px solid #E7E3D8;color:#16241D;font:400 14px/1.5 Arial,sans-serif;\">{$safeValue}</td></tr>";
}

$htmlBody = <<<HTML
<div style="background:#F6F5EF;padding:32px 16px;font-family:Arial,sans-serif;">
  <div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #E7E3D8;">
    <div style="background:#123D2F;padding:24px 28px;">
      <p style="margin:0;color:#C7A153;font:700 12px/1 'Courier New',monospace;text-transform:uppercase;letter-spacing:.14em;">New booking request</p>
      <h1 style="margin:8px 0 0;color:#F6F5EF;font:600 22px/1.3 Georgia,serif;">Diamond Glow Cleaning Company</h1>
    </div>
    <table style="width:100%;border-collapse:collapse;">
      {$htmlRows}
    </table>
    <div style="padding:20px 28px;background:#F6F5EF;">
      <p style="margin:0;color:#6B7268;font:400 13px/1.6 Arial,sans-serif;">Reply directly to this email to reach the customer, or call/WhatsApp them on {$phone}.</p>
    </div>
  </div>
</div>
HTML;

$textBody = "NEW BOOKING REQUEST — Diamond Glow Cleaning Company\n\n";
foreach ($rows as $label => $value) {
    $textBody .= str_pad($label . ':', 18) . $value . "\n";
}

$mailSent = false;
$mailError = null;

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_APP_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;

    $mail->setFrom(NOTIFY_FROM_EMAIL, NOTIFY_FROM_NAME);
    $mail->addAddress(NOTIFY_TO_EMAIL, NOTIFY_TO_NAME);
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = "New booking — {$serviceType} for {$name} ({$reference})";
    $mail->Body    = $htmlBody;
    $mail->AltBody = $textBody;

    $mail->send();
    $mailSent = true;
} catch (PHPMailerException $e) {
    $mailError = $mail->ErrorInfo ?? $e->getMessage();
    error_log('Diamond Glow booking email failed: ' . $mailError);
}

// ---------- Optional: auto WhatsApp ping to the owner via CallMeBot ----------
if ($mailSent && !empty(CALLMEBOT_API_KEY)) {
    $waText = "New booking {$reference}: {$serviceType} for {$name}, {$postcode}, pref {$prefDate} {$prefTime}. Call {$phone}.";
    $url = 'https://api.callmebot.com/whatsapp.php?phone=' . WHATSAPP_NUMBER
        . '&text=' . urlencode($waText)
        . '&apikey=' . urlencode(CALLMEBOT_API_KEY);
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 6]);
    curl_exec($ch);
    curl_close($ch);
}

// ---------- WhatsApp deep link for the customer to confirm with one tap ----------
$waMessage = "Hi Diamond Glow! I've just booked online.\n"
    . "Ref: {$reference}\n"
    . "Service: {$serviceType}\n"
    . "Address/postcode: {$postcode}\n"
    . "Preferred: {$prefDate} {$prefTime}\n"
    . "Name: {$name}";
$whatsappUrl = 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($waMessage);

if (!$mailSent) {
    // Still give the customer a way through via WhatsApp even if email failed.
    respond(false, [
        'error' => "We couldn't send your booking by email, but you can send it via WhatsApp instead.",
        'whatsapp_url' => $whatsappUrl,
        'reference' => $reference,
    ], 502);
}

respond(true, [
    'reference' => $reference,
    'whatsapp_url' => $whatsappUrl,
    'message' => "Booking received. We'll confirm shortly.",
]);
