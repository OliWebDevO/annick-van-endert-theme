/* Galerie : mosaïque organique (partials/gallery-wall.php).
   - Placement calculé, sans trou : chaque vignette va dans la colonne la plus
     courte ; une grande vignette (2 colonnes) attend deux colonnes voisines
     presque à la même hauteur : la dernière vignette de la plus courte
     s'allonge alors de l'écart (8 % max, léger recadrage ; l'œuvre entière
     reste visible dans la visionneuse). Sinon elle reste en taille normale.
     Hauteurs connues avant le chargement des images (--ratio) : rien ne bouge.
     Recalculé au redimensionnement et à chaque filtre.
   - Filtres : masquent les autres œuvres ; la visionneuse ne parcourt que les
     œuvres affichées ; le nombre d'œuvres est annoncé aux lecteurs d'écran.
   - Apparition au défilement (sauf « réduire les animations », géré en CSS).
   - Visionneuse : SimpleLightbox (déjà chargé par le thème) ; sur grand écran,
     flèches placées contre le tableau. */
(() => {
  const wall = document.querySelector('[data-wall]');
  if (!wall) return;

  const items = [...wall.querySelectorAll('.gallery-wall__item')];
  const filters = [...document.querySelectorAll('.gallery-wall__filter')];
  const status = document.querySelector('[data-wall-status]');

  wall.classList.add('gallery-wall--js');

  const columnCount = () => (window.innerWidth >= 1280 ? 4 : window.innerWidth >= 768 ? 3 : 2);

  const STRETCH = 0.08; // une vignette peut s'allonger de 8 % (léger recadrage) pour aligner deux colonnes

  const layout = () => {
    const cols = columnCount();
    const gap = parseFloat(getComputedStyle(wall).columnGap) || 0;
    const colWidth = (wall.clientWidth - gap * (cols - 1)) / cols;
    const heights = new Array(cols).fill(0);
    const last = new Array(cols).fill(null); // dernière vignette (1 colonne) de chaque colonne
    const waiting = [];

    const put = (item, col, span) => {
      const width = colWidth * span + gap * (span - 1);
      const top = Math.max(...heights.slice(col, col + span));
      const height = width / parseFloat(item.style.getPropertyValue('--ratio'));
      item.style.setProperty('--x', `${col * (colWidth + gap)}px`);
      item.style.setProperty('--y', `${top}px`);
      item.style.setProperty('--w', `${width}px`);
      item.style.setProperty('--h', `${height}px`);
      item.dataset.h = height;
      for (let c = col; c < col + span; c += 1) {
        heights[c] = top + height + gap;
        last[c] = span === 1 ? item : null;
      }
    };

    // Écart entre deux colonnes voisines rattrapable par la colonne la plus courte ?
    const fits = (c) => {
      const diff = Math.abs(heights[c] - heights[c + 1]);
      if (diff < 0.5) return true;
      const tile = last[heights[c] < heights[c + 1] ? c : c + 1];
      return !!tile && diff <= Number(tile.dataset.h) * STRETCH;
    };

    // Les deux colonnes voisines utilisables les plus basses, ou -1
    const pair = () => {
      let best = -1;
      for (let c = 0; c < cols - 1; c += 1) {
        if (fits(c) && (best < 0 || Math.max(heights[c], heights[c + 1]) < Math.max(heights[best], heights[best + 1]))) best = c;
      }
      return best;
    };

    const putLarge = (item, c) => {
      const short = heights[c] < heights[c + 1] ? c : c + 1;
      const diff = Math.abs(heights[c] - heights[c + 1]);
      if (diff >= 0.5) {
        const tile = last[short];
        tile.dataset.h = Number(tile.dataset.h) + diff;
        tile.style.setProperty('--h', `${tile.dataset.h}px`);
        heights[short] += diff;
      }
      put(item, c, 2);
    };

    const placeWaiting = () => {
      while (waiting.length) {
        const c = pair();
        if (c < 0) return;
        putLarge(waiting.shift(), c);
      }
    };

    items.forEach((item) => {
      if (item.hidden) return;
      if (item.classList.contains('gallery-wall__item--large') && cols > 1) {
        waiting.push(item);
      } else {
        put(item, heights.indexOf(Math.min(...heights)), 1);
      }
      placeWaiting();
    });
    // Grandes vignettes restées sans place : taille normale
    waiting.forEach((item) => put(item, heights.indexOf(Math.min(...heights)), 1));

    wall.style.setProperty('--wall-h', `${Math.max(0, Math.max(...heights) - gap)}px`);
  };

  let frame = 0;
  window.addEventListener('resize', () => {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(layout);
  });

  // Apparition au défilement, par petites vagues
  if ('IntersectionObserver' in window) {
    wall.classList.add('gallery-wall--reveal');
    const reveal = new IntersectionObserver((entries) => {
      entries.filter((e) => e.isIntersecting).forEach((entry, i) => {
        entry.target.style.setProperty('--wall-delay', `${i * 60}ms`);
        entry.target.classList.add('is-in');
        reveal.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -40px' });
    items.forEach((item) => reveal.observe(item));
  }

  // Visionneuse : seulement les œuvres affichées
  const lightbox = window.SimpleLightbox
    ? new SimpleLightbox('.gallery-wall__item:not([hidden]) .gallery-wall__link', {
        captionSelector: 'self',
        captionType: 'data',
        captionsData: 'caption',
        overlayOpacity: 1,
        // Smartphone : transitions plus vives (le desktop garde les vitesses par défaut, 250/300 ms)
        ...(!window.matchMedia('(min-width: 768px)').matches && { animationSpeed: 120, fadeSpeed: 150 }),
        scaleImageToRatio: true, // les petites photos remplissent la hauteur comme les autres
        uniqueImages: false, // deux œuvres avec la même photo : sinon la 2e s'ouvre hors visionneuse
      })
    : null;

  // Flèches et croix contre le tableau (la feuille de style ne s'en sert qu'à partir de 768px)
  const placeControls = () => {
    const image = document.querySelector('.sl-wrapper .sl-image');
    const wrapper = document.querySelector('.sl-wrapper');
    if (!image || !wrapper) return;
    // Position finale de l'image : offset* ignore le glissement (transform) du plugin
    const { offsetLeft: left, offsetTop: top, offsetWidth: width } = image;
    // Croix et flèches suivent le fondu de l'œuvre ; la croix suit aussi son glissement
    wrapper.style.setProperty('--sl-fade', width === 0 ? '0' : image.style.opacity || '1');
    wrapper.style.setProperty('--sl-close-shift', image.style.transform || 'none');
    wrapper.style.setProperty('--sl-close-transition', image.style.transition || 'none');
    if (width === 0) return; // image cachée pendant le changement d'œuvre
    const right = window.innerWidth - left - width;
    wrapper.style.setProperty('--sl-prev-x', `${Math.max(16, left - 72)}px`);
    wrapper.style.setProperty('--sl-next-x', `${Math.max(16, right - 72)}px`);
    // Croix dans l'œuvre, en haut à droite
    wrapper.style.setProperty('--sl-close-x', `${right + 12}px`);
    wrapper.style.setProperty('--sl-close-y', `${top + 12}px`);
  };
  // Le plugin déplace et redimensionne l'image par son attribut style : on suit chaque changement
  const imageWatch = new MutationObserver(placeControls);
  lightbox?.on('shown.simplelightbox', () => {
    const image = document.querySelector('.sl-wrapper .sl-image');
    if (image) imageWatch.observe(image, { attributes: true, attributeFilter: ['style'] });
    placeControls();
  });
  lightbox?.on('closed.simplelightbox', () => imageWatch.disconnect());
  window.addEventListener('resize', () => requestAnimationFrame(placeControls));

  const apply = (filter) => {
    let count = 0;
    items.forEach((item) => {
      item.hidden = !(filter === 'all' || item.dataset.type === filter);
      if (!item.hidden) count += 1;
    });
    filters.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.filter === filter)));
    layout();
    lightbox?.refresh();
    status.textContent = `${count} œuvre${count > 1 ? 's' : ''}`;
  };

  filters.forEach((button) => button.addEventListener('click', () => apply(button.dataset.filter)));

  // Lien depuis l'accueil (/gallery/?filtre=toile) : galerie ouverte sur ce genre
  const asked = new URLSearchParams(window.location.search).get('filtre');
  if (asked && filters.some((button) => button.dataset.filter === asked)) {
    apply(asked);
  } else {
    layout();
  }
})();
