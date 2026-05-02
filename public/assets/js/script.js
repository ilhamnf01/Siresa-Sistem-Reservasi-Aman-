// script.js
document.addEventListener('DOMContentLoaded', function() {
    // ========== LOGIN PAGE ==========
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        const loginBtn = document.getElementById('loginBtn');
        const btnText = loginBtn.querySelector('.btn-text');
        const btnLoader = loginBtn.querySelector('.btn-loader');

        loginForm.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (!email || !password) {
                e.preventDefault();
                showLoginError('Email dan password harus diisi.');
                return;
            }

            // Show loading state
            btnText.style.display = 'none';
            btnLoader.style.display = 'inline-block';
            loginBtn.disabled = true;
        });

        function showLoginError(message) {
            let alertDiv = document.querySelector('.alert');
            if (!alertDiv) {
                alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-error animate-shake';
                loginForm.parentElement.insertBefore(alertDiv, loginForm);
            }
            alertDiv.innerHTML = '<span class="alert-icon">⚠️</span><span>' + message + '</span>';
        }
    }

    // Toggle password visibility
    window.togglePassword = function() {
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.querySelector('.toggle-password');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleBtn.textContent = '🙈';
        } else {
            passwordInput.type = 'password';
            toggleBtn.textContent = '👁️';
        }
    };

    // ========== FLASH MESSAGES ==========
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function(msg) {
        // Auto-hide after 5 seconds
        setTimeout(function() {
            if (msg && msg.parentElement) {
                msg.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                msg.style.opacity = '0';
                msg.style.transform = 'translateX(20px)';
                setTimeout(function() {
                    msg.remove();
                }, 500);
            }
        }, 5000);
    });

    // ========== ADMIN AJAX ACTION FORMS (REAL-TIME) ==========
    const ajaxForms = document.querySelectorAll('.ajax-form');
    ajaxForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const actionType = form.getAttribute('data-action');
            const actionLabel = actionType === 'approve' ? 'menyetujui' : 'membatalkan';
            const confirmed = confirm('Apakah Anda yakin ingin ' + actionLabel + ' reservasi ini?');
            if (!confirmed) return;

            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.textContent;
            btn.textContent = 'Memproses...';
            btn.disabled = true;

            const formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    updateReservationRow(form, actionType);
                } else {
                    showToast(data.message, 'error');
                    btn.textContent = originalText;
                    btn.disabled = false;
                }
            })
            .catch(() => {
                // Fallback: submit form normally
                form.submit();
            });
        });
    });

    function updateReservationRow(form, actionType) {
        const resId = form.querySelector('input[name="id_res"]').value;
        const row = document.querySelector('td[data-res-id="' + resId + '"]').parentElement;
        const statusCell = row.querySelector('td:nth-child(6)');
        const actionsCell = row.querySelector('td[data-res-id="' + resId + '"]');

        if (actionType === 'approve') {
            statusCell.innerHTML = '<span class="status status-approved">approved</span>';
            actionsCell.innerHTML = '';
            // Re-add cancel button for approved
            const csrf = form.querySelector('input[name="csrf_token"]').value;
            const cancelForm = document.createElement('form');
            cancelForm.method = 'post';
            cancelForm.action = window.location.pathname.replace(/[^/]*$/, '') + 'cancel';
            cancelForm.className = 'action-form ajax-form';
            cancelForm.setAttribute('data-action', 'cancel');
            cancelForm.innerHTML =
                '<input type="hidden" name="csrf_token" value="' + csrf + '">' +
                '<input type="hidden" name="id_res" value="' + resId + '">' +
                '<button type="submit" class="btn-cancel">✕ Cancel</button>';
            actionsCell.appendChild(cancelForm);
            // Attach AJAX handler to new form
            attachAjaxHandler(cancelForm);
        } else if (actionType === 'cancel') {
            statusCell.innerHTML = '<span class="status status-cancel">cancel</span>';
            actionsCell.innerHTML = '<span style="color: #999; font-size: 12px;">-</span>';
        }

        // Animate the row
        row.style.transition = 'background 0.5s';
        row.style.background = '#d4edda';
        setTimeout(() => {
            row.style.background = '';
        }, 1000);
    }

    function attachAjaxHandler(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const actionType = form.getAttribute('data-action');
            const actionLabel = actionType === 'approve' ? 'menyetujui' : 'membatalkan';
            if (!confirm('Apakah Anda yakin ingin ' + actionLabel + ' reservasi ini?')) return;

            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.textContent;
            btn.textContent = 'Memproses...';
            btn.disabled = true;

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    updateReservationRow(form, actionType);
                } else {
                    showToast(data.message, 'error');
                    btn.textContent = originalText;
                    btn.disabled = false;
                }
            })
            .catch(() => { form.submit(); });
        });
    }

    function showToast(message, type) {
        let toast = document.querySelector('.toast-notification');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'toast-notification';
            toast.style.cssText = 'position: fixed; top: 20px; right: 20px; padding: 16px 24px; border-radius: 12px; color: white; font-weight: 600; z-index: 9999; transform: translateX(120%); transition: transform 0.4s ease; box-shadow: 0 10px 30px rgba(0,0,0,0.2);';
            document.body.appendChild(toast);
        }
        toast.style.background = type === 'success' ? '#27ae60' : '#e74c3c';
        toast.textContent = message;
        toast.style.transform = 'translateX(0)';

        setTimeout(() => {
            toast.style.transform = 'translateX(120%)';
        }, 3000);
    }

    // ========== TABLE ROW EFFECTS ==========
    const tableRows = document.querySelectorAll('.reservation-table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.005)';
            this.style.transition = 'transform 0.2s';
        });
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // ========== RESPONSIVE NAVIGATION ==========
    const nav = document.querySelector('nav');
    const header = document.querySelector('header');
    if (nav && header) {
        const toggleNav = document.createElement('button');
        toggleNav.textContent = '☰';
        toggleNav.className = 'nav-toggle';
        toggleNav.style.display = 'none';
        toggleNav.style.background = 'none';
        toggleNav.style.border = 'none';
        toggleNav.style.color = 'white';
        toggleNav.style.fontSize = '24px';
        toggleNav.style.cursor = 'pointer';

        if (nav.parentElement === header) {
            header.insertBefore(toggleNav, nav);
        }

        toggleNav.addEventListener('click', function(e) {
            e.preventDefault();
            nav.classList.toggle('active');
            if (nav.classList.contains('active')) {
                nav.style.display = 'flex';
            } else {
                nav.style.display = 'none';
            }
        });

        function handleResize() {
            if (window.innerWidth <= 768) {
                toggleNav.style.display = 'block';
                if (!nav.classList.contains('active')) {
                    nav.style.display = 'none';
                }
            } else {
                toggleNav.style.display = 'none';
                nav.style.display = 'flex';
                nav.classList.remove('active');
            }
        }

        window.addEventListener('resize', handleResize);
        handleResize();
    }

    // ========== FORM VALIDATION ==========
    window.validateBookingForm = function(form) {
        const jamMulai = form.querySelector('input[name="jam_mulai"]').value;
        const jamSelesai = form.querySelector('input[name="jam_selesai"]').value;

        if (!jamMulai || !jamSelesai) {
            alert('Jam mulai dan jam selesai harus diisi.');
            return false;
        }

        if (jamSelesai <= jamMulai) {
            alert('Jam selesai harus lebih besar dari jam mulai.');
            return false;
        }

        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
            btn.textContent = 'Memproses...';
            btn.disabled = true;
        }
        return true;
    };

    // ========== SUBMIT BUTTONS LOADING STATE ==========
    const submitButtons = document.querySelectorAll('.btn-submit, .btn-primary');
    submitButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('form');
            if (form && form.checkValidity() === false) {
                e.preventDefault();
                return;
            }
            if (!this.disabled) {
                this.dataset.originalText = this.textContent;
            }
        });
    });

    // ========== ANIMATE CARDS ON LOAD ==========
    const cards = document.querySelectorAll('.card, .asset-card, .stat-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // ========== SMOOTH SCROLL ==========
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // ========== INPUT FOCUS EFFECTS ==========
    const allInputs = document.querySelectorAll('input, textarea, select');
    allInputs.forEach(input => {
        input.addEventListener('focus', function() {
            if (this.parentElement.classList.contains('form-group')) {
                this.parentElement.style.boxShadow = '0 0 10px rgba(102, 126, 234, 0.3)';
            }
        });
        input.addEventListener('blur', function() {
            if (this.parentElement.classList.contains('form-group')) {
                this.parentElement.style.boxShadow = 'none';
            }
        });
    });

    // ========== CONFIRM LINKS ==========
    const confirmLinks = document.querySelectorAll('[data-confirm]');
    confirmLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm(this.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // ========== CURRENCY FORMATTING ==========
    const priceElements = document.querySelectorAll('.asset-price');
    priceElements.forEach(el => {
        const priceText = el.textContent.replace(/[^\d]/g, '');
        const price = parseInt(priceText);
        if (!isNaN(price) && price > 0) {
            el.textContent = 'Rp ' + price.toLocaleString('id-ID') + '/slot';
        }
    });

    // ========== STATUS TOOLTIPS ==========
    const statusBadges = document.querySelectorAll('.status');
    const tooltipText = {
        'pending': 'Menunggu persetujuan admin',
        'approved': 'Sudah disetujui',
        'cancel': 'Dibatalkan',
        'available': 'Tersedia untuk booking',
        'active': 'Sedang aktif'
    };
    statusBadges.forEach(badge => {
        const status = badge.textContent.toLowerCase().trim();
        if (tooltipText[status]) {
            badge.title = tooltipText[status];
        }
    });
});
