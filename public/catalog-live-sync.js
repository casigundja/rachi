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

  async function syncUnitCatalog() {
    try {
      var res = await fetch('/api/catalog', { cache: 'no-store', headers: { Accept: 'application/json' } });
      if (!res.ok) return;
      var data = await res.json();
      var services = (data.services || []).filter(function (s) {
        return Number(s.business_unit_id) === unitId;
      });

      if (services.length > 0 && unitSlug !== 'academy') {
        var existingLinks = Array.prototype.slice.call(document.querySelectorAll('a[href*="/' + unitSlug + '/servicos/"]'));
        var bySlug = {};
        services.forEach(function (s) { bySlug[String(s.slug || '')] = s; });

        var matchedSlugs = {};
        var gridContainer = null;

        existingLinks.forEach(function (link) {
          var href = link.getAttribute('href') || '';
          var m = href.match(/\/servicos\/([^/?#]+)/);
          if (!m) return;
          var slug = m[1];
          var card = link.closest('article, .service-card, .group, .rounded-2xl, .rounded-3xl');
          if (!gridContainer && card && card.parentElement) gridContainer = card.parentElement;

          if (bySlug[slug]) {
            matchedSlugs[slug] = true;
            var dbItem = bySlug[slug];
            if (card) {
              var h = card.querySelector('h2, h3, h4');
              if (h && dbItem.name) h.textContent = dbItem.name;
              var p = card.querySelector('p');
              if (p && (dbItem.short_description || dbItem.description)) {
                p.textContent = dbItem.short_description || dbItem.description;
              }
            }
          }
        });

        // Append newly created services from Admin Panel that are not yet in static HTML
        if (gridContainer) {
          services.forEach(function (s) {
            if (matchedSlugs[s.slug]) return;
            if (gridContainer.querySelector('[data-dynamic-service-id="' + s.id + '"]')) return;
            var cardEl = document.createElement('div');
            cardEl.setAttribute('data-dynamic-service-id', String(s.id));
            cardEl.className = 'rounded-2xl bg-white dark:bg-[#0c1527] border border-slate-200/80 dark:border-white/10 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between gap-4';
            cardEl.innerHTML =
              '<div class="space-y-2.5">' +
                '<span class="inline-flex items-center text-[11px] font-extrabold uppercase tracking-wider text-[#0050f0] dark:text-[#38bdf8]">Serviço Oficial RACHI</span>' +
                '<h3 class="text-lg font-extrabold text-slate-900 dark:text-white" style="font-family:Outfit">' + esc(s.name) + '</h3>' +
                '<p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">' + esc(s.short_description || s.description || 'Serviço especializado disponibilizado pela RACHI.') + '</p>' +
              '</div>' +
              '<div class="pt-4 border-t border-slate-100 dark:border-white/10 flex items-center justify-between gap-3">' +
                '<div><div class="text-[10px] uppercase font-bold text-slate-400">A partir de</div><div class="text-base font-black text-[#0050f0] dark:text-[#38bdf8]" style="font-family:Outfit">' + esc(fmtKz(s.base_price)) + '</div></div>' +
                '<a href="' + (unitSlug === 'capital' ? '#solicitar-cotacao' : '#solicitar') + '" class="px-4 py-2 rounded-xl bg-[#0050f0] hover:bg-[#0040d0] text-white text-xs font-bold transition">Solicitar Proposta</a>' +
              '</div>';
            gridContainer.appendChild(cardEl);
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
            el.innerHTML =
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
