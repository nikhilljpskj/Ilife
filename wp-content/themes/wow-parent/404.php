<?php
/**
 * 404.php
 *
 * The template for displaying 404 pages (Not Found).
 */
?>

<?php get_header(); ?>
<div class="blog" role="main">
    <?php blog_hero_heading() ?>
    <div class="main-content blog-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-8">
                    <div class="container-404">
                        <h1><?php _e('Error 404 - Nothing Found', 'fw'); ?></h1>

                        <p><?php _e('It looks like nothing was found here. Maybe try a search?', 'fw'); ?></p>

                        <?php get_search_form(); ?>
                    </div> <!-- end container-404 -->
                </div>
            </div> 
        </div> 
    </div> <!-- end main-content -->
    <?php get_footer(); ?>