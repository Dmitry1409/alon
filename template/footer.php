	<link rel="stylesheet" type="text/css" href="css/footer.css.php">

	<div class="footer_section">
		<div category='footer' class="icon_insert_foto <?php if ($tok_flag) echo 'admin_icon_visibl'?>">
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

		<div class="foter_sec_colum">		
			<div>
				<h2>О компании</h2>
				<p row_id="<?php echo $keys['footer_parag']['id']?>" class="parag_footer <?php echo $is_admin_elem?>"><?php echo $keys['footer_parag']['val']?></p>
			</div>
			<div>
				<h2>Следите за нами</h2>
				<div class="footer_icon_flex">
					<div class="footer_icon_border">
						<a href="">
							<span class="span_icon_footer">						
								<svg  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36.41 20.875">
									<path d="M17.82 20.581h2.17a1.869 1.869 0 0 0 1-.434 1.571 1.571 0 0 0 .3-.95s-.05-2.908 1.31-3.338c1.34-.42 3.05 2.812 4.87 4.054a3.468 3.468 0 0 0 2.42.735l4.87-.067s2.54-.158 1.33-2.148c-.1-.163-.7-1.473-3.61-4.166-3.05-2.817-2.64-2.362 1.03-7.236 2.24-2.969 3.13-4.779 2.85-5.556-.27-.74-1.91-.544-1.91-.544l-5.48.033a1.213 1.213 0 0 0-.7.125 1.53 1.53 0 0 0-.49.584 30.67 30.67 0 0 1-2.02 4.252c-2.44 4.121-3.41 4.338-3.81 4.083-.93-.6-.7-2.4-.7-3.675 0-4 .61-5.661-1.18-6.091a9.456 9.456 0 0 0-2.56-.254 11.825 11.825 0 0 0-4.54.462c-.62.305-1.11.982-.81 1.02a2.452 2.452 0 0 1 1.61.809 5.248 5.248 0 0 1 .54 2.467s.33 4.7-.75 5.285c-.74.4-1.75-.417-3.92-4.155a35.478 35.478 0 0 1-1.96-4.034 1.578 1.578 0 0 0-.45-.608 2.234 2.234 0 0 0-.84-.337l-5.2.034a1.8 1.8 0 0 0-1.07.359 1.105 1.105 0 0 0-.02.923s4.07 9.489 8.68 14.27a12.557 12.557 0 0 0 9.04 4.1z" class="footer_svg_icon" fill-rule="evenodd"></path>
								</svg>
							</span>
						</a>
					</div>
					<div class="footer_icon_border">
						<a href="">
							<span class="span_icon_footer">						
								<svg class="footer_svg_icon"  xmlns="http://www.w3.org/2000/svg" viewBox="20 15 60 60">
									<path  fill="none" d="M0 0h100v100H0z">
									</path>
									<path d="M71.45 28.908L26.63 45.895c-2.45.709-2.38 3.132-.56 3.715l11.23 3.509 4.29 13.187c.53 1.443.95 1.987 1.85 2 .93.013 1.29-.33 2.27-1.192 1.14-1.072 2.87-2.758 5.62-5.429l11.68 8.639c2.15 1.187 3.7.572 4.23-2l7.33-36.262c.78-3.149-1.07-4.089-3.12-3.154zM39.06 52.313l25.53-16.035c1.26-.844 1.65.1 1.09.749l-21.19 19.08-1.09 9.523z"  fill-rule="evenodd">
									</path>
							</svg>
							</span>
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="foter_sec_colum uslug_footer">
			<h2>Услуги</h2>
			<ul>
				<li><a href="">Продукция</a></li>
				<li><a href="">Услуги</a></li>
				<li><a href="">Прайс-лист</a></li>
				<li><a href="">Фотогалерея</a></li>
				<li><a href="">Акции</a></li>
				<li><a href="">Статьи</a></li>
			</ul>
		</div>
		<div class="foter_sec_colum footer_phone_block">
			<div class="foter_contact_item">
				<span>
					<svg xmlns="http://www.w3.org/2000/svg" fill="rgba(0,195,17,1)" width="100%" height="100%" viewBox="0 0 36 63" data-prefix="i0ctcebhx"><path d="M31.03 63H4.95a5 5 0 0 1-4.97-5V5.01a5 5 0 0 1 4.97-5h26.08a5 5 0 0 1 4.97 5V58a5 5 0 0 1-4.97 5zm2.49-57.994a2.5 2.5 0 0 0-2.49-2.5H4.95a2.493 2.493 0 0 0-2.48 2.5V47.13h31.05V5.005zm0 44.626H2.47V58a2.492 2.492 0 0 0 2.48 2.5h26.08a2.5 2.5 0 0 0 2.49-2.5v-8.364zm-13.33 6.432h-4.4a1.251 1.251 0 0 1 0-2.5h4.4a1.251 1.251 0 0 1 0 2.499z" fill-rule="evenodd" ></path></svg>
				</span>
				<div class="phone_cont_footer">
					<a href="tel:<?php echo $keys['tel1']['val']?>"><span row_id="<?php echo $keys['tel1']['id']?>" class="<?php echo $is_admin_elem?>"><?php echo $keys['tel1']['val']?></span></a>
					<a href="tel:<?php echo $keys['tel2']['val']?>"><span row_id="<?php echo $keys['tel2']['id']?>" class="<?php echo $is_admin_elem?>"><?php echo $keys['tel2']['val']?></span></a>
				</div>
			</div>
			<div class="foter_contact_item">
				<span>
					<svg xmlns="http://www.w3.org/2000/svg" fill="rgba(0,195,17,1)" width="100%" height="100%" viewBox="0 0 35.03 64" data-prefix="i95khofhn"><path d="M18.58 54.993a1.234 1.234 0 0 1-1.06.61 1.251 1.251 0 0 1-1.07-.61C15.78 53.852.01 26.952.01 17.653a17.511 17.511 0 1 1 35.02 0c0 9.299-15.78 36.199-16.45 37.34zm-1.06-52.5A15.116 15.116 0 0 0 2.48 17.658c0 7.307 11.45 27.936 15.04 34.225 3.59-6.289 15.04-26.92 15.04-34.225a15.122 15.122 0 0 0-15.04-15.17zM8.59 17.657a8.925 8.925 0 1 1 8.93 9.008 8.972 8.972 0 0 1-8.93-9.013zm15.38 0a6.455 6.455 0 1 0-6.45 6.515 6.485 6.485 0 0 0 6.45-6.52zM8.71 61.514h17.61a1.246 1.246 0 0 1 0 2.492H8.71a1.249 1.249 0 0 1 0-2.497z" fill-rule="evenodd" class="path-idqefupjc"></path></svg>
				</span>
				<p row_id="<?php echo $keys['adress']['id']?>" class="<?php echo $is_admin_elem?>"><?php echo $keys['adress']['val']?></p>
			</div>
			<div class="foter_contact_item">
				<span>
					<svg xmlns="http://www.w3.org/2000/svg" width="100%" fill="rgba(0,195,17,1)" height="100%" viewBox="0 0 37 19" data-prefix="ifb4ptxha"><path d="M36.98 2.221l-2.03 14.563a2.684 2.684 0 0 1-2.59 2.218H10.38a.784.784 0 1 1 0-1.568h21.98a1.1 1.1 0 0 0 1.01-.866l1.99-14.224-11.91 8.476h-.01a.774.774 0 0 1-.2.1.22.22 0 0 1-.05.017.8.8 0 0 1-.21.032.851.851 0 0 1-.25-.043.521.521 0 0 1-.05-.02.69.69 0 0 1-.22-.129h-.01L12.07 1.8a.777.777 0 0 1-.08-1.106 2.214 2.214 0 0 1 .33-.323 2.071 2.071 0 0 1 1.44-.365h21.26a1.912 1.912 0 0 1 1.96 2.215zM14.22 1.57l8.81 7.618 10.7-7.618H14.22zm-2.84 5.328H4.99a.784.784 0 1 1 0-1.568h6.39a.785.785 0 1 1 0 1.57zm4.31 3.04a.785.785 0 0 1-.79.784H.79a.784.784 0 1 1 0-1.568H14.9a.785.785 0 0 1 .79.784zm-9.29 3.04h10.9a.784.784 0 1 1 0 1.568H6.4a.784.784 0 1 1 0-1.568z" fill-rule="evenodd"></path></svg>
				</span>
				<a row_id="<?php echo $keys['email']['id']?>" class="footer_email <?php echo $is_admin_elem?>" href="email:<?php echo $keys['email']['val']?>"><?php echo $keys['email']['val']?></a>
			</div>
		</div>
	</div>

	<div class="footer_bootom">
		<div><span style="white-space: nowrap;">Copyright © 2023 - 2026</span><span style="margin-left: 10px; white-space: nowrap;" row_id="<?php echo $keys['name_company']['id']?>" class="<?php echo $is_admin_elem?>"><?php echo $keys['name_company']['val']?></span></div>
		<div><span>Поддержка.</span><a href="https://vk.com/dmmkv">Разработка сайтов</a></div>
	</div>
</body>
</html>