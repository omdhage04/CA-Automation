(() => {
    const html = document.documentElement;
    const savedTheme = localStorage.getItem('vf-theme') || 'light';
    html.setAttribute('data-bs-theme', savedTheme);

    document.addEventListener('DOMContentLoaded', () => {
        // Theme switcher
        const themeToggle = document.getElementById('vfThemeToggle');
        const syncThemeIcon = () => {
            if (!themeToggle) return;
            const isDark = html.getAttribute('data-bs-theme') === 'dark';
            themeToggle.innerHTML = isDark
                ? '<i class="bi bi-sun"></i>'
                : '<i class="bi bi-moon-stars"></i>';
            themeToggle.title = isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode';
        };
        syncThemeIcon();

        themeToggle?.addEventListener('click', () => {
            const next = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-bs-theme', next);
            localStorage.setItem('vf-theme', next);
            syncThemeIcon();
        });

        // Mobile sidebar drawer
        const sidebar = document.getElementById('vfSidebar');
        const backdrop = document.getElementById('vfSidebarBackdrop');
        const openBtn = document.getElementById('vfSidebarToggle');

        const toggleSidebar = (forceState) => {
            if (!sidebar || !backdrop) return;
            const show = typeof forceState === 'boolean' ? forceState : !sidebar.classList.contains('show');
            sidebar.classList.toggle('show', show);
            backdrop.classList.toggle('show', show);
        };

        openBtn?.addEventListener('click', () => toggleSidebar());
        backdrop?.addEventListener('click', () => toggleSidebar(false));

        // Confirmation dialog helper for destructive forms
        const confirmModalEl = document.getElementById('vfConfirmModal');
        const confirmMessageEl = document.getElementById('vfConfirmMessage');
        const confirmBtn = document.getElementById('vfConfirmSubmitBtn');
        let pendingForm = null;

        if (confirmModalEl && window.bootstrap) {
            const confirmModal = new bootstrap.Modal(confirmModalEl);

            document.querySelectorAll('form[data-confirm]').forEach((form) => {
                form.addEventListener('submit', (e) => {
                    if (form.dataset.confirmed === 'true') return;
                    e.preventDefault();
                    pendingForm = form;
                    if (confirmMessageEl) {
                        confirmMessageEl.textContent = form.dataset.confirm || 'Are you sure you want to proceed?';
                    }
                    confirmModal.show();
                });
            });

            confirmBtn?.addEventListener('click', () => {
                if (!pendingForm) return;
                pendingForm.dataset.confirmed = 'true';
                pendingForm.submit();
            });
        }

        // Auto-show server flash toasts
        document.querySelectorAll('.vf-toast').forEach((el) => {
            if (window.bootstrap) {
                new bootstrap.Toast(el, { delay: 4500 }).show();
            }
        });
    });

    // Global AJAX helper with Laravel CSRF
    window.vfFetch = async (url, options = {}) => {
        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const headers = {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            ...(options.headers || {}),
        };
        const response = await fetch(url, { ...options, headers });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok) {
            throw new Error(payload.message || `Request failed (${response.status})`);
        }
        return payload;
    };
})();
