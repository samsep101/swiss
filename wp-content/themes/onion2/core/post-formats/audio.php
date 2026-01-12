<?php 

/**
 * Wp in Progress
 * 
 * @author WPinProgress
 *
 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
 * It is also available at this URL: http://www.gnu.org/licenses/gpl-3.0.txt
 */

onion2_thumbnail('blog');

?>

<article class="article">
    
	<?php onion2_get_title(); ?>
    
	<?php do_action('onion2_before_content'); ?>

	<?php do_action('onion2_after_content'); ?>

</article>