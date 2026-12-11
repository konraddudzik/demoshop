import "core-js/stable";
import "regenerator-runtime/runtime";
import $ from 'jquery';
import Header from './libs/header';
// import AOS from 'aos';
// import "aos/dist/aos.js";

import Swiper from 'swiper';
import lightbox from 'lightbox2';

import './libs/sticky-sidebar';
import './libs/search';
import './libs/shop';
import './libs/slider';
import './libs/other';
import './libs/menumobile';
import './libs/product';
// import './libs/product-gallery';
// import './libs/ins';

// import './libs/counts';

// import './libs/przedpo';

// document.addEventListener('DOMContentLoaded', function() {
//     // Znajdź wszystkie elementy z klasą zaczynającą się od "aos-"
//     document.querySelectorAll('[class*="aos-"]').forEach(function(el) {
//         el.classList.forEach(function(c) {
//             if (c.startsWith('aos-')) {
//                 el.setAttribute('data-aos', c.replace('aos-', ''));
//             }
//         });
//     });

//     // Inicjalizacja AOS z wolniejszymi animacjami
//     AOS.init({
//         duration: 1500, // czas trwania animacji w ms (domyślnie 400)
//         easing: 'ease-in-out', // opcjonalnie, łagodne przyspieszanie/zwalnianie
//         once: true, // animacja wykona się tylko raz
//     });
// });

// Your scripts here
$('#header .header').each((i, e) => {
  new Header(e, $(e));
});

const $headerE = $('#header');
const $headerP = $('.header');
const $headerT = $('.topheader');
const $btt = $('.backtotop');
$(window).on('scroll', () => {
  let scroll = window.scrollY;
  if (scroll > '20') {
    scroll = $headerP.height();
    $headerE.addClass('header__sticky_head');
    $btt.addClass('header__sticky_head');
    $headerT.addClass('topheader__sticky_tophead');
  } else {
    $headerE.removeClass('header__sticky_head');
    $btt.removeClass('header__sticky_head');
    $headerT.removeClass('topheader__sticky_tophead');
  }
  // $headerE.css('margin-top', scroll * -1 + 'px');
});
$(window).trigger('scroll');

$('.backtotop').on('click', function(){
   $("html, body").animate({scrollTop: 0}, 1000);
});


let header__menuwrap = $('.header__menuwrap').css('width');
let sm_width = (parseInt(header__menuwrap) - 250);


$('.header .menu-parent-2 > li.sports_menu .menuusl').css('width',sm_width);
$('.header .menu-parent-2 > li.paraoli_menu .menuusl').css('width',sm_width);




	/* 1. Otwieranie i zamykanie całego dropdownu na hover */
  console.log("111111111111");
	$('#menumain').on('mouseenter', '.cats_menu', function () {
    console.log("ASDASDASDASDASD");
		const $li   = $(this);
		const $drop = $li.children('.cats_menu-dropdown');

		$li.addClass('is-open');
		$drop.stop(true, true).slideDown(200);
	});

	$('#menumain').on('mouseleave', '.cats_menu', function () {
		const $li   = $(this);
		const $drop = $li.children('.cats_menu-dropdown');

		$li.removeClass('is-open');
		$drop.stop(true, true).slideUp(0);
	});

	/* 2. Zmiana paneli po lewej (działa zarówno na hover jak i click) */
	$('.cats_menu').on('mouseenter', '.cats_menu__parent', function () {
		const $this    = $(this);
		const target   = $this.data('target');
		const $wrapper = $this.closest('.cats_menu-dropdown');

		$this.addClass('is-active').siblings().removeClass('is-active');
		$wrapper.find('.cats_menu__panel').removeClass('is-visible');
		$wrapper.find(target).addClass('is-visible');
	});
