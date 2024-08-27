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
            <div class="col-md-6">
                <div class="title-service text-center">
                    <h1><?php the_title(); ?></h1>
                </div>
                <div class="service-content">
                    <?php
                    the_content();
                    ?>
                </div>
            </div>
            <div class="col-md-6">
                <?php
                if ( has_post_thumbnail() ) {
                    the_post_thumbnail( 'large', array( 'class' => 'single-image' ) );
                }
                ?>
            </div>
        </div>
    </div>

   <?php get_template_part('template-parts/contact'); ?>

<?php get_footer(); ?>