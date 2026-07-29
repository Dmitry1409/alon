<?php
	include "../conf_alon.php";
	session_start();
	$_SESSION['is_admin'] = null;
	setcookie("alon", "", time()-3600, $root_dir);
	header("Location: ../");
?>