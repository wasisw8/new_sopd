(function () {
  function esc(val) {
    if (val === null || val === undefined) return '';
    return String(val)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function csrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  function deleteBtn(url, confirmMsg = 'Hapus data ini?', extraHidden = null, label = 'Hapus') {
    let extras = '';
    if (extraHidden && typeof extraHidden === 'object') {
      Object.entries(extraHidden).forEach(([k, v]) => {
        extras += `<input type="hidden" name="${esc(k)}" value="${esc(v)}">`;
      });
    }
    return `<form method="POST" action="${esc(url)}" style="display:inline;" onsubmit="return confirm('${esc(confirmMsg)}')">`
      + `<input type="hidden" name="_token" value="${esc(csrfToken())}">`
      + `<input type="hidden" name="_method" value="DELETE">`
      + extras
      + `<button type="submit" class="btn btn-sm btn-danger">${esc(label)}</button>`
      + `</form>`;
  }

  function postBtn(url, label, btnClass = 'btn-good') {
    return `<form method="POST" action="${esc(url)}" style="display:inline;">`
      + `<input type="hidden" name="_token" value="${esc(csrfToken())}">`
      + `<button type="submit" class="btn btn-sm ${esc(btnClass)}">${esc(label)}</button>`
      + `</form>`;
  }

  function mount(selector, opts) {
    const root = typeof selector === 'string' ? document.querySelector(selector) : selector;
    if (!root) return null;

    const state = {
      draw: 0,
      page: 1,
      perPage: opts.perPage || 15,
      q: opts.initialQuery || '',
      sort: opts.defaultSort?.col || '',
      dir: opts.defaultSort?.dir || 'desc',
      searchMode: 'smart',
      filters: Object.assign({}, opts.filters || {}),
      hasMore: false,
      cursorStack: [null],
      nextCursor: null,
      controller: null,
    };

    function resetPaging() {
      state.page = 1;
      state.cursorStack = [null];
      state.nextCursor = null;
    }

    const filterPillsHtml = (opts.filterPills && opts.filterPills.items)
      ? `<div class="seg-pills dt-pills">${opts.filterPills.items.map(it =>
          `<button type="button" class="seg-pill ${String(state.filters[opts.filterPills.key] ?? '') === String(it.value) ? 'is-active' : ''}" data-dt-filter="${esc(opts.filterPills.key)}" data-dt-val="${esc(it.value)}">${esc(it.label)}</button>`
        ).join('')}</div>`
      : '';

    root.innerHTML = `
      <div class="dt-bar">
        <div class="dt-bar-left">
          ${filterPillsHtml}
          <div class="dt-search-wrap">
            <input type="search" class="input dt-search" placeholder="${esc(opts.searchPlaceholder || 'Cari data (server-side)…')}" value="${esc(state.q)}">
          </div>
        </div>
        <div class="dt-bar-right">
          <select class="input dt-mode" title="Mode pencarian untuk tabel jutaan baris">
            <option value="smart">Cari: Smart Index</option>
            <option value="prefix">Cari: Prefix Cepat</option>
          </select>
          <select class="input dt-perpage" title="Jumlah baris per halaman">
            ${[10, 15, 25, 50, 100].map(n => `<option value="${n}" ${n === state.perPage ? 'selected' : ''}>${n} / hal</option>`).join('')}
          </select>
        </div>
      </div>
      <div class="dt-progress"><div class="dt-progress-bar"></div></div>
      <div class="table-wrap">
        <table class="ctable">
          <thead>
            <tr>
              ${opts.columns.map(c => {
                const align = c.align ? `style="text-align:${c.align};"` : '';
                if (c.sort) {
                  return `<th ${align}><button type="button" class="dt-sort-btn" data-dt-sort="${esc(c.sort)}">${esc(c.label)} <span class="dt-sort-ico">↕</span></button></th>`;
                }
                return `<th ${align}>${esc(c.label)}</th>`;
              }).join('')}
            </tr>
          </thead>
          <tbody class="dt-body">
            <tr><td colspan="${opts.columns.length}" style="text-align:center; padding:26px; color:var(--muted);">Memuat data dari server…</td></tr>
          </tbody>
        </table>
      </div>
      <div class="pager dt-footer">
        <div class="dt-info">Memuat…</div>
        <div class="pager-links">
          <button type="button" class="pager-btn dt-prev" disabled>‹ Prev</button>
          <span class="pager-btn is-active dt-page-badge">Hal. 1</span>
          <button type="button" class="pager-btn dt-next" disabled>Next ›</button>
        </div>
      </div>
    `;

    const searchInput = root.querySelector('.dt-search');
    const perPageSelect = root.querySelector('.dt-perpage');
    const modeSelect = root.querySelector('.dt-mode');
    const tbody = root.querySelector('.dt-body');
    const infoEl = root.querySelector('.dt-info');
    const prevBtn = root.querySelector('.dt-prev');
    const nextBtn = root.querySelector('.dt-next');
    const pageBadge = root.querySelector('.dt-page-badge');
    const progressEl = root.querySelector('.dt-progress');

    let debounceTimer = null;

    function updateSortIcons() {
      root.querySelectorAll('.dt-sort-btn').forEach(btn => {
        const col = btn.dataset.dtSort;
        const ico = btn.querySelector('.dt-sort-ico');
        if (col === state.sort) {
          ico.textContent = state.dir === 'asc' ? '↑' : '↓';
          btn.classList.add('is-sorted');
        } else {
          ico.textContent = '↕';
          btn.classList.remove('is-sorted');
        }
      });
    }

    async function load() {
      if (state.controller) state.controller.abort();
      state.controller = new AbortController();
      state.draw += 1;
      const myDraw = state.draw;

      progressEl.classList.add('is-loading');

      const params = new URLSearchParams();
      params.set('draw', String(myDraw));
      params.set('page', String(state.page));
      params.set('per_page', String(state.perPage));
      params.set('search_mode', state.searchMode);
      const activeCursor = state.cursorStack[state.page - 1] ?? null;
      if (activeCursor !== null && activeCursor !== undefined) {
        params.set('cursor', String(activeCursor));
      }
      if (state.q) params.set('q', state.q);
      if (state.sort) {
        params.set('sort', state.sort);
        params.set('dir', state.dir);
      }
      Object.entries(state.filters).forEach(([k, v]) => {
        if (v !== '' && v !== null && v !== undefined) params.set(k, String(v));
      });

      try {
        const res = await fetch(`${opts.url}?${params.toString()}`, {
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          signal: state.controller.signal,
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const json = await res.json();
        if (json.draw && json.draw < state.draw) return;

        state.hasMore = Boolean(json.hasMore);
        state.nextCursor = json.nextCursor ?? null;
        const rows = json.data || [];

        if (rows.length === 0) {
          tbody.innerHTML = `<tr><td colspan="${opts.columns.length}" style="text-align:center; padding:26px; color:var(--muted);">Tidak ada data yang cocok.</td></tr>`;
        } else {
          tbody.innerHTML = rows.map(row => {
            const cells = opts.columns.map(c => {
              const align = c.align ? `style="text-align:${c.align};"` : '';
              const nowrap = c.nowrap ? 'white-space:nowrap;' : '';
              const styleAttr = (c.align || c.nowrap) ? `style="${c.align ? 'text-align:' + c.align + ';' : ''}${nowrap}"` : '';
              const content = c.render ? c.render(row) : esc(row[c.field]);
              return `<td ${styleAttr}>${content}</td>`;
            }).join('');
            return `<tr>${cells}</tr>`;
          }).join('');
        }

        const totalFmt = Number(json.recordsTotal || 0).toLocaleString('id-ID');
        const filterTag = json.isFiltered ? ' (terfilter)' : '';
        const rangeText = rows.length > 0 ? `<strong>${json.from}–${json.to}</strong>` : '<strong>0</strong>';
        const modeTag = json.paginationMode === 'keyset' ? ' · Keyset Seek' : ' · Server-Side';
        infoEl.innerHTML = `Menampilkan ${rangeText} dari ±<strong>${totalFmt}</strong> data${filterTag} <span class="badge badge-muted" style="margin-left:6px;">⚡ ${json.elapsedMs ?? 0} ms${modeTag}</span>`;

        pageBadge.textContent = `Hal. ${state.page}`;
        prevBtn.disabled = state.page <= 1;
        prevBtn.classList.toggle('is-disabled', state.page <= 1);
        nextBtn.disabled = !state.hasMore;
        nextBtn.classList.toggle('is-disabled', !state.hasMore);
        updateSortIcons();
      } catch (err) {
        if (err.name === 'AbortError') return;
        tbody.innerHTML = `<tr><td colspan="${opts.columns.length}" style="text-align:center; padding:24px; color:var(--bad);">Gagal memuat data server-side (${esc(err.message)}).</td></tr>`;
      } finally {
        progressEl.classList.remove('is-loading');
      }
    }

    searchInput.addEventListener('input', () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => {
        state.q = searchInput.value.trim();
        resetPaging();
        load();
      }, 320);
    });

    perPageSelect.addEventListener('change', () => {
      state.perPage = parseInt(perPageSelect.value, 10) || 15;
      resetPaging();
      load();
    });

    modeSelect.addEventListener('change', () => {
      state.searchMode = modeSelect.value;
      resetPaging();
      if (state.q) load();
    });

    root.querySelectorAll('.dt-sort-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const col = btn.dataset.dtSort;
        if (state.sort === col) {
          state.dir = state.dir === 'asc' ? 'desc' : 'asc';
        } else {
          state.sort = col;
          state.dir = 'desc';
        }
        resetPaging();
        load();
      });
    });

    root.querySelectorAll('[data-dt-filter]').forEach(btn => {
      btn.addEventListener('click', () => {
        const key = btn.dataset.dtFilter;
        const val = btn.dataset.dtVal;
        state.filters[key] = val;
        resetPaging();
        root.querySelectorAll(`[data-dt-filter="${key}"]`).forEach(b => b.classList.toggle('is-active', b === btn));
        load();
      });
    });

    prevBtn.addEventListener('click', () => {
      if (state.page > 1) {
        state.page -= 1;
        load();
      }
    });

    nextBtn.addEventListener('click', () => {
      if (state.hasMore) {
        if (state.nextCursor !== null) {
          state.cursorStack[state.page] = state.nextCursor;
        }
        state.page += 1;
        load();
      }
    });

    load();
    return { reload: load, state };
  }

  window.ClarvoDataTable = { mount, esc, deleteBtn, postBtn };
})();
