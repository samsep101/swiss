<?php

function onion1_customize_register( $wp_customize ) {
//	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
//	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
//	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';
	$wp_customize->add_section(
		'cyber_section1',
		array(
			'title' => 'Информационные настройки',
			'description' => 'Надписи на сайте',
			'priority' => 11,
		)
	);
	$wp_customize->add_setting( 'contact_phone_textbox', array('default' => '+7(495)775 64 38') );
	$wp_customize->add_control( 'contact_phone_textbox', array('label' => 'Контактный телефон', 'section' => 'cyber_section1', 'type' => 'text' ) );

	$wp_customize->add_setting( 'worktime_textbox', array('default' => 'с 9 до 21') );
	$wp_customize->add_control( 'worktime_textbox', array('label' => 'Время работы телефона', 'section' => 'cyber_section1', 'type' => 'text' ) );

	$wp_customize->add_setting( 'top_slogan_textbox', array('default' => 'Онлайн сервис записи к врачу в клиниках России') );
	$wp_customize->add_control( 'top_slogan_textbox', array('label' => 'Слоган в хеадере', 'section' => 'cyber_section1', 'type' => 'text' ) );

	$wp_customize->add_setting( 'phone_msg_textbox', array('default' => 'Получите БЕСПЛАТНУЮ консультацию сегодня:') );
	$wp_customize->add_control( 'phone_msg_textbox', array('label' => 'Слоган в телефоне', 'section' => 'cyber_section1', 'type' => 'text' ) );

	$wp_customize->add_setting( 'btm_red_msg', array('default' => 'Получите бесплатную консультацию по лечению в Швейцарии и ее стоимости') );
	$wp_customize->add_control( 'btm_red_msg', array('label' => 'Слоган в красном поле у телефона снизу', 'section' => 'cyber_section1', 'type' => 'text' ) );

	$wp_customize->add_setting( 'btm_red_msg_phone', array('default' => '+7 (324) 224 44 44') );
	$wp_customize->add_control( 'btm_red_msg_phone', array('label' => 'Номер телефона в красном поле снизу', 'section' => 'cyber_section1', 'type' => 'text' ) );

	$wp_customize->add_setting( 'btm_medicline_menu_text', array('default' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas tincidunt dui lacus, quis dictum libero cursus a. Donec dignissim at mi quis dapibus. Maecenas a nisi sollicitudin, commodo felis eget, laoreet ex. Integer condimentum justo ut leo posuere, in elementum felis bibendum.') );
	$wp_customize->add_control( 'btm_medicline_menu_text', array('label' => 'Текст на менюшке клиник, вставляемой в тело статьи', 'section' => 'cyber_section1', 'type' => 'textarea' ) );

	$wp_customize->add_section(
		'cyber_section2',
		array(
			'title' => 'Счетчики',
			'description' => 'Учет посетителей сайта невидимыми блоками кода',
			'priority' => 11,
		)
	);
	$wp_customize->add_setting( 'external_counter', array('default' => '') );
	$wp_customize->add_control( 'external_counter', array('label' => 'Тело счетчиков', 'section' => 'cyber_section2', 'type' => 'textarea' ) );
}
add_action( 'customize_register', 'onion1_customize_register' );


function add_thumbboxes($thumb_number) {

	if (class_exists('MultiPostThumbnails')) {
		for ($i =1; $i<=$thumb_number; $i++) {
			$box_id = 'thmbnl_' . $i;
			$th_label = 'миниатюрa №' . $i;

			new MultiPostThumbnails([
				'label' => $th_label,
				'id' => $box_id,
				'post_type' => 'page',
			]);

		}

		for ($i =1; $i<=$thumb_number*2; $i++) {
			$box_id = 'article_banner_' . $i;
			$th_label = 'Баннер в статью №' . $i;

			new MultiPostThumbnails([
				'label' => $th_label,
				'id' => $box_id,
				'post_type' => 'page',
				'context'=>'advanced',
			]);

		}
	}
}
add_thumbboxes(5);


add_action('admin_head', 'mystylesheet');
function mystylesheet(){
	echo '<link href="'.get_template_directory_uri().'/css2/admin-style.css" rel="stylesheet" type="text/css">';
}


