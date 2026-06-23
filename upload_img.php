<?php
	if (!isset($_FILES['upload']) || empty($_FILES['upload'])) {
	    echo json_encode(['status' => 'error', 'error' => 'Missing file or CSRF token']);
	    exit;
  	}
  	$name = basename($_FILES['upload']['name']);
  	$p = strpos($_FILES['upload']['name'], ".");
  	$end = substr($_FILES['upload']['name'], $p);
  	$new_name = md5(microtime() . rand(0, 9999)).$end;
  	move_uploaded_file($_FILES['upload']['tmp_name'], "img/" . $new_name);
  	$db = new SQLite3("al_db.db");
  	$old_foto = $db->querySingle("SELECT id FROM change_img WHERE category = '{$_POST['category']}' AND active = 'да'");
  	$db->exec("UPDATE change_img SET active = '' WHERE id = $old_foto");
  	echo $db->exec("INSERT INTO change_img (category, active, src) VALUES ('{$_POST['category']}', 'да', '$new_name')");
?>