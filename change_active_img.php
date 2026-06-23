<?php
	$db = new SQLite3("al_db.db");
	$old_foto = $db->querySingle("SELECT id FROM change_img WHERE category = '{$_GET['category']}' AND active = 'да'");
  	$db->exec("UPDATE change_img SET active = '' WHERE id = $old_foto");
	echo $db->exec("UPDATE change_img SET active = 'да' WHERE id = {$_GET['img_id']}");
?>