document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initTheme();
    initFadeAnimations();
});

function initSidebar() {
    const hamburger    = document.getElementById('hamburger');
    const sidebar      = document.getElementById('sidebar');
    const sidebarClose = document.getElementById('sidebarClose');

    if (!hamburger || !sidebar) return;

    let backdrop = document.querySelector('.sidebar-backdrop');
    if (!backdrop) {
        backdrop = document.createElement('div');
        backdrop.className = 'sidebar-backdrop';
        document.body.appendChild(backdrop);
    }

    hamburger.addEventListener('click', () => {
        sidebar.classList.add('open');
        backdrop.classList.add('show');
    });

    const closeSidebar = () => {
        sidebar.classList.remove('open');
        backdrop.classList.remove('show');
    };

    if (sidebarClose) sidebarClose.addEventListener('click', closeSidebar);
    backdrop.addEventListener('click', closeSidebar);
}

function initTheme() {
    const toggle   = document.getElementById('themeToggle');
    const icon     = document.getElementById('themeIcon');
    const html     = document.documentElement;

    const saved = getCookie('sf_theme');
    if (saved === 'dark') {
        html.setAttribute('data-theme', 'dark');
        if (icon) icon.textContent = '☀️';
    }

    if (!toggle) return;

    toggle.addEventListener('click', () => {
        const isDark = html.getAttribute('data-theme') === 'dark';
        const next   = isDark ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        if (icon) icon.textContent = next === 'dark' ? '☀️' : '🌙';
        setCookie('sf_theme', next, 365);
    });
}

function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const icons = { success: '✅', error: '❌', info: 'ℹ️', warning: '⚠️' };

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span class="toast-icon">${icons[type] || icons.info}</span><span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('hide');
        toast.addEventListener('animationend', () => toast.remove());
    }, 3500);
}

function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('show');
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.remove('show');
}

document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal-overlay') && e.target.classList.contains('show')) {
        e.target.classList.remove('show');
    }
});

let _confirmCallback = null;

function showConfirm(title, message, callback) {
    document.getElementById('confirmTitle').textContent = title;
    document.getElementById('confirmMessage').textContent = message;
    _confirmCallback = callback;
    openModal('confirmModal');

    const btn = document.getElementById('confirmBtn');
    const newBtn = btn.cloneNode(true);
    btn.parentNode.replaceChild(newBtn, btn);
    newBtn.addEventListener('click', () => {
        closeConfirm();
        if (typeof _confirmCallback === 'function') _confirmCallback();
    });
}

function closeConfirm() {
    closeModal('confirmModal');
    _confirmCallback = null;
}

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;

    let valid = true;
    form.querySelectorAll('.form-error').forEach(el => el.remove());

    form.querySelectorAll('[required]').forEach(input => {
        if (!input.value.trim()) {
            valid = false;
            showFieldError(input, 'This field is required');
        }
    });

    form.querySelectorAll('input[type="email"]').forEach(input => {
        if (input.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
            valid = false;
            showFieldError(input, 'Enter a valid email address');
        }
    });

    form.querySelectorAll('input[type="password"]').forEach(input => {
        if (input.value && input.value.length < 6) {
            valid = false;
            showFieldError(input, 'Password must be at least 6 characters');
        }
    });

    return valid;
}

function showFieldError(input, msg) {
    const existing = input.parentElement.querySelector('.form-error');
    if (existing) existing.remove();

    const err = document.createElement('div');
    err.className = 'form-error';
    err.textContent = msg;
    input.parentElement.appendChild(err);
    input.style.borderColor = 'var(--accent-red)';

    input.addEventListener('input', () => {
        err.remove();
        input.style.borderColor = '';
    }, { once: true });
}

function initSearch(inputId, itemSelector, textSelector) {
    const input = document.getElementById(inputId);
    if (!input) return;

    input.addEventListener('input', () => {
        const query = input.value.toLowerCase().trim();
        document.querySelectorAll(itemSelector).forEach(item => {
            const text = item.querySelector(textSelector)?.textContent.toLowerCase() || '';
            item.style.display = text.includes(query) ? '' : 'none';
        });
    });
}

function initFilterTabs(containerSelector, itemSelector, dataAttr) {
    const tabs = document.querySelectorAll(`${containerSelector} .filter-tab`);
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const filter = tab.dataset.filter;

            document.querySelectorAll(itemSelector).forEach(item => {
                if (filter === 'all') {
                    item.style.display = '';
                } else {
                    item.style.display = item.dataset[dataAttr] === filter ? '' : 'none';
                }
            });
        });
    });
}

function initFadeAnimations() {
    document.querySelectorAll('.stat-card, .item-card, .section-card').forEach((el, i) => {
        el.style.animationDelay = `${i * 0.06}s`;
        el.classList.add('fade-in-up');
    });
}

function setCookie(name, value, days) {
    const d = new Date();
    d.setTime(d.getTime() + days * 86400000);
    document.cookie = `${name}=${value};expires=${d.toUTCString()};path=/;SameSite=Lax`;
}

function getCookie(name) {
    const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
    return match ? match[2] : null;
}
