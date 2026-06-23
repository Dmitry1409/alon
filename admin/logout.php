<?php
	session_start();
	$_SESSION['is_admin'] = null;
	setcookie("alon", "", time()-3600, "/alon");
	header("Location: ../");
?>