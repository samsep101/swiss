<?php

/**
 * Wp in Progress
 * 
 * @author WPinProgress
 *
 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
 * It is also available at this URL: http://www.gnu.org/licenses/gpl-3.0.txt
 */

function onion2_thumbnail($id) {
	
	global $post;
	
	if ( ( (is_single()) || (is_page()) )  && (!is_page_template() ) ) {

		$img_list = [];
		if ( has_post_thumbnail() ) {
			$img_list[] = get_the_post_thumbnail();
		}
		if (class_exists('MultiPostThumbnails')) {
			for ($i =1; $i<=5; $i++) {
				$box_id = 'thmbnl_' . $i;

				$img = MultiPostThumbnails::get_the_post_thumbnail(get_post_type(), $box_id, $post->ID, 'page-top-img-list');
				if($img)$img_list[] = $img;
			}
		}

		if(count($img_list)) {
			$circles = [];
			echo '<div class="thmbnl_container">';

			echo '<div class="row slides">';
			$i = 1;
			foreach ($img_list as $img) {
				$match = array();
				if($img and preg_match('/src="([^"]+)"/', $img, $match)) {
					$src= $match[1];
					echo '<div class="slide slide' . $i . ' ' . ($i == 1 ? "active" : '') . '" style="background-image:url('.$src.')"></div>';
					$circles[] = $i++;
				}
			}
			echo '</div>';
			echo '<div class="page_title"><div>' . get_the_title() . '</div></div>';
			echo '<div class="slide_showers num' . count($circles) . '"><div class="slide_shower active slide_shower' . implode('"></div><div class="slide_shower slide_shower', $circles) . '"></div></div>';
			echo '</div>';
		}

	} else {
	
		$thumb = wp_get_attachment_image_src( get_post_thumbnail_id(), 'blog');
		
		if (!empty($thumb)) :
		
	?>
		
		<div class="pin-container">
			<div class="overlay-image blog-thumb">
				
			<img src="<?php echo $thumb[0]; ?>" class="attachment-blog wp-post-image" alt="post image" title="post image"> 
			<a href="<?php echo get_permalink($post->ID); ?>" class="overlay link"></a>
				
			</div>
		</div>
			
	<?php
	
	endif;
	
	}

}

?>