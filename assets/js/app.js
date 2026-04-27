// ============================================================
// Disporapar — Global JavaScript
// ============================================================

// ── Dark Mode ────────────────────────────────────────────────
const prefersDark = window.matchMedia('(prefers-color-scheme: dark)');
const storedTheme = localStorage.getItem('theme');

function applyTheme(theme) {
  if (theme === 'dark') {
    document.documentElement.classList.add('dark');
  } else {
    document.documentElement.classList.remove('dark');
  }
}
applyTheme(storedTheme || (prefersDark.matches ? 'dark' : 'light'));

function toggleTheme() {
  const isDark = document.documentElement.classList.toggle('dark');
  localStorage.setItem('theme', isDark ? 'dark' : 'light');
  updateThemeIcon(isDark);
}

function updateThemeIcon(isDark) {
  const icons = document.querySelectorAll('.theme-icon-moon, .theme-icon-sun');
  icons.forEach(el => {
    if (el.classList.contains('theme-icon-moon')) el.style.display = isDark ? 'none' : 'block';
    if (el.classList.contains('theme-icon-sun'))  el.style.display = isDark ? 'block' : 'none';
  });
}

// ── Sidebar Toggle ───────────────────────────────────────────
function initSidebar() {
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('sidebar-toggle');
  const mainContent = document.getElementById('main-content');
  if (!sidebar) return;

  const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
  if (isCollapsed) {
    sidebar.classList.add('collapsed');
    if (mainContent) mainContent.style.marginLeft = '4.5rem';
  }

  toggleBtn?.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    const collapsed = sidebar.classList.contains('collapsed');
    localStorage.setItem('sidebarCollapsed', collapsed);
    if (mainContent) {
      mainContent.style.marginLeft = collapsed ? '4.5rem' : '';
    }
  });

  // Mobile overlay click
  document.getElementById('sidebar-overlay')?.addEventListener('click', () => {
    sidebar.classList.add('collapsed');
  });
}

// ── Modal System ─────────────────────────────────────────────
function openModal(id) {
  const overlay = document.getElementById(id);
  if (!overlay) return;
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal(id) {
  const overlay = document.getElementById(id);
  if (!overlay) return;
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}

// Close modal on overlay click
document.addEventListener('click', e => {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('open');
    document.body.style.overflow = '';
  }
});

// Close on Escape
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.modal-overlay.open').forEach(m => {
      m.classList.remove('open');
      document.body.style.overflow = '';
    });
  }
});

// ── Toast Notifications ──────────────────────────────────────
function showToast(message, type = 'info', duration = 4000) {
  let container = document.getElementById('toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toast-container';
    document.body.appendChild(container);
  }

  const icons = {
    success: `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>`,
    error:   `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`,
    warning: `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
    info:    `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>`,
  };
  const colors = { success: '#16a34a', error: '#dc2626', warning: '#ca8a04', info: '#2563eb' };

  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.style.color = colors[type] || colors.info;
  toast.innerHTML = `
    <span style="flex-shrink:0;margin-top:1px">${icons[type] || icons.info}</span>
    <span style="font-size:.875rem;color:#374151;flex:1;line-height:1.4">${message}</span>
    <button onclick="this.parentElement.remove()" style="flex-shrink:0;background:none;border:none;cursor:pointer;color:#94a3b8;font-size:1.1rem;padding:0;margin-top:-2px">&times;</button>
  `;
  container.appendChild(toast);

  setTimeout(() => {
    toast.classList.add('hiding');
    setTimeout(() => toast.remove(), 300);
  }, duration);
}

// ── Confirm Dialog (custom) ──────────────────────────────────
function confirmAction(message, onConfirm) {
  const existing = document.getElementById('confirm-dialog');
  if (existing) existing.remove();

  const html = `
    <div id="confirm-dialog" class="modal-overlay open">
      <div class="modal-box" style="max-width:420px;padding:1.5rem">
        <h3 style="font-size:1.05rem;font-weight:700;color:#111827;margin-bottom:.5rem">Konfirmasi</h3>
        <p style="font-size:.875rem;color:#6b7280;margin-bottom:1.25rem">${message}</p>
        <div style="display:flex;gap:.5rem;justify-content:flex-end">
          <button id="confirm-cancel" class="btn btn-secondary btn-sm">Batal</button>
          <button id="confirm-ok" class="btn btn-danger btn-sm">Ya, Lanjutkan</button>
        </div>
      </div>
    </div>`;
  document.body.insertAdjacentHTML('beforeend', html);

  document.getElementById('confirm-cancel').addEventListener('click', () => {
    document.getElementById('confirm-dialog')?.remove();
    document.body.style.overflow = '';
  });
  document.getElementById('confirm-ok').addEventListener('click', () => {
    document.getElementById('confirm-dialog')?.remove();
    document.body.style.overflow = '';
    onConfirm();
  });
}

// ── Table Search Filter ──────────────────────────────────────
function initTableSearch(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);
  if (!input || !table) return;

  input.addEventListener('input', () => {
    const q = input.value.toLowerCase().trim();
    table.querySelectorAll('tbody tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
}

// ── Notification count ───────────────────────────────────────
async function loadNotifCount() {
  const el = document.getElementById('notif-count');
  if (!el) return;
  try {
    const res = await fetch(BASE_URL + '/api/notifications/count');
    if (!res.ok) return;
    const data = await res.json();
    el.textContent = data.count;
    el.style.display = data.count > 0 ? 'flex' : 'none';
  } catch (e) { /* silent */ }
}

// ── Init on DOM loaded ───────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  initSidebar();
  const isDark = document.documentElement.classList.contains('dark');
  updateThemeIcon(isDark);

  // Auto-dismiss flash alerts
  document.querySelectorAll('[data-auto-dismiss]').forEach(el => {
    const ms = parseInt(el.dataset.autoDismiss) || 4000;
    setTimeout(() => el.remove(), ms);
  });

  // Confirm-form submissions
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      e.preventDefault();
      const msg = el.dataset.confirm;
      confirmAction(msg, () => {
        const form = el.closest('form') || document.getElementById(el.dataset.form);
        if (form) form.submit();
        else if (el.href) window.location.href = el.href;
      });
    });
  });

  // Init table searches
  document.querySelectorAll('[data-search-input]').forEach(input => {
    initTableSearch(input.dataset.searchInput, input.dataset.searchTable);
  });
});

// Expose BASE_URL for JS use
const BASE_URL = '/web-disporapar';
