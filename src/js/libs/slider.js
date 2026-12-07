import $ from 'jquery';
import Swiper from 'swiper';
import Navigation from 'swiper/modules/navigation.mjs';
import Pagination from 'swiper/modules/pagination.min.mjs';
import Autoplay from 'swiper/modules/autoplay.min.mjs';

  

document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.woo-products-slider').forEach((slider) => {

        const swiperElement = slider.querySelector('.woo-products-slider__swiper');

        if (!swiperElement) return;

        const columns = parseInt(swiperElement.dataset.columns) || 4;
        const tablet = parseInt(swiperElement.dataset.tablet) || 3;
        const mobile = parseInt(swiperElement.dataset.mobile) || 2;

        new Swiper(swiperElement, {
            modules: [Navigation],

            slidesPerView: mobile,
            spaceBetween: 12,

            navigation: {
                prevEl: slider.querySelector('.woo-products-slider__prev'),
                nextEl: slider.querySelector('.woo-products-slider__next'),
            },

            breakpoints: {
                768: {
                    slidesPerView: tablet,
                    spaceBetween: 15,
                },
                1025: {
                    slidesPerView: columns,
                    spaceBetween: 20,
                },
            },

            watchOverflow: true,
            speed: 500,
        });

    });

});