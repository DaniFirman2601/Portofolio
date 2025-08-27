<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name    = htmlspecialchars($_POST['name']);
  $email   = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
  $subject = htmlspecialchars($_POST['subject']);
  $message = htmlspecialchars($_POST['message']);

  $to = 'danifirman2601@gmail.com.com'; // ganti dengan email kamu
  $headers = "From: $name <$email>" . "\r\n";
  $headers .= "Reply-To: $email" . "\r\n";
  $headers .= "Content-Type: text/plain; charset=UTF-8" . "\r\n";

  if (mail($to, $subject, $message, $headers)) {
    echo 'Pesan berhasil dikirim!';
  } else {
    echo 'Gagal mengirim pesan.';
  }
}
