<?php get_header(); ?>

    <section class="background-image">
        <div class="header-image">
            <img src="https://www.seat.ps/content/dam/public/seat-website/seat-cars/car-maintenance/article-single-image-maintenance/seat-services-and-repair-maintenance.jpg" alt="Our Services" class="img-fluid">
        </div>
        <div class="image-text">
            <h1><?php the_title(); ?></h1>
            <p>Home page - <span><?php the_title(); ?></span></p>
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