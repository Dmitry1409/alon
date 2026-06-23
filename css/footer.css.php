<?php 
	header("Content-type: text/css; charset: UTF-8");
	$db = new SQLite3("../al_db.db");
?>
.footer_section{
	position: relative;
	margin-top: 30px;
	padding: 60px 30px;
	background-position: left 0px top 0px, center bottom 0;
	<?php
		$fon = $db->querySingle("SELECT src FROM change_img WHERE category = 'footer' AND active = 'да'");
	?>
	background-image: linear-gradient(rgba(20,50,61, 0.8) 0%, rgba(20,50,61, 0.8) 100%), url('../img/<?php echo $fon?>');
	background-size: auto, auto;
	background-repeat: no-repeat, no-repeat;
	padding-bottom: 30px;
}
.footer_section h2{
	color: rgba(0,195,17,1);
}
.uslug_footer ul{
	list-style-type: none;
	padding-left: 0;
}
.uslug_footer li{
	margin-bottom: 15px;
}
.uslug_footer a{
	text-decoration: none;
	color: white;
}
.uslug_footer a:hover{
	color: rgba(0,195,17,1);
}
.parag_footer{
	color: rgba(255,255,255,0.72);
	font-size: 15px;
	line-height: 20px;
}
.footer_svg_icon{
	fill: white;
	width: 100%;
	height: 100%;
	transition: 0.2s;
}
.footer_svg_icon:hover{
	fill: rgba(0,195,17,1);
}
.span_icon_footer{
	display: inline-flex;
	width: 20px;
	height: 20px;
	align-items: center;
}
.footer_icon_border{
	display: flex;
	margin-right: 10px;
	justify-content: center;
	align-items: center;
	width: 45px;
	height: 45px;
	border-radius: 45px;
	border: 1px solid rgba(255,255,255, 0.1);
	transition: 0.4s;
}
.footer_icon_border:hover{
	border: 1px solid rgba(0,195,17,1);
}
.footer_icon_flex{
	display: flex;
	margin-bottom: 20px;
}
.foter_contact_item{
	display: flex;
	align-items: center;
	margin-bottom: 20px;
}
.foter_contact_item > span:first-child{
	margin-right: 30px;
	height: 24px;
	width: 24px;
}
.phone_cont_footer{
	display: flex;
	flex-direction: column;	
}
.phone_cont_footer a{
	text-decoration: none;
	font-size: 19px;
	font-weight: 700;
	color: white;
}
.foter_contact_item > p:last-child{
	font-size: 16px;
	color: white;
}
.footer_email{
	font-size: 18px;
	color: rgba(0,195,17,1);
}
.foter_sec_colum{
	margin-bottom: 60px;
}
.footer_section > div:first-child > div:first-child{
	margin-bottom: 60px;
}
.footer_bootom{
	display: flex;
	flex-direction: column;
	align-items: center;
	color: white;
	background-color: rgba(22,50,61,1);
	padding: 50px 50px;
}
.footer_bootom > div:last-child{
	text-decoration: none;
	margin-top: 10px;
	font-size: 14px;
}
.footer_bootom > div:last-child a{
	color: white;
	margin-left: 10px;
}
@media (min-width: 780px){
	.footer_section > div:last-child{
		display: flex;
		justify-content: space-between;
	}
	.foter_contact_item > span:first-child{
		margin-right: 10px;
	}
	.foter_contact_item{
		margin-right: 10px;
	}
	.footer_bootom{
		flex-direction: row;
		justify-content: space-between;
		padding: 50px 40px;
	}
}
@media (min-width: 990px){
	.footer_section{
		display: flex;
		justify-content: space-between;
		padding-bottom: 20px;
	}
	.footer_phone_block{
		flex-direction: column;
	}
	.foter_sec_colum{
		width: 33%;
	}
	.uslug_footer{
		margin-left: 150px;
	}
	.footer_section > div:last-child{
		justify-content: unset;
	}
	.footer_phone_block{
		padding-top: 20px;
	}
	.footer_phone_block > div {
		margin-bottom: 30px;
	}
}