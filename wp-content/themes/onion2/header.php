<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
   
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php bloginfo('charset'); ?>" />
<script language="JavaScript">
if(navigator.userAgent.match(/iPhone/i)) {
	var dpt = window.devicePixelRatio;
	var scrW = window.screen.width * dpt;
	var scrH = window.screen.height * dpt;
	var scale = Math.round(100/dpt)/100;
	document.write('<meta name="viewport" content="width=' + scrW+ ', height=' + scrH + ', minimum-scale=0.25, maximum-scale=3.0, initial-scale=0.5, user-scalable=yes">');
	//alert(dpt+'->'+window.screen.width+'->'+scrW+'|'+scrH+'('+scale+')');//810 1383 067
}else if (window.devicePixelRatio !== 1) { // Костыль для определения иных устройств, с коэффициентом отличным от 1
	var dpt = window.devicePixelRatio;
	var scrW = window.screen.width * dpt;
	var scrH = window.screen.height * dpt;
	var scale = Math.round(100/dpt)/100;
	//scale =
	//document.write('<meta name="viewport" content="width=' + scrW+ ', height=' + scrH + ', minimum-scale=1.0, maximum-scale=1.0, initial-scale=1.0, user-scalable=no">');
	//document.write('<meta name="viewport" content="width=device-width, height=' + scrH + ', minimum-scale='+scale+', maximum-scale=3, initial-scale='+scale+', user-scalable=yes">');
	if(scrW<1024){
		document.write('<meta name="viewport" content="width=1024, initial-scale='+scale+', user-scalable=yes">');
	}
	//alert(dpt+'->'+window.screen.width+'->'+scrW+'|'+scrH+'('+scale+')');//810 1383 067
}else{
	document.write('<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=2, user-scalable=yes" />');
}

</script>
<!--meta name="viewport" content="width=980, initial-scale=2.0, maximum-scale=3, user-scalable=yes" /-->
<link rel="icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.ico" type="image/x-icon" />
<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.ico" type="image/x-icon" />

<link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>" media="screen" />


<!--[if IE 8]>
    <script src="<?php echo get_template_directory_uri(); ?>/scripts/html5.js" type="text/javascript"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/scripts/selectivizr-min.js" type="text/javascript"></script>
<![endif]-->

<?php 

	if ( is_singular() ) wp_enqueue_script( 'comment-reply' );
	wp_head(); 
	
?>
<?php if(is_page() and get_post_meta($post->ID, 'look_plg1_another_header', true)>0) : ?>
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css2/another_header.css"/>
<?php endif; ?>

<script >
	var clinik_list = [];
	var clinik_list_bak = [];
	var clinik_net_list = [];
	var page_type = '';
</script>


</head>

<body <?php body_class('custombody'); ?>>

<header id="header">
	<div class="top_blue_line">
		<div class="container">
			<div class="row">
				<div class="col-md-1 onion_icon" ><div class="onion_clicker" onclick="window.location='/';"></div></div>
			</div>
		</div>
	</div>




    <div class="container">
        <div class="row">
	        <div class="col-md-10 col-md-offset-1 text-left">
		        <p class="head_slogan"><a href="http://www.lookmedbook.ru/"><?php echo get_theme_mod('top_slogan_textbox', 'не указано'); ?></a></p>
	        </div>
        </div>
	    <div class="row">
		    <div class="col-md-4 phone_message" >
			    <div class="msg"><?php echo get_theme_mod('phone_msg_textbox', 'не указано'); ?></div>
			    <div class="time_n_number text-left">
				    <span class="worktime"><?php echo get_theme_mod('worktime_textbox', 'не указано'); ?></span>
				    <span class="phone_ico"></span>
				    <span class="phone"><?php echo get_theme_mod('contact_phone_textbox', 'не указано'); ?></span>
			    </div>
		    </div>
		    <div class="col-md-6 col-md-offset-2 site_title text-left bloginfo_name" >
			    <p> <?php bloginfo('name');?></p>
		    </div>
	    </div>
	    <div class="row">

            <div class="col-md-11 col-md-offset-1 mainmenu_content" >
              
                <nav id="mainmenu">
                    <?php wp_nav_menu( array('theme_location' => 'main-menu', 'container' => 'false','depth' => 3  )); ?>
                </nav>

            </div>
            
        </div>
    </div>

	<?php //тень в альтернативном заголовке не нужна ?>
	<?php if(!(is_page() and get_post_meta($post->ID, 'look_plg1_another_header', true)>0)) :  ?>

		<div class="shadow_top_short">
		</div>
	<?php endif; ?>

</header>