<?php 
	header("Content-type: text/css; charset: UTF-8");
	$db = new SQLite3("../al_db.db");
?>
.izgot_id_1{
	right: 0;
	transition: right 2s;
	transition-timing-function: cubic-bezier(0.25, 0.1, 0, 1.02);
}
.about_img_flex_wrap{
	display: flex;
}
.little_about_wrapp{
	padding: 50px 40px;
}
.tex_icon_about_cont > div{
	display: flex;
	flex-direction: column;
	align-items: center;
	margin-bottom: 20px;
}
.svg_span_about{
	display: flex;
	align-items: center;
	justify-content: center;
	padding: 14px;
	width: 70px;
	height: 70px;
	border-radius: 70px;
	border: 1px solid rgba(0,0,0, 0.25);
}
.text_about_cont{
	display: flex;
	flex-direction: column;
	align-items: center;
	margin-top: 20px;
	margin-bottom: 20px;
}
.text_about_cont span:first-child{
	font-weight: bold;
	margin-bottom: 20px;
	font-size: 18px;
}
.text_about_cont span:last-child{
	font-size: 13px;
	text-align: center;
	color: rgba(0,0,0, 0.6);
	font-weight: 600;
}
.nemnogo_o_nas_cont{
	margin-top: 30px;
}
.head_nemnogo_onas{
	color: rgba(0,0,0, 0.6);
	background-color: rgba(0,0,0, 0.1);
	letter-spacing: unset;
	font-size: 14px;
	right: 0;
	transition: 1.7s cubic-bezier(0.04, 0.4, 0.25, 0.99);
}
.nemnogo_o_nas_cont h1{
	margin-top: unset;
	text-align: center;
	letter-spacing: -1px;
}
.nemnogo_o_nas_cont p{
	color: rgba(68,68,68, 1);
	margin-top: 40px;
}
.dop_zgot{
	justify-content: center;
}
.soc_div_wrap{
	display: flex;
	justify-content: center;
	align-items: center;
	width: 50px;
	height: 50px;
	border: 1px solid rgba(0,0,0, 0.2);
	border-radius: 50px;
}
.social_media_icon_cont{
	display: flex;
	justify-content: center;
}
.social_media_icon_cont a{
	margin-right: 10px;
	margin-top: 40px;
}
.paralax_block_cont{
	position: relative;
	<?php
		$fon = $db->querySingle("SELECT src FROM change_img WHERE category = 'paralax' AND active = 'да'");
	?>
	background-image: linear-gradient(rgba(20,50,61,0.8) 0%, rgba(22,50,61,0.8)100%), url("../img/<?php echo $fon?>");
	width: 100%;
	background-repeat: no-repeat, no-repeat;
	background-attachment: scroll, fixed;
	background-size: auto auto;
	background-color: rgba(20,50,61,1);
	background-position: left 0px top 0px, center center;
	padding: 30px;
}
.paral_bl_item{
	display: flex;
	width: 100%;
	background-color: rgba(255,255,255,0.13);
	border-radius: 65px;
	margin-bottom: 10px;
}
.par_first_val_anim{
	position: relative;
	right: 0;
	opacity: 1;
	transition: right 1s, opacity 0.2s, transform 1s;
}
.paral_bl_item div:first-child{
	flex-shrink: 0;
	margin-right: 20px;
	width: 65px;
	height: 65px;
	background-color: rgba(0,195,17,1);
	border-radius: 65px;
	display: flex;
	justify-content: center;
	align-items: center;
	color: white;
	font-size: 20px;
}
.paral_bl_item div:last-child{
	display: flex;
	align-items: center;
	font-weight: 300;
	word-break: normal;
	width: 100%;
	font-size: 16px;
	color: white;
	text-transform: uppercase;
}
@media(min-width: 500px){
	.about_img_fon{
		width: 30%;
		position: relative;
		<?php
			$fon = $db->querySingle("SELECT src FROM change_img WHERE category = 'about_comp1' AND active = 'да'");
		?>
		background-image: url("../img/<?php echo $fon ?>");
		background-position: center center;
		background-size: cover;
	}
	.tex_icon_about_cont{
		width: 70%;
	}
	.tex_icon_about_cont > div{
		flex-direction: row;
		align-items: flex-start;
		margin-left: 30px;
		padding: 30px 0;
	}
	.svg_span_about{
		border: unset;
		padding: unset;
		width: 40px;
		height: 40px;
	}
	.text_about_cont{
		margin-top: unset;
		margin-bottom: unset;
		margin-left: 10px;
		align-items: unset;
	}
	.text_about_cont span:first-child{
		text-align: left;
	}
	.text_about_cont span:last-child{
		text-align: unset;
		line-height: 22px;
	}
	.little_about_wrapp{
		padding: 50px 30px;
	}
}

@media(min-width: 800px){

	.tex_icon_about_cont > div{
		flex-direction: column;
	}
	.svg_span_about{
		margin-bottom: 30px;
	}
	.text_about_cont{
		margin-left: unset;
	}
	.about_img_fon{
		width: 40%;
	}
	.tex_icon_about_cont{
		width: 60%;
	}
	.nemnogo_o_nas_cont{
		display: flex;
	}
	.nemn_img_cont{
		width: 40%;
		position: relative;
		<?php
			$fon = $db->querySingle("SELECT src FROM change_img WHERE category = 'about_comp2' AND active = 'да'");
		?>
		background-image: url("../img/<?php echo $fon ?>");
		background-position: center center;
		background-size: cover;
	}
	.nemn_o_ntext_cont{
		width: 60%;
	}
	.social_media_icon_cont{
		justify-content: unset;
		margin-top: 60px;
	}
	.paralax_block_cont{
		display: flex;
		flex-wrap: wrap;
		padding: 100px 30px;
	}
	.paral_bl_item{
		max-width: 45%;
		margin-right: 10px;
		margin-bottom: 20px;
	}
}
@media(min-width: 990px){

	.about_img_fon{
		width: 55%;
	}
	.tex_icon_about_cont{
		width: 45%;
		margin-left: 30px;
		padding: 30px 0;
	}
	.tex_icon_about_cont > div{
		margin-bottom: unset;
		flex-direction: row;
	}
	.little_about_wrapp{
		padding: 100px 80px;
		padding-bottom: 40px;
	}
	.svg_span_about{
		margin-right: 10px;
	}
	.nemn_img_cont{
		width: 55%;
		position: relative;
		right: 0px;
		top: -70px;
	}
	.nemn_o_ntext_cont{
		width: 45%;
	}
	.social_media_icon_cont{
		margin-top: unset;
		margin-bottom: 130px;
	}
	.social_media_icon_cont a{
		margin-top: 10px;
	}
	.nemn_head_anim{
		right: 500px;
	}
	.paralax_block_cont{
		flex-wrap: nowrap;
	}
	.para_bl_anim{
		right: 100px;
		transform: rotate(-180deg);
		opacity: 0;
	}
}