(() => {
    const topbar = document.querySelector('.solent-floating-topbar');
    if (!topbar) return;

    const search = topbar.querySelector('#search');
    const desktopToggle = topbar.querySelector('.solent-desktop-sidebar-toggle > summary');
    const mobileToggle = topbar.querySelector('.solent-mobile-sidebar-toggle');
    const help = document.querySelector('.solent-help');
    const sidebar = document.getElementById('solent-sidebar');
    const popupSelector = '.solent-topbar-account, .solent-topbar-notifications, .solent-sidebar-account';
    const focusable = scope => Array.from(scope.querySelectorAll(
        'a[href], button:not(:disabled), input:not(:disabled):not([type="hidden"]), select:not(:disabled), textarea:not(:disabled), summary, [tabindex]'
    )).filter(element => element.tabIndex >= 0 && element.getClientRects().length &&
        getComputedStyle(element).visibility === 'visible' && !element.closest('[inert]'));

    const trapTab = (event, scope) => {
        const controls = focusable(scope);
        const edge = event.shiftKey ? controls[0] : controls.at(-1);
        if (edge && scope.contains(document.activeElement) && document.activeElement !== edge) return;
        event.preventDefault();
        ((event.shiftKey ? controls.at(-1) : controls[0]) || scope).focus();
    };
    const toggleSidebar = () => {
        if (desktopToggle?.getClientRects().length) {
            desktopToggle.click();
            desktopToggle.focus();
        } else {
            mobileToggle?.click();
        }
    };

    document.querySelector('.solent-sidebar-control')?.addEventListener('click', toggleSidebar);
    document.querySelector('.solent-back-top')?.addEventListener('click', () => {
        if (document.documentElement.classList.contains('nav-open')) toggleSidebar();
        window.scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
    });
    document.querySelectorAll('.solent-open-help').forEach(button => {
        button.addEventListener('click', () => {
            if (!help) return;
            const dropdown = button.closest('.dropdown-menu.show');
            const toggle = dropdown?.parentElement.querySelector('[data-toggle="dropdown"]');
            if (toggle) toggle.click();
            help.open = true;
            requestAnimationFrame(() => help.querySelector('summary').focus());
        });
    });

    window.jQuery?.(document).on('shown.bs.dropdown', popupSelector, function (event) {
        const menu = this.querySelector('.dropdown-menu');
        if (!event.relatedTarget || !menu) return;
        requestAnimationFrame(() => {
            if (menu.classList.contains('show')) (focusable(menu)[0] || menu).focus();
        });
    });

    window.jQuery?.('#solent-workspace-profile')
        .on('shown.bs.modal', function () {
            this.querySelector('.modal-header [data-dismiss="modal"]')?.focus();
        })
        .on('hidden.bs.modal', () => {
            topbar.querySelector('.solent-topbar-account > button')?.focus();
        });

    document.addEventListener('keydown', event => {
        if (event.defaultPrevented) return;
        const modal = Array.from(document.querySelectorAll('.modal.show')).at(-1);
        const popup = Array.from(document.querySelectorAll(popupSelector)).find(element =>
            element.querySelector('.dropdown-menu.show'));
        if (event.key === 'Tab') {
            // Bootstrap-select and other portaled widgets own focus while their own list is open.
            if (document.activeElement.closest('.bootstrap-select.show')) return;
            const scope = modal || popup?.querySelector('.dropdown-menu') ||
                (document.documentElement.classList.contains('nav-open') ? sidebar : null);
            if (scope) trapTab(event, scope);
            return;
        }
        if (modal || event.repeat || event.altKey || event.shiftKey) return;
        if (event.key === 'Escape' && popup) {
            const toggle = popup.querySelector('[data-toggle="dropdown"]');
            if (toggle) {
                event.preventDefault();
                toggle.click();
                toggle.focus();
                return;
            }
        }
        if (event.key === 'Escape' && help?.open) {
            const hadFocus = help.contains(document.activeElement);
            help.open = false;
            if (hadFocus) {
                event.preventDefault();
                help.querySelector('summary').focus();
            }
            return;
        }
        if (!(event.ctrlKey || event.metaKey)) return;
        if (event.code === 'KeyK' && search) {
            event.preventDefault();
            if (document.documentElement.classList.contains('nav-open')) mobileToggle?.click();
            search.focus();
            search.select();
        }
        if (event.code === 'KeyB' && !event.target.closest?.('input, textarea, select, [contenteditable]')) {
            event.preventDefault();
            toggleSidebar();
        }
    });
})();
