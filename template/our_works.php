
<link rel="stylesheet" type="text/css" href="<?php echo $root_dir.'css/our_works.css'?>">
<script type="text/javascript" src="<?php echo $root_dir.'js/our_works.js'?>"></script>
<script type="text/javascript" src="<?php echo $root_dir.'js/fancybox.js'?>"></script>
<link rel="stylesheet" type="text/css" href="<?php echo $root_dir.'css/fancybox.css'?>">

<?php
	$res = $db->query("SELECT * FROM our_works");
	$arr_works = [];
	while ($r=$res->fetchArray(SQLITE3_ASSOC)) {
		$arr_works[] = $r;
	}
	shuffle($arr_works);
	$arr1 = array_slice($arr_works, 0, count($arr_works)/2);
	$arr2 = array_slice($arr_works, count($arr_works)/2);
	$del_img_visbl = null;
	if($_SESSION['is_admin']){
		$del_img_visbl = 'del_img_visible';
	}
	
?>

<div class="our_works_cont">
	<h1 row_id="<?php echo $keys['our_works_h1']['id']?>" class="<?php echo $is_admin_elem?>"><?php echo $keys['our_works_h1']['val']?></h1>
	<div class="kar_wrap">
		<div class="our_works_karus_cont">
			<div class="kar_cont_500 kar_cont_500_act">
				<?php for($i = 0; $i<count($arr1); $i++):?>
					<?php
						$kar_act = null;
						if($i==0){
							$kar_act = 'kar_active';
						}
					?>
					<a data-fancybox='galary' href="<?php echo 'img/our_works/'.$arr1[$i]['src']?>" class="our_work_kar_item kar_hidden <?php echo $kar_act?>">
						<div class="delet_img <?php echo $del_img_visbl ?>"></div>				
						<div class="our_img_blur"></div>
						<span class="span_svg_our_img">
							<svg xmlns="http://www.w3.org/2000/svg" fill="white" preserveAspectRatio="xMidYMid" width="100%" height="100%" viewBox="0 0 227.53 227" data-prefix="iaf9ay8tj">
								<path d="M226.049 225.534a4.975 4.975 0 0 1-3.533 1.465 4.975 4.975 0 0 1-3.532-1.465l-74.525-74.628c-15.35 13.89-35.677 22.364-57.946 22.364-47.704 0-86.514-38.864-86.514-86.635 0-47.77 38.81-86.634 86.514-86.634 47.705 0 86.515 38.864 86.515 86.634 0 21.878-8.157 41.872-21.563 57.136l74.584 74.688a5.008 5.008 0 0 1 0 7.075zM163.036 86.635c0-42.253-34.329-76.628-76.523-76.628-42.194 0-76.522 34.375-76.522 76.628s34.328 76.629 76.522 76.629 76.523-34.376 76.523-76.629zm-54.621 7.131H91.51v16.929a5 5 0 0 1-4.997 5.003 5 5 0 0 1-4.996-5.003V93.766H64.611a5 5 0 0 1-4.996-5.003 5 5 0 0 1 4.996-5.003h16.906V66.831a5 5 0 0 1 4.996-5.003 5 5 0 0 1 4.997 5.003V83.76h16.905a5 5 0 0 1 4.997 5.003 5 5 0 0 1-4.997 5.003z" fill-rule="evenodd" class="path-i61akx7qe"></path>
							</svg>
						</span>
						<img img_id="<?php echo $arr1[$i]['id'] ?>" class="our_works_img" src="<?php echo 'img/our_works/'.$arr1[$i]['src']?>">
					</a>
				<?php endfor?>
			</div>
			<div class="kar_cont_500">
				<?php for($i=0; $i<count($arr2); $i++):?>

				<?php
					$kar_act = null;
					if($i==0){
						$kar_act = 'kar_500_act';
					}
				?>
				<a data-fancybox='galary' href="<?php echo'img/our_works/'.$arr2[$i]['src']?>" class="our_work_kar_item kar_hidden <?php echo $kar_act?>">
					<div class="delet_img <?php echo $del_img_visbl ?>"></div>	
					<div class="our_img_blur"></div>
					<span class="span_svg_our_img">
						<svg xmlns="http://www.w3.org/2000/svg" fill="white" preserveAspectRatio="xMidYMid" width="100%" height="100%" viewBox="0 0 227.53 227" data-prefix="iaf9ay8tj">
							<path d="M226.049 225.534a4.975 4.975 0 0 1-3.533 1.465 4.975 4.975 0 0 1-3.532-1.465l-74.525-74.628c-15.35 13.89-35.677 22.364-57.946 22.364-47.704 0-86.514-38.864-86.514-86.635 0-47.77 38.81-86.634 86.514-86.634 47.705 0 86.515 38.864 86.515 86.634 0 21.878-8.157 41.872-21.563 57.136l74.584 74.688a5.008 5.008 0 0 1 0 7.075zM163.036 86.635c0-42.253-34.329-76.628-76.523-76.628-42.194 0-76.522 34.375-76.522 76.628s34.328 76.629 76.522 76.629 76.523-34.376 76.523-76.629zm-54.621 7.131H91.51v16.929a5 5 0 0 1-4.997 5.003 5 5 0 0 1-4.996-5.003V93.766H64.611a5 5 0 0 1-4.996-5.003 5 5 0 0 1 4.996-5.003h16.906V66.831a5 5 0 0 1 4.996-5.003 5 5 0 0 1 4.997 5.003V83.76h16.905a5 5 0 0 1 4.997 5.003 5 5 0 0 1-4.997 5.003z" fill-rule="evenodd" class="path-i61akx7qe"></path>
						</svg>
					</span>
					<img img_id="<?php echo $arr2[$i]['id'] ?>" class="our_works_img" src="<?php echo 'img/our_works/'.$arr2[$i]['src']?>">
				</a>
				<?php endfor?>
			</div>
		</div>
	</div>
</div>

<?php
	$visbl = "none";
	if($_SESSION['is_admin']){
		$visbl = "flex";
	}
?>
<div style="display: <?php echo $visbl?>;" class="upload_img">
	<input multiple type="file" accept="image/*" name="">
	<div><span>Отправить</span></div>
</div>