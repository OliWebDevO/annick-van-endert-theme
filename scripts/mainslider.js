// START PLUGINS LINKS


// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0; // For Safari
  document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
}


// simple gallery
var lightbox = new SimpleLightbox('.gallery a', { /* options */ });

// Lenis

const lenis = new Lenis({
  // Valeur entre 0 et 1
  // Valeur par défaut : 0,1
  // Plus la valeur est faible, plus le scroll sera fluide
  lerp: 0.1,
  // Valeur par défaut : 1
  // Plus la valeur est haute, plus le défilement sera rapide
  wheelMultiplier: 1.2,
});

function raf(time) {
  lenis.raf(time);
  requestAnimationFrame(raf);
}
requestAnimationFrame(raf);


// Wow Plugins start
new WOW().init();



//Fashion Swiper

const sliderEl = document.querySelector('.fashion-slider');
const fashionSwiper = createFashionSlider(sliderEl);

// Écran de chargement retiré dès que la page est prête, sans attendre toutes les images
document.addEventListener('DOMContentLoaded', () => {
  const preloader = document.querySelector('.preloader');
  if (preloader) {
    preloader.classList.add('fade-out');
    preloader.addEventListener('transitionend', () => preloader.remove());
  }
});

const nextArrow = document.querySelector('.fashion-slider-button-next');
if (nextArrow) {
  nextArrow.classList.add('arrow-attract');
  const swiperEl = document.querySelector('.fashion-slider .swiper');
  if (swiperEl && swiperEl.swiper) {
    swiperEl.swiper.on('transitionEnd', function (swiper) {
      if (swiper.activeIndex === 0) {
        nextArrow.classList.add('arrow-attract');
      } else {
        nextArrow.classList.remove('arrow-attract');
      }
    });
  }
}


// END PLUGINS LINKS

// NAV APPEAR

let nav = document.querySelector('nav'); 
let currentScrollPosition =0;
window.addEventListener("scroll", function(){  
       currentScrollPosition = window.scrollY;         
       if (currentScrollPosition  > 0)
       {nav.classList.add('translateUp');} else {nav.classList.remove("translateUp");}   
} );

let logo = document.querySelector('.n-logo');
window.addEventListener("scroll", function(){  
  currentScrollPosition = window.scrollY;         
  if (currentScrollPosition  > 0)
  {logo.classList.add('orange');} else {logo.classList.remove("orange");}   
} );

let bline = document.querySelectorAll('nav .burger .bline');
window.addEventListener("scroll", function(){  
  currentScrollPosition = window.scrollY;   
  bline.forEach(element => {      
  if (currentScrollPosition  > 0)
  {element.classList.add('bappear');} else {element.classList.remove("bappear");}
});   
});
let mainMenu = document.querySelector('.b-nav .main-menu');
let navBurger = document.querySelector('nav .burger');
if (navBurger) {
  navBurger.addEventListener('click', () => {
    mainMenu.classList.toggle('bactive');
    navBurger.classList.toggle('burger-active');
    document.body.classList.toggle('menu-open');
  });
}
document.querySelectorAll('.b-nav .main-menu a').forEach(link => {
  link.addEventListener('click', () => {
    mainMenu.classList.remove('bactive');
    navBurger.classList.remove('burger-active');
    document.body.classList.remove('menu-open');
  });
});
// Back to top

let backToTop = document.querySelector('.back-to-top')

// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
    backToTop.style.display = "block";
  } else {
    backToTop.style.display = "none";
  }
}
backToTop.addEventListener('click', ()=>{
  window.scrollTo({top: 0, behavior: "smooth"});
})






/* Cartes de genre (Toiles, Dessins…) sur mobile/tablette (≤ 1050px) : cube 3D en 4 tranches,
   comme la discographie du site de Félix Zurstrassen (« Swiper 3D Slicer »). Le premier cube
   prend le glissement, les flèches et les points ; les 3 autres le suivent avec un retard
   croissant. Un toucher sur le cube ouvre la galerie filtrée de la carte affichée.
   Construit sous 1051px, détruit au-delà (les 4 cartes côte à côte reprennent). */
;(() => { // « ; » : la ligne précédente du fichier n'en a pas
  const cardsEl = document.querySelector('[data-genre-cards]');
  if (!cardsEl || !window.Swiper) return;

  const small = window.matchMedia('(max-width: 1050px)');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const cards = [...cardsEl.querySelectorAll(':scope > a')];
  const SLICES = 4;
  const OFFSET_RATIO = 1.5;
  let parts = null;
  let swipers = [];

  const show = (index) => {
    cards.forEach((card, i) => {
      card.classList.toggle('is-current', i === index);
      card.inert = i !== index;
    });
  };

  const arrow = (side, label, glyph) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = `ave-slicer__arrow ave-slicer__arrow--${side}`;
    button.setAttribute('aria-label', label);
    button.textContent = glyph;
    return button;
  };

  const build = () => {
    const slicer = document.createElement('div');
    slicer.className = 'ave-slicer';
    slicer.setAttribute('aria-hidden', 'true');
    for (let i = 0; i < SLICES; i += 1) {
      const el = document.createElement('div');
      el.className = 'swiper';
      const wrapper = document.createElement('div');
      wrapper.className = 'swiper-wrapper';
      cards.forEach((card) => {
        const cover = card.querySelector('img');
        const slide = document.createElement('div');
        slide.className = 'swiper-slide';
        const img = document.createElement('img');
        img.className = 'ave-slicer__img';
        // La plus grande version du srcset : le cube occupe toute la largeur du téléphone
        const best = (cover.getAttribute('srcset') || '').split(',')
          .map((c) => c.trim().split(/\s+/))
          .sort((a, b) => parseInt(b[1], 10) - parseInt(a[1], 10))[0];
        img.src = best && best[0] ? best[0] : cover.src;
        img.alt = '';
        img.decoding = 'async';
        img.draggable = false;
        slide.append(img);
        wrapper.append(slide);
      });
      el.append(wrapper);
      slicer.append(el);
    }

    const controls = document.createElement('div');
    controls.className = 'ave-slicer__controls';
    const prev = arrow('prev', 'Section précédente', '‹');
    const next = arrow('next', 'Section suivante', '›');
    const dots = document.createElement('div');
    dots.className = 'ave-slicer__dots';
    controls.append(prev, dots, next);

    cardsEl.prepend(slicer);
    cardsEl.append(controls);
    cardsEl.classList.add('two--slicer');
    parts = { slicer, controls };

    swipers = [...slicer.children].map((el, i) => new window.Swiper(el, {
      effect: 'cube',
      cubeEffect: { shadow: false, slideShadows: true },
      speed: reduced.matches ? 0 : 600,
      grabCursor: i === 0,
      allowTouchMove: i === 0,
      touchEventsTarget: 'container',
      ...(i === 0 && {
        navigation: { prevEl: prev, nextEl: next },
        pagination: { el: dots, clickable: true },
        a11y: { paginationBulletMessage: 'Afficher la section {{index}}' },
      }),
    }));

    const [primary, ...followers] = swipers;
    const perSlide = 1 / (cards.length - 1);
    primary.on('progress', (_, progress) => {
      followers.forEach((follower, n) => {
        const start = Math.min(Math.floor(progress / perSlide), cards.length - 1) * perSlide;
        const t = Math.max(0, progress - start) / perSlide;
        follower.setProgress(start + t ** (OFFSET_RATIO * (n + 1)) * perSlide);
      });
    });
    primary.on('setTransition', (_, duration) => followers.forEach((f) => f.setTransition(duration)));
    primary.on('slideChange', () => show(primary.activeIndex));
    primary.on('tap', () => { window.location.href = cards[primary.activeIndex].href; });
    show(primary.activeIndex);
  };

  const destroy = () => {
    swipers.forEach((swiper) => swiper.destroy(true, true));
    swipers = [];
    parts?.slicer.remove();
    parts?.controls.remove();
    parts = null;
    cardsEl.classList.remove('two--slicer');
    cards.forEach((card) => {
      card.classList.remove('is-current');
      card.inert = false;
    });
  };

  const sync = () => {
    if (small.matches && !parts) build();
    else if (!small.matches && parts) destroy();
  };
  small.addEventListener('change', sync);
  sync();
})();
