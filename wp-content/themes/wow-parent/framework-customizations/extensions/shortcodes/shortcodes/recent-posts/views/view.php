<?php
if (!defined('FW')) {
    die('Forbidden');

    /**
     * @var array $atts
     */
}

$term_id = (int) $atts['category'];


if ($term_id == 0) {
    $args = array(
        'posts_per_page' => 3,
        'post_type' => 'post',
        'orderby' => 'date'
    );
} else {
    $args = array(
        'posts_per_page' => 3,
        'post_type' => 'post',
        'orderby' => 'date',
        'tax_query' => array(
            array(
                'taxonomy' => 'category',
                'field' => 'id',
                'terms' => $term_id
            )
        )
    );
}

$query = new WP_Query($args);
?>

<div class="postlist <?php echo  $atts['class']; ?> " >

    <?php if ($query->have_posts()) : ?>

        <?php
        // Start the Loop.
        while ($query->have_posts()) : $query->the_post();
            ?>

            <div class="col-md-4">
                <div class="recent-blog">
                    <header class="entry-header"> 
                        <?php if (has_post_thumbnail() && !post_password_required()) :
                            ?>
                            <figure class="entry-thumbnail">
                                <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
                                    <?php the_post_thumbnail('recent'); ?>
                                </a>
                                <div class="post-date colorsbg blog-date">
                                    <span class="day"><?php the_time('j') ?></span>
                                    <span class="month"><?php the_time('M') ?></span>
                                    <span class="year"><?php the_time('y') ?></span>
                                </div>

                            </figure>
                        <?php endif;
                        ?>
                        <h3 class="blog-heading">
                            <a href="<?php the_permalink(); ?>" rel="bookmark"><?php echo substr(get_the_title(), 0, 25); ?> ...</a>
                        </h3>
                    </header> <!-- end entry-header -->

                    <!-- Article content -->
                    <div class="entry-content">
                        <?php
                        echo substr(get_the_excerpt(), 0, 150);
                        ?>
                    </div> <!-- end entry-content <-->
                    <div class="recent-read-more">
                        <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-md btn">Read More</a>
                    </div>
                </div>
            </div>
            <?php
        endwhile;

    else :
        // If no content, include the "No posts found" template.
        get_template_part('content', 'none');

    endif;
    ?>

</div>
<?php wp_reset_query(); ?>