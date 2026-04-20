const home_slider = new Swiper('.home_slider', {
    effect: "slide",
    loop: true,
    grabCursor: true,
    slidesPerView: 1,
    spaceBetween: 20,
    pagination: {
        el: ".home-pagination",
        clickable: true,
    },
});

const new_products = new Swiper('.new_products_slider', {
    effect: "slide",
    loop: true,
    grabCursor: true,
    slidesPerView: 3,
    spaceBetween: 20,
    breakpoints: {
        1440: {
            slidesPerView: 3,
        },
        1024: {
            slidesPerView: 2,
        },
        768: {
            slidesPerView: 2,
        },

        0: {
            slidesPerView: 2,
        }
    }
});

// Term description Read more / Read less toggle
var myBtn = document.getElementById('myBtn');
var moreSection = document.getElementById('more');
var dots = document.getElementById('dots');
if (myBtn && moreSection) {
    myBtn.addEventListener('click', function() {
        if (moreSection.classList.contains('show')) {
            moreSection.classList.remove('show');
            myBtn.textContent = 'Read more';
            if (dots) dots.style.display = 'inline';
        } else {
            moreSection.classList.add('show');
            myBtn.textContent = 'Read less';
            if (dots) dots.style.display = 'none';
        }
    });
}


