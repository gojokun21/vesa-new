<section class="review_sec py_100">
    <div class="container container_xxl">
        <?php if (have_rows('reviews', 'option')): ?>
        <?php while (have_rows('reviews', 'option')): the_row(); ?>
        <h2 class="sec_title text-center"><?php the_sub_field('section_title'); ?></h2>
        <?php endwhile; ?>
        <?php endif; ?>
        <div class="row justify-content-center mb_40">
            <div class="col-lg-11 col-xl-10">
                <div class="owl-carousel review_slider">
                    <?php if (have_rows('reviews', 'option')): ?>
                        <?php while (have_rows('reviews', 'option')): the_row(); ?>
                            <?php if (have_rows('clients_reviews', 'option')): ?>
                                <?php while (have_rows('clients_reviews', 'option')): the_row(); ?>
                                    <div class="text-center">
                                        <p class="fs_24 c_secondary mb_40">
                                            <?php the_sub_field('content'); ?>
                                        </p>
                                        <div class="fs_20 text-secondary">
                                            <?php
                                            $number_of_stars = get_sub_field('rating');
                                            for ($i = 0; $i < $number_of_stars; $i++): ?>
                                                <i class="fa-solid fa-star c_primary"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="mb_60">
            <div class="owl-carousel client_slider">
                <?php if (have_rows('reviews', 'option')): ?>
                    <?php while (have_rows('reviews', 'option')): the_row(); ?>
                        <?php if (have_rows('clients_reviews', 'option')): ?>
                            <?php while (have_rows('clients_reviews', 'option')): the_row(); ?>
                                <div class="client_infoCard">
                                    <div class="client_imgBox">
                                        <img class="client_img"
                                             src="<?php the_sub_field('image_profile'); ?>"
                                             alt="client">
                                    </div>
                                    <div class="client_info">
                                        <div class="client_name"><?php the_sub_field('name_profile'); ?></div>
                                        <div class="client_from"><?php the_sub_field('country_profile'); ?></div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php if (have_rows('reviews', 'option')): ?>
            <?php while (have_rows('reviews', 'option')): the_row(); ?>
                <?php if (have_rows('review_button')): ?>
                    <?php while (have_rows('review_button')): the_row(); ?>
                        <div class="text-center">
                            <a class="btn btn_md rounded-pill btn_primary sec_actBtn"
                               href="<?php the_sub_field('link_button'); ?>">
                                <?php the_sub_field('name_button'); ?>
                                <i class="fa-solid fa-arrow-right rotate_45 ms-1"></i>
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>