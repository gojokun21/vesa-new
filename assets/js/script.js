jQuery(document).ready(function($) {
    console.log('script.js is loaded');
    /* =================== start home page =================== */
    // ..... side menu
    $(".menu_toggleBtn,.header_backDrop").click(function() {
        $(".header").toggleClass("active_header");
    });

    // ..... hero slider 
    $(".hero_slider").owlCarousel({
        items: 1,
        loop:true,
        dots: false,
        nav: true,
        navText: ['<i class="fa-solid fa-arrow-left-long"></i>', '<i class="fa-solid fa-arrow-right-long"></i>'],
        autoplay:true,
        autoplayTimeout:3000,
        smartSpeed:1000,
        autoplayHoverPause:true
    });

    // ..... reviews slider
    var sync1 = $('.review_slider');
    var sync2 = $('.client_slider');

    sync1.owlCarousel({
        items: 1,
        dots: false,
        margin: 5
    }).on('changed.owl.carousel', syncPosition);

    sync2.owlCarousel({
        items: 1,
        dots: true,
        nav: false,
        margin: 16,
        responsive: {
            768: {
                items: 2
            },
            992: {
                items: 3,
                dots:false,
                nav: true,
                navText: ['<i class="fa-solid fa-arrow-left-long"></i>', '<i class="fa-solid fa-arrow-right-long"></i>']
            }
        }
    }).on('changed.owl.carousel', syncPosition);

    function syncPosition(el) {
        var current = el.item.index;

        if (el.target === sync1[0]) {
            sync2.trigger('to.owl.carousel', [current, 100, true]);
        } else if (el.target === sync2[0]) {
            sync1.trigger('to.owl.carousel', [current, 100, true]);
        }

        // Add the class to the selected item in the second slider
        sync2.find('.owl-item').removeClass('selected');
        sync2.find('.owl-item').eq(current).addClass('selected');
    }

    sync2.on('click', '.owl-item', function() {
        var index = $(this).index();
        sync1.trigger('to.owl.carousel', [index, 300, true]);
        sync2.find('.owl-item').removeClass('selected');
        $(this).addClass('selected');
    });

    sync2.find('.owl-item').eq(0).addClass('selected');
    /* =================== start home page =================== */

});