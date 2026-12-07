import $ from 'jquery';
console.log("count");

    /* Szukamy sekcji licznika */
	
document.addEventListener('DOMContentLoaded', function() {
const $statsSection = $('#stats');

	/* Jeżeli sekcji nie ma – kończymy */
	if (!$statsSection.length) {
		return; // nie ładujemy nic dalej na tej stronie
	}

	let countersStarted = false;

	/* Animacja pojedynczego licznika */
	function animateCounters() {
		$('.stats__number').each(function () {
			const $el    = $(this);
			const target = parseInt($el.data('target'), 10) || 0;

			$({ count: 0 }).animate(
				{ count: target },
				{
					duration: 2500,
					easing: 'swing',
					step(now) {
						$el.text(Math.floor(now).toLocaleString('pl-PL'));
					},
					complete() {
						$el.text(target.toLocaleString('pl-PL'));
					},
				}
			);
		});
	}

	/* Sprawdzenie widoczności sekcji */
	function isInViewport($elem) {
		const rect = $elem[0].getBoundingClientRect();
		return rect.top <= window.innerHeight && rect.bottom >= 0;
	}

	/* Nasłuch scrolla + pierwszego załadowania */
	$(window).on('scroll load', function () {
		if (!countersStarted && isInViewport($('#stats'))) {
			countersStarted = true;
			animateCounters();
		}
	});
	});