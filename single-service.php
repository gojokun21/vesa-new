<?php get_header(); ?>

    <section class="background-image">
        <div class="header-image">
            <?php if (have_rows('reviews', 'option')): ?>
                <?php while (have_rows('reviews', 'option')): the_row(); ?>
                    <img src="<?php the_sub_field('background_image'); ?>"
                         alt="Our Services" class="img-fluid">
                <?php endwhile; ?>
            <?php endif; ?>
            <div class="image-text">
                <h1><?php the_title(); ?></h1>
                <p>Home page
                    <svg class="svg-class" width="11" height="8" viewBox="0 0 11 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.3536 4.35355C10.5488 4.15829 10.5488 3.84171 10.3536 3.64645L7.17157 0.464466C6.97631 0.269204 6.65973 0.269204 6.46447 0.464466C6.2692 0.659728 6.2692 0.976311 6.46447 1.17157L9.29289 4L6.46447 6.82843C6.2692 7.02369 6.2692 7.34027 6.46447 7.53553C6.65973 7.7308 6.97631 7.7308 7.17157 7.53553L10.3536 4.35355ZM0 4.5H10V3.5H0V4.5Z"
                              fill="white"/>
                    </svg>
                    <span><?php the_title(); ?></span></p>
            </div>
        </div>
    </section>

    <div class="container container_xxl margin-100">
        <div class="row">
            <div class="col-lg-6 col-md-12 order-md-1 order-2">
                <div class="title-service text-center">
                    <h1><?php the_title(); ?></h1>
                </div>
                <div class="service-content">
                    <?php the_content(); ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 order-md-2 order-1 text-center">
                <?php
                if (has_post_thumbnail()) {
                    the_post_thumbnail('large', array('class' => 'single-image img-fluid'));
                }
                ?>
            </div>
        </div>
    </div>

   <?php get_template_part('template-parts/contact'); ?>

<?php get_footer(); ?>