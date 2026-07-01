<?php
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;
	require_once 'Exception.php';
	require_once 'PHPMailer.php';
	require_once 'SMTP.php';


	$mail = new PHPMailer;

	$db = new SQLite3("../al_db.db");
	$smtp_tok = $db->querySingle("SELECT val FROM keys WHERE name = 'smtp_token'");
	$toMail = $db->querySingle("SELECT val FROM keys WHERE name = 'email'");

	var_dump($smtp);
	exit;

	$mail->CharSet = 'UTF-8';

	$mail->isSMTP();
	$mail->SMTPAuth = true;
	$mail->SMTPDebug = 0;

	$msg = "<h3>Имя: {$_GET['name']}</h3><h3>Телефон: {$_GET['phone']}</h3>";


	$mail->Host = 'ssl://smtp.mail.ru';
	$mail->Port = 465;
	$mail->Username = '89202929892@mail.ru';
	$mail->Password = $smtp_tok;
	$mail->setFrom('89202929892@mail.ru', 'Сайт alon');
	$mail->addAddress($toMail, 'Артем');
	$mail->Subject = "Заказ с сайта";

	$mail->msgHTML($msg);

	if($mail->send()){
		echo "succes";
	}else{
		echo $mail->ErrorInfo;
	}
?>