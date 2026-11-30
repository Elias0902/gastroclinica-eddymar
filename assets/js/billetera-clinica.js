document.addEventListener('DOMContentLoaded', () => {
  const navigation = document.querySelector('.clinic-sidebar');
  const toolbar = document.querySelector('.clinic-top-left');
  if (navigation && toolbar) {
    navigation.id = navigation.id || 'wallet-navigation';
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'wallet-navigation-toggle';
    toggle.textContent = '☰';
    toggle.setAttribute('aria-label', 'Mostrar menú de módulos');
    toggle.setAttribute('aria-controls', navigation.id);
    toggle.setAttribute('aria-expanded', 'false');
    toggle.addEventListener('click', () => {
      const expanded = document.body.classList.toggle('wallet-nav-open');
      toggle.setAttribute('aria-expanded', String(expanded));
    });
    toolbar.prepend(toggle);
  }
  document.querySelector('[data-wallet-register]')?.addEventListener('click', (event) => {
    const form = document.getElementById('wallet-registro');
    if (form) {
      event.preventDefault();
      form.showModal();
    }
  });
  document.querySelectorAll('[data-wallet-close]').forEach(button => {
    button.addEventListener('click', () => document.getElementById('wallet-registro')?.close());
  });
  const helpButton = document.querySelector('[data-wallet-help]');
  if (helpButton && window.driver?.js?.driver) {
    const book = document.querySelector('.wallet-book');
    let wasOpen = false;
    function target(selector, openBook = false) {
      return () => {
        book.open = openBook;
        return document.querySelector(selector);
      };
    }
    const steps = [
      { element: target('.wallet-leather'), popover: { title: 'Esta es tu cartera', description: 'Aquí aparece el saldo de los movimientos registrados hasta el cierre del mes seleccionado. Las entradas y salidas del mes se muestran debajo.', side: 'bottom' } },
      { element: target('.wallet-sectors', true), popover: { title: 'Tu dinero, por categoría', description: 'La cartera se abre para mostrar insumos, administración, mantenimiento y servicios. Al elegir una categoría, el historial muestra los movimientos correspondientes.', side: 'right' } },
      { element: target('.wallet-summary > span:nth-child(2)'), popover: { title: 'Los abonos entran aquí', description: 'Cada pago confirmado en Pagos de pacientes aparece automáticamente como una entrada por el monto recibido, aunque solo una parte se haya aplicado a un cargo.', side: 'bottom' } },
      { element: target('[data-wallet-register]'), popover: { title: 'Registra otros movimientos', description: 'Este botón abre el formulario para registrar una salida u otra entrada. Indica categoría, monto, fecha, qué se pagó o recibió, destinatario y referencia. Puedes asociar una salida de insumos a su compra.', side: 'bottom' } },
      { element: target('.wallet-filters'), popover: { title: 'Busca en el historial', description: 'Estos filtros permiten buscar por mes, tipo, categoría y estado. Filtrar aplica tu selección y Limpiar restablece los filtros del mes.', side: 'top' } },
      { element: target('.clinic-wallet .clinic-table-scroll tbody tr:first-child'), popover: { title: 'Revisa cada movimiento', description: 'Aquí se indica quién pagó, el concepto, el monto y su estado. Comprobante abre el recibo de un pago. Un movimiento manual se corrige anulándolo con motivo y registrando el correcto. Los anulados se conservan y se excluyen del saldo.', side: 'top' } },
    ];
    const tour = window.driver.js.driver({
      steps,
      animate: false,
      smoothScroll: false,
      disableActiveInteraction: true,
      overlayOpacity: 0.55,
      overlayColor: '#241320',
      stagePadding: 8,
      stageRadius: 12,
      popoverClass: 'wallet-guide-popover',
      showProgress: true,
      progressText: 'Paso {{current}} de {{total}}',
      nextBtnText: 'Siguiente',
      prevBtnText: 'Anterior',
      doneBtnText: 'Terminar',
      onPopoverRender: (popover) => {
        popover.closeButton.setAttribute('aria-label', 'Cerrar guía');
      },
      onDestroyed: () => { book.open = wasOpen; },
    });
    helpButton.addEventListener('click', () => {
      wasOpen = book.open;
      tour.drive();
    });
  }
  function updateRate() {
    const rate = window.GastroTasaBCV?.getSnapshot()?.tasa_bcv;
    document.querySelectorAll('[data-wallet-dual]').forEach(node => {
      const value = Number(node.dataset.walletDual);
      if (window.PrecioDual && Number.isFinite(value)) {
        node.textContent = (value < 0 ? '−' : '') + window.PrecioDual.formatearPrecioDual(Math.abs(value), rate);
      }
    });
  }
  window.addEventListener('gastro:bcv', updateRate);
  updateRate();
});
