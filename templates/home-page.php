<?php

/*
  * Template name: Home Page
  * */

get_header();
?>

<section class="hero_sec">
    <div class="container container_xxl">
        <div class="owl-carousel hero_slider">
            <?php
            $args = array(
                'post_type' => 'service',
                'posts_per_page' => 3,
            );
            $service_query = new WP_Query($args);

            if ($service_query->have_posts()) :
                while ($service_query->have_posts()) : $service_query->the_post();
                    ?>
                    <div>
                        <div class="hero_contentBox"
                             style="background-image: url(<?php echo get_the_post_thumbnail_url(); ?>);">
                            <div class="hero_content">
                                <?php
                                $categories = get_the_category();
                                if ( ! empty( $categories ) ) {
                                    echo '<div class="fs_20 fw-bold c_primary">' . esc_html( $categories[0]->name ) . '</div>';
                                }
                                ?>
                                <h2 class="fs_60 fw-bold mb_20"><?php the_title(); ?></h2>
                                <p class="fs_24"><?php the_content(); ?></p>
                                <div class="row gy-3">
                                    <div class="col-sm-6">
                                        <a class="btn btn_md w-100 rounded-pill btn_primary"
                                           href="#book_an_appointment">
                                            BOOK AN APPOINTMENT <i class="fa-solid fa-arrow-right rotate_45 ms-1"></i>
                                        </a>
                                    </div>
                                    <div class="col-sm-6">
                                        <a class="btn btn_md w-100 rounded-pill btn_light"
                                           href="<?php the_permalink(); ?>">VIEW SERVICES</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<section class="py_100">
    <div class="container container_xxl">
        <h2 class="sec_title text-center">Our <span class="c_primary">Services</span></h2>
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
            <a class="btn btn_md rounded-pill btn_primary sec_actBtn" href="/services">Learn More <i
                        class="fa-solid fa-arrow-right rotate_45 ms-1"></i></a>
        </div>
    </div>
</section>

<section>
    <div class="container container_xxl">
        <div class="py_100 px_50 bg_light rounded_60">
            <h2 class="sec_title text-center">About <span class="c_primary">Us</span></h2>
            <div class="row g_50 align-items-center mb_60">
                <div class="col-lg-6">
                    <!-- Imaginea este statică, o poți modifica dacă dorești să o preiei din pagina About -->
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/home/about_us.jpg" alt=""
                         class="img-fluid w-100 rounded_30">
                </div>
                <div class="col-lg-6">
                    <?php
                    $about_page_id = 33;
                    $about_page = get_post($about_page_id);

                    if ($about_page) {
                        if (have_rows('about', $about_page_id)) {
                            while (have_rows('about', $about_page_id)) {
                                the_row();
                                echo '<h2 class="fs_36 fw-normal mb_60">' . get_sub_field('about_title') . '</h2>';
                            }
                        }
                        echo '<p class="fs_18 fw-light lh-lg">' . wp_kses_post($about_page->post_content) . '</p>';
                    }
                    ?>
                </div>
            </div>
            <div class="text-center">
                <a class="btn btn_md rounded-pill btn_primary sec_actBtn"
                   href="<?php echo get_permalink($about_page_id); ?>">Learn More <i
                            class="fa-solid fa-arrow-right rotate_45 ms-1"></i></a>
            </div>
        </div>
    </div>
</section>

<section class="py_100">
    <div class="container container_xxl">
        <h2 class="sec_title text-center">Last <span class="c_primary">News</span></h2>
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
            <a class="btn btn_md rounded-pill btn_primary sec_actBtn" href="/blogs">Learn More <i
                        class="fa-solid fa-arrow-right rotate_45 ms-1"></i></a>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/testimonials'); ?>

<section class="py_100 bg_dark text-white" id="book_an_appointment">
    <div class="container">
        <h2 class="sec_title text-center c_white mb_100 pt-3">Book <span class="c_primary">a service</span></h2>

        <div class="row g_50">
            <div class="col-md-12 col-lg-4">
                <form action="#" autocomplete="off">
                    <div class="form_box">
                        <h3 class="fs_36 fw-normal mb_60">Book an appointment</h3>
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
                            <button class="btn btn_md btn-light w-100" type="button">Book an appointment now!</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="px-lg-4">
                    <h3 class="fs_36 fw-normal mb_60">Contact information</h3>
                    <ul class="info_list">
                        <li>
                            <div class="info_icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <div class="info_title">Find Location</div>
                                <div class="info_desc">
                                    <a href="http://maps.google.com/?q=California, USA" target="_blank">California,
                                        USA</a>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="info_icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <div class="info_title">Call Us</div>
                                <div class="info_desc">
                                    <a href="tel:(***)***-******" target="_blank">(***)***-******</a>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="info_icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <div class="info_title">Mail Us</div>
                                <div class="info_desc">
                                    <a href="mailto:logo@carservices.com" target="_blank">logo@carservices.com</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div>
                    <h3 class="fs_36 fw-normal mb_60">Working Hours</h3>
                    <table class="table table-borderless table_schedule mb_40">
                        <tr>
                            <td>Monday</td>
                            <td>07.00 - 18.00</td>
                        </tr>
                        <tr>
                            <td>Tuesday</td>
                            <td>07.00 - 18.00</td>
                        </tr>
                        <tr>
                            <td>Wednesday</td>
                            <td>07.00 - 18.00</td>
                        </tr>
                        <tr>
                            <td>Thursday</td>
                            <td>07.00 - 18.00</td>
                        </tr>
                        <tr>
                            <td>Friday</td>
                            <td>07.00 - 18.00</td>
                        </tr>
                        <tr>
                            <td>Saturday</td>
                            <td>07.00 - 18.00</td>
                        </tr>
                    </table>

                    <h3 class="fs_36 fw-normal mb_20">Follow Us</h3>
                    <ul class="social_nav fs_36">
                        <li>
                            <a href="#" target="_blank">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" target="_blank">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="map_sec">
    <iframe class="map"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6511980.130429061!2d-124.59210174550275!3d37.16036014148868!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808fb9fe5f285e3d%3A0x8b5109a227086f55!2sCalifornia%2C%20USA!5e0!3m2!1sen!2sbd!4v1724278957815!5m2!1sen!2sbd"
            style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>

<?php get_footer(); ?>
