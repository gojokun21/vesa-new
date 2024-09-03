<section class="d-lg-flex flex-column-reverse flex-lg-row bg_dark text-white" id="book_an_appointment"
         style="height: auto;">
    <div class="section-half align-items-center justify-content-center">
        <div>
            <form action="#" autocomplete="off">
                <div class="form_contact">
                    <?php if (have_rows('title_section', 'options')): ?>
                        <?php while (have_rows('title_section', 'options')): the_row(); ?>
                            <h3 class="fs_36 fw-semibold mb_60"><?php the_sub_field('title'); ?></h3>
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
                            <textarea class="form-control" id="description" placeholder="How can we help you?"
                                      rows="3"></textarea>
                            <label for="description">How can we help you?</label>
                        </div>
                    </div>
                    <div>
                        <?php if (have_rows('button_contact', 'options')): ?>
                            <?php while (have_rows('button_contact', 'options')): the_row(); ?>
                                <button class="btn btn_md btn-light fw-normal w-100" type="submit"><?php the_sub_field('name_button'); ?>
                                </button>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="display: none;">
                    <?php echo do_shortcode('[contact-form-7 id="123" title="Appointment Form"]'); ?>
                </div>
                <script>
                    document.getElementById('custom-submit').addEventListener('click', function () {
                        document.getElementById('cf7-name').value = document.getElementById('username').value;
                        document.getElementById('cf7-phone').value = document.getElementById('phone').value;
                        document.getElementById('cf7-email').value = document.getElementById('email').value;
                        document.getElementById('cf7-message').value = document.getElementById('description').value;

                        document.querySelector('.wpcf7-form input[type="submit"]').click();
                    });
                </script>
            </form>
        </div>
    </div>

    <!-- harta  -->
    <div class="section-half">
        <div class="map-container">
            <?php if (have_rows('map', 'options')): ?>
                <?php while (have_rows('map', 'options')): the_row(); ?>
                    <?php the_sub_field('link_map'); ?>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>