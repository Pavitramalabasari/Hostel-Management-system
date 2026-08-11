<?php
require_once __DIR__.'/email_config.php';

function send_email($to, $subject, $message) {
  if (!EMAIL_ENABLED) { return true; }

  // Detect if message is HTML
  $isHtml = (stripos($message, '<html') !== false) || (stripos($message, '<table') !== false) || (stripos($message, '<body') !== false) || (stripos($message, '<div') !== false);

  if (EMAIL_PROVIDER === 'smtp') {
    // Robust PHPMailer path detection
    $candidates = [
      __DIR__.'/PHPMailer/src',                    // includes/PHPMailer/src
      __DIR__.'/PHPMailer',                        // includes/PHPMailer
      __DIR__.'/../vendor/phpmailer/phpmailer/src' // vendor path if using composer
    ];
    $found = null;
    foreach ($candidates as $base) {
      if (file_exists($base.'/PHPMailer.php') && file_exists($base.'/SMTP.php') && file_exists($base.'/Exception.php')) {
        $found = $base; break;
      }
    }
    if ($found === null) {
      foreach (glob(__DIR__.'/PHPMailer-*', GLOB_ONLYDIR) as $verDir) {
        if (file_exists($verDir.'/src/PHPMailer.php') && file_exists($verDir.'/src/SMTP.php') && file_exists($verDir.'/src/Exception.php')) {
          $found = $verDir.'/src'; break;
        }
      }
    }
    if ($found === null) {
      return false; // library not found
    }

    require_once $found.'/PHPMailer.php';
    require_once $found.'/SMTP.php';
    require_once $found.'/Exception.php';

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    try {
      $mail->isSMTP();
      $mail->Host = SMTP_HOST;
      $mail->SMTPAuth = true;
      $mail->Username = SMTP_USERNAME;
      $mail->Password = SMTP_PASSWORD;
      $mail->SMTPSecure = SMTP_SECURE; // 'tls' or 'ssl'
      $mail->Port = SMTP_PORT;

      $mail->setFrom(EMAIL_FROM, EMAIL_FROM_NAME);
      $mail->addAddress($to);
      $mail->Subject = $subject;
      if ($isHtml) {
        $mail->isHTML(true);
        $mail->Body = $message;
        $mail->AltBody = strip_tags(str_replace(['</td>','</th>','</tr>'], ["\t","\t","\n"], $message));
      } else {
        $mail->isHTML(false);
        $mail->Body = $message;
      }
      return $mail->send();
    } catch (\Throwable $e) {
      return false;
    }
  }

  if (EMAIL_PROVIDER === 'sendgrid') {
    if (!SENDGRID_API_KEY) { return false; }
    $url = 'https://api.sendgrid.com/v3/mail/send';
    $contentType = $isHtml ? 'text/html' : 'text/plain';
    $payload = [
      'personalizations' => [[ 'to' => [[ 'email' => $to ]] ]],
      'from' => [ 'email' => SENDGRID_FROM, 'name' => SENDGRID_FROM_NAME ],
      'subject' => $subject,
      'content' => [[ 'type' => $contentType, 'value' => $message ]]
    ];
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
      'Authorization: Bearer '.SENDGRID_API_KEY,
      'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $code >= 200 && $code < 300;
  }

  // Default fallback: PHP mail()
  $headers = "From: ".EMAIL_FROM_NAME." <".EMAIL_FROM.">\r\n".
             "MIME-Version: 1.0\r\n".
             ($isHtml ? "Content-Type: text/html; charset=UTF-8\r\n" : "Content-Type: text/plain; charset=UTF-8\r\n");
  return @mail($to, $subject, $message, $headers);
}


