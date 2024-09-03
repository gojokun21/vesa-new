<footer class="footer">
    <div class="container">
        <div class="footer_top">
            <div class="row g_40">
                <div class="col-lg-6">
                    <?php if (have_rows('services_footer', 'option')): ?>
                        <?php while (have_rows('services_footer', 'option')): the_row(); ?>
                            <h3 class="footer_boxTitle"><?php the_sub_field('services_title'); ?></h3>
                            <?php
                            $items = [];
                            if (have_rows('list_services', 'option')) {
                                while (have_rows('list_services', 'option')) {
                                    the_row();
                                    $items[] = [
                                        'link' => get_sub_field('link_service'),
                                        'name' => get_sub_field('name_service')
                                    ];
                                }
                            }
                            ?>
                            <div class="row">
                                <div class="col-sm-6">
                                    <ul class="footer_nav">
                                        <?php for ($i = 0; $i < ceil(count($items) / 2); $i++): ?>
                                            <li>
                                                <a href="<?php echo esc_url($items[$i]['link']); ?>"><?php echo esc_html($items[$i]['name']); ?></a>
                                            </li>
                                        <?php endfor; ?>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <ul class="footer_nav">
                                        <?php for ($i = ceil(count($items) / 2); $i < count($items); $i++): ?>
                                            <li>
                                                <a href="<?php echo esc_url($items[$i]['link']); ?>"><?php echo esc_html($items[$i]['name']); ?></a>
                                            </li>
                                        <?php endfor; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <?php if (have_rows('companies_footer', 'options')): ?>
                        <?php while (have_rows('companies_footer', 'options')): the_row(); ?>
                            <h3 class="footer_boxTitle"><?php the_sub_field('title_section'); ?></h3>
                            <?php if (have_rows('list_companies', 'options')): ?>
                                <ul class="footer_nav">
                                    <?php while (have_rows('list_companies', 'options')): the_row(); ?>
                                        <li>
                                            <a href="<?php the_sub_field('link_company'); ?>"><?php the_sub_field('name_company'); ?></a>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <?php if (have_rows('contact_footer', 'options')): ?>
                    <?php while (have_rows('contact_footer', 'options')):
                    the_row(); ?>
                    <h3 class="footer_boxTitle"><?php the_sub_field('title_contact'); ?></h3>
                    <?php if (have_rows('phone')): ?>
                        <ul class="info_list info_list2">
                            <?php while (have_rows('phone')): the_row(); ?>
                                <li>
                                    <div class="info_icon">
                                        <i class="fa-solid fa-phone"></i>
                                    </div>
                                    <div>
                                        <div class="info_desc">
                                            <a href="<?php the_sub_field('link_phone'); ?>"><?php the_sub_field('number_phone'); ?></a>
                                        </div>
                                    </div>
                                </li>
                            <?php endwhile; ?>
                            <?php if (have_rows('email', 'options')): ?>
                                <?php while (have_rows('email', 'options')): the_row(); ?>
                                    <li>
                                        <div class="info_icon">
                                            <i class="fa-solid fa-envelope"></i>
                                        </div>
                                        <div>
                                            <div class="info_desc">
                                                <a href="<?php the_sub_field('link_address'); ?>"><?php the_sub_field('email_address'); ?></a>
                                            </div>
                                        </div>
                                    </li>
                                <?php endwhile; ?>
                            <?php endif; ?>
                            <?php if (have_rows('country', 'options')): ?>
                                <?php while (have_rows('country', 'options')): the_row(); ?>
                                    <li>
                                        <div class="info_icon">
                                            <i class="fa-solid fa-location-dot"></i>
                                        </div>
                                        <div>
                                            <div class="info_desc">
                                                <a href="<?php the_sub_field('link_country'); ?>"
                                                   target="_blank"><?php the_sub_field('name_country'); ?></a>
                                            </div>
                                        </div>
                                    </li>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if (have_rows('social', 'options')): ?>
                        <?php while (have_rows('social', 'options')): the_row(); ?>
                            <ul class="social_nav fs_24">
                                <li><a href="<?php the_sub_field('facebook_link'); ?>" target="_blank"><i
                                                class="fa-brands fa-facebook"></i></a></li>
                                <li><a href="<?php the_sub_field('instagram_link'); ?>" target="_blank"><i
                                                class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="border-top py-4">
            <div class="fs_14 fw-medium text-center"><?php the_sub_field('copyright'); ?></div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>