<?php

/*
  * Template name: Contact Template
  * */

get_header();
?>

<section class="background-image">
    <div class="header-image">
        <?php if (have_rows('background_image')): ?>
            <?php while (have_rows('background_image')): the_row(); ?>
                <img src="<?php the_sub_field('image'); ?>"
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

<section class="message">
    <div class="message-contact">
        <?php if (have_rows('information')): ?>
            <?php while (have_rows('information')): the_row(); ?>
                <h2 class="sec_title text-center fw-normal"><?php the_sub_field('title_text'); ?></h2>
                <p class="fs_28 c_secondary mb_40 fw-normal"><?php the_sub_field('description_text'); ?></p>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<section>
    <div class="container container_xxl">
        <div class="row g-0">
            <div class="col-md-8">
                <div class="map-container position-relative">
                    <?php if (have_rows('contact_information')): ?>
                        <?php while (have_rows('contact_information')): the_row(); ?>
                            <iframe
                                    src="<?php the_sub_field('map'); ?>"
                                    width="100%"
                                    height="100%"
                                    style="border:0;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        <?php endwhile; ?>
                    <?php endif; ?>
                    <!--                    <div class="map-overlay position-absolute top-50 start-50 translate-middle bg-dark text-white p-3">-->
                    <!--                        <h6><i class="bi bi-geo-alt-fill"></i> California, USA</h6>-->
                    <!--                        <p>-->
                    <!--                            <strong>Working hours</strong><br>-->
                    <!--                            Mon-Fri: 08:00am - 06:00pm<br>-->
                    <!--                            Saturday: 09:00am - 04:00pm<br>-->
                    <!--                            Sunday: Closed-->
                    <!--                        </p>-->
                    <!--                        <p><i class="bi bi-telephone-fill"></i> (***) ***-*****</p>-->
                    <!--                    </div>-->
                </div>
            </div>

            <!-- Contact Form Section -->
            <div class="col-md-4">
                <div class="bg-custom text-white p-4 h-100">
                    <div class="px-lg-4">
                        <?php if (have_rows('contact_information')): ?>
                            <?php while (have_rows('contact_information')): the_row(); ?>
                                <h3 class="fs_36 fw-normal mb_60 after-contact"><?php the_sub_field('title_contact'); ?></h3>
                            <?php endwhile; ?>
                        <?php endif; ?>
                        <ul class="info_list">
                            <li>
                                <div class="info_icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <?php if (have_rows('contact_information')): ?>
                                        <?php while (have_rows('contact_information')): the_row(); ?>
                                            <div class="info_title"><?php the_sub_field('find_location'); ?></div>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                    <div class="info_desc">
                                        <?php if (have_rows('contact_information')): ?>
                                            <?php while (have_rows('contact_information')): the_row(); ?>
                                                <?php if (have_rows('country')): ?>
                                                    <?php while (have_rows('country')): the_row(); ?>
                                                        <a href="<?php the_sub_field('country_link'); ?>"
                                                           target="_blank"
                                                           class="text-white"><?php the_sub_field('country_name'); ?></a>
                                                    <?php endwhile; ?>
                                                <?php endif; ?>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="info_icon">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div>
                                    <?php if (have_rows('contact_information')): ?>
                                    <?php while (have_rows('contact_information')):
                                    the_row(); ?>
                                    <div class="info_title"><?php the_sub_field('call_us_title'); ?></div>
                                    <?php if (have_rows('call_us')): ?>
                                        <?php while (have_rows('call_us')): the_row(); ?>
                                            <div class="info_desc">
                                                <a href="<?php the_sub_field('link_phone'); ?>" target="_blank"
                                                   class="text-white"><?php the_sub_field('number_phone'); ?></a>
                                            </div>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </div>
                            </li>
                            <li>
                                <div class="info_icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div>
                                    <?php if (have_rows('mail')): ?>
                                        <?php while (have_rows('mail')): the_row(); ?>
                                            <div class="info_title"><?php the_sub_field('mail_section'); ?></div>
                                            <div class="info_desc">
                                                <a href="<?php the_sub_field('link_address'); ?>" target="_blank"
                                                   class="text-white"><?php the_sub_field('mail_address'); ?></a>
                                            </div>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                    <?php endwhile; ?>
                                    <?php endif; ?>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="row contact-form">
        <!-- Do You Have Some Questions -->
        <div class="col-md-4 form-section">
            <?php if (have_rows('question_section')): ?>
                <?php while (have_rows('question_section')): the_row(); ?>
                    <h3 class="fs_36 fw-normal mb_30 text-dark"><?php the_sub_field('title'); ?></h3>
                    <p class="text-dark letter-text"><?php the_sub_field('description'); ?></p>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        <!-- Book an Appointment Form Section -->
        <div id="custom-form-container" class="col-md-4 form-section">
            <div>
                <form action="#" autocomplete="off">
                    <div class="form_box">
                        <?php if (have_rows('title_section', 'options')): ?>
                            <?php while (have_rows('title_section', 'options')): the_row(); ?>
                                <h3 class="fs_36 fw-normal mb_60 text-dark"><?php the_sub_field('title'); ?></h3>
                            <?php endwhile; ?>
                        <?php endif; ?>
                        <div class="mb-3">
                            <div class="form-floating custom-floating">
                                <input type="text" class="form-control text-dark letter-text custom-input" id="username"
                                       placeholder="First/last Name*">
                                <label for="username" class="text-dark custom-label"></label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-floating custom-floating">
                                <input type="tel" class="form-control text-dark letter-text custom-input" id="phone"
                                       placeholder="Phone*">
                                <label for="phone" class="text-dark custom-label"></label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-floating custom-floating">
                                <input type="email" class="form-control text-dark letter-text custom-input" id="email"
                                       placeholder="Email">
                                <label for="email" class="text-dark custom-label"></label>
                            </div>
                        </div>
                        <div class="mb_60">
                            <div class="form-floating custom-floating">
                                <textarea class="form-control text-dark letter-text custom-input" id="description"
                                          placeholder="How can we help you?" rows="3"></textarea>
                                <label for="description" class="text-dark custom-label"></label>
                            </div>
                        </div>
                        <div>
                            <?php if (have_rows('button_contact', 'options')): ?>
                                <?php while (have_rows('button_contact', 'options')): the_row(); ?>
                                    <button class="btn btn_md btn-dark w-100 custom-button"
                                            type="button"><?php the_sub_field('name_button'); ?>
                                    </button>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Working Hours Section -->
        <div class="col-md-4 form-section">
            <div>
                <?php if (have_rows('working_hours')): ?>
                    <?php while (have_rows('working_hours')): the_row(); ?>
                        <h3 class="fs_36 fw-normal mb_60 text-dark"><?php the_sub_field('title_working_hours'); ?></h3>
                        <table class="table table-borderless table_schedule mb_40">
                            <?php if (have_rows('days_program')): ?>
                                <?php while (have_rows('days_program')): the_row(); ?>
                                    <tr>
                                        <td class="text-dark letter-program"><?php the_sub_field('day_name'); ?></td>
                                        <td class="text-dark letter-program"><?php the_sub_field('program_day'); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </table>
                    <?php endwhile; ?>
                <?php endif; ?>
                <?php if (have_rows('follow_us')): ?>
                <?php while (have_rows('follow_us')):
                the_row(); ?>
                <h3 class="fs_36 fw-normal mb_20 text-dark"><?php the_sub_field('title'); ?></h3>
                <ul class="social_nav fs_36">
                    <li>
                        <a href="<?php the_sub_field('facebook_link'); ?>" target="_blank">
                            <i class="fa-brands fa-facebook text-dark"></i>
                        </a>
                    </li>
                    <li>
                        <a href="<?php the_sub_field('instagram_link'); ?>" target="_blank">
                            <i class="fa-brands fa-instagram text-dark"></i>
                        </a>
                    </li>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</section>


<?php get_footer(); ?>
