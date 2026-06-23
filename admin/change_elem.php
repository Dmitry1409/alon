<?php

	$db = new SQLite3("../al_db.db");
	$q  ="UPDATE keys SET val = '{$_POST['val']}' WHERE id = {$_POST['row_id']}";
	$r = $db->exec($q);
	echo $r;
?>