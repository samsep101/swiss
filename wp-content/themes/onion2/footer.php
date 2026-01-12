<?php 

	onion2_bottom_content();
//	do_action( 'onion2_socials' );
	
?>

<?php if(is_page() and get_post_meta($post->ID, 'look_plg1_medic_menu', true)>0) : ?>
	<div class="medic_menu_area">
		<p class="menu_title">Все направления лечения</p>
		<div class="container">
			<div class="row" >

				<div class="col-md-12 medicmenu" >
					<nav id="medicmenu">
						<?php
						if(!isset($look_plg1)){
							$look_plg1 = new look_plg1();
						}
						if($look_plg1) {
							echo $look_plg1->all_mediclines_menu();
						}
						?>
					</nav>
				</div>

			</div>
		</div>
	</div>
<?php else: ?>

	<?php
//		$medic_line_puncts = get_post_meta($post->ID, 'look_plg1_medic_line', 1);
//		if(count($medic_line_puncts) and isset($look_plg1)) {
//			echo $look_plg1->optional_medic_menu($medic_line_puncts);
//		}
	?>

<?php endif; ?>

<?php if(is_page() and get_post_meta($post->ID, 'look_plg1_red_enabler', true)>0) : ?>
	<div class="red_message">
		<div class="container">
			<div class="row" >
				<div class="red_plus"></div>
				<span class="red_msg"><?php echo get_theme_mod('btm_red_msg', 'не указано'); ?></span>
				<span class="red_phone"></span>
				<span class="phone_number"><?php echo get_theme_mod('btm_red_msg_phone', 'не указано'); ?></span>
			</div>
		</div>
	</div>
<?php endif; ?>

<footer id="footer">
	<div class="container">
		<div class="row" >
             
			<div class="col-md-12 bottommenu" >
				<nav id="bottommenu">
					<?php wp_nav_menu( array('theme_location' => 'bottom-menu', 'container' => 'false','depth' => 1  )); ?>
				</nav>
            </div>
                
		</div>
	</div>
</footer>
    
<div id="back-to-top">
<a href="#" style=""><i class="icon-chevron-up"></i></a> 
</div>

<?php echo get_theme_mod('external_counter', ''); ?>

<?php wp_footer() ?>
 
</body>

</html>