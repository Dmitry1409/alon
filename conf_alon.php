<?php
	session_start();
	$root_dir="/alon/";

	if(!$db){
	    $db = new SQLite3($_SERVER['DOCUMENT_ROOT'].$root_dir."/al_db.db");
	}

	$tok_flag = null;
	$is_admin_elem = null;
	if($_SESSION['is_admin'] == true){
		$tok_flag = true;
		$is_admin_elem = "admin_elem";
	}
	$res = $db->query("SELECT * FROM keys");
	$keys = [];
	while($r = $res->fetchArray(SQLITE3_ASSOC)){
		$keys[$r['name']] = $r;
	}

	
?>