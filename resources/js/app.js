import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar drawer toggle
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('sidebar-open-btn');
    const closeBtn = document.getElementById('sidebar-close-btn');

    const openSidebar = () => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    };

    const closeSidebar = () => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    };

    openBtn?.addEventListener('click', openSidebar);
    closeBtn?.addEventListener('click', closeSidebar);
    backdrop?.addEventListener('click', closeSidebar);

    // Dropdown toggles (data-dropdown-toggle="targetId")
    document.querySelectorAll('[data-dropdown-toggle]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const targetId = trigger.getAttribute('data-dropdown-toggle');
            const target = document.getElementById(targetId);
            document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => {
                if (menu.id !== targetId) menu.classList.add('hidden');
            });
            target?.classList.toggle('hidden');
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => {
            menu.classList.add('hidden');
        });
    });

    // Modal open / close triggers
    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById(btn.getAttribute('data-modal-open'));
            modal?.classList.remove('hidden');
            modal?.classList.add('flex');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('[data-modal]');
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
        });
    });

    // Dismissible alerts
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('[data-alert]')?.remove();
        });
    });

    // Interactive Blood Group Pill Picker (Create Request / Register)
    document.querySelectorAll('[data-blood-picker]').forEach((group) => {
        const input = group.querySelector('input[type="hidden"]');
        const buttons = group.querySelectorAll('[data-blood-option]');

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const value = btn.getAttribute('data-blood-option');
                if (input) input.value = value;

                buttons.forEach((b) => {
                    b.classList.remove('bg-brand-600', 'text-white', 'border-brand-600', 'shadow-sm', 'ring-2', 'ring-brand-200');
                    b.classList.add('bg-white', 'text-slate-700', 'border-slate-200', 'hover:border-brand-300', 'hover:bg-brand-50');
                });

                btn.classList.remove('bg-white', 'text-slate-700', 'border-slate-200', 'hover:border-brand-300', 'hover:bg-brand-50');
                btn.classList.add('bg-brand-600', 'text-white', 'border-brand-600', 'shadow-sm', 'ring-2', 'ring-brand-200');
            });
        });
    });

    // Password show / hide toggle
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const wrapper = btn.closest('[data-password-field]');
            const input = wrapper?.querySelector('input');
            const eyeOpen = btn.querySelector('[data-eye-open]');
            const eyeClosed = btn.querySelector('[data-eye-closed]');

            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
            eyeOpen?.classList.toggle('hidden', isHidden);
            eyeClosed?.classList.toggle('hidden', !isHidden);
        });
    });

    // Availability Toggle Switch visual feedback
    const availabilityToggle = document.getElementById('availability-toggle');
    const availabilityLabel = document.getElementById('availability-status-text');
    const availabilityBadge = document.getElementById('availability-status-pill');

    availabilityToggle?.addEventListener('change', (e) => {
        const isChecked = e.target.checked;
        if (availabilityLabel) {
            availabilityLabel.textContent = isChecked
                ? 'You are visible to nearby emergency requests'
                : 'Paused — you will not receive emergency alerts';
        }
        if (availabilityBadge) {
            availabilityBadge.textContent = isChecked ? 'Active' : 'Paused';
            availabilityBadge.className = isChecked
                ? 'inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200'
                : 'inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200';
        }
    });
});
