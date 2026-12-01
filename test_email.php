
<?php

require_once __DIR__ . '/includes/mailer.php';

$testEmail = 'jannatul.f20@uttarauniversity.edu.bd';

$result = sendFocusMateEmail(
    $testEmail,
    'FocusMate User',
    'FocusMate SMTP Test',
    '<h2>SMTP Test Successful!</h2><p>FocusMate email system is working.</p>'
);

if ($result) {
    echo "Email sent successfully!";
} else {
    echo "Email sending failed. Check the PHP error log.";
}
