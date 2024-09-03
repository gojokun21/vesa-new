<?php

/*
  * Template name: Our Services Template
  * */

get_header();
?>

<section class="background-image">
    <div class="header-image">
        <?php if (have_rows('background_service')): ?>
        <?php while (have_rows('background_service')): the_row(); ?>
        <img src="<?php the_sub_field('header_image'); ?>"
             alt="Our Services" class="img-fluid">
        <?php endwhile; ?>
        <?php endif; ?>
        <div class="image-text">
            <h1><?php the_title(); ?></h1>
            <p>
                <?php
                $referer_url = wp_get_referer();
                if ($referer_url) {
                    $referer_id = url_to_postid($referer_url);
                    if ($referer_id) {
                        $referer_post = get_post($referer_id);
                        if ($referer_post) {
                            echo esc_html($referer_post->post_title);
                        }
                    }
                }
                ?>
                <svg class="svg-class" width="11" height="8" viewBox="0 0 11 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.3536 4.35355C10.5488 4.15829 10.5488 3.84171 10.3536 3.64645L7.17157 0.464466C6.97631 0.269204 6.65973 0.269204 6.46447 0.464466C6.2692 0.659728 6.2692 0.976311 6.46447 1.17157L9.29289 4L6.46447 6.82843C6.2692 7.02369 6.2692 7.34027 6.46447 7.53553C6.65973 7.7308 6.97631 7.7308 7.17157 7.53553L10.3536 4.35355ZM0 4.5H10V3.5H0V4.5Z"
                          fill="white"/>
                </svg>
                <span><?php the_title(); ?></span>
            </p>
        </div>
    </div>

</section>

<section class="messages">
    <div class="message-section">
        <?php if (have_rows('messages')): ?>
            <?php while (have_rows('messages')): the_row(); ?>
                <h2><?php the_sub_field('title_service'); ?></h2>
                <p><?php the_sub_field('description_service'); ?></p>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No messages found.</p>
        <?php endif; ?>
    </div>
</section>

<section class="py_20">
    <div class="container container_xxl">
        <div class="row g_40 mb_60">
            <?php
            $args = array(
                'post_type' => 'service',
                'posts_per_page' => -1,
            );
            $service_query = new WP_Query($args);

            if ($service_query->have_posts()) :
                while ($service_query->have_posts()) : $service_query->the_post();
                    ?>
                    <div class="col-sm-6 col-lg-4">
                        <a class="service_card" href="<?php the_permalink(); ?>">
                            <img class="service_img" src="<?php echo get_the_post_thumbnail_url(); ?>"
                                 alt="<?php the_title(); ?>">
                            <div class="service_title"><?php the_title(); ?></div>
                        </a>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/contact'); ?>


<?php get_footer(); ?>
