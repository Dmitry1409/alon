<?php
	$db = new SQLite3("../al_db.db");
	session_start();
	include "api/api_secure.php";
	$_SESSION['is_admin'] = true;

	include "admin_template/admin_panel_baseHeader.php";

	$dirs = array("dataBase"=>["admin_template/dataBase.php"],
					"adminPanel"=>[],
				);
	
	$getPar = explode("?", $_SERVER['REQUEST_URI']);

	$pMain = explode("/", $getPar[0]);


	for($iM=0; $iM<count($pMain); $iM++){
		if(array_key_exists($pMain[$iM], $dirs)){
			for($jM=0; $jM<count($dirs[$pMain[$iM]]); $jM++){
				include $dirs[$pMain[$iM]][$jM];
			}
		}
	}


	include "admin_template/admin_panel_baseFooter.php";

?>