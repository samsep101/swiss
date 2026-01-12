<?php

/**
 * Wp in Progress
 * 
 * @author WPinProgress
 *
 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
 * It is also available at this URL: http://www.gnu.org/licenses/gpl-3.0.txt
 */


$skins = array( 


	"turquoise" => array(
	
		"wip_skins" => "turquoise", 
		
		"wip_text_font_color" => "#616161", 
		
		"wip_subheader_background_color" => "#212121",
		"wip_header_border_color" => "#333333",
	
		"wip_bottom_background_color" => "#262626",
		"wip_socialbox_background_color" => "#212121",
		"wip_footer_background_color" => "#262626",
		"wip_bottom_border_color" => "#333333",
	
	),

);

	$current = $skins[$_REQUEST["wip_skins"]];
	$message_action = 'Options saved successfully.';

?>