// ── Load Alpine.js from CDN ───────────────────────────────────────────────────
(function () {
  const script = document.createElement('script');
  script.src = 'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js';
  script.defer = true;
  document.head.appendChild(script);
})();

// ── CSRF token for fetch requests ────────────────────────────────────────────
window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

// ── Confirm delete helper ─────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  // Confirm before any form with data-confirm
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', (e) => {
      if (!confirm(form.dataset.confirm || 'Yakin ingin menghapus data ini?')) {
        e.preventDefault();
      }
    });
  });

  // Auto-dismiss flash messages after 4s
  setTimeout(() => {
    document.querySelectorAll('[data-flash]').forEach(el => {
      el.style.transition = 'opacity .5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    });
  }, 4000);

  // Active nav highlight (adds ring to current link)
  const current = window.location.pathname;
  document.querySelectorAll('nav a').forEach(link => {
    if (link.getAttribute('href') && current.startsWith(link.getAttribute('href')) && link.getAttribute('href') !== '/') {
      link.classList.add('!bg-blue-50', '!text-blue-700');
    }
  });
});

// ── Chart helper (lightweight bar charts via inline SVG) ─────────────────────
window.KarismaPUA = {
  // Render simple horizontal bar chart into container el
  barChart(container, data /* [{label,value,color}] */, max) {
    if (!container) return;
    const maxVal = max || Math.max(...data.map(d => d.value), 1);
    container.innerHTML = data.map(d => {
      const pct = Math.round((d.value / maxVal) * 100);
      return `<div class="flex items-center gap-3 mb-2">
        <span class="text-xs text-gray-600 w-32 truncate" title="${d.label}">${d.label}</span>
        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
          <div class="h-full ${d.color || 'bg-blue-500'} rounded-full transition-all" style="width:${pct}%"></div>
        </div>
        <span class="text-xs font-semibold text-gray-800 w-8 text-right">${d.value}</span>
      </div>`;
    }).join('');
  }
};
