document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.librarian-profile-photo').forEach((image) => {
        const showFallback = () => {
            image.hidden = true;
            image.nextElementSibling.hidden = false;
        };

        image.addEventListener('error', showFallback, { once: true });
        if (image.complete && image.naturalWidth === 0) {
            showFallback();
        }
    });

    const navToggle = document.querySelector('.nav-toggle');
    const mainNav = document.querySelector('.main-nav');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', () => {
            const open = mainNav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    const dashboardMenuToggle = document.querySelector('.dashboard-menu-toggle');
    const dashboardSidebar = document.getElementById('dashboard-sidebar');
    const dashboardSidebarBackdrop = document.querySelector('.dashboard-sidebar-backdrop');
    if (dashboardMenuToggle && dashboardSidebar && dashboardSidebarBackdrop) {
        const setDashboardMenuOpen = (open) => {
            dashboardSidebar.classList.toggle('is-open', open);
            dashboardSidebarBackdrop.hidden = !open;
            dashboardMenuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            dashboardMenuToggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
            document.body.classList.toggle('dashboard-nav-open', open);
        };

        dashboardMenuToggle.addEventListener('click', () => {
            setDashboardMenuOpen(!dashboardSidebar.classList.contains('is-open'));
        });
        dashboardSidebarBackdrop.addEventListener('click', () => setDashboardMenuOpen(false));
        dashboardSidebar.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setDashboardMenuOpen(false));
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && dashboardSidebar.classList.contains('is-open')) {
                setDashboardMenuOpen(false);
                dashboardMenuToggle.focus();
            }
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth > 900 && dashboardSidebar.classList.contains('is-open')) {
                setDashboardMenuOpen(false);
            }
        });
    }

    const baseUrl = document.body.dataset.baseUrl || '';
    const loading = document.getElementById('dashboard-loading');
    const errorMessage = document.getElementById('dashboard-error');
    if (!loading) {
        return;
    }

    const fineKeys = new Set(['assessed_fines', 'paid_fines', 'outstanding_fines']);
    const expectedKeys = [
        'active_students',
        'active_books',
        'available_copies',
        'currently_borrowed',
        'returned_books',
        'overdue_books',
        'assessed_fines',
        'paid_fines',
        'outstanding_fines',
    ];

    async function loadDashboardStatistics() {
        loading.hidden = false;
        if (errorMessage) {
            errorMessage.hidden = true;
        }

        try {
            const response = await fetch(`${baseUrl}/api/dashboard-stats`, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error(`The dashboard API returned status ${response.status}.`);
            }

            const payload = await response.json();
            if (!payload || payload.success !== true ||
                !payload.data || typeof payload.data !== 'object') {
                throw new Error('The dashboard API returned invalid data.');
            }

            const data = payload.data;
            if (!expectedKeys.every((key) =>
                Object.prototype.hasOwnProperty.call(data, key) &&
                typeof data[key] === 'number')) {
                throw new Error('The dashboard response is missing required statistics.');
            }

            expectedKeys.forEach((key) => {
                const element = document.querySelector(`[data-stat="${key}"]`);
                if (!element) {
                    return;
                }
                element.textContent = fineKeys.has(key)
                    ? `${Number(data[key]).toFixed(2)} RWF`
                    : String(data[key]);
            });
        } catch (error) {
            if (errorMessage) {
                errorMessage.textContent =
                    error instanceof Error
                        ? `Unable to load dashboard statistics: ${error.message}`
                        : 'Unable to load dashboard statistics due to a network error.';
                errorMessage.hidden = false;
            }
        } finally {
            loading.hidden = true;
        }
    }

    loadDashboardStatistics();
});