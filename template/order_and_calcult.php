<link rel="stylesheet" type="text/css" href="<?php echo $root_dir.'css/order_and_calcult.css'?>">
<script type="text/javascript" src="<?php echo $root_dir.'js/order_and_calcult.js'?>"></script>

<div class="order_action_bl">
	<div class="izgotov_wrapp">
		<div class="icon_half_Yelow"></div>
		<div class="izgotov_header order_act_head">
			<span row_id="<?php echo $keys['etap_rab_span']['id']?>" class="<?php echo $is_admin_elem?>"><?php echo $keys['etap_rab_span']['val']?></span>
		</div>
	</div>
	<h1 row_id="<?php echo $keys['etap_rab_h1']['id']?>" class="<?php echo $is_admin_elem?>"><?php echo $keys['etap_rab_h1']['val']?></h1>
	<div class="order_ac_items_cont">
		<div>
			<div class="order_circl">
				<div></div>
				<span>01</span>
			</div>
			<div row_id="<?php echo $keys['etap_zayvk1']['id']?>" class="order_act_text <?php echo $is_admin_elem?>"><?php echo $keys['etap_zayvk1']['val']?></div>
		</div>
		<div>
			<div class="order_circl">
				<div></div>
				<span>02</span>
			</div>
			<div row_id="<?php echo $keys['etap_zayvk2']['id']?>" class="order_act_text <?php echo $is_admin_elem?>"><?php echo $keys['etap_zayvk2']['val']?></div>
		</div>
		<div>
			<div class="order_circl">
				<div></div>
				<span>03</span>
			</div>
			<div row_id="<?php echo $keys['etap_zayvk3']['id']?>" class="order_act_text <?php echo $is_admin_elem?>"><?php echo $keys['etap_zayvk3']['val']?></div>
		</div>
		<div>
			<div style="background-color: rgba(186, 241, 20, 1);" class="order_circl">
				<div></div>
				<span>04</span>
			</div>
			<div row_id="<?php echo $keys['etap_zayvk4']['id']?>" class="order_act_text <?php echo $is_admin_elem?>"><?php echo $keys['etap_zayvk4']['val']?></div>
		</div>
	</div>
	<div class="order_btn_wrap">	
		<div style="margin-top: 30px; width: 220px;" class="button_wrap3">
			<div class="button_wrap2 call_me_id">
				<div class="button_wrap1">
					<span style="font-size: 13px; font-weight: 600;">Связаться</span>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="calculate_block_cont">
	<div class="calcul_img">
		<img src="img/fw9jfwgwbe.webp">
	</div>
	<div>
		<div class="izgotov_wrapp calcul_head_dop">
			<div class="icon_half_Yelow"></div>
			<div class="izgotov_header calc_anim_dop_cl calc_dop_del_anim">
				<span row_id="<?php echo $keys['calcult_zagal2']['id']?>" class="<?php echo $is_admin_elem?>"><?php echo $keys['calcult_zagal2']['val']?></span>
			</div>
		</div>
		<div row_id="<?php echo $keys['calcult_zagal']['id']?>" class="calc_text_head <?php echo $is_admin_elem?>"><?php echo $keys['calcult_zagal']['val']?></div>
		<div class="form_calcul_cont">
			<input placeholder="Ваше имя*" type="text" name="">
			<input placeholder="Телефон*" type="number" name="">
			<div style="margin-top: unset; width: 220px;" class="button_wrap3">
				<div class="button_wrap2 call_me_id">
					<div class="button_wrap1">
						<span style="font-size: 13px; font-weight: 600;">Отправить</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>