/*
*  Module: carousel
*/

import $ from './jquery-global.js';
import './vendor/bootstrap.bundle.min.js';
//var $nav = $('.header-menu');

/**
* Initialize nav
*/
// jQuery core only ships "swing" and "linear"; define the one easing we use
$.easing.easeInOutExpo = function (x) {
	if (x === 0 || x === 1) return x;
	return x < 0.5 ? Math.pow(2, 20 * x - 10) / 2 : (2 - Math.pow(2, -20 * x + 10)) / 2;
};

function init() {

	// Smooth scrolling using jQuery easing
	$('a.js-scroll-trigger[href*="#"]:not([href="#"])').click(function() {
		if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
			var target = $(this.hash);
			target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
			if (target.length) {
				$('html, body').animate({
					scrollTop: (target.offset().top - 54)
				}, 1000, "easeInOutExpo");
				return false;
			}
		}
	});

	// Closes responsive menu when a scroll trigger link is clicked
	$('.js-scroll-trigger').click(function() {
		$('.navbar-collapse').collapse('hide');
	});

	// Activate scrollspy to add active class to navbar items on scroll
	$('body').scrollspy({
		target: '#mainNav',
		offset: 54
	});

	$(window).on('scroll touchmove', function () {
		var pixelStop = $('header.header').height() + 30;
		// var pixelStop = 54;
		$('#mainNav').toggleClass('bg-color', $(document).scrollTop() > pixelStop);
		//$menuBar.toggleClass('fixed', $(document).scrollTop() > pixelStop);
	});


	// mobile nav 
	$('.nav-icon').on('click keydown', function(e){
		// Enter or Space when focused by keyboard
		if (e.type === 'keydown' && e.which !== 13 && e.which !== 32) return;
		e.preventDefault();
		$(this).toggleClass('open');
	});
};



/**
* Public API
* @type {Object}
*/
export default {
	init: init
};