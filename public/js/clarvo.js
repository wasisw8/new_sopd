(function () {
  const html = document.documentElement;

  // Restore saved Clarvo preferences
  const savedTheme = localStorage.getItem('clarvo_theme') || 'light';
  const savedSurface = localStorage.getItem('clarvo_surface') || 'glass';
  const savedDensity = localStorage.getItem('clarvo_density') || 'normal';
  const savedPalette = localStorage.getItem('clarvo_palette') || 'glacier';

  html.setAttribute('data-theme', savedTheme);
  html.setAttribute('data-surface', savedSurface);
  html.setAttribute('data-density', savedDensity);
  html.setAttribute('data-palette', savedPalette);

  document.addEventListener('DOMContentLoaded', function () {
    const frame = document.getElementById('clarvo-frame');
    if (frame && localStorage.getItem('clarvo_mini') === '1') {
      frame.classList.add('is-mini');
    }

    // Sidebar fold toggle
    const foldBtn = document.getElementById('clarvo-fold-btn');
    if (foldBtn && frame) {
      foldBtn.addEventListener('click', function () {
        frame.classList.toggle('is-mini');
        localStorage.setItem('clarvo_mini', frame.classList.contains('is-mini') ? '1' : '0');
      });
    }

    // Collapsible sidebar navigation groups
    document.querySelectorAll('[data-nav-toggle]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const group = btn.closest('.nav-group');
        if (!group) return;
        const wasOpen = group.classList.contains('is-open');
        document.querySelectorAll('.nav-group.is-open').forEach(function (g) {
          if (g !== group) g.classList.remove('is-open');
        });
        group.classList.toggle('is-open', !wasOpen);
      });
    });

    // Dark/Light theme toggle
    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem('clarvo_theme', next);
        syncAppearanceControls();
      });
    });

    // Appearance controls (used on /settings/appearance and quick switcher)
    window.ClarvoUI = {
      setTheme: function (val) {
        html.setAttribute('data-theme', val);
        localStorage.setItem('clarvo_theme', val);
        syncAppearanceControls();
      },
      setSurface: function (val) {
        html.setAttribute('data-surface', val);
        localStorage.setItem('clarvo_surface', val);
        syncAppearanceControls();
      },
      setDensity: function (val) {
        html.setAttribute('data-density', val);
        localStorage.setItem('clarvo_density', val);
        syncAppearanceControls();
      },
      setPalette: function (val) {
        html.setAttribute('data-palette', val);
        localStorage.setItem('clarvo_palette', val);
        syncAppearanceControls();
      },
      openModal: function (id) {
        const el = document.getElementById(id);
        if (el) el.classList.add('is-open');
      },
      closeModal: function (id) {
        const el = document.getElementById(id);
        if (el) el.classList.remove('is-open');
      }
    };

    function syncAppearanceControls() {
      document.querySelectorAll('[data-set-theme]').forEach(el => {
        el.classList.toggle('is-active', el.dataset.setTheme === html.getAttribute('data-theme'));
      });
      document.querySelectorAll('[data-set-surface]').forEach(el => {
        el.classList.toggle('is-active', el.dataset.setSurface === html.getAttribute('data-surface'));
      });
      document.querySelectorAll('[data-set-density]').forEach(el => {
        el.classList.toggle('is-active', el.dataset.setDensity === html.getAttribute('data-density'));
      });
      document.querySelectorAll('[data-set-palette]').forEach(el => {
        el.classList.toggle('is-active', el.dataset.setPalette === html.getAttribute('data-palette'));
      });
    }
    syncAppearanceControls();

    // Popovers
    document.querySelectorAll('[data-popover-btn]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        const target = document.getElementById(btn.dataset.popoverBtn);
        document.querySelectorAll('.popover.is-open').forEach(p => {
          if (p !== target) p.classList.remove('is-open');
        });
        if (target) target.classList.toggle('is-open');
      });
    });
    document.addEventListener('click', function () {
      document.querySelectorAll('.popover.is-open').forEach(p => p.classList.remove('is-open'));
    });

    // Command Palette (Ctrl+K / Cmd+K)
    const cmdModal = document.getElementById('clarvo-cmd-modal');
    const cmdInput = document.getElementById('clarvo-cmd-input');
    const cmdList = document.getElementById('clarvo-cmd-results');

    function openCmd() {
      if (!cmdModal) return;
      cmdModal.classList.add('is-open');
      if (cmdInput) {
        cmdInput.value = '';
        cmdInput.focus();
        filterCmd('');
      }
    }

    document.querySelectorAll('[data-open-cmd]').forEach(b => b.addEventListener('click', openCmd));
    document.addEventListener('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        openCmd();
      }
      if (e.key === 'Escape') {
        document.querySelectorAll('.modal-backdrop.is-open').forEach(m => m.classList.remove('is-open'));
      }
    });

    document.querySelectorAll('.modal-backdrop').forEach(function (bd) {
      bd.addEventListener('click', function (e) {
        if (e.target === bd) bd.classList.remove('is-open');
      });
    });

    function filterCmd(q) {
      if (!cmdList) return;
      const needle = q.trim().toLowerCase();
      cmdList.querySelectorAll('[data-cmd-item]').forEach(function (item) {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(needle) ? 'flex' : 'none';
      });
    }
    if (cmdInput) {
      cmdInput.addEventListener('input', function () {
        filterCmd(cmdInput.value);
      });
    }
  });
})();
