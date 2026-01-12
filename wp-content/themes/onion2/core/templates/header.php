<?php 

/**
 * Wp in Progress
 * 
 * @author WPinProgress
 *
 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
 * It is also available at this URL: http://www.gnu.org/licenses/gpl-3.0.txt
 */

/*-----------------------------------------------------------------------------------*/
/* Header and fonts */
/*-----------------------------------------------------------------------------------*/ 

function onion2_header_content() {

  if ( ( onion2_postmeta('wip_header_sidebar') <> "none" ) && ( is_active_sidebar('header_sidebar_area') ) ) : ?>
	
    <section class="container head_widget content">
		<div class="container">
            
			<?php if ( is_active_sidebar('header_sidebar_area') ) : ?>
                
				<!-- FOOTER WIDGET BEGINS -->
                    
                        <section class="row widget">
                            <?php dynamic_sidebar('header_sidebar_area') ?>
                        </section>
        
				<!-- FOOTER WIDGET END -->
                    
			<?php endif; ?>
        
		</div>
        
	</section>
    
<?php 
	
	endif; 
	
}

?>