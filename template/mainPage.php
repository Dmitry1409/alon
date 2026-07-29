<script type="text/javascript" src="js/mainPageScript.js"></script>
<div class="nahi_yslugi_wrap">
	<div class="izgotov_wrapp">
		<div class="icon_half_Yelow"></div>
		<div class="izgotov_header izgot_id_1 izgot_amin_900">
			<span class=" nahi_usl_me_offert <?php echo $is_admin_elem?>" row_id="<?php echo $keys['zagol5']['id']?>"><?php echo $keys['zagol5']['val']?></span>
		</div>
	</div>
	<div class="nahi_us_text_big" ><span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['zagol6']['id']?>"><?php echo $keys['zagol6']['val']?></span></div>
	<div class="usl_item_flex_cont">	
		<div class="cont_usl_770">
			<div class="nahi_usl_item">
				<div class="nahi_us_img_wrapp anim_nashi_usl">
					<?php
						$usl_img1 = $db->querySingle("SELECT src FROM change_img WHERE category = 'nashi_uslg1' AND active = 'да'")
					?>
					<img src="img/<?php echo $usl_img1?>">
					<div category='nashi_uslg1' class="icon_insert_foto <?php if ($tok_flag) echo 'admin_icon_visibl'?>">
						<svg version="1.1" id="Capa_1" fill="white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
							 width="20px" height="20px" viewBox="0 0 485.219 485.22" style="enable-background:new 0 0 485.219 485.22;"
							 xml:space="preserve">
							<path d="M467.476,146.438l-21.445,21.455L317.35,39.23l21.445-21.457c23.689-23.692,62.104-23.692,85.795,0l42.886,42.897
								C491.133,84.349,491.133,122.748,467.476,146.438z M167.233,403.748c-5.922,5.922-5.922,15.513,0,21.436
								c5.925,5.955,15.521,5.955,21.443,0L424.59,189.335l-21.469-21.457L167.233,403.748z M60,296.54c-5.925,5.927-5.925,15.514,0,21.44
								c5.922,5.923,15.518,5.923,21.443,0L317.35,82.113L295.914,60.67L60,296.54z M338.767,103.54L102.881,339.421
								c-11.845,11.822-11.815,31.041,0,42.886c11.85,11.846,31.038,11.901,42.914-0.032l235.886-235.837L338.767,103.54z
								 M145.734,446.572c-7.253-7.262-10.749-16.465-12.05-25.948c-3.083,0.476-6.188,0.919-9.36,0.919
								c-16.202,0-31.419-6.333-42.881-17.795c-11.462-11.491-17.77-26.687-17.77-42.887c0-2.954,0.443-5.833,0.859-8.703
								c-9.803-1.335-18.864-5.629-25.972-12.737c-0.682-0.677-0.917-1.596-1.538-2.338L0,485.216l147.748-36.986
								C147.097,447.637,146.36,447.193,145.734,446.572z"/>

						</svg>
					</div>
				</div>
				<div class="nahi_item_text_first ">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_1']['id']?>"><?php echo $keys['uslg_text_1']['val']?></span>
				</div>
				<div class="nahi_item_text_second">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_2']['id']?>"><?php echo $keys['uslg_text_2']['val']?></span>
				</div>

				<div style="margin-top: 30px;" class="button_wrap3">
					<div class="button_wrap2 call_me_id">
						<div class="button_wrap1">
							<span style="font-size: 13px; font-weight: 600;">подробнее</span>
						</div>
					</div>
				</div>
			</div>
			<div class="nahi_usl_item">
				<div class="nahi_us_img_wrapp anim_nashi_usl">
					<?php
						$usl_img2 = $db->querySingle("SELECT src FROM change_img WHERE category = 'nashi_uslg2' AND active = 'да'")
					?>
					<img src="img/<?php echo $usl_img2?>">
					<div category='nashi_uslg2' class="icon_insert_foto <?php if ($tok_flag) echo 'admin_icon_visibl'?>">
						<svg version="1.1" id="Capa_1" fill="white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
							 width="20px" height="20px" viewBox="0 0 485.219 485.22" style="enable-background:new 0 0 485.219 485.22;"
							 xml:space="preserve">
							<path d="M467.476,146.438l-21.445,21.455L317.35,39.23l21.445-21.457c23.689-23.692,62.104-23.692,85.795,0l42.886,42.897
								C491.133,84.349,491.133,122.748,467.476,146.438z M167.233,403.748c-5.922,5.922-5.922,15.513,0,21.436
								c5.925,5.955,15.521,5.955,21.443,0L424.59,189.335l-21.469-21.457L167.233,403.748z M60,296.54c-5.925,5.927-5.925,15.514,0,21.44
								c5.922,5.923,15.518,5.923,21.443,0L317.35,82.113L295.914,60.67L60,296.54z M338.767,103.54L102.881,339.421
								c-11.845,11.822-11.815,31.041,0,42.886c11.85,11.846,31.038,11.901,42.914-0.032l235.886-235.837L338.767,103.54z
								 M145.734,446.572c-7.253-7.262-10.749-16.465-12.05-25.948c-3.083,0.476-6.188,0.919-9.36,0.919
								c-16.202,0-31.419-6.333-42.881-17.795c-11.462-11.491-17.77-26.687-17.77-42.887c0-2.954,0.443-5.833,0.859-8.703
								c-9.803-1.335-18.864-5.629-25.972-12.737c-0.682-0.677-0.917-1.596-1.538-2.338L0,485.216l147.748-36.986
								C147.097,447.637,146.36,447.193,145.734,446.572z"/>

						</svg>
					</div>
				</div>
				<div class="nahi_item_text_first">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_3']['id']?>"><?php echo $keys['uslg_text_3']['val']?></span>
				</div>
				<div class="nahi_item_text_second">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_4']['id']?>"><?php echo $keys['uslg_text_4']['val']?></span>
				</div>

				<div style="margin-top: 30px;" class="button_wrap3">
					<div class="button_wrap2 call_me_id">
						<div class="button_wrap1">
							<span style="font-size: 13px; font-weight: 600;">подробнее</span>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="cont_usl_770">
			<div class="nahi_usl_item">
				<div class="nahi_us_img_wrapp anim_nashi_usl">
					<?php
						$usl_img3 = $db->querySingle("SELECT src FROM change_img WHERE category = 'nashi_uslg3' AND active = 'да'")
					?>
					<img src="img/<?php echo $usl_img3 ?>">
					<div category='nashi_uslg3' class="icon_insert_foto <?php if ($tok_flag) echo 'admin_icon_visibl'?>">
						<svg version="1.1" id="Capa_1" fill="white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
							 width="20px" height="20px" viewBox="0 0 485.219 485.22" style="enable-background:new 0 0 485.219 485.22;"
							 xml:space="preserve">
							<path d="M467.476,146.438l-21.445,21.455L317.35,39.23l21.445-21.457c23.689-23.692,62.104-23.692,85.795,0l42.886,42.897
								C491.133,84.349,491.133,122.748,467.476,146.438z M167.233,403.748c-5.922,5.922-5.922,15.513,0,21.436
								c5.925,5.955,15.521,5.955,21.443,0L424.59,189.335l-21.469-21.457L167.233,403.748z M60,296.54c-5.925,5.927-5.925,15.514,0,21.44
								c5.922,5.923,15.518,5.923,21.443,0L317.35,82.113L295.914,60.67L60,296.54z M338.767,103.54L102.881,339.421
								c-11.845,11.822-11.815,31.041,0,42.886c11.85,11.846,31.038,11.901,42.914-0.032l235.886-235.837L338.767,103.54z
								 M145.734,446.572c-7.253-7.262-10.749-16.465-12.05-25.948c-3.083,0.476-6.188,0.919-9.36,0.919
								c-16.202,0-31.419-6.333-42.881-17.795c-11.462-11.491-17.77-26.687-17.77-42.887c0-2.954,0.443-5.833,0.859-8.703
								c-9.803-1.335-18.864-5.629-25.972-12.737c-0.682-0.677-0.917-1.596-1.538-2.338L0,485.216l147.748-36.986
								C147.097,447.637,146.36,447.193,145.734,446.572z"/>

						</svg>
					</div>
				</div>
				<div class="nahi_item_text_first">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_5']['id']?>"><?php echo $keys['uslg_text_5']['val']?></span>
				</div>
				<div class="nahi_item_text_second">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_6']['id']?>"><?php echo $keys['uslg_text_6']['val']?></span>
				</div>

				<div style="margin-top: 30px;" class="button_wrap3">
					<div class="button_wrap2 call_me_id">
						<div class="button_wrap1">
							<span style="font-size: 13px; font-weight: 600;">подробнее</span>
						</div>
					</div>
				</div>
			</div>
			<div class="nahi_usl_item">
				<div class="nahi_us_img_wrapp anim_nashi_usl">
					<?php
						$usl_img4 = $db->querySingle("SELECT src FROM change_img WHERE category = 'nashi_uslg4' AND active = 'да'")
					?>
					<img src="img/<?php echo $usl_img4?>">
					<div category='nashi_uslg4' class="icon_insert_foto <?php if ($tok_flag) echo 'admin_icon_visibl'?>">
						<svg version="1.1" id="Capa_1" fill="white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
							 width="20px" height="20px" viewBox="0 0 485.219 485.22" style="enable-background:new 0 0 485.219 485.22;"
							 xml:space="preserve">
							<path d="M467.476,146.438l-21.445,21.455L317.35,39.23l21.445-21.457c23.689-23.692,62.104-23.692,85.795,0l42.886,42.897
								C491.133,84.349,491.133,122.748,467.476,146.438z M167.233,403.748c-5.922,5.922-5.922,15.513,0,21.436
								c5.925,5.955,15.521,5.955,21.443,0L424.59,189.335l-21.469-21.457L167.233,403.748z M60,296.54c-5.925,5.927-5.925,15.514,0,21.44
								c5.922,5.923,15.518,5.923,21.443,0L317.35,82.113L295.914,60.67L60,296.54z M338.767,103.54L102.881,339.421
								c-11.845,11.822-11.815,31.041,0,42.886c11.85,11.846,31.038,11.901,42.914-0.032l235.886-235.837L338.767,103.54z
								 M145.734,446.572c-7.253-7.262-10.749-16.465-12.05-25.948c-3.083,0.476-6.188,0.919-9.36,0.919
								c-16.202,0-31.419-6.333-42.881-17.795c-11.462-11.491-17.77-26.687-17.77-42.887c0-2.954,0.443-5.833,0.859-8.703
								c-9.803-1.335-18.864-5.629-25.972-12.737c-0.682-0.677-0.917-1.596-1.538-2.338L0,485.216l147.748-36.986
								C147.097,447.637,146.36,447.193,145.734,446.572z"/>

						</svg>
					</div>
				</div>
				<div class="nahi_item_text_first">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_7']['id']?>"><?php echo $keys['uslg_text_7']['val']?></span>
				</div>
				<div class="nahi_item_text_second">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_8']['id']?>"><?php echo $keys['uslg_text_8']['val']?></span>
				</div>

				<div style="margin-top: 30px;" class="button_wrap3">
					<div class="button_wrap2 call_me_id">
						<div class="button_wrap1">
							<span style="font-size: 13px; font-weight: 600;">подробнее</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="usl_item_flex_cont">	
		<div class="cont_usl_770">
			<div class="nahi_usl_item">
				<div class="nahi_us_img_wrapp anim_nashi_usl">
					<?php
						$usl_img5 = $db->querySingle("SELECT src FROM change_img WHERE category = 'nashi_uslg5' AND active = 'да'")
					?>
					<img src="img/<?php echo $usl_img5?>">
					<div category='nashi_uslg5' class="icon_insert_foto <?php if ($tok_flag) echo 'admin_icon_visibl'?>">
						<svg version="1.1" id="Capa_1" fill="white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
							 width="20px" height="20px" viewBox="0 0 485.219 485.22" style="enable-background:new 0 0 485.219 485.22;"
							 xml:space="preserve">
							<path d="M467.476,146.438l-21.445,21.455L317.35,39.23l21.445-21.457c23.689-23.692,62.104-23.692,85.795,0l42.886,42.897
								C491.133,84.349,491.133,122.748,467.476,146.438z M167.233,403.748c-5.922,5.922-5.922,15.513,0,21.436
								c5.925,5.955,15.521,5.955,21.443,0L424.59,189.335l-21.469-21.457L167.233,403.748z M60,296.54c-5.925,5.927-5.925,15.514,0,21.44
								c5.922,5.923,15.518,5.923,21.443,0L317.35,82.113L295.914,60.67L60,296.54z M338.767,103.54L102.881,339.421
								c-11.845,11.822-11.815,31.041,0,42.886c11.85,11.846,31.038,11.901,42.914-0.032l235.886-235.837L338.767,103.54z
								 M145.734,446.572c-7.253-7.262-10.749-16.465-12.05-25.948c-3.083,0.476-6.188,0.919-9.36,0.919
								c-16.202,0-31.419-6.333-42.881-17.795c-11.462-11.491-17.77-26.687-17.77-42.887c0-2.954,0.443-5.833,0.859-8.703
								c-9.803-1.335-18.864-5.629-25.972-12.737c-0.682-0.677-0.917-1.596-1.538-2.338L0,485.216l147.748-36.986
								C147.097,447.637,146.36,447.193,145.734,446.572z"/>

						</svg>
					</div>
				</div>
				<div class="nahi_item_text_first ">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_9']['id']?>"><?php echo $keys['uslg_text_9']['val']?></span>
				</div>
				<div class="nahi_item_text_second">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_10']['id']?>"><?php echo $keys['uslg_text_10']['val']?></span>
				</div>

				<div style="margin-top: 30px;" class="button_wrap3">
					<div class="button_wrap2 call_me_id">
						<div class="button_wrap1">
							<span style="font-size: 13px; font-weight: 600;">подробнее</span>
						</div>
					</div>
				</div>
			</div>
			<div class="nahi_usl_item">
				<div class="nahi_us_img_wrapp anim_nashi_usl">
					<?php
						$usl_img6 = $db->querySingle("SELECT src FROM change_img WHERE category = 'nashi_uslg6' AND active = 'да'")
					?>
					<img src="img/<?php echo $usl_img6?>">
					<div category='nashi_uslg6' class="icon_insert_foto <?php if ($tok_flag) echo 'admin_icon_visibl'?>">
						<svg version="1.1" id="Capa_1" fill="white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
							 width="20px" height="20px" viewBox="0 0 485.219 485.22" style="enable-background:new 0 0 485.219 485.22;"
							 xml:space="preserve">
							<path d="M467.476,146.438l-21.445,21.455L317.35,39.23l21.445-21.457c23.689-23.692,62.104-23.692,85.795,0l42.886,42.897
								C491.133,84.349,491.133,122.748,467.476,146.438z M167.233,403.748c-5.922,5.922-5.922,15.513,0,21.436
								c5.925,5.955,15.521,5.955,21.443,0L424.59,189.335l-21.469-21.457L167.233,403.748z M60,296.54c-5.925,5.927-5.925,15.514,0,21.44
								c5.922,5.923,15.518,5.923,21.443,0L317.35,82.113L295.914,60.67L60,296.54z M338.767,103.54L102.881,339.421
								c-11.845,11.822-11.815,31.041,0,42.886c11.85,11.846,31.038,11.901,42.914-0.032l235.886-235.837L338.767,103.54z
								 M145.734,446.572c-7.253-7.262-10.749-16.465-12.05-25.948c-3.083,0.476-6.188,0.919-9.36,0.919
								c-16.202,0-31.419-6.333-42.881-17.795c-11.462-11.491-17.77-26.687-17.77-42.887c0-2.954,0.443-5.833,0.859-8.703
								c-9.803-1.335-18.864-5.629-25.972-12.737c-0.682-0.677-0.917-1.596-1.538-2.338L0,485.216l147.748-36.986
								C147.097,447.637,146.36,447.193,145.734,446.572z"/>

						</svg>
					</div>
				</div>
				<div class="nahi_item_text_first">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_11']['id']?>"><?php echo $keys['uslg_text_11']['val']?></span>
				</div>
				<div class="nahi_item_text_second">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_12']['id']?>"><?php echo $keys['uslg_text_12']['val']?></span>
				</div>

				<div style="margin-top: 30px;" class="button_wrap3">
					<div class="button_wrap2 call_me_id">
						<div class="button_wrap1">
							<span style="font-size: 13px; font-weight: 600;">подробнее</span>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="cont_usl_770">
			<div class="nahi_usl_item">
				<div class="nahi_us_img_wrapp anim_nashi_usl">
					<?php
						$usl_img7 = $db->querySingle("SELECT src FROM change_img WHERE category = 'nashi_uslg7' AND active = 'да'")
					?>
					<img src="img/<?php echo $usl_img7 ?>">
					<div category='nashi_uslg7' class="icon_insert_foto <?php if ($tok_flag) echo 'admin_icon_visibl'?>">
						<svg version="1.1" id="Capa_1" fill="white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
							 width="20px" height="20px" viewBox="0 0 485.219 485.22" style="enable-background:new 0 0 485.219 485.22;"
							 xml:space="preserve">
							<path d="M467.476,146.438l-21.445,21.455L317.35,39.23l21.445-21.457c23.689-23.692,62.104-23.692,85.795,0l42.886,42.897
								C491.133,84.349,491.133,122.748,467.476,146.438z M167.233,403.748c-5.922,5.922-5.922,15.513,0,21.436
								c5.925,5.955,15.521,5.955,21.443,0L424.59,189.335l-21.469-21.457L167.233,403.748z M60,296.54c-5.925,5.927-5.925,15.514,0,21.44
								c5.922,5.923,15.518,5.923,21.443,0L317.35,82.113L295.914,60.67L60,296.54z M338.767,103.54L102.881,339.421
								c-11.845,11.822-11.815,31.041,0,42.886c11.85,11.846,31.038,11.901,42.914-0.032l235.886-235.837L338.767,103.54z
								 M145.734,446.572c-7.253-7.262-10.749-16.465-12.05-25.948c-3.083,0.476-6.188,0.919-9.36,0.919
								c-16.202,0-31.419-6.333-42.881-17.795c-11.462-11.491-17.77-26.687-17.77-42.887c0-2.954,0.443-5.833,0.859-8.703
								c-9.803-1.335-18.864-5.629-25.972-12.737c-0.682-0.677-0.917-1.596-1.538-2.338L0,485.216l147.748-36.986
								C147.097,447.637,146.36,447.193,145.734,446.572z"/>

						</svg>
					</div>
				</div>
				<div class="nahi_item_text_first">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_13']['id']?>"><?php echo $keys['uslg_text_13']['val']?></span>
				</div>
				<div class="nahi_item_text_second">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_14']['id']?>"><?php echo $keys['uslg_text_14']['val']?></span>
				</div>

				<div style="margin-top: 30px;" class="button_wrap3">
					<div class="button_wrap2 call_me_id">
						<div class="button_wrap1">
							<span style="font-size: 13px; font-weight: 600;">подробнее</span>
						</div>
					</div>
				</div>
			</div>
			<div class="nahi_usl_item">
				<div class="nahi_us_img_wrapp anim_nashi_usl">
					<?php
						$usl_img8 = $db->querySingle("SELECT src FROM change_img WHERE category = 'nashi_uslg8' AND active = 'да'")
					?>
					<img src="img/<?php echo $usl_img8?>">
					<div category='nashi_uslg4' class="icon_insert_foto <?php if ($tok_flag) echo 'admin_icon_visibl'?>">
						<svg version="1.1" id="Capa_1" fill="white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
							 width="20px" height="20px" viewBox="0 0 485.219 485.22" style="enable-background:new 0 0 485.219 485.22;"
							 xml:space="preserve">
							<path d="M467.476,146.438l-21.445,21.455L317.35,39.23l21.445-21.457c23.689-23.692,62.104-23.692,85.795,0l42.886,42.897
								C491.133,84.349,491.133,122.748,467.476,146.438z M167.233,403.748c-5.922,5.922-5.922,15.513,0,21.436
								c5.925,5.955,15.521,5.955,21.443,0L424.59,189.335l-21.469-21.457L167.233,403.748z M60,296.54c-5.925,5.927-5.925,15.514,0,21.44
								c5.922,5.923,15.518,5.923,21.443,0L317.35,82.113L295.914,60.67L60,296.54z M338.767,103.54L102.881,339.421
								c-11.845,11.822-11.815,31.041,0,42.886c11.85,11.846,31.038,11.901,42.914-0.032l235.886-235.837L338.767,103.54z
								 M145.734,446.572c-7.253-7.262-10.749-16.465-12.05-25.948c-3.083,0.476-6.188,0.919-9.36,0.919
								c-16.202,0-31.419-6.333-42.881-17.795c-11.462-11.491-17.77-26.687-17.77-42.887c0-2.954,0.443-5.833,0.859-8.703
								c-9.803-1.335-18.864-5.629-25.972-12.737c-0.682-0.677-0.917-1.596-1.538-2.338L0,485.216l147.748-36.986
								C147.097,447.637,146.36,447.193,145.734,446.572z"/>

						</svg>
					</div>
				</div>
				<div class="nahi_item_text_first">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_15']['id']?>"><?php echo $keys['uslg_text_15']['val']?></span>
				</div>
				<div class="nahi_item_text_second">
					<span class="<?php echo $is_admin_elem?>" row_id="<?php echo $keys['uslg_text_16']['id']?>"><?php echo $keys['uslg_text_16']['val']?></span>
				</div>

				<div style="margin-top: 30px;" class="button_wrap3">
					<div class="button_wrap2 call_me_id">
						<div class="button_wrap1">
							<span style="font-size: 13px; font-weight: 600;">подробнее</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php 
	include "template/about_compan.php";
	include "template/order_and_calcult.php";
	include "template/our_works.php";
?>