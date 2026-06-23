<?php
	$db = new SQLite3("al_db.db");

	if(array_key_exists('fotoArr', $_POST)){	
		$js = json_decode($_POST['fotoArr']);
		for($i=0; $i<count($js); $i++){
			$n_name = md5(microtime() . rand(0, 9999)).".jpg";
			$o = fopen("img/our_works/".$n_name, "wb");
			fwrite($o, base64_decode($js[$i]));
			fclose($o);
			$db->query("INSERT INTO our_works (src) VALUES ('$n_name')");
		}
		echo "succes";
		
	}
?>