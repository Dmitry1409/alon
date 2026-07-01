<?php
	$db = new SQLite3("al_db.db");
	if(!$db->query("DELETE FROM our_works WHERE id = '{$_GET['id_img']}'")){
		echo "Ошибка удаления строки из базы: ";
		echo $db->errorInfo();
		exit;
	}
	if(unlink($_GET['src'])){
		echo "succes";
	}else{
		echo "Ошибка удаления файла";
	}
?>