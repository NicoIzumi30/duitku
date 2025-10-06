// ===========================
// UTILITIES
// ===========================
(function() {
    // Format currency
    window.formatRupiah = function(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(number || 0);
    };
})();

// ===========================
// CONFIRMATION & TOAST
// ===========================
window.showConfirmation = function (options, onConfirm) {
    const defaultOptions = {
        title: 'Apakah Anda yakin?',
        text: "Aksi ini tidak dapat dibatalkan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#0f172a',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Lanjutkan!',
        cancelButtonText: 'Batal'
    };

    const finalOptions = {
        ...defaultOptions,
        ...options
    };

    Swal.fire(finalOptions).then((result) => {
        if (result.isConfirmed) {
            if (typeof onConfirm === 'function') {
                onConfirm();
            }
        }
    });
};

window.showToast = function (message, type = 'info', duration = 3000, options = {}) {
    const container = document.getElementById('toast-container');
    if (!container) {
        console.error('Toast container not found');
        return;
    }

    const toast = document.createElement('div');
    const toastId = 'toast-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9);
    toast.id = toastId;

    const bgColors = {
        success: '#10b981',
        error: '#dc2626',
        warning: '#f59e0b',
        info: '#6b7280'
    };

    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };

    const titles = {
        success: 'Berhasil',
        error: 'Gagal',
        warning: 'Peringatan',
        info: 'Informasi'
    };

    toast.className = 'toast';
    toast.style.cssText = `
        min-width: 320px;
        max-width: 28rem;
        padding: 1rem;
        border-radius: 0.5rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        background-color: ${bgColors[type] || bgColors.info};
        color: white;
        transform: translateX(100%);
        transition: all 0.3s ease;
    `;

    const title = options.title || titles[type] || titles.info;
    const showProgress = duration > 0 && (options.showProgress !== false);

    toast.innerHTML = `
        <div style="display: flex; align-items: flex-start;">
            <div style="flex-shrink: 0;">
                <i class="fas ${icons[type] || icons.info}" style="font-size: 1.125rem;"></i>
            </div>
            <div style="margin-left: 0.75rem; flex: 1;">
                ${title ? `<p style="font-size: 0.875rem; font-weight: 600;">${title}</p>` : ''}
                <p style="font-size: 0.875rem; ${title ? 'margin-top: 0.25rem;' : ''}">${message}</p>
            </div>
            <button onclick="window.dismissToast('${toastId}')" style="margin-left: 1rem; flex-shrink: 0; color: white; background: none; border: none; cursor: pointer;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        ${showProgress ? `<div style="margin-top: 0.75rem; height: 4px; background: rgba(255,255,255,0.3); border-radius: 9999px; overflow: hidden;">
            <div id="${toastId}-progress" style="height: 100%; background: rgba(255,255,255,0.7); width: 100%; transition: width ${duration}ms linear;"></div>
        </div>` : ''}
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.transform = 'translateX(0)';

        if (showProgress) {
            const progressBar = document.getElementById(`${toastId}-progress`);
            if (progressBar) {
                setTimeout(() => {
                    progressBar.style.width = '0%';
                }, 100);
            }
        }
    }, 10);

    if (duration > 0) {
        setTimeout(() => {
            window.dismissToast(toastId);
        }, duration);
    }
};

window.dismissToast = function (toastId) {
    const toast = document.getElementById(toastId);
    if (toast) {
        toast.style.transform = 'translateX(100%)';

        setTimeout(() => {
            if (toast.parentElement) {
                toast.remove();
            }
        }, 300);
    }
};

window.clearAllToasts = function () {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toasts = container.querySelectorAll('.toast');

    toasts.forEach(toast => {
        toast.style.transform = 'translateX(100%)';
    });

    setTimeout(() => {
        container.innerHTML = '';
    }, 300);
};



class SidebarManager {
    constructor() {
        this.sidebarOpen = false;
        this.init();
    }

    init() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const closeSidebar = document.getElementById('close-sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.openSidebar();
            });
        }

        if (closeSidebar) {
            closeSidebar.addEventListener('click', (e) => {
                e.preventDefault();
                this.closeSidebar();
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                this.closeSidebar();
            });
        }

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                this.closeSidebar();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.sidebarOpen) {
                this.closeSidebar();
            }
        });
    }

    openSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        if (sidebar && overlay) {
            this.sidebarOpen = true;
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    closeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        if (sidebar && overlay) {
            this.sidebarOpen = false;
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }
}

function toggleProfileDropdown() {
    const dropdown = document.getElementById('profile-dropdown');
    const arrow = document.getElementById('dropdown-arrow');

    if (dropdown) {
        if (dropdown.classList.contains('hidden')) {
            dropdown.classList.remove('hidden');
            setTimeout(() => {
                dropdown.classList.remove('opacity-0', 'scale-95');
                dropdown.classList.add('opacity-100', 'scale-100');
            }, 10);

            if (arrow) {
                arrow.style.transform = 'rotate(180deg)';
            }
        } else {
            closeProfileDropdown();
        }
    }
}

function closeProfileDropdown() {
    const dropdown = document.getElementById('profile-dropdown');
    const arrow = document.getElementById('dropdown-arrow');

    if (dropdown && !dropdown.classList.contains('hidden')) {
        dropdown.classList.add('opacity-0', 'scale-95');
        dropdown.classList.remove('opacity-100', 'scale-100');

        setTimeout(() => {
            dropdown.classList.add('hidden');
        }, 200);

        if (arrow) {
            arrow.style.transform = 'rotate(0deg)';
        }
    }
}

function logout() {
    window.showConfirmation({
        title: 'Konfirmasi Logout',
        text: 'Apakah Anda yakin ingin keluar?',
        icon: 'question',
        confirmButtonText: 'Ya, Keluar',
        cancelButtonText: 'Batal'
    }, function () {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/logout';

        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = '_token';
            input.value = csrfToken.content;
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    });
}

window.copyToClipboard = function (text, message = 'Teks berhasil disalin!') {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function () {
            showToast(message, 'success', 3000);
        }, function (err) {
            console.error('Could not copy text: ', err);
            const textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.position = "fixed";
            textArea.style.left = "-999999px";
            textArea.style.top = "-999999px";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                showToast(message, 'success', 3000);
            } catch (err) {
                showToast('Gagal menyalin teks', 'error');
            }
            textArea.remove();
        });
    } else {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        textArea.style.top = "-999999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            showToast(message, 'success', 3000);
        } catch (err) {
            showToast('Gagal menyalin teks', 'error');
        }
        textArea.remove();
    }
};


document.addEventListener('DOMContentLoaded', () => {
    window.sidebarManager = new SidebarManager();

    document.addEventListener('click', (event) => {
        const profileDropdown = document.getElementById('profile-dropdown');
        const profileButton = document.getElementById('user-profile-button');

        if (profileDropdown && profileButton) {
            if (!profileButton.contains(event.target) && !profileDropdown.contains(event.target)) {
                closeProfileDropdown();
            }
        }
    });

    showServerMessages();
});

// ===========================
// SERVER MESSAGES (FLASH)
// ===========================
function showServerMessages() {
    // Check for success message
    const successMessage = document.querySelector('meta[name="success-message"]');
    if (successMessage && successMessage.content) {
        showToast(successMessage.content, 'success', 3000);
    }

    // Check for error message
    const errorMessage = document.querySelector('meta[name="error-message"]');
    if (errorMessage && errorMessage.content) {
        showToast(errorMessage.content, 'error', 3000);
    }

    // Check for info message
    const infoMessage = document.querySelector('meta[name="info-message"]');
    if (infoMessage && infoMessage.content) {
        showToast(infoMessage.content, 'info', 3000);
    }

    // Check for warning message
    const warningMessage = document.querySelector('meta[name="warning-message"]');
    if (warningMessage && warningMessage.content) {
        showToast(warningMessage.content, 'warning', 3000);
    }
}
