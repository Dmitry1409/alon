window.addEventListener("DOMContentLoaded", ()=>{

	let calc_head_anim = document.querySelector('.calc_anim_dop_cl')

	if(clientWidth > 970){
		document.addEventListener('scroll', scrollAction970)
	}

	function scrollAction970(){
		if(visibleElem(calc_head_anim)){
			setTimeout(()=>{
				calc_head_anim.classList.remove('calc_dop_del_anim')
			},300)
		}
	}

})