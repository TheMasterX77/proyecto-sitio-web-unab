<?php
/**
 * @package Business Incubator
 */
?>

<?php
    $business_incubator_post_date = esc_html(get_the_date());
    $business_incubator_year = esc_html(get_the_date('Y'));
    $business_incubator_month = esc_html(get_the_date('m'));

    $business_incubator_author_id = esc_attr(get_the_author_meta('ID'));
    $business_incubator_author_link = esc_url(get_author_posts_url($business_incubator_author_id));
    $business_incubator_author_name = esc_html(get_the_author());

    $business_incubator_blog_post_thumb =  get_theme_mod( 'business_incubator_blog_post_thumb', 1 );

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('blog-post'); ?>>
    <div class="listarticle">
        <?php if ($business_incubator_blog_post_thumb == 1 ) {?> 
            <div class="post-thumb">
                <a href="<?php the_permalink(); ?>">
                    <?php 
                    if ( has_post_thumbnail() ) {
                        the_post_thumbnail();
                    } else { 
                    ?>
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/images/banner.png' ); ?>">
                    <?php 
                    } 
                    ?>
                </a>
            </div>
        <?php } ?>    
        <header class="entry-header">
            <h2 class="single_title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
            <?php if ('post' == get_post_type() && ( get_theme_mod('business_incubator_metafields_date', true) || get_theme_mod('business_incubator_metafields_comments', true) || get_theme_mod('business_incubator_metafields_author', true) || get_theme_mod('business_incubator_metafields_time', true))) : ?>
                <div class="postmeta">
                    <?php if (get_theme_mod('business_incubator_metafields_date', true)) : ?>
                        <div class="post-date">
                            <a href="<?php echo esc_url(get_month_link($business_incubator_year, $business_incubator_month)); ?>">
                           <i class="fas fa-calendar-alt"></i> &nbsp;<?php echo esc_html($business_incubator_post_date); ?>
                                <span class="screen-reader-text"><?php echo esc_html($business_incubator_post_date); ?></span>
                            </a>
                        </div>
                    <?php endif; ?>  
                    <?php if (get_theme_mod('business_incubator_metafields_comments', true)) : ?>  
                        <div class="post-comment">&nbsp; &nbsp;
                            <a href="<?php echo esc_url(get_comments_link()); ?>">
                            <span><?php echo esc_html(get_theme_mod('business_incubator_metabox_seperator', '|'));?></span><i class="fa fa-comment"></i> &nbsp; <?php comments_number(); ?>
                                <span class="screen-reader-text"><?php comments_number(); ?></span>
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if (get_theme_mod('business_incubator_metafields_author', true)) : ?>
                        <div class="post-author">&nbsp; &nbsp;
                            <a href="<?php echo $business_incubator_author_link; ?>">
                            <span><?php echo esc_html(get_theme_mod('business_incubator_metabox_seperator', '|'));?></span><i class="fas fa-user"></i> &nbsp; <?php echo esc_html($business_incubator_author_name); ?>
                                <span class="screen-reader-text"><?php echo esc_html($business_incubator_author_name); ?></span>
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if (get_theme_mod('business_incubator_metafields_time', true)) : ?>
                        <div class="post-time">&nbsp; &nbsp;
                            <a href="#">
                            <span><?php echo esc_html(get_theme_mod('business_incubator_metabox_seperator', '|'));?></span><i class="fas fa-clock"></i> &nbsp; <?php echo esc_html(get_the_time()); ?>
                                <span class="screen-reader-text"><?php echo esc_html(get_the_time()); ?></span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </header>
        <?php if ( is_search() || !is_single() ) : // Only display Excerpts for Search ?>
        <div class="entry-summary">
            <?php if(get_theme_mod('business_incubator_blog_post_description_option') == 'Full Content'){ ?>
                <div class="entry-content"><?php
                    $business_incubator_content = get_the_content(); ?>
                    <p><?php echo wpautop($business_incubator_content); ?></p>  
                </div>
             <?php }
            if(get_theme_mod('business_incubator_blog_post_description_option', 'Excerpt Content') == 'Excerpt Content'){ ?>
                <?php if(get_the_excerpt()) { ?>
                    <div class="entry-content"> 
                        <p><?php $business_incubator_excerpt = get_the_excerpt(); echo esc_html($business_incubator_excerpt); ?></p>
                    </div>
                <?php }?>
            <?php }?>         
        </div>
        <?php else : ?>
        <div class="entry-content">
            <?php the_content( __( 'Continue reading <span class="meta-nav">&rarr;</span>', 'business-incubator' ) ); ?>
            <?php
                wp_link_pages( array(
                    'before' => '<div class="page-links">' . __( 'Pages:', 'business-incubator' ),
                    'after'  => '</div>',
                ) );
            ?>
        </div>
        <?php endif; ?>
        <div class="clear"></div>    
    </div>
</article>