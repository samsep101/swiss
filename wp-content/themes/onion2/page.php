<?php 

	/**
	 * Wp in Progress
	 * 
	 * @author WPinProgress
	 *
	 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
	 * It is also available at this URL: http://www.gnu.org/licenses/gpl-3.0.txt
	 */

	get_header(); 
	onion2_header_content();

?> 

<!--div class="container content"><div class="row" -->

<div class="page_content" >

    <div class="pin-article <?php echo onion2_template('sidebar'); ?>" >

		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

	    <?php do_action('onion2_postformat'); ?>

	    <?php wp_link_pages(); ?>

		<?php endwhile; endif;?>

    </div>

	<div class="strochechka" >

		<?php //echo get_post_meta($post->ID, 'look_plg1_sting', true); ?>
	</div>

        <?php get_sidebar(); ?>

</div>

<?php get_footer(); ?>