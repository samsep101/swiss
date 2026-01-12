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
	<div class="container breadcrumb_cont"><div class="row"><div class="breadcrumb col-md-12"><?php if(class_exists('look_plg1')) { echo look_plg1::breadcrumbs(); } ?></div></div></div>

<!--	<div class="container container_clinik_nets_list"><div class="row">-->
<!--		<div class="clinik_nets_list">-->
<!--			<div class="clinic_nets_unit">Это такая сеть</div>-->
<!--			<div class="clinic_nets_unit">Это тоже сеть</div>-->
<!--			<div class="clinic_nets_unit">Это же прелесть</div>-->
<!--			<div class="clinic_nets_unit">Отличная штука</div>-->
<!--		</div>-->
<!--	</div></div>-->

	<?php onion2_get_title(); ?>
    
	<?php the_content(); ?>

</article>