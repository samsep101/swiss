<?php get_header(); ?>

        <section id="subheader">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
        
                        <h1><?php _e( '<span>Search </span> results for', 'wip' ) ?> <strong><?php echo $s; ?> </strong></h1>
                    
                    </div>
                </div>
            </div>
        </section>

        <div class="container content ">
            
            <div class="row" >

			<?php if ( ( onion2_template('sidebar') == "left-sidebar" ) || ( onion2_template('sidebar') == "right-sidebar" ) ) : ?>
                
                <div class="<?php echo onion2_template('span') .' '. onion2_template('sidebar'); ?>">
                <div class="row"> 
                
            <?php endif; ?>

				<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        
        
                        <div class="pin-article <?php echo onion2_template('span'); ?>">
                
                            <?php do_action('onion2_postformat'); ?>
                    
                            <div style="clear:both"></div>

                        </div>
                        
                <?php endwhile; else:  ?>
        
                        <div class="pin-article <?php echo onion2_template('span'); ?>">
                            <article class="article">
        
                            <h1 class="title"><?php _e( 'Not Found',"wip" ) ?></h1>
                                
                            <p> <?php _e( 'You can repeat your search with the following form.',"wip" ) ?> </p>
                        
                            <section class="contact-form searchform">
                                <form method="get" id="searchform" action="<?php echo home_url( '/' ); ?>">
                                     <div>
                                     <input type="text" placeholder="<?php _e( 'Search here', 'wip' ) ?>"  name="s" id="s" class="input-search"/>
                                     <input type="submit" id="searchsubmit" class="button-search" value="<?php _e( 'Search', 'wip' ) ?>" />
                                     </div>
                                </form>
                            <div class="clear"></div>  
                            </section>
                        
                            </article>
                            
                            <div style="clear:both"></div>
							
                        </div>
                        
                <?php endif; ?>

		<?php if ( ( onion2_template('sidebar') == "left-sidebar" ) || ( onion2_template('sidebar') == "right-sidebar" ) ) : ?>
            
            </div>
            </div>
            
        <?php endif; ?>
    
        <?php if ( onion2_template('span') == "span8" ) : ?>
            
            <section id="sidebar" class="col-md-4">
                <div class="row">
					<?php if ( is_active_sidebar('side_sidebar_area')) { 
                        
                    	dynamic_sidebar('side_sidebar_area');
                        
                    } else { 
                            
                   		the_widget( 'WP_Widget_Calendar',
                    	array("title"=> __('Calendar','wip')),
                        	array('before_widget' => '<div class="pin-article col-md-4"><div class="article">',
								  'after_widget'  => '</div></div>',
								  'before_title'  => '<h3 class="title">',
							      'after_title'   => '</h3>'
                            )
                        );
            
                        the_widget( 'WP_Widget_Archives','',
                    	array("title"=> __('Archives','wip')),
                        	array('before_widget' => '<div class="pin-article col-md-4"><div class="article">',
								  'after_widget'  => '</div></div>',
								  'before_title'  => '<h3 class="title">',
							      'after_title'   => '</h3>'
                            )
                        );
            
                        the_widget( 'WP_Widget_Categories','',
                    	array("title"=> __('Categories','wip')),
                        	array('before_widget' => '<div class="pin-article col-md-4"><div class="article">',
								  'after_widget'  => '</div></div>',
								  'before_title'  => '<h3 class="title">',
							      'after_title'   => '</h3>'
                            )
                        );
            
                        
                	} ?>
                </div>
            </section>
        
        <?php endif; ?>

    </div>
    							<?php get_template_part('pagination'); ?>
                        

</div>

<?php get_footer(); ?>