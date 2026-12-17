import Swiper from 'swiper';
import { A11y, Autoplay, Keyboard, Navigation, Pagination } from 'swiper/modules';
import type { SwiperOptions } from 'swiper/types';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import './style.scss';

type SwiperHost = HTMLElement & { swiper?: Swiper };

const SELECTOR = '[data-nimsb-swiper]';

export function initSwiper(element: HTMLElement): Swiper | null {
	if ((element as SwiperHost).swiper) {
		return (element as SwiperHost).swiper!;
	}

	let custom: SwiperOptions = {};
	try {
		custom = JSON.parse(element.dataset.nimsbSwiper || '{}');
	} catch {
		// Invalid JSON falls back to defaults.
	}

	const navigation = element.querySelector('.swiper-button-next');
	const pagination = element.querySelector('.swiper-pagination');

	return new Swiper(element, {
		modules: [A11y, Autoplay, Keyboard, Navigation, Pagination],
		keyboard: { enabled: true },
		watchOverflow: true,
		...(navigation && {
			navigation: {
				nextEl: '.swiper-button-next',
				prevEl: '.swiper-button-prev',
			},
		}),
		...(pagination && {
			pagination: { el: '.swiper-pagination', clickable: true },
		}),
		...custom,
	});
}

export function initAllSwipers(root: ParentNode = document): void {
	root.querySelectorAll<HTMLElement>(SELECTOR).forEach(initSwiper);
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', () => initAllSwipers());
} else {
	initAllSwipers();
}
