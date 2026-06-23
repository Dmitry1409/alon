let clientWidth = document.documentElement.clientWidth
let clientHeight = document.documentElement.clientHeight
function visibleElem(elem){
	let el_t = elem.getBoundingClientRect().top
	let el_b = elem.getBoundingClientRect().bottom
	if(el_t < clientHeight && el_b > 0){
		return true
	}else{
		return false
	}
}
function close_succes_block(){
	let con = document.querySelector('.succes_msg_modal')
	con.classList.remove('visible_opacity')
	setTimeout(()=>{
		con.classList.remove('visible_flex')
	},500)
}
function view_succ_msg(text){
	let con = document.querySelector(".succes_msg_modal")
	con.classList.add('visible_flex')
	if(text){
		console.log('text')
		con.querySelector('h2').innerText = text
	}
	setTimeout(()=>{
		con.classList.add('visible_opacity')
	},10)
}
window.addEventListener("DOMContentLoaded", ()=>{


})