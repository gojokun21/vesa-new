<?php

/*
  * Template name: Contact Template
  * */

get_header();
?>

<section class="background-image">
    <div class="header-image">
        <img src="https://www.seat.ps/content/dam/public/seat-website/seat-cars/car-maintenance/article-single-image-maintenance/seat-services-and-repair-maintenance.jpg"
             alt="Our Services" class="img-fluid">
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

<section class="message">
<div class="message-section">
    <h2 class="sec_title text-center fw-normal">How To <span class="c_primary">Reach Us</span></h2>
    <p>At Service Car, we offer multiple channels for you to connect with our dedicated team. Choose the option that best suits your preference and convenience.</p>
</div>
</section>

<section>
    <div class="container container_xxl">
        <div class="row g-0">

            <div class="col-md-8">
                <div class="map-container position-relative">

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.918507256576!2d-122.41941548468121!3d37.774929179759664!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80858064dbd7a8d9%3A0x6c0f9b3ff1c1a4e2!2sSan%20Francisco%2C%20CA%2C%20USA!5e0!3m2!1sen!2sro!4v1616581507890!5m2!1sen!2sro"
                        width="100%"
                        height="450"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    <div class="map-overlay position-absolute top-50 start-50 translate-middle bg-dark text-white p-3">
                        <h6><i class="bi bi-geo-alt-fill"></i> California, USA</h6>
                        <p>
                            <strong>Working hours</strong><br>
                            Mon-Fri: 08:00am - 06:00pm<br>
                            Saturday: 09:00am - 04:00pm<br>
                            Sunday: Closed
                        </p>
                        <p><i class="bi bi-telephone-fill"></i> (***) ***-*****</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form Section -->
            <div class="col-md-4">
                <div class="bg-custom text-white p-4 h-100">
                    <div class="px-lg-4">
                        <h3 class="fs_36 fw-normal mb_60">Contact Information</h3>
                        <ul class="info_list">
                            <li>
                                <div class="info_icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <div class="info_title">Find Location</div>
                                    <div class="info_desc">
                                        <a href="http://maps.google.com/?q=California, USA" target="_blank" class="text-white">California, USA</a>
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
                                        <a href="tel:(***)***-******" target="_blank" class="text-white">(***)***-******</a>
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
                                        <a href="mailto:logo@carservices.com" target="_blank" class="text-white">logo@carservices.com</a>
                                    </div>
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
        <div class="row g-0">

            <!-- Do You Have Some Questions -->
            <div class="col-md-4 d-flex align-items-center justify-content-center mt-3 mb-3">
                <div class="p-5 dosq">
                    <h3 class="fs_36 fw-normal mb_30 text-dark">Do you have some questions?</h3>
                    <p class="text-dark letter-text">We take great pride in everything that we do, control over products allows us to ensure our customers receive the best quality service.</p>
                </div>
            </div>

            <!-- Book an Appointment Form Section -->
            <div id="custom-form-container" class="col-md-4 d-flex align-items-center justify-content-center mt-3 mb-3">
                <div>
                    <form action="#" autocomplete="off">
                        <div class="form_box">
                            <h3 class="fs_36 fw-normal mb_60 text-dark">Book an appointment</h3>
                            <div class="mb-3">
                                <div class="form-floating custom-floating">
                                    <input type="text" class="form-control text-dark letter-text custom-input" id="username" placeholder="First/last Name*">
                                    <label for="username" class="text-dark custom-label"></label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-floating custom-floating">
                                    <input type="tel" class="form-control text-dark letter-text custom-input" id="phone" placeholder="Phone*">
                                    <label for="phone" class="text-dark custom-label"></label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-floating custom-floating">
                                    <input type="email" class="form-control text-dark letter-text custom-input" id="email" placeholder="Email">
                                    <label for="email" class="text-dark custom-label"></label>
                                </div>
                            </div>
                            <div class="mb_60">
                                <div class="form-floating custom-floating">
                                    <textarea class="form-control text-dark letter-text custom-input" id="description" placeholder="How can we help you?" rows="3"></textarea>
                                    <label for="description" class="text-dark custom-label"></label>
                                </div>
                            </div>
                            <div>
                                <button class="btn btn_md btn-dark w-100 custom-button" type="button">Book an appointment now!</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>



            <!-- Working Hours Section -->
            <div class="col-md-4 d-flex align-items-center justify-content-center mt-3 mb-3">
                <div>
                    <h3 class="fs_36 fw-normal mb_60 text-dark">Working Hours</h3>
                    <table class="table table-borderless table_schedule mb_40">
                        <tr>
                            <td class="text-dark letter-text">Monday </td>
                            <td class="text-dark letter-text">07.00 - 18.00 </td>
                        </tr>
                        <tr>
                            <td class="text-dark letter-text">Tuesday </td>
                            <td class="text-dark letter-text">07.00 - 18.00 </td>
                        </tr>
                        <tr>
                            <td class="text-dark letter-text">Wednesday </td>
                            <td class="text-dark letter-text">07.00 - 18.00 </td>
                        </tr>
                        <tr>
                            <td class="text-dark letter-text">Thursday </td>
                            <td class="text-dark letter-text">07.00 - 18.00 </td>
                        </tr>
                        <tr>
                            <td class="text-dark letter-text">Friday</td>
                            <td class="text-dark letter-text">07.00 - 18.00 </td>
                        </tr>
                        <tr>
                            <td class="text-dark letter-text">Saturday </td>
                            <td class="text-dark letter-text">07.00 - 18.00 </td>
                        </tr>
                    </table>

                    <h3 class="fs_36 fw-normal mb_20 text-dark">Follow Us</h3>
                    <ul class="social_nav fs_36">
                        <li>
                            <a href="#" target="_blank">
                                <i class="fa-brands fa-facebook text-dark"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" target="_blank">
                                <i class="fa-brands fa-instagram text-dark"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
</section>


<?php get_footer(); ?>
