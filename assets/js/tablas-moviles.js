(() => {
  function labelTables(root = document) {
    const tables = root.querySelectorAll ? root.querySelectorAll('table') : [];
    for (const table of tables) {
      if (table.closest('.calendar, .fc, .flatpickr-calendar')) continue;
      const headings = [...table.querySelectorAll('thead tr:first-child th')]
        .map(cell => cell.textContent.trim().replace(/\s+/g, ' '));
      if (!headings.length || table.querySelector('thead [colspan], thead [rowspan]')) continue;
      table.classList.add('natys-mobile-table');
      for (const row of table.querySelectorAll('tbody tr')) {
        const cells = [...row.children].filter(cell => cell.matches('td, th'));
        if (cells.some(cell => cell.hasAttribute('colspan') || cell.hasAttribute('rowspan'))) continue;
        cells.forEach((cell, index) => {
          if (!cell.hasAttribute('data-label')) cell.setAttribute('data-label', headings[index] || `Campo ${index + 1}`);
        });
      }
    }
  }
  function start() {
    labelTables();
    let pending = false;
    new MutationObserver(() => {
      if (pending) return;
      pending = true;
      requestAnimationFrame(() => { pending = false; labelTables(); });
    }).observe(document.body, { childList: true, subtree: true });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
  else start();
})();
