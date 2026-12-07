import $ from 'jquery';
import Swiper from 'swiper';
import Navigation from 'swiper/modules/navigation.mjs';
import Pagination from 'swiper/modules/pagination.min.mjs';
import Autoplay from 'swiper/modules/autoplay.min.mjs';

  

const swyr__slider = new Swiper(".swyr__slider", {
    modules: [Autoplay,Navigation],
    loop: false,
    speed: 600,
    slidesPerView: 1.2,
    spaceBetween: 10,
    autoplay: {
        delay: 5050,
        disableOnInteraction: false,
    },
    navigation: {
        nextEl: '.swiper-button-nextwyr',
        prevEl: '.swiper-button-prevwyr',
    },
    breakpoints: {
        '720': {
            slidesPerView: 1.8,
        },
        '1100': {
            slidesPerView: 2,
        },
        '1400': {
            slidesPerView: 2.3,
        },
    },

});
const cert__slider = new Swiper(".cert__slider", {
    modules: [Autoplay,Navigation],
    loop: false,
    speed: 600,
    slidesPerView: 1,
    spaceBetween: 10,
    autoplay: {
        delay: 5050,
        disableOnInteraction: false,
    },
    navigation: {
        nextEl: '.swiper-button-nextc',
        prevEl: '.swiper-button-prevc',
    },
    breakpoints: {
        '720': {
            slidesPerView: 2,
        },
        '1100': {
            slidesPerView: 3,
        },
        '1400': {
            slidesPerView: 4,
        },
    },

});
const galslider__slider = new Swiper(".galslider__slider", {
    modules: [Autoplay,Navigation],
    loop: false,
    speed: 600,
    slidesPerView: 1,
    spaceBetween: 10,
    autoplay: {
        delay: 5050,
        disableOnInteraction: false,
    },
    navigation: {
        nextEl: '.swiper-button-nextgs',
        prevEl: '.swiper-button-prevgs',
    },
    breakpoints: {
        '720': {
            slidesPerView: 2,
        },
        '1100': {
            slidesPerView: 2,
        },
        '1400': {
            slidesPerView: 3,
        },
    },

});
const partnerzy__row = new Swiper(".partnerzy__row", {
    modules: [Autoplay],
    loop: true,
    speed: 600,
    slidesPerView: 1.5,
    spaceBetween: 10,
    autoplay: {
        delay: 5050,
        disableOnInteraction: false,
    },
    breakpoints: {
        '600': {
            slidesPerView: 3,
        },
        '1100': {
            slidesPerView: 4,
        },
    },

});
const proces__slider = new Swiper(".proces__slider", {
    modules: [Autoplay],
    loop: true,
    speed: 600,
    slidesPerView: 1.5,
    spaceBetween: 0,
    autoplay: {
        delay: 5050,
        disableOnInteraction: false,
    },
    breakpoints: {
        '780': {
            slidesPerView: 3,
        },
        '1100': {
            slidesPerView: 4,
        },
    },

});
let zaufaliSwiper = null;

function initZaufaliSwiper() {

    if (window.innerWidth <= 920) {

        if (!zaufaliSwiper) {
            zaufaliSwiper = new Swiper(".zaufali__row", {
                modules: [Autoplay],
                loop: true,
                speed: 600,
                slidesPerView: 1.5,
                spaceBetween: 10,
                autoplay: {
                    delay: 5050,
                    disableOnInteraction: false,
                },
                breakpoints: { '600': { slidesPerView: 3, }, '1100': { slidesPerView: 5, }, },
            });
        }

    } else {

        if (zaufaliSwiper) {
            zaufaliSwiper.destroy(true, true);
            zaufaliSwiper = null;
        }
    }
}

initZaufaliSwiper();
window.addEventListener('resize', initZaufaliSwiper);


const przedpo__slider = new Swiper(".przedpo__slider", {
    modules: [Autoplay,Navigation],
    loop: true,
    speed: 600,
    slidesPerView: 1,
     allowTouchMove: false, 
    spaceBetween: 0,
    navigation: {
        nextEl: '.pp-button-prev',
        prevEl: '.pp-button-next',
    },
    autoplay: {
        delay: 500050,
        disableOnInteraction: false,
    },

});



