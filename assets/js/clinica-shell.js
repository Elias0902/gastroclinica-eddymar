document.addEventListener('DOMContentLoaded', () => {
    const popovers = [...document.querySelectorAll('.clinic-popover')];
    popovers.forEach(popover => popover.addEventListener('toggle', () => {
        if (popover.open) popovers.forEach(other => { if (other !== popover) other.open = false; });
    }));
    document.addEventListener('click', (event) => {
        popovers.forEach(popover => { if (!popover.contains(event.target)) popover.open = false; });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') popovers.forEach(popover => { popover.open = false; });
    });
});
