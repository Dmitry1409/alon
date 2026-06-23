<?php
	if(array_key_exists("alon", $_COOKIE)){
		$adm_tok = json_decode($db->querySingle("SELECT tokens FROM stuff WHERE role = 'admin'"));
		$tok_flag = false;
		for($i=0; $i<count($adm_tok);$i++){
			if($adm_tok[$i]->{'val'} == $_COOKIE['alon']){
				$tok_flag = true;
			}
		}
	}
?>