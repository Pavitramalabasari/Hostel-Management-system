<?php
require_once __DIR__.'/email_notify.php';
require_once __DIR__.'/email_config.php';

$to = isset($_GET['to']) ? $_GET['to'] : EMAIL_FROM; // default to sender
$subject = 'Test: KLE Tech Hostel Email Configuration';
$message = "This is a test email from the hostel system.\nProvider: ".EMAIL_PROVIDER."\nFrom: ".EMAIL_FROM_NAME." <".EMAIL_FROM.">\n";

$ok = send_email($to, $subject, $message);
echo $ok ? 'OK: Email sent to '.$to : 'FAIL: Email send failed';



