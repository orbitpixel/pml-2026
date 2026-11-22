<?php
declare(strict_types=1);

function renderEnquiryResult(string $title, string $message, int $status, bool $success = false): void
{
    http_response_code($status);
    $safeTitle = htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeMessage = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $state = $success ? 'success' : 'error';
    echo '<!doctype html><html lang="en-IN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow"><title>'
        . $safeTitle . ' | Paper Mug Lab</title><style>'
        . 'body{min-height:100vh;display:grid;place-items:center;margin:0;padding:24px;box-sizing:border-box;background:#fff7e8;color:#252a31;font:16px/1.65 "Segoe UI",Arial,sans-serif}'
        . 'main{width:min(100%,560px);padding:clamp(24px,6vw,48px);box-sizing:border-box;background:#fffdf8;border:1px solid #e6ddce;border-radius:10px}'
        . 'p{color:#65676b}.success{color:#28664e}.error{color:#9b3d20}'
        . 'a{color:#9c4a12;font-weight:650;text-underline-offset:3px}'
        . '</style></head><body><main><p class="' . $state . '">PAPER MUG LAB / WEBSITE HOSTING</p><h1>'
        . $safeTitle . '</h1><p>' . $safeMessage . '</p><a href="./">Back to the offer</a></main></body></html>';
}

function enquiryField(string $name, int $maxLength, bool $multiline = false): ?string
{
    $value = $_POST[$name] ?? null;
    if (!is_string($value)) {
        return null;
    }

    $value = str_replace(["\r\n", "\r"], "\n", trim($value));
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value) ?? '';
    if (!$multiline) {
        $value = preg_replace('/\s+/', ' ', $value) ?? '';
    }

    return strlen($value) <= $maxLength ? $value : null;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    renderEnquiryResult('Send an enquiry', 'Please submit the hosting enquiry form to contact our team.', 405);
}

$name = enquiryField('name', 120);
$email = enquiryField('email', 254);
$phone = array_key_exists('phone', $_POST) ? enquiryField('phone', 40) : '';
$website = array_key_exists('website', $_POST) ? enquiryField('website', 2048) : '';
$message = enquiryField('message', 5000, true);

if ($name === null || $name === '' || $email === null || filter_var($email, FILTER_VALIDATE_EMAIL) === false
    || $phone === null || $website === null || $message === null || $message === '') {
    renderEnquiryResult('Please check your details', 'Enter your name, a valid email address, and a message. Check that optional details are within the allowed length.', 400);
}

$company = $_POST['company'] ?? '';
if (!is_string($company) || trim($company) !== '') {
    renderEnquiryResult('Please check the form', 'The enquiry could not be submitted. Please try again or email us at info@papermuglab.com.', 400);
}

if ($website !== '' && filter_var($website, FILTER_VALIDATE_URL) === false) {
    renderEnquiryResult('Please check your website address', 'Enter a complete website address beginning with https://, or leave that field blank.', 400);
}

$subject = 'Rs. 500 website hosting enquiry';
$body = "Website hosting offer enquiry\n\n"
    . "Name: {$name}\n"
    . "Email: {$email}\n"
    . 'Phone: ' . ($phone !== '' ? $phone : 'Not provided') . "\n"
    . 'Website: ' . ($website !== '' ? $website : 'Not provided') . "\n\n"
    . "Message:\n{$message}\n";
$headers = [
    'From: Paper Mug Lab <info@papermuglab.com>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
];

if (!mail('orbit.pixel.official@gmail.com', $subject, $body, implode("\r\n", $headers))) {
    error_log('Landing page enquiry could not be accepted by PHP mail().');
    renderEnquiryResult('We could not send your enquiry', 'Please try again later, or email us directly at info@papermuglab.com.', 503);
}

renderEnquiryResult('Thanks for your enquiry', 'Your message has been sent to our sales team. We will follow up with you.', 200, true);
