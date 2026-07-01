window.addEventListener("DOMContentLoaded", ()=>{
	let karusel_cont = document.querySelector('.our_works_karus_cont')
	let karus_items = document.querySelectorAll(".our_work_kar_item")
	let kar_cont_500 = document.querySelectorAll('.kar_cont_500')
	let kar_cont = document.querySelector('.our_works_karus_cont')
	document.querySelector('.upload_img div').addEventListener('click', upload_img)
	let kar_990_flag
	let karus_action_flag
	let karus_interval
	let del_cl_img = document.querySelectorAll('.delet_img')
	document.querySelector('.del_img_btn_id').addEventListener('click', fetch_delete_img)


	for(let i=0; i<del_cl_img.length; i++){
		del_cl_img[i].addEventListener('click', del_img_act)
	}

	let foto = {
		length: 0,
		count: 0,
		arr: []
	}

	let formData = new FormData()

	Fancybox.bind(document.querySelector('.our_works_karus_cont'), "[data-fancybox]", {});

	if(clientWidth > 970){
		document.addEventListener('scroll', scrollAction970)
	}else{
		document.addEventListener('scroll', scrollAct_500)
	}

	function del_img_act(e){
		e.preventDefault()
		let img = this.parentNode.querySelector('img')
		let modal = document.querySelector('.del_img_id')
		modal.classList.add('del_modal_visbl')
		img_view = modal.querySelector('img')
		img_view.setAttribute("src", img.getAttribute('src'))
		img_view.setAttribute('img_id', img.getAttribute('img_id'))
		return
		if(confirm(`Удалить изображение ${img.getAttribute('src')}`)){
			fetch_delete_img(img.getAttribute('img_id'), img.getAttribute('src'))
		}
	}

	async function fetch_delete_img(){
		let img = this.parentNode.parentNode.querySelector('img')
		let res = await fetch(`delete_img_our_works.php?id_img=${img.getAttribute('img_id')}&src=${img.getAttribute('src')}`)
		let ot = await res.text()
		if(ot=="succes"){
			view_succ_msg("Успешно")
		}else{
			view_succ_msg(ot)
		}
		setTimeout(()=>{
			close_succes_block()
			close_modal_del_img()
			location.reload()
		},1500)
	}

	function scrollAct_500(){
		if(visibleElem(karusel_cont)){
			karusel_go()
		}else{
			karusel_stop()
		}
	}

	function scrollAction970(){
		if(visibleElem(kar_cont)){
			karus_980go()
		}
	}

	function karus_980go(){
		if(!kar_990_flag){
			kar_990_flag = true
			let con = document.querySelector('.our_works_karus_cont')
			let px = con.scrollWidth - clientWidth + 114
			px = '-'+px+'px'
			con.animate([{transform: 'translateX(0)'}, {transform: `translateX(${px})`}], {direction: 'alternate', duration: 30000, iterations: 'Infinity',
														easing: 'linear'})
		}
	}

	function insert_load_icon(){
		let con = document.querySelector('.upload_img div')
		let html = `<svg version="1.1" class='load_anim' fill="rgba(0,0,0,0.7)" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
						 width="40px" height="40px" viewBox="0 0 613.705 613.705" style="enable-background:new 0 0 613.705 613.705;"
						 xml:space="preserve">
						<path d="M594.389,274.302c-12.418-12.462-27.193-18.836-44.311-18.836s-31.555,6.087-43.981,18.478
							c-12.418,12.39-18.463,27.215-18.463,44.332c0,17.117,5.959,31.656,18.127,43.975c12.332,12.462,27.193,18.478,44.317,18.478
							s31.893-6.088,44.311-18.478c12.419-12.462,18.464-26.857,18.464-43.975C612.853,301.159,606.808,286.692,594.389,274.302z"/>
						<path d="M474.542,438.453c-16.114,0-29.543,5.371-40.623,16.472c-11.079,11.029-16.45,24.136-16.45,39.893
							c0,15.827,5.285,29.292,16.45,40.68c10.994,11.101,24.509,16.4,40.623,16.4c15.777,0,28.869-5.371,39.949-16.4
							c11.416-11.459,17.124-24.853,17.124-40.68c0-15.757-5.787-28.791-17.124-39.893C503.325,443.896,490.319,438.453,474.542,438.453
							z"/>
						<path d="M482.936,213.855c18.463,0,34.577-6.732,48.006-20.125c13.429-13.464,20.14-29.579,20.14-48.343
							c0-19.123-6.718-35.237-20.14-48.701c-13.092-13.106-29.206-19.767-48.006-19.767c-19.137,0-35.251,6.661-48.343,19.767
							c-13.429,13.464-20.14,29.579-20.14,48.701c0,18.764,6.718,34.878,20.14,48.343C448.021,207.123,464.136,213.855,482.936,213.855z
							"/>
						<path d="M297.284,511.289c-14.102,0-26.27,4.942-36.253,15.112c-9.819,9.955-14.768,22.13-14.768,36.597
							c0,14.109,4.956,26.284,14.768,35.882c9.991,9.883,22.159,14.825,36.253,14.825c14.438,0,26.435-5.157,36.254-14.825
							c9.99-9.812,15.104-21.772,15.104-35.882c0-14.467-5.035-26.856-15.104-36.955C323.805,516.303,311.723,511.289,297.284,511.289z"
							/>
						<path d="M297.284,0c-20.476,0-37.937,7.09-52.368,21.486c-14.438,14.467-21.486,31.584-21.486,52.067
							c0,20.483,7.047,38.245,21.486,52.711c14.438,14.396,31.892,21.486,52.368,21.486c20.476,0,37.937-7.09,52.368-21.486
							c14.438-14.467,21.822-32.229,21.822-52.711s-7.384-37.6-21.822-52.067C335.221,7.09,317.76,0,297.284,0z"/>
						<path d="M120.363,179.263c9.067,0,17.447-3.008,24.171-9.74c13.436-13.393,13.436-35.237,0-48.629
							c-6.725-6.732-15.104-9.74-24.171-9.74c-8.73,0-17.002,3.08-23.835,9.74c-13.987,13.536-13.987,35.093,0,48.629
							C103.361,176.184,111.64,179.263,120.363,179.263z"/>
						<path d="M120.363,445.472c-12.418,0-22.997,4.87-32.229,13.822c-8.895,8.522-13.429,19.122-13.429,31.513
							c0,12.461,4.362,23.204,13.429,32.229c9.067,9.096,19.81,13.751,32.229,13.751c12.419,0,23.162-4.655,32.229-13.751
							c9.067-9.024,13.429-19.768,13.429-32.229c0-12.391-4.533-22.99-13.429-31.513C143.36,450.342,132.79,445.472,120.363,445.472z"/>
						<path d="M68.669,290.058c-7.721-7.735-16.788-11.745-27.867-11.745s-20.812,4.01-28.533,11.745S0.853,307.175,0.853,318.275
							c0,11.029,3.695,20.77,11.416,28.505c7.721,7.734,17.454,11.459,28.533,11.459s20.139-3.725,27.867-11.459
							c7.72-7.735,11.752-17.476,11.752-28.505C80.414,307.175,76.389,297.792,68.669,290.058z"/>
					</svg>`
		con.insertAdjacentHTML('beforeBegin', html)
	}
	function remove_load_icon(){
		document.querySelector('.load_anim').remove()
	}
	function upload_img(){
		let inp = this.parentNode.querySelector('input')
		insert_load_icon()
		if(inp.files.length > 0){
			foto['length'] = inp.files.length
			for(let i=0; i< inp.files.length; i++){
				let reader = new FileReader()
				reader.onload = function(e){
					CompressImage(e.target.result, foto.arr)
				}
				reader.readAsDataURL(inp.files[i])
			}
		}
	}

	function CompressImage(base64, arr){
		let can = document.createElement('canvas')
		let img = document.createElement('img')
		img.onload =  function(){
			let orWidth = img.width
			let orHeight = img.height
			const maxWidth = 1024
			const maxHeight = 768
			if(orWidth > orHeight){
				if(orWidth > maxWidth){
					orHeight = Math.round((orHeight *= maxWidth / orWidth))
					orWidth = maxWidth
				}
			}else{
				if(orHeight > maxHeight){
					orWidth = Math.round((orWidth *= maxHeight / orHeight))
					orHeight = maxHeight
				}
			}
			can.width = orWidth
			can.height = orHeight
			let ctx = can.getContext('2d')
			ctx.drawImage(img, 0, 0, orWidth, orHeight)
			let comData = can.toDataURL('image/jpeg', 0.7)

			arr.push(comData.split(',')[1])

			if(foto.length > 0){
				if(foto.count == foto.length - 1){
					push_img()
				}

				foto.count ++
			}
		}		
		img.src = base64
	}
	async function push_img(){
		formData.append('fotoArr', JSON.stringify(foto.arr))
		let res = await fetch('upload_our_work.php', {method: 'POST', body: formData});
		let ot = await res.text()
		if(ot == "succes"){
			view_succ_msg("Отправлено")
			setTimeout(()=>{
				close_succes_block()
			},1000)
		}else{
			view_succ_msg(`Ошибка сервера: ${res.status}`)
		}
		remove_load_icon()
	}

	function karus_go_interval(){
		if(clientWidth > 500){
			for(let i=0; i<kar_cont_500.length; i++){
				if(kar_cont_500[i].classList.contains('kar_cont_500_act')){
					kar_cont_500[i].classList.remove('kar_cont_500_act')
					if(i+1 > kar_cont_500.length-1){
						kar_cont_500[0].classList.add('kar_cont_500_act')
					}else{
						kar_cont_500[i+1].classList.add('kar_cont_500_act')
					}
					break
				}
			}
			let items = document.querySelector('.kar_cont_500_act').querySelectorAll('.our_work_kar_item')

			for(let i=0; i<items.length; i++){
				if(items[i].classList.contains("kar_active")){
					items[i].classList.remove('kar_active')
					if(i+1 > items.length -1){
						items[0].classList.add('kar_active')
					}else{
						items[i+1].classList.add('kar_active')
					}
					break
				}
				if(items[i].classList.contains('kar_500_act')){
					items[i].classList.remove('kar_500_act')
					if(i+1 > items.length-1){
						items[0].classList.add('kar_500_act')
					}else{
						items[i+1].classList.add('kar_500_act')
					}
					break
				}
			}


		}else{
			for(let i=0; i<karus_items.length; i++){
				if(karus_items[i].classList.contains("kar_active")){
					karus_items[i].classList.remove('kar_active')
					karus_items[i].classList.add('kar_hidden')
					if(i+1 > karus_items.length-1){
						karus_items[0].classList.remove('kar_hidden')
						karus_items[0].classList.add('kar_active')
					}else{
						karus_items[i+1].classList.remove('kar_hidden')
						karus_items[i+1].classList.add('kar_active')
					}
					break
				}
			}	
		}
	}
	function karusel_go(){
		if(!karus_action_flag){
			karus_action_flag = true
			if(!karus_interval){
				karus_interval=setInterval(karus_go_interval, 3500)
			}
			
		}
	}
	function karusel_stop(){
		if(karus_action_flag){
			karus_action_flag = false
			clearInterval(karus_interval)
			karus_interval = false
		}
	}

})