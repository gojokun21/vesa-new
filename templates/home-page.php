<?php

/*
  * Template name: Home Page
  * */

get_header();
?>

<!-- ....... start hero section ....... -->
<section class="hero_sec">
    <div class="container container_xxl">
        <div class="owl-carousel hero_slider">
            <?php if (have_rows('slide')) : ?>
                <?php while (have_rows('slide')) : the_row(); ?>
                    <div class="hero_contentBox"
                         style="background-image: url('<?php the_sub_field('image_slide'); ?>');">
                        <div class="hero_content">
                            <div class="fs_20 fw-bold c_primary"><?php the_sub_field('category_slide'); ?></div>
                            <h2 class="fs_60 fw-bold mb_20"><?php the_sub_field('title_slide'); ?></h2>
                            <p class="fs_24 mb_120"><?php
                                $description = get_sub_field('description_slide');
                                echo wp_trim_words($description, 40, '...'); // Limitează la 3 cuvinte și adaugă '...' la final
                                ?></p>
                            <div class="row gy-3">
                                <div class="col-sm-6">
                                    <?php if (have_rows('slide_buttons')): ?>
                                        <?php while (have_rows('slide_buttons')): the_row(); ?>
                                            <?php if (have_rows('book_button')): ?>
                                                <?php while (have_rows('book_button')): the_row(); ?>
                                                    <a class="btn btn_md_slide w-100 rounded-pill btn_primary"
                                                       href="<?php the_sub_field('link_button'); ?>">
                                                        <?php the_sub_field('name_button'); ?><i
                                                                class="fa-solid fa-arrow-right rotate_45 ms-1"></i>
                                                    </a>
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="col-sm-6">
                                    <?php if (have_rows('slide_buttons')): ?>
                                        <?php while (have_rows('slide_buttons')): the_row(); ?>
                                            <?php if (have_rows('service_button')): ?>
                                                <?php while (have_rows('service_button')): the_row(); ?>
                                                    <a class="btn btn_md_slide w-100 rounded-pill btn_light"
                                                       href="<?php the_sub_field('link_button'); ?>">
                                                        <?php the_sub_field('name_button'); ?>
                                                    </a>
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- ....... end hero section ....... -->


<section class="py_100">
    <div class="container container_xxl">
        <?php if (have_rows('title_sections')): ?>
            <?php while (have_rows('title_sections')): the_row(); ?>
                <h2 class="sec_title text-center"><?php the_sub_field('service_title'); ?></h2>
            <?php endwhile; ?>
        <?php endif; ?>
        <div class="row g_40 mb_60">
            <?php
            $args = array(
                'post_type' => 'service',
                'posts_per_page' => 6,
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
        <div class="text-center">
            <?php if (have_rows('home_buttons')): ?>
                <?php while (have_rows('home_buttons')): the_row(); ?>
                    <?php if (have_rows('service_button')): ?>
                        <?php while (have_rows('service_button')): the_row(); ?>
                            <a class="btn btn_md rounded-pill btn_primary sec_actBtn"
                               href="<?php the_sub_field('link'); ?>"><?php the_sub_field('name'); ?> <i
                                        class="fa-solid fa-arrow-right rotate_45 ms-1"></i></a>
                        <?php endwhile; ?>
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section>
    <div class="container container_xxl">
        <?php if (have_rows('about_us')) : ?>
            <?php while (have_rows('about_us')) : the_row(); ?>
                <div class="py_100 px_50 bg_light rounded_60">
                    <?php if (have_rows('title_sections')): ?>
                        <?php while (have_rows('title_sections')): the_row(); ?>
                            <h2 class="sec_title text-center"><?php the_sub_field('about_title'); ?></h2>
                        <?php endwhile; ?>
                    <?php endif; ?>
                    <div class="row g_50 align-items-center mb_60">
                        <div class="col-lg-6">
                            <img src="<?php the_sub_field('image_page'); ?>" alt="" class="img-fluid w-100 rounded_30">
                        </div>
                        <div class="col-lg-6">
                            <h3 class="fs_36 fw-semibold mb-2"><?php the_sub_field('title_about'); ?></h3>
                            <p class="fs_18 fw-light lh-lg"><?php the_sub_field('description_about'); ?></p>
                        </div>
                    </div>
                    <?php if (have_rows('about_button')) : ?>
                        <?php while (have_rows('about_button')) : the_row(); ?>
                            <div class="text-center">
                                <a class="btn btn_md rounded-pill btn_primary sec_actBtn"
                                   href="<?php the_sub_field('link_button'); ?>"><?php the_sub_field('title_button'); ?>
                                    <i class="fa-solid fa-arrow-right rotate_45 ms-1"></i></a>
                            </div>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <p>No messages found.</p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No messages found.</p>
        <?php endif; ?>
    </div>
</section>

<section class="py_100">
    <div class="container container_xxl">
        <?php if (have_rows('title_sections')): ?>
            <?php while (have_rows('title_sections')): the_row(); ?>
                <h2 class="sec_title text-center"><?php the_sub_field('last_news_title'); ?></h2>
            <?php endwhile; ?>
        <?php endif; ?>
        <div class="row g_40 mb_60">
            <?php
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 6,
            );

            $query = new WP_Query($args);

            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post();
                    ?>
                    <div class="col-sm-6 col-lg-4">
                        <a class="post_card" href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <img class="post_img" src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>"
                                     alt="<?php the_title_attribute(); ?>">
                            <?php else : ?>
                                <img class="post_img"
                                     src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/default.jpg"
                                     alt="default post">
                            <?php endif; ?>
                            <h3 class="post_title"><?php the_title(); ?></h3>
                            <p class="post_desc"><?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?></p>
                        </a>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <p><?php _e('No posts found.'); ?></p>
            <?php
            endif;
            ?>
        </div>
        <div class="text-center">
            <?php if (have_rows('home_buttons')): ?>
                <?php while (have_rows('home_buttons')): the_row(); ?>
                    <?php if (have_rows('last_news_button')): ?>
                        <?php while (have_rows('last_news_button')): the_row(); ?>
                            <a class="btn btn_md rounded-pill btn_primary sec_actBtn"
                               href="<?php the_sub_field('link'); ?>"><?php the_sub_field('name'); ?> <i
                                        class="fa-solid fa-arrow-right rotate_45 ms-1"></i></a>
                        <?php endwhile; ?>
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/testimonials'); ?>

<section class="py_100 bg_dark text-white" id="book_an_appointment">
    <div class="container">
        <?php if (have_rows('title_sections')): ?>
            <?php while (have_rows('title_sections')): the_row(); ?>
                <h2 class="sec_title text-center c_white mb_100 pt-3"><?php the_sub_field('book_service_title'); ?></h2>
            <?php endwhile; ?>
        <?php endif; ?>
        <div class="row g_50">
            <div class="col-md-12 col-lg-4">
                <form action="#" autocomplete="off">
                    <div class="form_box">
                        <?php if (have_rows('title_section', 'options')): ?>
                            <?php while (have_rows('title_section', 'options')): the_row(); ?>
                                <h3 class="fs_36 fw-normal mb_60"><?php the_sub_field('title'); ?></h3>
                            <?php endwhile; ?>
                        <?php endif; ?>
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="username" placeholder="Username">
                                <label for="username">First/last Name*</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="tel" class="form-control" id="phone" placeholder="Phone">
                                <label for="phone">Phone*</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" placeholder="name@example.com">
                                <label for="email">Email</label>
                            </div>
                        </div>
                        <div class="mb_60">
                            <div class="form-floating">
                                <textarea type="text" class="form-control" id="description"
                                          placeholder="How can  we help you?" rows="3"></textarea>
                                <label for="description">How can we help you?</label>
                            </div>
                        </div>
                        <div>
                            <?php if (have_rows('button_contact', 'options')): ?>
                                <?php while (have_rows('button_contact', 'options')): the_row(); ?>
                                    <button class="btn btn_md btn-light w-100" type="button"><?php the_sub_field('name_button'); ?>
                                    </button>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-6 col-lg-4">
                <?php if (have_rows('contact_information')) : ?>
                    <?php while (have_rows('contact_information')) : the_row(); ?>
                        <div class="px-lg-4">
                            <h3 class="fs_36 fw-normal mb_60"><?php the_sub_field('contact_title'); ?></h3>
                            <ul class="info_list">
                                <li>
                                    <div class="info_icon">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>
                                    <div>
                                        <div class="info_title"><?php the_sub_field('title_location'); ?></div>
                                        <?php if (have_rows('description_location')) : ?>
                                            <?php while (have_rows('description_location')) : the_row(); ?>
                                                <div class="info_desc">
                                                    <a href="<?php the_sub_field('link') ?>"
                                                       target="_blank"><?php the_sub_field('country_name') ?></a>
                                                </div>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </div>
                                </li>
                                <li>
                                    <?php if (have_rows('call_us')) : ?>
                                        <?php while (have_rows('call_us')) : the_row(); ?>
                                            <div class="info_icon">
                                                <i class="fa-solid fa-phone"></i>
                                            </div>
                                            <div>
                                                <div class="info_title"><?php the_sub_field('title_call'); ?></div>
                                                <div class="info_desc">
                                                    <a href="<?php the_sub_field('link_phone'); ?>"
                                                       target="_blank"><?php the_sub_field('phone_number'); ?></a>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </li>
                                <li>
                                    <div class="info_icon">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>
                                    <div>
                                        <?php if (have_rows('mail_us')): ?>
                                            <?php while (have_rows('mail_us')): the_row(); ?>
                                                <div class="info_title"><?php the_sub_field('title_mail'); ?></div>
                                                <div class="info_desc">
                                                    <a href="<?php the_sub_field('link_mail'); ?>"
                                                       target="_blank"><?php the_sub_field('name_mail'); ?></a>
                                                </div>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <div class="col-md-6 col-lg-4">
                <div>
                    <?php if (have_rows('working_hours')): ?>
                        <?php while (have_rows('working_hours')): the_row(); ?>
                            <h3 class="fs_36 fw-normal mb_60"><?php the_sub_field('title_working'); ?></h3>
                            <table class="table table-borderless table_schedule mb_40">
                            <?php if (have_rows('program')): ?>
                                <?php while (have_rows('program')): the_row(); ?>
                                    <tr>
                                        <td><?php the_sub_field('days_week'); ?></td>
                                        <td><?php the_sub_field('program_week'); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                </table>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <?php if (have_rows('follow_us')): ?>
                        <?php while (have_rows('follow_us')): the_row(); ?>
                            <h3 class="fs_36 fw-normal mb_20"><?php the_sub_field('follow_title'); ?></h3>
                            <ul class="social_nav fs_36">
                                <li>
                                    <a href="<?php the_sub_field('link_facebook'); ?>" target="_blank">
                                        <i class="fa-brands fa-facebook"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php the_sub_field('link_instagram'); ?>" target="_blank">
                                        <i class="fa-brands fa-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (have_rows('map')): ?>
    <?php while (have_rows('map')): the_row(); ?>
        <section class="map_sec">
            <?php the_sub_field('frame_map'); ?>
        </section>
    <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>
