<?php

$postData = file_get_contents('php://input');
$postData = json_decode($postData, true);
if ($_POST) $postData = $_POST;
if (!isset($postData)) exit;

$name = $postData['name'];
$contact = $postData['contact'];
$message = $postData['message'];

if (empty($message)) exit;
if (empty($contact)) exit;

@sendEmail('noreply@kfsamara.ru', 'mihail_vardanyan@mail.ru', 'Новое обращение с сайта', sprintf("Обращение с сайта\r\n\r\n%s\r\n\r\nКонтакт:%s", $message, $contact));
@sendEmail('noreply@kfsamara.ru', 'psh_@mail.ru', 'Новое обращение с сайта', sprintf("Обращение с сайта\r\n\r\n%s\r\n\r\nКонтакт:%s", $message, $contact));

function sendEmail($from, $to, $subject, $body) {
	$rn = "\r\n";
	$header = 'Content-type: text/plain; charset=UTF-8' . $rn;
	$header .= 'Content-Transfer-Encoding: 8bit' . $rn;
	//$header  .= 'X-Mailer: PAVIT Mail Machine' . $rn;
	//$header .= 'MIME-Version: 1.0' . $rn;
	$header .= sprintf('From: %s', $from) . $rn;
	//$header .= sprintf('Subject: %s', $subject) . $rn;

	@mb_send_mail($to, $subject, $body, $header);
}

?>