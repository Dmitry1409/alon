function call_me_view(){
	let con = document.querySelector('.call_me_wrapp')
	con.classList.remove('call_me_none')
	setTimeout(()=>{
		con.classList.remove('call_me_opacity')
	}, 10)
}
function close_call_me_modal(){
	let con = document.querySelector('.call_me_wrapp')
	con.classList.add('call_me_opacity')
	setTimeout(()=>{
		con.classList.add('call_me_none')
	}, 600)
}
function close_modal_del_img(){
	let cont = document.querySelector('.del_img_id')
	cont.classList.remove('del_modal_visbl')
}
window.addEventListener("DOMContentLoaded",()=>{
	let all_admin_elem = document.querySelectorAll(".admin_elem");
	let row_id = null
	let category = ''
	document.querySelector('.close_del_img_modal_id').addEventListener('click', close_modal_del_img)
	document.querySelector('.cl_btn_dial_id').addEventListener('click', close_modal_edit)
	for(let i=0; i<all_admin_elem.length; i++){
		all_admin_elem[i].addEventListener('click', click_admin_element)
	}
	document.querySelector('.edit_diolog_item button').addEventListener('click', edit_diolog_item)

	let all_insert_foto = document.querySelectorAll('.icon_insert_foto')
	for(let i=0; i<all_insert_foto.length; i++){
		all_insert_foto[i].addEventListener('click', insert_dialog_foto)
	}
	document.querySelector('.close_btn_foto_edit_id').addEventListener('click', close_edit_foto)
	document.querySelector('.insert_foto_modal_id button').addEventListener('click', button_fecth_img)
	document.querySelector('.header_logo_cont a').addEventListener('click', prevent_click_logo)
	document.querySelector('.clos_succ_wrap').addEventListener('click', close_succes_block)
	document.querySelector('.succes_msg_modal').addEventListener('click', close_succes_block)
	document.querySelector('.cl_call_me_id').addEventListener('click', close_call_me_modal)
	document.querySelector('.send_zakaz_call_id').addEventListener('click', send_zakaz_call_me)



	async function send_zakaz_call_me(){
		let name = document.querySelector('.call_me_wrapp input[name=name]').value
		let phone = document.querySelector('.call_me_wrapp input[name=phone]').value
		let res = await fetch(`mailer/send.php?name=${name}&phone=${phone}`)
		close_call_me_modal()
		let ot = await res.text()
		if(ot == "succes"){
			view_succ_msg("Ваше сообщение доставлено")
		}else{
			view_succ_msg(`Ошибка: ${ot}`)
		}
	}

	function prevent_click_logo(e){
		if(document.querySelector('.admin_icon_visibl')){
			e.preventDefault()
		}
	}

	async function edit_diolog_item() {
		let ch = document.querySelector('.change_input').value
		let fd= new FormData()
		fd.append('row_id', row_id)
		fd.append('val',ch)
		let res = await fetch("admin/change_elem.php",{
			method: 'POST',
			body : fd
		})
		let r = await res.text()
		if(r == '1'){
			ch.value = ''
			let last = document.querySelector('.last_change_elem')
			last.innerText = ch
			close_modal_edit()
		}
	}
	function close_edit_foto(){
		let cont = document.querySelector('.insert_foto_modal_id')
		cont.style.opacity = "0"
		setTimeout(()=>{
			cont.style.display = ""
		},1000)
		cont.querySelector("ul").innerHTML = ""
	}
	function close_modal_edit(){
		let mod_cont = document.querySelector(".edit_dialog_cont_id")
		if(mod_cont){
			mod_cont.style.opacity = "0"
			setTimeout(()=>{
				mod_cont.style.display = ""
			},1000)
			let last = document.querySelector('.last_change_elem')
			last.classList.remove('last_change_elem')
		}

	}
	function click_admin_element(){
		row_id = this.getAttribute("row_id")
		this.classList.add('last_change_elem')
		mod_cont = document.querySelector(".edit_dialog_cont_id")
		mod_cont.style.display = "flex"
		setTimeout(()=>{
			mod_cont.style.opacity = "1"
		},10)
		let inpt = document.querySelector('.change_input')
		inpt.value = this.innerText
		inpt.focus()
	}
	function insert_dialog_foto(){
		category = this.getAttribute("category")
		console.log(category)
		let c = document.querySelector('.insert_foto_modal_id')
		c.style.display = 'flex'
		setTimeout(()=>{
			c.style.opacity = '1'
		},10)
		fetch_get_img()
	}
	async function fetch_get_img(){
		let res = await fetch(`admin/fetch_change_img.php?category=${category}`)
		res = await res.json()
		let cont = document.querySelector(".insert_foto_modal_id ul")
		for(let i=0; i<res.length; i++){
			let ch = ''
			if(res[i]['active']=="да"){
				ch = 'checked'
			}
			let html = `<li><input img_id="${res[i]['id']}" type='checkbox' ${ch}><img src="img/${res[i]['src']}"><span>${res[i]['src']}</span></li>`
			cont.insertAdjacentHTML("beforeend", html)
		}
		let ch = document.querySelectorAll('.insert_foto_modal_id input[type=checkbox]')
		for(let i=0; i<ch.length; i++){
			ch[i].addEventListener('click', change_ch_box)
		}
	}
	function change_ch_box(e){
		if(!this.checked){
			e.preventDefault()
		}else{
			let all_ch = document.querySelectorAll('.insert_foto_modal_id input[type=checkbox]')
			for(i=0; i<all_ch.length; i++){
				if(all_ch[i]==this){
					continue
				}
				if(all_ch[i].checked){
					all_ch[i].checked = false
				}
			}
		}
	}
	async function button_fecth_img(){
		let cont = document.querySelector('.insert_foto_modal_id')
		let foto = cont.querySelector('input[type=file]')
		if(foto.files.length){
			let fd = new FormData()
			fd.append('upload', foto.files[0])
			fd.append('category', category)
			let res = await fetch("upload_img.php", {method:'POST', body: fd})
			let r = await res.text()
			if(r = '1'){
				close_edit_foto()
			}
		}else{
			let ch = document.querySelectorAll(".insert_foto_modal_id input[type=checkbox]")
			for(let i=0; i<ch.length; i++){
				if(ch[i].checked){
					let att = ch[i].getAttribute('img_id')
					let res = await fetch(`change_active_img.php?img_id=${att}&category=${category}`)
					let r = await res.text()
					if(r = '1'){
						close_edit_foto()
					}
					break;
				}
			}
		}
		setTimeout(()=>{
			location.reload()
		},1000)
	}
})