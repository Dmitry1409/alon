<?php
	$root_dir="/alon/";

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