(function () {
  var path = (window.location.pathname || '').toLowerCase();
  var unitMap = { tec: 1, print: 2, academy: 3, capital: 4 };
  var unitSlug = null;
  if (path === '/tec' || path.indexOf('/tec/') === 0 || path.indexOf('tec.html') !== -1) unitSlug = 'tec';
  else if (path === '/print' || path.indexOf('/print/') === 0 || path.indexOf('print.html') !== -1) unitSlug = 'print';
  else if (path === '/academy' || path.indexOf('/academy/') === 0 || path.indexOf('academy.html') !== -1) unitSlug = 'academy';
  else if (path === '/capital' || path.indexOf('/capital/') === 0 || path.indexOf('capital.html') !== -1) unitSlug = 'capital';
  if (!unitSlug) return;

  var unitId = unitMap[unitSlug];

  function fmtKz(val) {
    var n = Number(val || 0);
    if (!Number.isFinite(n) || n <= 0) return 'Sob Cotação';
    return n.toLocaleString('pt-AO', { maximumFractionDigits: 0 }) + ' Kz';
  }

  function esc(str) {
    return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function normKey(str) {
    return String(str || '')
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .toLowerCase()
      .replace(/&/g, ' e ')
      .replace(/[^a-z0-9]+/g, ' ')
      .trim();
  }

  var slugAliases = {
    'digitalizacao-processos-empresariais': 'digitalizacao-processos',
    'formalizacao-legalizacao-empresas': 'constituicao-legalizacao-empresas',
    'recrutamento-gestao-pessoas': 'consultoria-recursos-humanos'
  };

  function buildServiceCard(unitSlug, s) {
    var cardEl = document.createElement('a');
    cardEl.setAttribute('data-dynamic-service-id', String(s.id));
    cardEl.href = unitSlug === 'capital' ? '#solicitar-cotacao' : '#solicitar';

    var defaultImg = (s.image && String(s.image).trim())
      ? String(s.image).trim()
      : (unitSlug === 'capital'
        ? '/images/services/service-consultoria-rh.jpg'
        : '/images/services/service-digitalizacao-processos.jpg');
    var badgeLabel = unitSlug === 'capital' ? 'RACHI Human Capital' : 'RACHI Tec';
    var desc = s.short_description || s.description || 'Serviço especializado disponibilizado pela RACHI.';
    var arrowSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';

    if (unitSlug === 'tec') {
      cardEl.className = 'service-card card-accent-blue group text-decoration-none';
      cardEl.innerHTML =
        '<div>' +
          '<div class="relative w-full h-48 rounded-2xl overflow-hidden mb-5 bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-800/80 shadow-xs">' +
            '<img src="' + defaultImg + '" alt="' + esc(s.name) + '" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">' +
            '<div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>' +
          '</div>' +
          '<span class="badge-category badge-cat-blue mb-2">' + badgeLabel + '</span>' +
          '<h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug group-hover:text-[#0050f0] transition-colors">' + esc(s.name) + '</h3>' +
          '<p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed min-h-[44px]">' + esc(desc) + '</p>' +
        '</div>' +
        '<div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80">' +
          '<div class="w-full py-3 px-4 rounded-xl bg-slate-900 dark:bg-slate-800 text-white font-bold text-xs transition-all duration-300 flex items-center justify-center gap-2 group-hover:bg-[#0050f0]">' +
            '<span>Ver Detalhes &amp; Solicitar Proposta</span>' + arrowSvg +
          '</div>' +
        '</div>';
      return cardEl;
    }

    cardEl.className = 'flex flex-col justify-between p-6 rounded-3xl bg-white dark:bg-[#0c1527] border border-slate-200/80 dark:border-white/10 hover:border-[#0050f0]/50 shadow-xs hover:shadow-xl transition-all duration-300 group text-decoration-none';
    cardEl.innerHTML =
      '<div>' +
        '<div class="relative w-full h-48 rounded-2xl overflow-hidden mb-5 bg-slate-100 dark:bg-[#071326] border border-slate-200/60 dark:border-white/10">' +
          '<img src="' + defaultImg + '" alt="' + esc(s.name) + '" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">' +
          '<div class="absolute inset-0 bg-gradient-to-t from-[#071326]/65 via-transparent to-transparent"></div>' +
        '</div>' +
        '<span class="inline-flex items-center text-[#0050f0] dark:text-[#38bdf8] text-[11px] font-extrabold uppercase tracking-wider mb-2">' + badgeLabel + '</span>' +
        '<h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug group-hover:text-[#0050f0] dark:group-hover:text-[#38bdf8] transition-colors" style="font-family: \'Outfit\', sans-serif;">' + esc(s.name) + '</h3>' +
        '<p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed min-h-[44px]">' + esc(desc) + '</p>' +
      '</div>' +
      '<div class="mt-6 pt-4 border-t border-slate-100 dark:border-white/10">' +
        '<div class="w-full py-3 px-4 rounded-xl bg-[#071326] dark:bg-white/10 text-white font-bold text-xs transition-all duration-300 flex items-center justify-center gap-2 group-hover:bg-[#0050f0]">' +
          '<span>Ver Detalhes &amp; Solicitar Proposta</span>' + arrowSvg +
        '</div>' +
      '</div>';
    return cardEl;
  }

  async function syncUnitCatalog() {
    try {
      var res = await fetch('/api/catalog', { cache: 'no-store', headers: { Accept: 'application/json' } });
      if (!res.ok) return;
      var data = await res.json();
      var services = (data.services || []).filter(function (s) {
        return Number(s.business_unit_id) === unitId;
      });

      // Print tem a sua própria secção dedicada (#catalogo-print-dinamico) com filtros e paginação
      if (services.length > 0 && unitSlug !== 'academy' && unitSlug !== 'print') {
        var existingLinks = Array.prototype.slice.call(document.querySelectorAll('a[href*="/' + unitSlug + '/servicos/"]'));
        var bySlug = {};
        services.forEach(function (s) {
          var sSlug = String(s.slug || '').toLowerCase().trim();
          if (sSlug) bySlug[sSlug] = s;
        });

        var matchedSlugs = {};
        var existingTitles = {};
        var gridContainer = null;

        existingLinks.forEach(function (link) {
          var href = link.getAttribute('href') || '';
          var m = href.match(/\/servicos\/([^/?#]+)/);
          if (!m) return;
          var slug = m[1].toLowerCase().trim();
          var card = link.closest('article, .service-card, .group, .rounded-2xl, .rounded-3xl');
          if (!gridContainer && card && card.parentElement) gridContainer = card.parentElement;

          matchedSlugs[slug] = true;
          if (card) {
            var h = card.querySelector('h2, h3, h4');
            if (h && h.textContent) existingTitles[normKey(h.textContent)] = true;
            if (bySlug[slug]) {
              var dbItem = bySlug[slug];
              if (h && dbItem.name) {
                h.textContent = dbItem.name;
                existingTitles[normKey(dbItem.name)] = true;
              }
              var p = card.querySelector('p');
              if (p && (dbItem.short_description || dbItem.description)) {
                p.textContent = dbItem.short_description || dbItem.description;
              }
              if (dbItem.image && String(dbItem.image).trim()) {
                var imgEl = card.querySelector('img');
                if (imgEl) imgEl.src = String(dbItem.image).trim();
              }
            }
          }
        });

        // Append ONLY genuinely new services created in Admin Panel (skip legacy duplicate slugs & duplicate titles)
        if (gridContainer) {
          var seenDynamicTitles = {};
          services.forEach(function (s) {
            var rawSlug = String(s.slug || '').toLowerCase().trim();
            var canonicalSlug = slugAliases[rawSlug] || rawSlug;
            var titleKey = normKey(s.name);
            if (matchedSlugs[rawSlug] || matchedSlugs[canonicalSlug]) return;
            if (titleKey && (existingTitles[titleKey] || seenDynamicTitles[titleKey])) return;
            if (gridContainer.querySelector('[data-dynamic-service-id="' + s.id + '"]')) return;
            if (titleKey) seenDynamicTitles[titleKey] = true;
            gridContainer.appendChild(buildServiceCard(unitSlug, s));
          });
        }
      }

      if (unitSlug === 'academy' && Array.isArray(data.courses) && data.courses.length > 0) {
        var courseLinks = Array.prototype.slice.call(document.querySelectorAll('a[href*="/academy/cursos/"]'));
        var existingCourseSlugs = {};
        var courseGrid = null;
        courseLinks.forEach(function (a) {
          var m = (a.getAttribute('href') || '').match(/\/academy\/cursos\/([^/?#]+)/);
          if (m) existingCourseSlugs[m[1]] = true;
          var card = a.closest('article, .group, .rounded-2xl, .rounded-3xl');
          if (!courseGrid && card && card.parentElement) courseGrid = card.parentElement;
        });
        if (courseGrid) {
          data.courses.forEach(function (course) {
            if (existingCourseSlugs[course.slug]) return;
            if (courseGrid.querySelector('[data-dynamic-course-id="' + course.id + '"]')) return;
            var el = document.createElement('div');
            el.setAttribute('data-dynamic-course-id', String(course.id));
            el.className = 'rounded-2xl bg-white dark:bg-[#0c1527] border border-slate-200/80 dark:border-white/10 p-6 shadow-sm flex flex-col justify-between gap-4';
            var courseThumb = (course.thumbnail && String(course.thumbnail).trim()) ? String(course.thumbnail).trim() : '';
            el.innerHTML =
              (courseThumb ? '<div class="w-full h-40 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-white/10"><img src="' + esc(courseThumb) + '" alt="' + esc(course.name) + '" class="w-full h-full object-cover" loading="lazy"></div>' : '') +
              '<div class="space-y-2">' +
                '<span class="inline-flex items-center text-[11px] font-extrabold uppercase tracking-wider text-[#0050f0] dark:text-[#38bdf8]">RACHI Academy • ' + esc((course.duration_hours || 20) + 'h') + '</span>' +
                '<h3 class="text-lg font-extrabold text-slate-900 dark:text-white" style="font-family:Outfit">' + esc(course.name) + '</h3>' +
                '<p class="text-sm text-slate-600 dark:text-slate-300">' + esc(course.short_description || course.description || 'Formação profissional certificada pela RACHI Academy.') + '</p>' +
              '</div>' +
              '<div class="pt-4 border-t border-slate-100 dark:border-white/10 flex items-center justify-between gap-3">' +
                '<div class="text-base font-black text-[#0050f0]" style="font-family:Outfit">' + esc(fmtKz(course.price)) + '</div>' +
                '<a href="/academy/cursos/' + esc(course.slug) + '" class="px-4 py-2 rounded-xl bg-[#0050f0] hover:bg-[#0040d0] text-white text-xs font-bold transition">Ver Curso</a>' +
              '</div>';
            courseGrid.appendChild(el);
          });
        }
      }
    } catch (_) {}
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', syncUnitCatalog);
  } else {
    syncUnitCatalog();
  }
})();
