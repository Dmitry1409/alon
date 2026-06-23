<?php
	session_start();

	$db = new SQLite3('al_db.db'); 

	include "conf_alon.php";

	$getPar = explode("?", $_SERVER['REQUEST_URI']);

	$p = explode("/", $getPar[0]);

	//очищаем массив от пустых строк в начале и конце массива
	$clearArr = [];
	for($i = 0; $i<count($p); $i++){
		if($p[$i] != ""){
			$clearArr[] = $p[$i];
		}
	}

	//делаем путь минуя alon если путь длинее одного
	$f = "";
	for($i=0; $i<count($clearArr); $i++){
		if(count($clearArr) > 1){
			if($clearArr[$i] == "alon"){
				continue;
			}
		}
		$f = $f.$clearArr[$i];
	}
	if($f=="login"){
		include "template/mainHead.php";
		include "login.php";
		exit;
	}

	// echo $f;

	// if($f == 'cms'){
	// 	root();
	// 	exit;
	// }


	// $GLOBALS['root_dir'] = "alon";
	// $db = new SQLite3('al_db.db');

	include "template/mainHead.php";
	include "template/mainPageHead.php";
	include "template/edit_modal.php";
	include "template/header.php";
	include "template/mainPage.php";
	include "template/footer.php";

?>