document.addEventListener('DOMContentLoaded', () => {
  const $ = (id) => document.getElementById(id);

  const grid = $('grid');

  const search = $('search');
  const maxPrice = $('maxPrice');
  const maxPriceLabel = $('maxPriceLabel');
  const count = $('count');
  const reset = $('reset');
  const sort = $('sort');
  const catChecks = [...document.querySelectorAll('.cat')];

  const lightbox = $('lightbox');
  const lightboxImg = $('lightboxImg');

  const num = (v) => parseInt(v || '0', 10);
  const fmt = (n) => String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ' ');

  const getCards = () => [...document.querySelectorAll('.card')];
  const activeCats = () => new Set(catChecks.filter(c => c.checked).map(c => c.value));

  const cardName = (card) => {
    // primárně vezmi text z titulku v kartě
    const t = card.querySelector('.card-title')?.textContent || '';
    return t.trim().toLowerCase();
  };

  function apply() {
    const cards = getCards();

    const q = (search?.value || '').toLowerCase().trim();
    const max = num(maxPrice?.value);
    const cats = activeCats();

    let shown = 0;

    for (const c of cards) {
      const priceOk = num(c.dataset.price) <= max;
      const catOk = cats.has(c.dataset.category);
      const text = (c.dataset.text || '').toLowerCase();
      const textOk = !q || text.includes(q);

      const ok = priceOk && catOk && textOk;
      c.style.display = ok ? '' : 'none';
      if (ok) shown++;
    }

    if (maxPriceLabel) maxPriceLabel.textContent = fmt(max);
    if (count) count.textContent = shown;
  }

  function sortCards(mode) {
    if (!mode || !grid) return;

    const cards = getCards().filter(c => c.style.display !== 'none');

    const byPriceAsc = (a, b) => num(a.dataset.price) - num(b.dataset.price);
    const byPriceDesc = (a, b) => num(b.dataset.price) - num(a.dataset.price);

    // ✅ řazení podle názvu bere text z .card-title
    const byNameAsc = (a, b) => cardName(a).localeCompare(cardName(b), 'cs');
    const byNameDesc = (a, b) => cardName(b).localeCompare(cardName(a), 'cs');

    const cmp =
      mode === 'priceAsc' ? byPriceAsc :
      mode === 'priceDesc' ? byPriceDesc :
      mode === 'nameAsc' ? byNameAsc :
      mode === 'nameDesc' ? byNameDesc :
      null;

    if (!cmp) return;

    cards.sort(cmp).forEach(c => grid.appendChild(c));
  }

  function resetAll() {
    if (search) search.value = '';
    if (maxPrice) maxPrice.value = maxPrice.max;
    catChecks.forEach(c => c.checked = true);
    if (sort) sort.value = 'priceAsc';

    apply();
    sortCards(sort?.value);
  }

  function openLightbox(src, alt) {
    if (!lightbox || !lightboxImg) return;
    lightboxImg.src = src;
    lightboxImg.alt = alt || '';
    lightbox.setAttribute('aria-hidden', 'false');
  }

  function closeLightbox() {
    if (!lightbox || !lightboxImg) return;
    lightbox.setAttribute('aria-hidden', 'true');
    lightboxImg.src = '';
  }

  // events
  [search, maxPrice, ...catChecks].forEach(el => {
    if (!el) return;
    el.addEventListener('input', () => {
      apply();
      sortCards(sort?.value);
    });
  });

  if (reset) reset.addEventListener('click', resetAll);
  if (sort) sort.addEventListener('change', () => sortCards(sort.value));

  document.addEventListener('click', (e) => {
    // lightbox close
    if (e.target === lightbox) return closeLightbox();

    // open lightbox on preview image
    const img = e.target.closest('img.preview');
    if (img && img.getAttribute('src')) return openLightbox(img.src, img.alt);

    // buy
    const buy = e.target.closest('.buy');
    if (buy) {
      const title = buy.closest('.card')?.querySelector('.card-title')?.textContent || '';
      alert('Přidáno do košíku: ' + title.trim());
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLightbox();
  });

  // init
  resetAll();
});
