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

  function levelLabel(lvl) {
    var l = String(lvl || '').toLowerCase();
    if (l === 'beginner') return 'Iniciante';
    if (l === 'advanced') return 'Avançado';
    return 'Intermédio';
  }

  var slugAliases = {
    'digitalizacao-processos-empresariais': 'digitalizacao-processos',
    'formalizacao-legalizacao-empresas': 'constituicao-legalizacao-empresas',
    'recrutamento-gestao-pessoas': 'consultoria-recursos-humanos'
  };

  var arrowSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';

  function buildServiceCard(uSlug, s) {
    var cardEl = document.createElement('a');
    cardEl.setAttribute('data-dynamic-service-id', String(s.id));
    cardEl.href = s.slug
      ? '/' + uSlug + '/servicos/' + encodeURIComponent(String(s.slug))
      : (uSlug === 'capital' ? '#solicitar-cotacao' : '#solicitar');

    var customImg = (s.image && String(s.image).trim()) ? String(s.image).trim() : '';
    var defaultImg = customImg || (uSlug === 'capital'
      ? '/images/services/service-consultoria-rh.jpg'
      : '/images/services/service-digitalizacao-processos.jpg');
    var badgeLabel = uSlug === 'capital' ? 'RACHI Human Capital' : 'RACHI Tec';
    var desc = s.short_description || s.description || 'Serviço especializado disponibilizado pela RACHI.';
    var priceNum = Number(s.base_price || 0);
    var priceHtml = priceNum > 0
      ? '<div class="mt-3 text-xs font-extrabold text-[#0050f0] dark:text-[#38bdf8]" style="font-family:\'Outfit\',sans-serif;">A partir de ' + esc(fmtKz(priceNum)) + '</div>'
      : '';

    if (uSlug === 'tec') {
      cardEl.className = 'service-card card-accent-blue group text-decoration-none';
      cardEl.innerHTML =
        '<div>' +
          '<div class="relative w-full h-48 rounded-2xl overflow-hidden mb-5 bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-800/80 shadow-xs">' +
            '<img src="' + esc(defaultImg) + '" alt="' + esc(s.name) + '" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">' +
            '<div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>' +
          '</div>' +
          '<span class="inline-flex items-center text-[#0050f0] dark:text-[#38bdf8] text-[11px] font-extrabold uppercase tracking-wider mb-2">' + badgeLabel + '</span>' +
          '<h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug group-hover:text-[#0050f0] transition-colors" style="font-family:\'Outfit\',sans-serif;">' + esc(s.name) + '</h3>' +
          '<p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed min-h-[44px]">' + esc(desc) + '</p>' +
          priceHtml +
        '</div>' +
        '<div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80">' +
          '<div class="w-full py-3 px-4 rounded-xl bg-[#071326] dark:bg-white/10 text-white font-bold text-xs transition-all duration-300 flex items-center justify-center gap-2 group-hover:bg-[#0050f0]">' +
            '<span>Ver Detalhes &amp; Solicitar Proposta</span>' + arrowSvg +
          '</div>' +
        '</div>';
      return cardEl;
    }

    cardEl.className = 'flex flex-col justify-between p-6 rounded-3xl bg-white dark:bg-[#0c1527] border border-slate-200/80 dark:border-white/10 hover:border-[#0050f0]/50 shadow-xs hover:shadow-xl transition-all duration-300 group text-decoration-none';
    cardEl.innerHTML =
      '<div>' +
        '<div class="relative w-full h-48 rounded-2xl overflow-hidden mb-5 bg-slate-100 dark:bg-[#071326] border border-slate-200/60 dark:border-white/10">' +
          '<img src="' + esc(defaultImg) + '" alt="' + esc(s.name) + '" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">' +
          '<div class="absolute inset-0 bg-gradient-to-t from-[#071326]/65 via-transparent to-transparent"></div>' +
        '</div>' +
        '<span class="inline-flex items-center text-[#0050f0] dark:text-[#38bdf8] text-[11px] font-extrabold uppercase tracking-wider mb-2">' + badgeLabel + '</span>' +
        '<h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug group-hover:text-[#0050f0] dark:group-hover:text-[#38bdf8] transition-colors" style="font-family:\'Outfit\',sans-serif;">' + esc(s.name) + '</h3>' +
        '<p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed min-h-[44px]">' + esc(desc) + '</p>' +
        priceHtml +
      '</div>' +
      '<div class="mt-6 pt-4 border-t border-slate-100 dark:border-white/10">' +
        '<div class="w-full py-3 px-4 rounded-xl bg-[#071326] dark:bg-white/10 text-white font-bold text-xs transition-all duration-300 flex items-center justify-center gap-2 group-hover:bg-[#0050f0]">' +
          '<span>Ver Detalhes &amp; Solicitar Proposta</span>' + arrowSvg +
        '</div>' +
      '</div>';
    return cardEl;
  }

  function renderAcademyCatalog(courses, academyServices, inactiveCourseSlugs) {
    var cursosSection = document.getElementById('cursos');
    if (!cursosSection) return;
    var container = cursosSection.querySelector('.max-w-7xl') || cursosSection;

    var inactiveSet = {};
    (inactiveCourseSlugs || []).forEach(function (s) { inactiveSet[String(s).toLowerCase()] = true; });

    // Update or hide the featured static showcase if Engenharia Social was edited or paused/deleted
    var engCourse = courses.find(function (c) { return String(c.slug || '').toLowerCase() === 'engenharia-social-institucional'; });
    var staticHeader = container.querySelector('.text-center.max-w-4xl');
    var staticGrid = container.querySelector('.grid.grid-cols-1.lg\\:grid-cols-12');
    if (engCourse) {
      if (staticHeader) {
        var h2 = staticHeader.querySelector('h2');
        if (h2 && engCourse.name) h2.textContent = engCourse.name;
        var p = staticHeader.querySelector('p');
        if (p && (engCourse.short_description || engCourse.description)) {
          p.textContent = engCourse.short_description || engCourse.description;
        }
      }
      if (staticGrid && engCourse.thumbnail && String(engCourse.thumbnail).trim()) {
        var featImg = staticGrid.querySelector('img');
        if (featImg) featImg.src = String(engCourse.thumbnail).trim();
      }
    } else if (inactiveSet['engenharia-social-institucional']) {
      if (staticHeader) staticHeader.style.display = 'none';
      if (staticGrid) staticGrid.style.display = 'none';
    }

    // Build / update live catalog of ALL published courses right at the top of #cursos
    var wrapper = document.getElementById('catalogo-academy-dinamico');
    if (!wrapper) {
      wrapper = document.createElement('div');
      wrapper.id = 'catalogo-academy-dinamico';
      wrapper.className = 'space-y-8 pb-6 border-b border-slate-200/80 dark:border-white/10';
      container.insertBefore(wrapper, container.firstChild);
    }

    if (!courses.length && !(academyServices && academyServices.length)) {
      wrapper.style.display = 'none';
      return;
    }

    wrapper.style.display = 'block';
    var html = '';

    if (courses.length > 0) {
      html +=
        '<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">' +
          '<div>' +
            '<span class="block text-xs font-extrabold uppercase tracking-wider text-[#0050f0] dark:text-[#38bdf8] mb-2">CATÁLOGO OFICIAL • RACHI ACADEMY</span>' +
            '<h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-slate-900 dark:text-white tracking-tight" style="font-family:\'Outfit\',sans-serif;">Cursos &amp; Certificações Disponíveis</h2>' +
            '<p class="mt-2 text-sm text-slate-600 dark:text-slate-300 max-w-2xl">Formações oficiais com certificação reconhecida e inscrição imediata online.</p>' +
          '</div>' +
          '<div class="text-xs font-bold text-slate-500 dark:text-slate-400">' + courses.length + (courses.length === 1 ? ' formação disponível' : ' formações disponíveis') + '</div>' +
        '</div>' +
        '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">';

      courses.forEach(function (course) {
        var thumb = (course.thumbnail && String(course.thumbnail).trim())
          ? String(course.thumbnail).trim()
          : '/images/courses/' + encodeURIComponent(course.slug) + '.jpg';
        var catText = course.category_name || 'Formação Executiva';
        var durText = (Number(course.duration_hours || 0) > 0 ? course.duration_hours + 'h' : 'Sob consulta');
        var descText = course.short_description || course.description || 'Formação profissional certificada pela RACHI Academy.';

        html +=
          '<article data-dynamic-course-id="' + esc(course.id) + '" class="group flex flex-col justify-between rounded-3xl bg-white dark:bg-[#0c1527] border border-slate-200/80 dark:border-white/10 hover:border-[#0050f0]/50 shadow-xs hover:shadow-xl transition-all duration-300 overflow-hidden">' +
            '<div>' +
              '<div class="relative w-full h-48 bg-[#071326] overflow-hidden border-b border-slate-100 dark:border-white/10">' +
                '<img src="' + esc(thumb) + '" onerror="this.onerror=null;this.src=\'/images/areas/rachi-academy.png\'" alt="' + esc(course.name) + '" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">' +
                '<div class="absolute inset-0 bg-gradient-to-t from-[#071326]/75 via-[#071326]/15 to-transparent"></div>' +
                '<div class="absolute bottom-3 left-4 right-4 flex items-center justify-between text-[11px] font-bold text-white/95">' +
                  '<span>' + esc(levelLabel(course.level)) + '</span>' +
                  '<span>' + esc(durText) + '</span>' +
                '</div>' +
              '</div>' +
              '<div class="p-6 space-y-2.5">' +
                '<span class="block text-[11px] font-extrabold uppercase tracking-wider text-[#0050f0] dark:text-[#38bdf8]">' + esc(catText) + '</span>' +
                '<h3 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white leading-snug group-hover:text-[#0050f0] dark:group-hover:text-[#38bdf8] transition-colors" style="font-family:\'Outfit\',sans-serif;">' + esc(course.name) + '</h3>' +
                '<p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-3">' + esc(descText) + '</p>' +
              '</div>' +
            '</div>' +
            '<div class="px-6 pb-6 pt-4 border-t border-slate-100 dark:border-white/10 flex items-center justify-between gap-3">' +
              '<div>' +
                '<span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Investimento</span>' +
                '<span class="text-lg font-black text-[#0050f0] dark:text-[#38bdf8]" style="font-family:\'Outfit\',sans-serif;">' + esc(fmtKz(course.price)) + '</span>' +
              '</div>' +
              '<a href="/academy/cursos/' + esc(course.slug) + '" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#0050f0] hover:bg-[#0040d0] text-white text-xs font-bold shadow-xs transition">' +
                '<span>Ver Curso</span>' + arrowSvg +
              '</a>' +
            '</div>' +
          '</article>';
      });

      html += '</div>';
    }

    if (academyServices && academyServices.length > 0) {
      html +=
        '<div class="pt-6 space-y-5">' +
          '<div>' +
            '<span class="block text-xs font-extrabold uppercase tracking-wider text-[#0050f0] dark:text-[#38bdf8] mb-1">SERVIÇOS DE CAPACITAÇÃO • RACHI ACADEMY</span>' +
            '<h3 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white" style="font-family:\'Outfit\',sans-serif;">Programas &amp; Serviços Corporativos</h3>' +
          '</div>' +
          '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">';

      academyServices.forEach(function (srv) {
        var img = (srv.image && String(srv.image).trim()) ? String(srv.image).trim() : '/images/areas/rachi-academy.png';
        html +=
          '<div data-dynamic-service-id="' + esc(srv.id) + '" class="rounded-2xl bg-white dark:bg-[#0c1527] border border-slate-200/80 dark:border-white/10 p-5 flex flex-col justify-between gap-4 shadow-xs">' +
            '<div class="space-y-3">' +
              (srv.image ? '<div class="w-full h-36 rounded-xl overflow-hidden bg-slate-100 dark:bg-[#071326]"><img src="' + esc(img) + '" alt="' + esc(srv.name) + '" class="w-full h-full object-cover" loading="lazy"></div>' : '') +
              '<h4 class="text-base font-black text-slate-900 dark:text-white" style="font-family:\'Outfit\',sans-serif;">' + esc(srv.name) + '</h4>' +
              '<p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">' + esc(srv.short_description || srv.description || '') + '</p>' +
            '</div>' +
            '<div class="pt-3 border-t border-slate-100 dark:border-white/10 flex items-center justify-between gap-2">' +
              '<span class="text-sm font-black text-[#0050f0] dark:text-[#38bdf8]" style="font-family:\'Outfit\',sans-serif;">' + esc(fmtKz(srv.base_price)) + '</span>' +
              '<a href="#contactos" class="px-3.5 py-2 rounded-xl bg-[#0050f0] hover:bg-[#0040d0] text-white text-xs font-bold transition">Solicitar Proposta</a>' +
            '</div>' +
          '</div>';
      });
      html += '</div></div>';
    }

    wrapper.innerHTML = html;
  }

  function renderCapitalJobs(jobs) {
    var existing = document.getElementById('vagas-capital-dinamico');
    if (!jobs || !jobs.length) {
      if (existing) existing.style.display = 'none';
      return;
    }
    var servicosSec = document.getElementById('servicos-capital');
    if (!servicosSec) return;

    var sec = existing;
    if (!sec) {
      sec = document.createElement('section');
      sec.id = 'vagas-capital-dinamico';
      sec.className = 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20';
      servicosSec.insertAdjacentElement('afterend', sec);
    }
    sec.style.display = 'block';

    var html =
      '<div class="rounded-3xl bg-white dark:bg-[#0c1527] border border-slate-200/80 dark:border-white/10 p-6 sm:p-10 shadow-xs space-y-6">' +
        '<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">' +
          '<div>' +
            '<span class="block text-xs font-extrabold uppercase tracking-wider text-[#0050f0] dark:text-[#38bdf8] mb-1">OPORTUNIDADES DE CARREIRA • RACHI HUMAN CAPITAL</span>' +
            '<h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white" style="font-family:\'Outfit\',sans-serif;">Vagas Abertas</h2>' +
          '</div>' +
          '<span class="text-xs font-bold text-slate-500 dark:text-slate-400">' + jobs.length + (jobs.length === 1 ? ' vaga ativa' : ' vagas ativas') + '</span>' +
        '</div>' +
        '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">';

    jobs.forEach(function (j) {
      var waMsg = encodeURIComponent('Olá RACHI Human Capital! Tenho interesse na vaga "' + j.cargo + '" (' + j.local + ').');
      html +=
        '<div class="rounded-2xl bg-[#f4f6fb] dark:bg-[#071326] border border-slate-200/80 dark:border-white/10 p-5 flex flex-col justify-between gap-4">' +
          '<div class="space-y-2">' +
            '<span class="block text-[11px] font-extrabold uppercase tracking-wider text-[#0050f0] dark:text-[#38bdf8]">' + esc(j.empresa) + ' • ' + esc(j.mod) + '</span>' +
            '<h3 class="text-lg font-black text-slate-900 dark:text-white leading-snug" style="font-family:\'Outfit\',sans-serif;">' + esc(j.cargo) + '</h3>' +
            '<p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">' + esc(j.req) + '</p>' +
            '<div class="pt-1 flex flex-wrap gap-3 text-[11px] font-semibold text-slate-500 dark:text-slate-400">' +
              '<span>' + esc(j.local) + '</span>' +
              '<span>•</span>' +
              '<span>' + esc(j.sal) + '</span>' +
            '</div>' +
          '</div>' +
          '<div class="pt-3 border-t border-slate-200/80 dark:border-white/10 flex items-center justify-between gap-2">' +
            '<a href="#solicitar-cotacao" class="px-4 py-2 rounded-xl bg-[#0050f0] hover:bg-[#0040d0] text-white text-xs font-bold transition">Candidatar-se</a>' +
            '<a href="https://wa.me/244972888585?text=' + waMsg + '" target="_blank" rel="noopener" class="text-xs font-bold text-[#0050f0] dark:text-[#38bdf8] hover:underline">WhatsApp →</a>' +
          '</div>' +
        '</div>';
    });

    html += '</div></div>';
    sec.innerHTML = html;
  }

  async function syncUnitCatalog() {
    try {
      var res = await fetch('/api/catalog?t=' + Date.now(), { cache: 'no-store', headers: { Accept: 'application/json' } });
      if (!res.ok) return;
      var data = await res.json();
      var allServices = Array.isArray(data.services) ? data.services : [];
      var services = allServices.filter(function (s) {
        return Number(s.business_unit_id) === unitId;
      });
      var inactiveServiceSet = {};
      (data.inactive_service_slugs || []).forEach(function (slug) {
        inactiveServiceSet[String(slug).toLowerCase().trim()] = true;
      });

      // 1) Sync static service cards for /tec, /capital AND /print (updates title, description, image + hides paused/deleted!)
      if (unitSlug === 'tec' || unitSlug === 'capital' || unitSlug === 'print') {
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
              card.style.display = '';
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
            } else if (inactiveServiceSet[slug]) {
              card.style.display = 'none';
            }
          }
        });

        // Append genuinely new active services created in Admin for /tec and /capital
        // (Print displays new Print items in its dedicated #catalogo-print-dinamico section with filters & pagination)
        if (gridContainer && unitSlug !== 'print') {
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

      // 2) RACHI Human Capital: render live Vagas Abertas
      if (unitSlug === 'capital') {
        renderCapitalJobs(Array.isArray(data.jobs) ? data.jobs : []);
      }

      // 3) RACHI Academy: render ALL published courses + Academy services live inside #cursos
      if (unitSlug === 'academy') {
        renderAcademyCatalog(
          Array.isArray(data.courses) ? data.courses : [],
          services,
          data.inactive_course_slugs || []
        );
      }
    } catch (_) {}
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', syncUnitCatalog);
  } else {
    syncUnitCatalog();
  }
})();
