window.addEventListener("DOMContentLoaded", ()=>{
	let nashi_uslg_cont = document.querySelector('.usl_item_flex_cont')
	let img_wrapp_all = document.querySelectorAll('.nahi_us_img_wrapp')
	let iztot_1 = document.querySelector('.izgot_id_1')
	let call_btns = document.querySelectorAll('.call_me_id')

	for(let i = 0; i<call_btns.length; i++){
		call_btns[i].addEventListener('click', call_me_view)
	}
	
	
	

	if(clientWidth > 970){
		document.addEventListener('scroll', scrollAction970)
	}

	let nashi_usl_item_all = document.querySelectorAll('.nahi_usl_item')
	for(let i=0; i<nashi_usl_item_all.length; i++){
		nashi_usl_item_all[i].addEventListener('mouseover', usl_item_over)
		nashi_usl_item_all[i].addEventListener('mouseleave', usl_item_leave)
	}
	function usl_item_over(){
		this.querySelector('.nahi_us_img_wrapp').classList.add('anim_shadow_item')
		this.querySelector('.nahi_item_text_first').classList.add('nashi_text_anim')
	}
	function usl_item_leave(){
		this.querySelector('.nahi_us_img_wrapp').classList.remove('anim_shadow_item')
		this.querySelector('.nahi_item_text_first').classList.remove('nashi_text_anim')
	}

	

	function scrollAction970(){
		if(visibleElem(nashi_uslg_cont)){		
			setTimeout(()=>{
				for(let i=0; i<img_wrapp_all.length; i++){
					img_wrapp_all[i].classList.remove('anim_nashi_usl')
				}
				iztot_1.classList.remove('izgot_amin_900')
			},400)
		}
	}

})