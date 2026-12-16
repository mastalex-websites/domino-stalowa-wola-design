import { calculatePurchaseCosts } from './costs.mjs';
import { initializeMobileNavigation } from './navigation.js';

initializeMobileNavigation();

const siteBase = document.querySelector('meta[name="site-base"]')?.content || '/';

document.querySelector('[data-back]')?.addEventListener('click', () => {
  if (document.referrer.startsWith(location.origin) && history.length > 1) history.back();
  else location.href = siteBase + 'oferty/';
});

function initializeCatalog() {
  const form = document.querySelector('[data-filters]');
  if (!form) return;
  const cards = [...document.querySelectorAll('.catalog-card')];
  const count = document.querySelector('[data-result-count]');
  const empty = document.querySelector('[data-empty]');
  const more = document.querySelector('[data-load-more]');
  const fields = [...form.querySelectorAll('[data-f]')];
  const parameters = new URLSearchParams(location.search);
  let limit = 24;

  fields.forEach(field => {
    if (parameters.has(field.dataset.f)) field.value = parameters.get(field.dataset.f);
  });

  function renderCatalog(resetLimit = true) {
    if (resetLimit) limit = 24;
    const values = Object.fromEntries(fields.map(field => [field.dataset.f, field.value]));
    const matches = cards.filter(card => {
      const data = card.dataset;
      return (!values.cat || data.cats.split(' ').includes(values.cat))
        && (!values.city || data.city === values.city)
        && (!values.amin || Number(data.area) >= Number(values.amin))
        && (!values.amax || Number(data.area) <= Number(values.amax))
        && (!values.pmin || Number(data.price) >= Number(values.pmin))
        && (!values.pmax || Number(data.price) <= Number(values.pmax));
    });
    const visible = new Set(matches.slice(0, limit));
    cards.forEach(card => { card.hidden = !visible.has(card); });
    count.textContent = `Widoczne oferty: ${Math.min(limit, matches.length)} z ${matches.length}`;
    empty.hidden = matches.length > 0;
    more.hidden = limit >= matches.length;

    const nextParameters = new URLSearchParams();
    fields.forEach(field => {
      if (field.value) nextParameters.set(field.dataset.f, field.value);
    });
    const search = nextParameters.toString();
    history.replaceState(null, '', location.pathname + (search ? `?${search}` : ''));
  }

  form.addEventListener('submit', event => {
    event.preventDefault();
    if (form.reportValidity()) renderCatalog();
  });
  form.addEventListener('change', () => {
    if (!form.checkValidity()) return;
    const values = Object.fromEntries(fields.map(field => [field.dataset.f, field.value]));
    let destination;
    if (form.dataset.context === 'category' && values.cat !== form.dataset.defaultCategory) {
      destination = values.cat ? `oferta/${values.cat}/` : 'oferty/';
    }
    if (form.dataset.context === 'city' && values.city !== form.dataset.defaultCity) {
      const citySlug = values.city.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/ł/g, 'l').toLowerCase().replace(/ /g, '-');
      destination = values.city ? `property-city/${citySlug}/` : 'oferty/';
    }
    if (destination) {
      const query = new URLSearchParams();
      fields.forEach(field => { if (field.value) query.set(field.dataset.f, field.value); });
      location.href = siteBase + destination + '?' + query.toString();
      return;
    }
    renderCatalog();
  });
  more.addEventListener('click', () => {
    limit += 24;
    renderCatalog(false);
  });
  const drawer = document.querySelector('.filter-drawer');
  const mobile = matchMedia('(max-width: 760px)');
  const updateDrawer = () => { drawer.open = !mobile.matches; };
  mobile.addEventListener('change', updateDrawer);
  updateDrawer();
  renderCatalog();
}

function initializeGallery() {
  const showcase = document.querySelector('.property-showcase');
  const main = document.querySelector('.property-main-photo');
  if (!main) return;
  const image = main.querySelector('img');
  const thumbnails = [...document.querySelectorAll('[data-photo]')];
  const photos = thumbnails.length ? thumbnails.map(button => button.dataset.photo) : [image.src];
  let index = 0;
  let previousOverflow = '';
  const dialog = document.createElement('dialog');
  dialog.className = 'image-dialog';
  dialog.setAttribute('aria-label', 'Galeria zdjęć nieruchomości');
  dialog.innerHTML = '<img alt=""><button type="button" class="dialog-close" aria-label="Zamknij galerię">×</button><button type="button" class="dialog-previous" aria-label="Poprzednie zdjęcie">←</button><button type="button" class="dialog-next" aria-label="Następne zdjęcie">→</button><p class="dialog-counter" aria-live="polite"></p>';
  document.body.append(dialog);
  const enlarged = dialog.querySelector('img');
  enlarged.alt = image.alt;

  let stageCounter = null;
  if (showcase && photos.length > 1) {
    const prevBtn = document.createElement('button');
    prevBtn.type = 'button';
    prevBtn.className = 'stage-nav stage-prev';
    prevBtn.setAttribute('aria-label', 'Poprzednie zdjęcie');
    prevBtn.textContent = '←';

    const nextBtn = document.createElement('button');
    nextBtn.type = 'button';
    nextBtn.className = 'stage-nav stage-next';
    nextBtn.setAttribute('aria-label', 'Następne zdjęcie');
    nextBtn.textContent = '→';

    stageCounter = document.createElement('span');
    stageCounter.className = 'stage-counter';
    stageCounter.setAttribute('aria-live', 'polite');

    prevBtn.addEventListener('click', event => { event.stopPropagation(); selectPhoto(index - 1); });
    nextBtn.addEventListener('click', event => { event.stopPropagation(); selectPhoto(index + 1); });
    showcase.append(prevBtn, nextBtn, stageCounter);
  }

  function selectPhoto(nextIndex) {
    index = (nextIndex + photos.length) % photos.length;
    image.src = photos[index];
    enlarged.src = photos[index];
    thumbnails.forEach((thumbnail, photoIndex) => thumbnail.setAttribute('aria-pressed', String(photoIndex === index)));
    const label = `${index + 1} / ${photos.length}`;
    dialog.querySelector('.dialog-counter').textContent = label;
    if (stageCounter) stageCounter.textContent = label;
    thumbnails[index]?.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
  }
  if (stageCounter) stageCounter.textContent = `1 / ${photos.length}`;
  thumbnails.forEach((thumbnail, photoIndex) => thumbnail.addEventListener('click', () => selectPhoto(photoIndex)));
  main.addEventListener('click', () => {
    selectPhoto(index);
    previousOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';
    dialog.showModal();
  });
  dialog.querySelector('.dialog-close').addEventListener('click', () => dialog.close());
  dialog.querySelector('.dialog-previous').addEventListener('click', () => selectPhoto(index - 1));
  dialog.querySelector('.dialog-next').addEventListener('click', () => selectPhoto(index + 1));
  dialog.addEventListener('click', event => {
    if (event.target === dialog) dialog.close();
  });
  dialog.addEventListener('keydown', event => {
    if (event.key === 'ArrowLeft') { event.preventDefault(); selectPhoto(index - 1); }
    if (event.key === 'ArrowRight') { event.preventDefault(); selectPhoto(index + 1); }
  });
  dialog.addEventListener('close', () => {
    document.body.style.overflow = previousOverflow;
    main.focus();
  });
}

function initializeMailForms() {
  document.querySelectorAll('form[data-mail]').forEach(form => {
    form.addEventListener('submit', event => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      const values = [...form.elements]
        .filter(field => field.name && field.value && (!['checkbox', 'radio'].includes(field.type) || field.checked))
        .map(field => `${field.name}: ${field.value}`);
      values.push(`Strona oferty: ${location.href}`);
      const subject = encodeURIComponent(form.dataset.subject || 'Zapytanie do Biura Nieruchomości DOMINO');
      const body = encodeURIComponent(values.join('\n'));
      location.href = `mailto:domino@nieruchomosci-stw.pl?subject=${subject}&body=${body}`;
    });
  });
}

function initializeCalculator() {
  const form = document.querySelector('[data-calculator]');
  if (!form) return;
  const currency = new Intl.NumberFormat('pl-PL', { style: 'currency', currency: 'PLN' });
  function updateCosts() {
    const values = new FormData(form);
    const costs = calculatePurchaseCosts({
      price: Number(values.get('price')),
      apartment: values.get('propertyType') === 'apartment',
      landRegister: values.has('landRegister'),
      taxRate: Number(values.get('tax')),
      commissionRate: Number(values.get('commission'))
    });
    document.querySelectorAll('[data-cost]').forEach(output => {
      output.value = currency.format(costs[output.dataset.cost]);
      output.textContent = output.value;
    });
  }
  form.addEventListener('input', () => { if (form.checkValidity()) updateCosts(); });
  form.addEventListener('submit', event => {
    event.preventDefault();
    if (form.reportValidity()) updateCosts();
  });
  updateCosts();
}

document.querySelectorAll('.catalog-photo img').forEach(image => {
  image.addEventListener('error', () => {
    const placeholder = document.createElement('div');
    placeholder.className = 'photo-placeholder';
    placeholder.textContent = 'Brak zdjęcia w ofercie';
    image.replaceWith(placeholder);
  }, { once: true });
});

function initializeCustomSelects() {
  const selects = [...document.querySelectorAll('select')];
  if (!selects.length) return;
  const instances = [];

  function closeAll(except) {
    instances.forEach(instance => {
      if (instance !== except) instance.setOpen(false);
    });
  }

  selects.forEach((select, selectIndex) => {
    if (select.dataset.customSelectReady) return;
    select.dataset.customSelectReady = 'true';

    const wrapper = document.createElement('div');
    wrapper.className = 'custom-select';

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'custom-select-trigger';
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');

    const valueLabel = document.createElement('span');
    valueLabel.className = 'custom-select-value';

    const caret = document.createElement('span');
    caret.className = 'custom-select-caret';
    caret.setAttribute('aria-hidden', 'true');

    trigger.append(valueLabel, caret);

    const menu = document.createElement('div');
    menu.className = 'custom-select-menu';
    menu.setAttribute('role', 'listbox');
    menu.id = `custom-select-menu-${selectIndex}`;
    menu.hidden = true;
    trigger.setAttribute('aria-controls', menu.id);

    const optionButtons = [...select.options].map((option, optionIndex) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'custom-select-option';
      button.setAttribute('role', 'option');
      button.dataset.index = String(optionIndex);
      button.textContent = option.textContent;
      button.addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();
        select.selectedIndex = optionIndex;
        sync();
        setOpen(false);
        trigger.focus();
        select.dispatchEvent(new Event('input', { bubbles: true }));
        select.dispatchEvent(new Event('change', { bubbles: true }));
      });
      menu.append(button);
      return button;
    });

    function sync() {
      const selected = select.options[select.selectedIndex] || select.options[0];
      valueLabel.textContent = selected ? selected.textContent : '';
      optionButtons.forEach((button, index) => {
        button.setAttribute('aria-selected', String(index === select.selectedIndex));
      });
    }

    function setOpen(open) {
      wrapper.classList.toggle('is-open', open);
      trigger.setAttribute('aria-expanded', String(open));
      menu.hidden = !open;
    }

    trigger.addEventListener('click', event => {
      event.preventDefault();
      event.stopPropagation();
      const willOpen = menu.hidden;
      closeAll(instance);
      setOpen(willOpen);
      if (willOpen) {
        const active = optionButtons[select.selectedIndex] || optionButtons[0];
        active?.scrollIntoView({ block: 'nearest' });
      }
    });

    wrapper.addEventListener('keydown', event => {
      const focusedIndex = document.activeElement?.classList?.contains('custom-select-option')
        ? Number(document.activeElement.dataset.index)
        : select.selectedIndex;
      if (event.key === 'Escape' && !menu.hidden) {
        event.preventDefault();
        setOpen(false);
        trigger.focus();
      } else if (event.key === 'ArrowDown') {
        event.preventDefault();
        if (menu.hidden) {
          closeAll(instance);
          setOpen(true);
        }
        const next = Math.min(optionButtons.length - 1, (focusedIndex < 0 ? 0 : focusedIndex) + 1);
        optionButtons[next]?.focus();
      } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        if (menu.hidden) {
          closeAll(instance);
          setOpen(true);
        }
        const prev = Math.max(0, focusedIndex - 1);
        optionButtons[prev]?.focus();
      }
    });

    select.addEventListener('change', sync);
    select.classList.add('custom-select-native');
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');

    select.before(wrapper);
    wrapper.append(trigger, select, menu);

    const instance = { wrapper, setOpen };
    instances.push(instance);
    sync();
  });

  document.addEventListener('click', event => {
    if (!event.target.closest('.custom-select')) closeAll();
  });
}

function initializePropertyReadability() {
  if (!document.body.classList.contains('property-page')) return;
  const mainEl = document.querySelector('.subpage-main');
  const showcase = document.querySelector('.property-showcase');
  if (!mainEl || !showcase) return;

  const titleWrap = showcase.querySelector('.property-title');
  const headingText = titleWrap?.querySelector('h1')?.textContent?.trim() || document.title;
  const priceText = titleWrap?.querySelector(':scope > strong')?.textContent?.trim() || '';
  const refParagraph = [...(titleWrap?.querySelectorAll('p') || [])].find(p => !p.classList.contains('eyebrow'));
  const refText = refParagraph?.textContent?.trim() || '';

  // 1. Clean dedicated header above gallery (unobstructed photo!)
  const header = document.createElement('header');
  header.className = 'property-header';
  const h1 = document.createElement('h1');
  h1.textContent = headingText;
  header.append(h1);

  const metaRow = document.createElement('div');
  metaRow.className = 'property-header-meta';
  if (priceText) {
    const priceBadge = document.createElement('strong');
    priceBadge.className = 'property-price-pill';
    priceBadge.textContent = priceText;
    metaRow.append(priceBadge);
  }
  if (refText) {
    const refBadge = document.createElement('span');
    refBadge.className = 'property-ref-pill';
    refBadge.textContent = refText;
    metaRow.append(refBadge);
  }
  if (metaRow.childElementCount) header.append(metaRow);

  showcase.before(header);
  titleWrap?.remove();

  // 2. Build 2-column workspace: left = structured reading cards, right = sticky summary & contact
  const thumbnails = document.querySelector('.property-thumbnails');
  const factsStrip = document.querySelector('.property-facts-strip');
  const intro = document.querySelector('.property-intro');
  const info = document.querySelector('.property-information');
  const closing = document.querySelector('.property-closing');

  const workspace = document.createElement('div');
  workspace.className = 'property-workspace';

  const mainCol = document.createElement('div');
  mainCol.className = 'property-main-col';

  const sidebar = document.createElement('aside');
  sidebar.className = 'property-sidebar';
  sidebar.setAttribute('aria-label', 'Podsumowanie i kontakt');

  // Populate sticky sidebar card
  const sideCard = document.createElement('div');
  sideCard.className = 'property-side-card';

  if (priceText) {
    const sidePrice = document.createElement('div');
    sidePrice.className = 'side-price';
    sidePrice.innerHTML = `<span class="side-label">Cena</span><strong>${priceText}</strong>`;
    sideCard.append(sidePrice);
  }

  if (factsStrip) {
    const quickSpecs = document.createElement('dl');
    quickSpecs.className = 'side-quick-specs';
    [...factsStrip.querySelectorAll(':scope > div')].slice(0, 6).forEach(item => {
      quickSpecs.append(item.cloneNode(true));
    });
    sideCard.append(quickSpecs);
  }

  const sideActions = document.createElement('div');
  sideActions.className = 'side-actions';
  sideActions.innerHTML = `
    <a class="side-btn side-btn-primary" href="tel:+48509026303">Zadzwoń: 509 026 303</a>
    <a class="side-btn side-btn-secondary" href="tel:+48535026333">Zadzwoń: 535 026 333</a>
    <a class="side-link" href="#zapytanie">Zapytaj przez formularz ↓</a>
    <a class="side-link" href="${siteBase}kalkulator-oplat/">Kalkulator opłat ↗</a>
  `;
  sideCard.append(sideActions);

  const sideOffice = document.createElement('p');
  sideOffice.className = 'side-office';
  sideOffice.innerHTML = '<strong>Biuro Nieruchomości DOMINO</strong><br/>al. Jana Pawła II 25/2, Stalowa Wola<br/>pon.–pt. 9.30–17.00';
  sideCard.append(sideOffice);

  sidebar.append(sideCard);

  // Move key specs bar to top of left column
  if (factsStrip) {
    mainCol.append(factsStrip);
  }

  // Extract lead copy (if non-empty) into a crisp intro card, drop duplicate photo & "Czytaj więcej"
  if (intro) {
    const lead = intro.querySelector('.lead-copy');
    if (lead && lead.textContent.trim()) {
      const leadCard = document.createElement('section');
      leadCard.className = 'property-card property-lead-card';
      leadCard.append(lead);
      mainCol.append(leadCard);
    }
    intro.remove();
  }

  // Restructure scattered description blocks into clean uniform chapters
  if (info) {
    const sectionsWrap = document.createElement('div');
    sectionsWrap.className = 'property-sections';
    const extraBlocks = [];

    // Remove mid-article duplicate photos
    info.querySelectorAll('.description-break').forEach(el => el.remove());

    [...info.querySelectorAll('.description-block')].forEach(block => {
      // Clean raw WordPress bullets inside list items
      block.querySelectorAll('.detail-features li').forEach(item => {
        const walker = document.createTreeWalker(item, NodeFilter.SHOW_TEXT);
        let node;
        while ((node = walker.nextNode())) {
          if (node.textContent.trim()) {
            node.textContent = node.textContent.replace(/^\s*[•–—\-·]+\s*/, '');
            break;
          }
        }
      });

      const h2 = block.querySelector(':scope > h2');
      const copy = block.querySelector(':scope > .description-copy');
      if (copy && !copy.textContent.trim() && !copy.querySelector('img, iframe, video')) {
        copy.replaceChildren();
      }

      const h2Text = (h2?.textContent || '').trim();
      const copyText = (copy?.textContent || '').trim();
      const fullText = `${h2Text} ${copyText}`;

      // Skip empty blocks or redundant standalone "Cena: ..." banners
      if (!h2Text && !copyText) return;
      if (!copyText && /^cena\s*:/i.test(h2Text)) return;

      // Skip duplicate office contact cards inside description
      if (/al\.\s*jana\s+pawła\s+ii\s+25\/2/i.test(fullText) && /509[\s-]?026[\s-]?303/i.test(fullText) && copyText.length < 420) {
        return;
      }

      // Move boilerplate (credit/presentation/legal notes) into collapsible footer drawer
      if (/^poza tym\b/i.test(h2Text) || (/kredytu hipotecznego/i.test(fullText) && /dokumentu tożsamości|transakcji wiązanych/i.test(fullText))) {
        extraBlocks.push({ h2Text, copy });
        return;
      }

      const card = document.createElement('section');
      card.className = 'property-card';
      if (block.classList.contains('features-section')) {
        card.classList.add('property-card-features');
      }
      if (!copyText) {
        card.classList.add('property-card-callout');
      }

      if (h2) {
        h2.textContent = h2Text.replace(/^\s*[•–—\-·]+\s*/, '');
        card.append(h2);
      }
      if (copy && copyText) {
        card.append(copy);
      }
      sectionsWrap.append(card);
    });

    if (extraBlocks.length) {
      const extraDetails = document.createElement('details');
      extraDetails.className = 'property-extra-drawer';
      const summary = document.createElement('summary');
      summary.innerHTML = 'Informacje organizacyjne i pomoc w finansowaniu <span aria-hidden="true">+</span>';
      extraDetails.append(summary);
      const body = document.createElement('div');
      body.className = 'property-extra-body';
      extraBlocks.forEach(({ copy }) => {
        if (copy) body.append(copy);
      });
      extraDetails.append(body);
      sectionsWrap.append(extraDetails);
    }

    mainCol.append(sectionsWrap);
    info.remove();
  }

  closing?.remove();

  workspace.append(mainCol, sidebar);
  const anchorAfter = thumbnails || showcase;
  anchorAfter.after(workspace);
}

initializeCatalog();
initializeGallery();
initializeMailForms();
initializeCalculator();
initializePropertyReadability();
initializeCustomSelects();
