<?php
	session_start();
	include "conf_alon.php";
	
	$db = new SQLite3('al_db.db');
	
	if($_SERVER['REQUEST_METHOD']=="POST"){
		if($_SESSION['first_visit']=='true'){
			$_SESSION['first_visit'] = "false";
			$pass = md5($_POST['password']);
			$new_cook = md5(microtime() . rand(0, 9999));
			$t = time()+ 604800;
			setcookie("alon", $new_cook, $t, $root_dir);
			$a =[];
			$arr_tok = ["val"=>$new_cook, "expires"=>$t];
			$a[] = $arr_tok;
			$arr_tok = json_encode($a);
			$q = "INSERT INTO stuff (role, tokens, pass) VALUES ('admin', '$arr_tok', '$pass')";
			$db->query("INSERT INTO stuff (role, tokens, pass) VALUES ('admin', '$arr_tok', '$pass')");
			$db->query("UPDATE keys SET val = 'false' WHERE name = 'first_visit'");
			$_SESSION['is_admin'] = "true";
			header('Location: admin');
		}else{
			$admin = $db->query("SELECT * FROM stuff WHERE role = 'admin'")->fetchArray(SQLITE3_ASSOC);
			if($admin['pass'] == md5($_POST['password'])){
				$tok_js = json_decode($admin['tokens']);
				$arr_tok = [];
				for($i=0; $i<count($tok_js); $i++){
					if($tok_js[$i]->{'expires'}>time()){
						$arr_tok[] = $tok_js[$i];
					}
				}
				$new_cook = md5(microtime() . rand(0, 9999));
				$t = time()+ 604800;
				setcookie("alon", $new_cook, $t, $root_dir);
				$arr_tok[] = ["val"=>$new_cook, "expires"=>$t];
				$arr_tok = json_encode($arr_tok);
				$db->query("UPDATE stuff SET tokens = '$arr_tok' WHERE role = 'admin'");
				$_SESSION['is_admin'] = "true";
				header('Location: admin/');
			}
		}
	}elseif($_SERVER['REQUEST_METHOD']=="GET"){
		$first_visit = $db->querySingle("SELECT val FROM keys WHERE name = 'first_visit'");
		if($first_visit == "true"){
			$_SESSION['first_visit'] = true;
		}else{
			$_SESSION['first_visit'] = false;
		}
		include "template/form_login.php";
	}
	




?>
	


