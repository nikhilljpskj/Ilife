<?php
if (!defined('FW')) {
    die('Forbidden');
}
get_header();

global $post;
$options = fw_get_db_post_option($post->ID, fw()->extensions->get('events')->get_event_option_id());
?>

<div class="blog-hero-bg">
    <div class="blog-hero">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 col-sm-offset-2">
                    <h1 class="text-center  white-text"><?php the_title(); ?></h1>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <div id="main-content" class="main-content event-single">
                <div id="primary" class="content-area">
                    <div id="content" class="site-content" role="main">
                        <?php
                        // Start the Loop.
                        while (have_posts()) : the_post();
                            ?>

                            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                                <!-- additional information about event -->
                                <hr class="before-hr"/>
                                <?php foreach ($options['event_children'] as $key => $row) : ?>
                                    <?php if (empty($row['event_date_range']['from']) or empty($row['event_date_range']['to'])) : ?>
                                        <?php continue; ?>
                                    <?php endif; ?>

                                    <div class="details-event-button">
                                        <button class="btn-primary btn-sm" data-uri="<?php
                                        echo add_query_arg(array(
                                            'row_id' => $key,
                                            'calendar' => 'google'
                                                ), fw_current_url());
                                        ?>" type="button"><?php _e('Google Calendar', 'fw')
                                        ?></button>
                                        <button class="btn-primary btn-sm" data-uri="<?php
                                        echo add_query_arg(array(
                                            'row_id' => $key,
                                            'calendar' => 'ical'
                                                ), fw_current_url());
                                        ?>" type="button"><?php _e('Ical Export', 'fw')
                                        ?></button>
                                    </div>
                                    <ul class="details-event">
                                        <li><b><?php _e('Start', 'fw') ?>
                                                :</b> <?php echo  $row['event_date_range']['from']; ?></li>
                                        <li><b><?php _e('End', 'fw') ?>
                                                :</b> <?php echo  $row['event_date_range']['to']; ?></li>

                                        <?php if (empty($row['event-user']) === false) : ?>
                                            <li>
                                                <b><?php _e('Speakers', 'fw') ?>:</b>
                                                <?php foreach ($row['event-user'] as $user_id) : ?>
                                                    <?php $user_info = get_userdata($user_id); ?>
                                                    <?php echo esc_html($user_info->display_name); ?>
                                                    <?php echo( $user_id !== end($row['event-user']) ? ', ' : '' ); ?>
                                                <?php endforeach; ?>
                                            </li>
                                        <?php endif; ?>

                                    </ul>
                                    <hr class="after-hr"/>
                                <?php endforeach; ?>
                                <!-- .additional information about event -->

                                <!-- call map shortcode -->
                                <div class="event-map">
                                    <?php echo fw_ext_events_render_map() ?>
                                </div>
                                <!-- .call map shortcode -->

                                <div class="entry-content evcent">
                                    <?php the_content(); ?>
                                </div>

                            </article>

                            <?php
                        // If comments are open or we have at least one comment, load up the comment template.

                        endwhile;
                        ?>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
get_footer();
