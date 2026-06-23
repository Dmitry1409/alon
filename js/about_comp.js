window.addEventListener("DOMContentLoaded", ()=>{
	let nemno_head_text_anim = document.querySelector('.nemn_head_anim')
	let paral_bl = document.querySelectorAll('.para_bl_anim')

	if(clientWidth > 970){
		document.addEventListener('scroll', scrollAction970)
	}

	function scrollAction970(){
		if(visibleElem(nemno_head_text_anim)){
			setTimeout(()=>{
				nemno_head_text_anim.classList.remove('nemn_head_anim')
			},300)
		}
		if(visibleElem(paral_bl[0])){
			setTimeout(()=>{
				for(let i=0; i<paral_bl.length; i++){
					paral_bl[i].classList.remove('para_bl_anim')
				}
			},300)
		}
	}

})