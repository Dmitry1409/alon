
window.addEventListener('load', ()=>{
	document.querySelector('.izgotov_header').classList.add('text_head_animate')
	document.querySelector('.metall_constr_header').classList.add('text_head_animate')
	document.querySelector('.na_zakaz_header').classList.add('text_head_animate')
})

window.addEventListener("DOMContentLoaded",()=>{
	let flag_menuBook= false;
	document.querySelector('.mobil_btn_menu').addEventListener('click', mobil_menu_click)
	document.querySelector('.close_btn_mob_menu').addEventListener('click', clos_btn_menu_mobil)
	document.querySelector('.menu_btn_book').addEventListener('mouseover', book_menu_mouse_over)


	function book_menu_mouse_over(){
		let cont = document.querySelector('.menu_book_container')
		if(!flag_menuBook){	
			flag_menuBook =true
			cont.style.display = "block"
			let n_b = document.querySelector('.menu_btn_book')
			n_b.addEventListener('mouseleave', ()=>{
				cont.style.display = ""
				flag_menuBook = false
			})
		}
	}
	function clos_btn_menu_mobil(){
		let cont = document.querySelector('.mobil_menu_list_wrapp')
		cont.style.right = "-260px"
		setTimeout(()=>{
			document.querySelector('body').style.overflow = ""
			let back_gr = document.querySelector('.menu_black_background')
			back_gr.style.display = ""
		}, 500)
	}
	function mobil_menu_click(){
		let back_gr = document.querySelector('.menu_black_background')
		back_gr.style.display = "block"
		back_gr.addEventListener('click', clos_btn_menu_mobil)
		document.querySelector('body').style.overflow = "hidden"
		let cont = document.querySelector('.mobil_menu_list_wrapp')
		cont.style.right = "-2px"
	}
})