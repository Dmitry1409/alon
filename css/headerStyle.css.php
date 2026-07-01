<?php 
	header("Content-type: text/css; charset: UTF-8");
	$db = new SQLite3("../al_db.db");
?>
:root{
	--img_fon_Header: url(img/fddk443rtektkffg.webp);
}
body{
	font-family: Roboto, sans-serif;
	font-style: normal;
}

.icon_insert_foto{
	display: none;
	cursor: pointer;
	position: absolute;
	bottom: 0;
	right: 0;
    justify-content: center;
    align-items: center;
    width: 30px;
    height: 30px;
    background-color: rgba(0, 195, 17, 1);
    border-radius: 30px;
}

.header_logo_cont{
	display: flex;
	flex-direction: column;
	align-items: center;
}
.header_logo_cont a{
	position: relative;
	width: 70px;
	height: 70px;
}
.header_logo_cont img{
	width: 100%;
	height: 100%;
}
.fon_fead_dop{
	padding: 30px;
	padding-top: 40px;
	width: 100%;
	background-repeat: no-repeat, no-repeat, no-repeat, no-repeat;
	background-position: left 0px top 0px, left 0px top 0px, left 0px top 0px, center center;
	background-size: auto, auto, auto, cover;
}
.logo_tel_wrapp{
	display: flex;
	flex-direction: column;
	align-items: center;
	margin-bottom: 50px;
}
.tel_tex{
	color: white;
	font-weight: 700;
    font-size: 18px;
    text-decoration: none;
}
span.tel_tex{
	text-decoration: none;
}
.second_text_company{
	color: rgba(186, 241, 20, 1);
	text-align: center;
	font-weight: 300;
	font-size: 16px;
	text-transform: uppercase;
	margin-top: 15px;
}
.icone_svg_wrap{
	display: flex;
	align-items: center;
	justify-content: center;
	width: 40px;
	height: 40px;
	margin-right: 10px;
	background-color: rgba(0, 195, 17, 1);
	border-top-left-radius: 250px;
    border-top-right-radius: 250px;
	border-bottom-right-radius: 250px;
    border-bottom-left-radius: 250px;
}
<?php
	$fon = $db->querySingle("SELECT src FROM change_img WHERE category = 'header' AND active = 'да'");
?>
.header_fon{
	position: relative;
    background-image: 
    	linear-gradient(
    		rgba(22, 50, 61, 0.69) 0%,
    		rgba(22, 50, 61, 0.69) 100%),
    		linear-gradient(rgba(22, 50, 61, 0.48) 0%,
    		rgba(255, 255, 25, 0) 41%),
    		linear-gradient(to right, rgba(22, 50, 61, 0.85) 0%,
    		rgba(22, 50, 61, 0) 56%), url(../img/<?php echo $fon?>);
    		/*rgba(22, 50, 61, 0) 56%), url(../img/fddk443rtektkffg.webp);*/
}
.text_name_company{
	color: white;
	font-size: 24px;
	font-weight: 700;
	cursor: pointer;
}
.wrapp_tel_icon{
	display: flex;
	margin-top: 10px;
}
.icon_half_Yelow{
	width: 30px;
	position: relative;
    display: block;
    flex-shrink: 0;
    margin-right: 2px;
    border-top-left-radius: 25px;
    border-top-right-radius: 0px;
    border-bottom-right-radius: 0px;
    border-bottom-left-radius: 25px;
    background-color: rgba(186, 241, 20, 1);
    height: 30px;
}
.izgotov_header{
	display: flex;
    vertical-align: top;
    position: relative;
    color: white;
    font-size: 18px;
    font-weight: 400;
    text-transform: uppercase;
    font-style: normal;
    letter-spacing: 2.6px;
    margin-bottom: 0px;
    padding-left: 10px;
    border-left-width: 10px;
    border-left-color: rgba(0, 195, 17, 1);
    margin-left: 0px;
    padding-top: 4px;
    padding-bottom: 4px;
    background-color: rgba(255, 255, 255, 0.34);
    padding-right: 10px;
    border-top-right-radius: 25px;
    border-bottom-right-radius: 25px;
    transition: 1.5s;
    transition-timing-function: cubic-bezier(0, 0.55, 0, 0.97);
}

.izgotov_wrapp{
	width: 100%;
	justify-content: center;
    position: relative;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
}
.metall_constr_header{
	display: flex;
    vertical-align: top;
    position: relative;
    color: rgba(186, 241, 20, 1);
    font-size: 3.3vw;
    font-weight: 400;
    text-transform: uppercase;
    font-style: normal;
    text-align: center;
    font-size: 20px;
    margin-bottom: 10px;
    transition: 1.5s;
    transition-timing-function: cubic-bezier(0, 0.55, 0, 0.97);
}
.metall_constr_header_span{
	flex-grow: 1;
    max-width: 100%;
    text-align: center;
    font-size: 20px;
}
.izgot_flex_cont{
	display: flex;
	flex-direction: column;
	align-items: center;
	margin-bottom: 40px;
}
.na_zakaz_header{
	display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    vertical-align: top;
    position: relative;
    color: rgba(255, 255, 255, 1);
    font-size: 3.1vw;
    font-weight: 900;
    font-style: normal;
    text-transform: uppercase;
    margin-bottom: 30px;
    justify-content: center;
    text-align: center;
    font-size: 20px;
    /*transition-timing-function: cubic-bezier(0, 0.55, 0, 0.97);*/
    transition: opacity 2s, right 1.5s;
  /*  margin-left: auto;
    margin-right: auto;*/
}
.na_zakaz_header_span{
	flex-grow: 1;
    max-width: 100%
}
.emai_head_cnt{
	display: flex;
    vertical-align: top;
    position: relative;
    font-size: 14px;
    color: rgba(255, 255,255, 0.4);
    margin-bottom: 5px
}
.email_wrapp_head{
	flex-direction: column;
    display: flex;
}
.email_wrapp_head a{
	text-decoration: none;
	color: white;
}
.emal_flex_wrapp{
	display: flex;
}
.time_work_text{
	font-size: 16px;
	color: rgba(255,255,255, 0.7);
}
.time_worke_cont{
	display: none;
}
.button_wrap1{
	color: white;
    font-weight: 400;
    text-transform: uppercase;
    font-style: normal;
    font-size: 16px
}
.button_wrap2{
	display: flex;
    cursor: pointer;
    vertical-align: top;
    padding-top: 20px;
    padding-right: 40px;
    padding-bottom: 20px;
    padding-left: 40px;
    background-color: rgba(0,195,17, 1);
    color: rgba(255,255,255, 1);
    position: relative;
    text-decoration-line: none;
    border-top-width: 10px;
    border-right-width: 10px;
    border-bottom-width: 10px;
    border-left-width: 10px;
    border-top-style: none;
    border-right-style: none;
    border-bottom-style: none;
    border-left-style: none;
    margin-top: 0px;
    border-top-left-radius: 250px;
    border-top-right-radius: 250px;
    border-bottom-right-radius: 250px;
    border-bottom-left-radius: 250px;
    transition-property: all;
    transition-duration: 300ms;
    transition-delay: 0ms;
    transition-timing-function: ease;
    box-shadow: 0px 0px 0px 10px rgba(0,195,17, 0.15);
    border-top-color: rgba(255,255,255, 0.68);
    border-right-color: rgba(255,255,255, 0.68);
    border-bottom-color: rgba(255,255,255, 0.68);
    border-left-color: rgba(255,255,255, 0.68);
    text-align: center;
    justify-content: center;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    background-image: linear-gradient(to right, rgba(0,195,17, 1) 0%, rgba(186,241,20, 1) 100%);
    background-repeat: no-repeat;
    background-position: left 0px top 0px;
    background-size: auto;
    background-attachment: scroll;
}
.button_wrap2:hover{
	box-shadow: 0px 30px 30px -16px rgba(20,50,61, 0.44)
}
.button_wrap3{
	width: auto;
    position: relative;
    display: block;
    margin-top: 40px;
    padding-left: 12px;
    padding-top: 12px;
    padding-right: 12px;
    padding-bottom: 12px;
    border-top-left-radius: 250px;
    border-top-right-radius: 250px;
    border-bottom-right-radius: 250px;
    border-bottom-left-radius: 250px;
    border-top-style: solid;
    border-top-width: 1px;
    border-right-style: solid;
    border-right-width: 1px;
    border-bottom-style: solid;
    border-bottom-width: 1px;
    border-left-style: solid;
    border-left-width: 1px;
    border-top-color: rgba(0,195,17, 0.35);
    border-right-color: rgba(0,195,17, 0.35);
    border-bottom-color: rgba(0,195,17, 0.35);
    border-left-color: rgba(0,195,17, 0.35);
    transition-property: all;
    transition-duration: 300ms;
    transition-delay: 0ms;
    transition-timing-function: ease;
}
.favorite_cont_header{
	display: flex;
	flex-direction: column;
}
.favorite_flex_cont{
	display: flex;
	width: 100%;
	margin-bottom: 20px;
    position: relative;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    font-size: 16px;
    justify-content: flex-start;
    text-align: right;
    -webkit-box-orient: horizontal;
    -webkit-box-direction: normal;
    -ms-flex-direction: row;
    flex-direction: row;
    padding-left: 20px;
    padding-right: 20px;
    padding-top: 10px;
    padding-bottom: 10px;
    border-top-left-radius: 250px;
    border-top-right-radius: 250px;
    border-bottom-right-radius: 250px;
    border-bottom-left-radius: 250px;
    border-top-style: solid;
    border-top-width: 1px;
    border-right-style: solid;
    border-right-width: 1px;
    border-bottom-style: solid;
    border-bottom-width: 1px;
    border-left-style: solid;
    border-left-width: 1px;
    border-top-color: rgba(186,241,20, 0.4);
    border-right-color: rgba(186,241,20, 0.4);
    border-bottom-color: rgba(186,241,20, 0.4);
    border-left-color: rgba(186,241,20, 0.4);
    background-color: rgba(186,241,20, 0.05);
}
.point_header{
	width: 5px;
    position: relative;
    display: block;
    height: 5px;
    background-color: rgba(186,241,20, 1);
    border-top-left-radius: 300px;
    border-top-right-radius: 300px;
    border-bottom-right-radius: 300px;
    border-bottom-left-radius: 300px;
    box-shadow: 0px 0px 7px 8px rgba(186,241,20, 0.21), 0px 0px 0px 5px rgba(186,241,20, 0.2);
    margin-left: 0px;
    flex-shrink: 0;
    margin-right: 20px;
}
.favorite_text_header{
	color: white;
	font-weight: 300;
	text-align: left;
	font-size: 16px;
}
.mobil_btn_menu{
	position: fixed;
	z-index: 50;
	right: 0;
	top:0;
	width: 60px;
	height: 60px;
	background-color: rgba(0, 195,17,1);
	display: flex;
	align-items: center;
	justify-content: center;
	cursor: pointer;
}
.mobil_menu_list_wrapp{
	position: fixed;
	right: -260px;
	top: 0;
	z-index: 50;
	transition: 0.5s ease-in-out;
}
.mobil_menu_cont{
	/*width: 200px;*/
	height: 100vh;
	background-color: white;
	display: flex;
	flex-direction: column;
	color: rgba(50,50,50,1);
}
.mobil_menu_cont a:hover{
	background-color: rgba(60,60,60,0.13);
}
.mobil_menu_cont a{
	text-decoration: none;
	color: rgba(50,50,50,1);
	font-size: 15px;
	font-weight: 400;
	padding: 20px 40px;
	padding-right: 80px;
}
.close_btn_mob_menu{
	position: absolute;
	right: 100%;
	top: 0;
	width: 40px;
	height: 40px;
	background-color: rgba(22,50,61,1);
	display: flex;
	justify-content: center;
	align-items: center;
	cursor: pointer;
}
.cl_btn_span{
	position: relative;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 25px;
    height: 25px;
    transform: rotateX(0deg) rotateY(0deg) rotateZ(43deg);
}
.menu_black_background{
	display: none;
	background-color: rgba(0,0,0,0.2);
	position: fixed;
	z-index: 1;
	top: 0;
	bottom: 0;
	right: 0;
	left: 0;
}
.menu_book_header_wrapp{
	display: none;
	justify-content: space-between;
	align-items: center;
}
.menu_book_header_wrapp a{
	text-decoration: none;
	color: white;
	padding: 20px;
}
.menu_book_header_wrapp div:first-child a:hover{
	color: rgba(0,195,17,1);
}
.menu_book_header_wrapp div:first-child{
	margin-right: 30px;
}
.menu_btn_book{
	position: relative;
	width: 40px;
	height: 40px;
	border-radius: 40px;
	display: flex;
	align-items: center;
	justify-content: center;
	border: 1px solid rgba(255,255,255,0.3);
	cursor: pointer;
}
.menu_book_container{
	display: none;
	position: absolute;
	top: 100%;
	left: 0;
	z-index: 10;
}
.menu_book_container a{
	display: block;
	padding: 15px 80px 15px 15px;
	background-color: rgba(0,195,17,1);
	white-space: nowrap;
}
.menu_book_container a:hover{
	background-color: rgba(0,195,17,0.7)
}
.admin_icons{
	position: fixed;
	display: none;
	justify-content: center;
	align-items: center;;
	top: 0px;
	left: 0px;
	width: 50px;
	height: 50px;
	background-color: rgba(0, 195, 17, 1);
	border-radius: 30px;
	z-index: 50;
}
.admin_icon_visibl{
	display: flex;
}

@media (min-width: 800px){
	.na_zakaz_header{
		text-align: unset;
	}
	.header_logo_cont{
		flex-direction: row;
	}
	.logo_tel_wrapp{
		flex-direction: row;
		justify-content: space-between;
	}
	.izgot_flex_cont{
		align-items: flex-start;
	}
	.izgotov_wrapp{
		justify-content: unset;
	}
	.na_zakaz_header_span{
		font-size: 35px;
	}
	.time_worke_email_cont{
		display: flex;
	}
	.time_worke_cont{
		display: flex;
		margin-right: 40px;
	}
	.metall_constr_header_span{
		font-size: 26px;
	}
	.metall_constr_header{
		margin-bottom: unset;
	}
}
@media(min-width: 990px){
	.mobil_menu_list_wrapp{
		display: none;
	}
	.mobil_btn_menu{
		display: none;
	}
	.menu_book_header_wrapp{
		display: flex;
	}
	.fon_fead_dop{
		padding-top: 40px;
		padding: 60px;
	}
	.izgot_favor_wrapp{
		display: flex;
	}
	.favorite_cont_header{
		align-self: flex-end;
	}
	.metall_constr_header_span{
		font-size: 3.3vw;
	}
	.izgotov_header_980_anim{
		right: 100%;
		opacity: 0;
	}
	.metall_constr_header{
		right: 200%;
	}
	.na_zakaz_header{
		opacity: 0;
    	right: -100%;
	}
}
.text_head_animate{
	right: 0;
	opacity: 1;
}