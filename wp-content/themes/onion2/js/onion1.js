(function($) {

	var slider_timer = null;
	var scroll_timer;
	var curr_banners = [];
	var load_clinic_requests = [];
	var first_preloader_clinic_count = 10;

	$(document).ready(function() {
		red_message_body_padding();

		start_top_slider(slider_timer);
		banners_in_article();

		form_fields_backs_start();



		if(page_type=='country') { //Меню связанных сетей клиник
			start_related_clinik_nets_shower();
		}


		if(page_type=='clinik_net' || page_type=='country' || page_type=='speciality') { //подгружаемые карточки клиник
			refill_cliniks_by_list(first_preloader_clinic_count);
		}

		if(page_type=="speciality") {//обработка фильтрации по подразделам специализации

			$('#menu-speciality li').on('click',function(){
				click_for_menu_speciality($(this));

			});
		}

	});

	//выбор подразделов текущего раздела для подгрузки клиник
	function click_for_menu_speciality(li){
		clinik_list = [];
		$('.clinic_net').empty();
		if(li.hasClass('active')){  li.removeClass('active'); }else{ li.addClass('active'); }

		var active_list = [];
		$('#menu-speciality li.active').each(function(){
			var id = 1*$(this).attr('ID').replace('specmenu-item-','');
			if(id>0) { active_list.push(id); }
		})

		if(active_list.length){
			get_speciality_cliniks(active_list);
		}else{
			clinik_list = clinik_list_bak.slice();//список клиник текущей директории
			refill_cliniks_by_list(first_preloader_clinic_count);
		}
	}


	//подгрузка клиник по выбранным разделам
	function get_speciality_cliniks(active_list){
		var rand = Math.random();
		var ajaxurl = '/wp-admin/admin-ajax.php?qqq='+rand;

		var data = {
			action: 'onion_get_speciality_cliniks',
			active_list: active_list
		};

		refresh_preloader_line('force');
		var req = $.ajax({
			data: data,
			dataType: 'json',
			method: 'post',
			url: ajaxurl,
			success: function(response) {
				load_clinic_requests.pop();
				clinik_list = response.clinik_list;
				refill_cliniks_by_list(first_preloader_clinic_count);
				refresh_preloader_line();
			},
			'error':  function() {
				load_clinic_requests.pop();
			}
		});
		load_clinic_requests.push(req);

	}

	function remove_preloader_line() {
		$('.clinic_waiter').hide();
	}

	function refresh_preloader_line(force){
		if(force || load_clinic_requests.length) {
			$('.clinic_waiter').show();
		}else{
			remove_preloader_line();
		}
	}


	function refill_cliniks_by_list(cart_number) {
		if(!cart_number) {
			cart_number = 2;
		}
		if(!clinik_list || !clinik_list.length) {
			remove_preloader_line();
			return;
		}
		refresh_preloader_line('force');

		//первые несколько штук загружаем сразу.
		for (var i = 0; i < cart_number; i++) {
			if (i) {
				setTimeout(function () {
					start_related_clinik_shower();
				}, 300 * i);
			} else {
				start_related_clinik_shower();
			}
		}
		var win_h = $(window).height();
		//остальное будем грузить по скроллу до победного
		$(window).off('scroll').on('scroll', function () {
			run_onion1_scroll_win(win_h);
		});

	}


	function top_slider_show(slides, slide_showers, i) {
		clearTimeout(slider_timer);
		var slides_all = slides.find('.slide');

		var slide_active = slides.find('.slide.active');
		slide_active.animate({opacity:0}, 800, function(){
			slide_active.removeClass('active');
			var next = slides.find('.slide'+i);
			next.addClass('active');
			next.animate({opacity:1}, 700);
		});


		slide_showers.find('.slide_shower').removeClass('active');
		slide_showers.find('.slide_shower'+i).addClass('active');

		var next_i = i-(-1);
		if(next_i>slides_all.length){
			next_i = 1;
		}
		slider_timer = setTimeout(function(){ top_slider_show(slides, slide_showers, next_i) } , 3200);

	}

	function start_top_slider() {
		var thmbnl_container = $('.pin-article .thmbnl_container');
		if(!thmbnl_container.length) {
			return;
		}

		var slides = thmbnl_container.find('.slides');
		if(slides.find('.slide').length<2){ //если картинка одна, не запускаем вообще слайдшоу
			thmbnl_container.find('.slide_showers').hide();
			return;
		}

		var slide_showers = thmbnl_container.find('.slide_showers');
		slider_timer = setTimeout(function(){ top_slider_show(slides, slide_showers, 2) } , 3000);
		slide_showers.find('.slide_shower').click(function() {
			var tag = $(this);
			var classes = tag.attr('class').split(' ');
			var next_i = 0;
			for (var j in classes) {
				next_i = 1 * classes[j].replace('slide_shower', '');
				if (next_i > 0) {
					break;
				}
			}
			if (next_i > 0) {
				top_slider_show(slides, slide_showers, next_i);
			}
			return false;
		});

	}

	function fill_next_clinic_card(response) {
		//if(!response) return;

		var clinic_card = '<div id="clinic_card_'+response.page_id+'" class="col-md-6 clinic_card " ><div class="arrow_cont"><div class="arrow_left"></div><div class="arrow_right '+(response.img_list.length>1?'active':'')+'"></div></div><div class="photo_list">';
		for (var j in response.img_list) {
			clinic_card += '<div class="clinic_photo '+(j>0?'':'active')+'" >' + response.img_list[j] + '</div>';
		}
		clinic_card += '</div>';
		clinic_card += '<div class="title">' + response.title + '</div>';
		clinic_card += '<div class="descr">' + response.desc + '</div>';
		clinic_card += '<div class="more"><a href="' + response.url + '">Подробнее</div>';
		clinic_card += '</div>';

		var target  = $('.clinic_net');
		var row = target.find('.row:last');

		var appended = 0;
		if(row.length){
			var divs_in = row.find('>div');
			if(divs_in.length==1){
				row.append(clinic_card);
				appended = 1;
			}
		}
		if(!appended) {
			target.append('<div class="row" >'+clinic_card+'</div>');
		}
		target.find('#clinic_card_'+response.page_id+' .clinic_photo, #clinic_card_'+response.page_id+' .title, #clinic_card_'+response.page_id+' .descr, #clinic_card_'+response.page_id+' .more').on('click', function(){ window.location=response.url; return false; });
		relink_clinic_card_icon_slider();
	}


	function relink_clinic_card_icon_slider() {
		$('.clinic_net .clinic_card .arrow_left').off().on('click', function(){
			relink_clinic_card_icon_slider_left($(this));
		});
		$('.clinic_net .clinic_card .arrow_right').off().on('click', function(){
			relink_clinic_card_icon_slider_right($(this));

		});


	}

	function relink_clinic_card_icon_slider_right(ugolok){
		var root = ugolok.closest('.clinic_card');
		var photo_list = root.find('.photo_list');
		var active = photo_list.find('.clinic_photo.active');
		active.removeClass('active');
		var next = active.next();
		if(next.length){
			root.find('.arrow_left').addClass('active');
			next.addClass('active');
			if(!next.next().length) {
				root.find('.arrow_right').removeClass('active');
			}
		}
	}

	function relink_clinic_card_icon_slider_left(ugolok) {
		var root = ugolok.closest('.clinic_card');
		var photo_list = root.find('.photo_list');
		var active = photo_list.find('.clinic_photo.active');
		active.removeClass('active');
		var prev = active.prev();
		if(prev.length){
			root.find('.arrow_right').addClass('active');
			prev.addClass('active');
			if(!prev.prev().length) {
				root.find('.arrow_left').removeClass('active');
			}
		}
	}


	function start_related_clinik_nets_shower() {
		if(clinik_net_list.length){
			var clinik_net_block = '<div class="container container_clinik_nets_list"><div class="row"><div class="clinik_nets_list">';
			for(var i in clinik_net_list){
				clinik_net_block += clinik_net_list[i];
			}
			clinik_net_block += '</div></div></div>';
			$('.breadcrumb_cont').after(clinik_net_block);
		}
	}

	function start_related_clinik_shower(){

		if( clinik_list.length>0) {
			var rand = Math.random();
			var ajaxurl = '/wp-admin/admin-ajax.php?qqq='+rand;
			var clin_id = clinik_list.shift();

			var data = {
				action: 'onion_get_page_card',
				page_id: clin_id
			};

			var req = $.ajax({
				data: data,
				dataType: 'json',
				method: 'post',
				url: ajaxurl,
				success: function(response) {
					load_clinic_requests.pop();
					remove_preloader_line();
					fill_next_clinic_card(response);

					refresh_preloader_line();
				},
				'error':  function() {
					load_clinic_requests.pop();
				}
			});
			load_clinic_requests.push(req);

		}else{
			refresh_preloader_line();
		}

	}

	function run_onion1_scroll_win(win_h) {//запускаем раз в полсекунды, дабы не перегружать браузер
		if(scroll_timer){
			clearTimeout(scroll_timer);
		}
		scroll_timer = setTimeout(function() { onion1_scroll_win(win_h); },  300);
	}

	function onion1_scroll_win(win_h) {
		var bottom_pos = $(window).scrollTop() - (-1)*win_h;

		var cn = $('.clinic_net');
		var cn_position = cn.position().top;
		var cn_h = cn.height();
		var cn_bottom = cn_position - (-1)*cn_h;

		if((bottom_pos - (-400))>cn_bottom && clinik_list.length ){ //загружаем парочку
			refresh_preloader_line('force');
			start_related_clinik_shower();
			setTimeout(function () {
				start_related_clinik_shower();
			}, 250);
		}
	}

	function form_fields_backs_start() {
		var forma = $('.wpcf7-form .form_body');
		if(!forma.length) { return; }

		forma.find('input[name="your-name"]').attr('placeholder','введите имя');
		forma.find('input[name="your-phone"]').attr('placeholder','+7-___-___-__-__').iMask({
			type      : 'fixed',
			mask      : '+7-999-999-99-99'
		});
		forma.find('input[name="your-email"]').attr('placeholder','example@ya.ru');

		forma.find('input[type="text"],input[type="tel"],input[type="email"]').on('focus',function(){
			$(this).addClass('filled');
		}).on('focusout',function() {
			var tag = $(this);
			if (!tag.val()) {
				$(this).removeClass('filled');
			}
		});
	}

	function show_banners_in_article(curr_banners, bann_list) {
		bann_list.each(function() {
			var tag = $(this);
			var enabled = 0;
			for(var i in curr_banners){
				var index = curr_banners[i];
				if(tag.is('.bann'+index)){
					enabled = 1;
					break;
				}
			}
			enabled?tag.show():tag.hide();
		});
	}

	function banners_in_article_right(curr_banners, bann_list, arr_left, arr_right) {
		var last = curr_banners[1];
		last++;
		if(last<bann_list.length){
			curr_banners.shift(); curr_banners.push(last);
			arr_left.show();
			if((last-(-1))>=bann_list.length) {
				arr_right.hide();
			}
			show_banners_in_article(curr_banners, bann_list);
		}
	}

	function banners_in_article_left(curr_banners, bann_list, arr_left, arr_right) {
		var first = curr_banners[0];
		first--;
		if(first>=0){
			curr_banners.pop(); curr_banners.unshift(first);
			arr_right.show();
			if(first-1<0){
				arr_left.hide();
			}
			show_banners_in_article(curr_banners, bann_list);
		}
	}

	function banners_in_article(){
		var root = $('.articles_banners');
		if(!root.length) { return; }

		var bann_list = root.find('.banns .bann');
		if(!bann_list.length) { return; }
		var arr_left = root.find('.bann_left');
		var arr_right = root.find('.bann_right');

		curr_banners = [0, 1];

		show_banners_in_article(curr_banners, bann_list);

		if(bann_list.length>2) {
			arr_right.show();
		}

		arr_right.on('click', function(){ banners_in_article_right(curr_banners, bann_list, arr_left, arr_right) });
		arr_left.on('click', function(){ banners_in_article_left(curr_banners, bann_list, arr_left, arr_right) });

		root.find('.banns .bann').click(show_big_banner_in_article);
	}

	function show_big_banner_in_article() {
		var tag = $(this);

		var full_img_src = tag.attr('data-full-img');

		var full_img_artbanner_cont = $('#full_img_artbanner_cont');
		if(!full_img_artbanner_cont.length) {
			$('.page_content').append('<div id="full_img_artbanner_cont"></div>');
			full_img_artbanner_cont = $('#full_img_artbanner_cont');
		}
		var w = $('#footer .container .row').width();
		if(!w) { w = 1068; }
		if(w<1068) {
			w = Math.round(w *0.9);
		}
		full_img_artbanner_cont.empty().append('<div class="x"></div><img src="'+full_img_src+'" />');
		full_img_artbanner_cont.click( function(){ $(this).hide(); } );
		full_img_artbanner_cont.find('img').css({'width':w+'px'});
		full_img_artbanner_cont.css({'margin-left':'-'+Math.round(w/2)+'px'}).show();

	}

	function red_message_body_padding() {
		if($('.red_message').length) {
			$('.page_content').css({'padding-bottom':'208px', 'margin-bottom':'-208px'});
		}
	}
})(jQuery);

