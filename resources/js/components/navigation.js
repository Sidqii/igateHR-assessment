export function setupMobileNavigation() {
    const toggle = document.querySelector('[data-mobile-nav-toggle]');
    const navigation = document.querySelector('[data-mobile-nav]');

    if (!toggle || !navigation) return;

    const setNavigationOpen = (isOpen) => {
        navigation.classList.toggle('is-open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Tutup navigasi' : 'Buka navigasi');
    };

    toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') !== 'true';
        setNavigationOpen(isOpen);
    });

    navigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            setNavigationOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setNavigationOpen(false);
            toggle.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (!navigation.contains(event.target) && !toggle.contains(event.target)) setNavigationOpen(false);
    });
}

export function setupSidebar() {
    const toggle = document.querySelector('[data-sidebar-toggle]');
    if (!toggle) return;

    const applySidebarState = (state, shouldSave = false) => {
        const collapsed = state === 'collapsed';
        document.documentElement.dataset.sidebar = collapsed ? 'collapsed' : 'expanded';
        toggle.setAttribute('aria-expanded', String(!collapsed));
        const actionLabel = collapsed ? 'Buka sidebar' : 'Ciutkan sidebar';
        toggle.setAttribute('aria-label', actionLabel);
        toggle.setAttribute('title', actionLabel);

        if (shouldSave) {
            try {
                localStorage.setItem('igatehr-sidebar', collapsed ? 'collapsed' : 'expanded');
            } catch {
                // Keep the current page state when browser storage is unavailable.
            }
        }
    };

    applySidebarState(document.documentElement.dataset.sidebar);
    toggle.addEventListener('click', () => {
        const nextState = document.documentElement.dataset.sidebar === 'collapsed' ? 'expanded' : 'collapsed';
        applySidebarState(nextState, true);
    });
}

export function setupProfileMenus() {
    const menus = Array.from(document.querySelectorAll('[data-profile-menu]'));

    const closeMenu = (menu) => {
        const trigger = menu.querySelector('[data-profile-trigger]');
        const dropdown = menu.querySelector('[data-profile-dropdown]');
        if (!trigger || !dropdown) return;
        trigger.setAttribute('aria-expanded', 'false');
        dropdown.hidden = true;
    };

    const openMenu = (menu) => {
        menus.forEach((item) => {
            if (item !== menu) closeMenu(item);
        });
        const trigger = menu.querySelector('[data-profile-trigger]');
        const dropdown = menu.querySelector('[data-profile-dropdown]');
        if (!trigger || !dropdown) return;
        trigger.setAttribute('aria-expanded', 'true');
        dropdown.hidden = false;
    };

    menus.forEach((menu) => {
        const trigger = menu.querySelector('[data-profile-trigger]');
        if (!trigger) return;
        trigger.addEventListener('click', () => {
            if (trigger.getAttribute('aria-expanded') === 'true') closeMenu(menu);
            else openMenu(menu);
        });
    });

    document.addEventListener('click', (event) => {
        menus.forEach((menu) => {
            if (!menu.contains(event.target)) closeMenu(menu);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        menus.forEach((menu) => {
            const trigger = menu.querySelector('[data-profile-trigger]');
            if (trigger?.getAttribute('aria-expanded') === 'true') {
                closeMenu(menu);
                trigger.focus();
            }
        });
    });
}