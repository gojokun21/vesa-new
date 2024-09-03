<?php

/*
  * Template name: About Template
  * */

get_header();
?>


<section class="background-image">
    <div class="header-image">
        <?php if (have_rows('background_image')): ?>
            <?php while (have_rows('background_image')): the_row(); ?>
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

<section class="about-us">
    <div class="container container_xxl margin-100">
        <div class="text-about">
            <?php if (have_rows('about')): ?>
                <?php while (have_rows('about')): the_row(); ?>
                    <h2 class="fs_36 fw-normal mb_60"><?php the_sub_field('about_title'); ?></h2>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No messages found.</p>
            <?php endif; ?>
        </div>
        <div class="margin-100">
            <div class="row vertical-line-container">
                <div class="col-md-6">
                    <div class="about-info">
                        <?php the_content(); ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <?php if (have_rows('presentation_image')): ?>
                        <?php while (have_rows('presentation_image')): the_row(); ?>
                            <img src="<?php the_sub_field('image'); ?>"
                                 alt="Our Services" class="single-image-about">
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="about-statistics">
    <div class="container container_xxl margin-100">
        <div class="text-statistics">
            <?php if (have_rows('about')): ?>
                <?php while (have_rows('about')): the_row(); ?>
                    <h2 class="fs_36 fw-medium mb_60"><?php the_sub_field('title_statistics'); ?></h2>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No messages found.</p>
            <?php endif; ?>
        </div>
        <div class="description-statistics">
            <?php if (have_rows('about')): ?>
                <?php while (have_rows('about')): the_row(); ?>
                    <p><?php the_sub_field('description_statistics'); ?></p>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No messages found.</p>
            <?php endif; ?>
        </div>
        <div class="data-statistics">
            <div class="row">
                <?php if (have_rows('statistics')): ?>
                    <?php while (have_rows('statistics')): the_row(); ?>
                        <div class="col-md-3 col-sm-6 col-12 mb-4">
                            <div class="about-data text-center">
                                <div class="number-statistics"><?php the_sub_field('number_info'); ?></div>
                                <div class="text-about-statistic"><?php the_sub_field('text_info'); ?></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<section class="experts">
    <div class="container container_xxl margin-100">
        <div class="text-statistics text-center">
            <h2 class="fs_36 fw-normal mb_60">Meet your Experts</h2>
        </div>
        <div class="description-experts mb-4">
            <p>All members of the Service Car team are highly qualified professionals who love their work and are able
                to work with people.
            </p>
        </div>
        <div class="row margin-40">
            <?php if (have_rows('staff')): ?>
                <?php while (have_rows('staff')): the_row(); ?>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-3 mb-4 d-flex justify-content-center">
                        <div class="card-expert text-center">
                            <img src="<?php the_sub_field('member_image'); ?>"
                                 class="card-img-top" alt="<?php the_sub_field('name_member'); ?>">
                            <div class="card-body">
                                <p class="card-text-expert"><?php the_sub_field('name_member'); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>








<?php get_template_part('template-parts/contact'); ?>


<?php get_footer(); ?>
