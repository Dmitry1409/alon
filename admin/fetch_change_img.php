<?php
	$db = new SQLite3("../al_db.db");
	$res = $db->query("SELECT * FROM change_img WHERE category = '{$_GET['category']}'");
	$ar = [];
	while ($r = $res->fetchArray(SQLITE3_ASSOC)) {
		$ar[] = $r;
	}
	echo json_encode($ar);
?>