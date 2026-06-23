<style type="text/css">
	.flex_cont{
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
		width: 100%;
		height: 100vh;
	}
</style>
<?php
	// include "../conf_alon.php";
	session_start();
	$auto = null;
	$readonly = null;
	$val = null;
	if($_SESSION['first_visit']=='true'){
		$auto = 'autocomplete="new-password"';
		$readonly = 'readonly';
		$val = 'value="admin"';
	}
?>
<form method="POST" class="flex_cont" action="login.php">
	<input type="text" <?php echo $auto; echo $auto." ".$readonly." ".$val ?> name="login">
	<input style="margin-top: 1em;" <?php echo $auto ?>  type="password" name="password" placeholder="пароль">
	<?php
		if($_SESSION['first_visit']){
			echo '<input style="margin-top: 1em;" type="submit" value="создать">';
		}else{
			echo '<input style="margin-top: 1em;" type="submit" value="отправить">';
		}
	?>
</form>