// ===========================
// STATE MANAGEMENT
// ===========================
(function() {
    // Initialize state from localStorage
    const savedState = localStorage.getItem('duitku_state');
    if (savedState) {
        try {
            window.__state = JSON.parse(savedState);
        } catch (e) {
            window.__state = {
                bank: 0,
                cash: 0,
                hasOnboarded: false,
                transactions: [],
                categories: []
            };
        }
    } else {
        // Initialize with dummy data for demo
        window.__state = {
            bank: 8500000,
            cash: 2500000,
            hasOnboarded: true,
            transactions: [
                // Income
                {id: 1, type: 'income', name: 'Gaji Bulan Oktober', amount: 5000000, category: 'Gaji', date: '2025-10-01', description: 'Gaji bulanan', source: 'Bank'},
                {id: 2, type: 'income', name: 'Freelance Project Website', amount: 3000000, category: 'Freelance', date: '2025-10-05', description: 'Pembayaran project website perusahaan', source: 'Bank'},
                {id: 3, type: 'income', name: 'Bonus Kinerja', amount: 1500000, category: 'Bonus', date: '2025-09-28', description: 'Bonus kinerja Q3', source: 'Bank'},
                {id: 4, type: 'income', name: 'Hasil Investasi Saham', amount: 2000000, category: 'Investasi', date: '2025-09-15', description: 'Dividen saham', source: 'Bank'},
                {id: 5, type: 'income', name: 'Freelance Design Logo', amount: 500000, category: 'Freelance', date: '2025-10-03', description: 'Design logo untuk startup', source: 'Cash'},

                // Expense
                {id: 6, type: 'expense', name: 'Belanja Bulanan Supermarket', amount: 1500000, category: 'Makanan', date: '2025-10-02', description: 'Belanja groceries bulanan', source: 'Cash'},
                {id: 7, type: 'expense', name: 'Bayar Listrik', amount: 500000, category: 'Utilitas', date: '2025-10-01', description: 'Tagihan listrik Oktober', source: 'Bank'},
                {id: 8, type: 'expense', name: 'Bensin Motor', amount: 200000, category: 'Transport', date: '2025-10-04', description: 'Isi bensin full tank', source: 'Cash'},
                {id: 9, type: 'expense', name: 'Nonton Bioskop', amount: 150000, category: 'Hiburan', date: '2025-10-06', description: 'Nonton film bareng keluarga', source: 'Cash'},
                {id: 10, type: 'expense', name: 'Belanja Online Pakaian', amount: 350000, category: 'Belanja', date: '2025-09-30', description: 'Beli baju di marketplace', source: 'Bank'},
                {id: 11, type: 'expense', name: 'Makan di Restoran', amount: 250000, category: 'Makanan', date: '2025-10-03', description: 'Dinner keluarga', source: 'Cash'},
                {id: 12, type: 'expense', name: 'Bayar Internet', amount: 300000, category: 'Utilitas', date: '2025-10-01', description: 'Tagihan internet bulanan', source: 'Bank'},
                {id: 13, type: 'expense', name: 'Servis Motor', amount: 150000, category: 'Transport', date: '2025-09-25', description: 'Ganti oli dan tune up', source: 'Cash'},
                {id: 14, type: 'expense', name: 'Streaming Subscription', amount: 50000, category: 'Hiburan', date: '2025-10-01', description: 'Langganan Netflix', source: 'Bank'},
                {id: 15, type: 'expense', name: 'Belanja Elektronik', amount: 800000, category: 'Belanja', date: '2025-09-28', description: 'Beli headphone', source: 'Bank'},
            ],
            categories: [
                // Income categories
                {id: 1, name: 'Gaji', type: 'income', active: true},
                {id: 2, name: 'Freelance', type: 'income', active: true},
                {id: 3, name: 'Investasi', type: 'income', active: true},
                {id: 4, name: 'Bonus', type: 'income', active: true},
                {id: 5, name: 'Lainnya', type: 'income', active: true},

                // Expense categories
                {id: 6, name: 'Makanan', type: 'expense', active: true},
                {id: 7, name: 'Transport', type: 'expense', active: true},
                {id: 8, name: 'Utilitas', type: 'expense', active: true},
                {id: 9, name: 'Hiburan', type: 'expense', active: true},
                {id: 10, name: 'Belanja', type: 'expense', active: true},
                {id: 11, name: 'Kesehatan', type: 'expense', active: false},
                {id: 12, name: 'Pendidikan', type: 'expense', active: false},
            ],
            debts: [
                // Ongoing debts
                {
                    id: 1,
                    name: 'Pinjaman Modal Usaha',
                    amount: 10000000,
                    creditor: 'Bank BCA',
                    date: '2025-08-15',
                    dueDate: '2026-02-15',
                    source: 'Bank',
                    description: 'Pinjaman untuk modal usaha warung makan',
                    status: 'ongoing',
                    createdAt: '2025-08-15T10:00:00.000Z'
                },
                {
                    id: 2,
                    name: 'Hutang Renovasi Rumah',
                    amount: 15000000,
                    creditor: 'Pak Budi',
                    date: '2025-07-01',
                    dueDate: '2025-12-31',
                    source: 'Bank',
                    description: 'Pinjaman untuk renovasi kamar dan dapur',
                    status: 'ongoing',
                    createdAt: '2025-07-01T08:30:00.000Z'
                },
                {
                    id: 3,
                    name: 'Cicilan Motor',
                    amount: 5000000,
                    creditor: 'Leasing FIF',
                    date: '2025-06-10',
                    dueDate: '2025-11-10',
                    source: 'Cash',
                    description: 'Cicilan terakhir motor Honda Beat',
                    status: 'ongoing',
                    createdAt: '2025-06-10T14:15:00.000Z'
                },
                // Paid debt
                {
                    id: 4,
                    name: 'Pinjaman Darurat',
                    amount: 2000000,
                    creditor: 'Mbak Siti',
                    date: '2025-04-20',
                    dueDate: '2025-09-20',
                    source: 'Cash',
                    description: 'Pinjaman untuk biaya rumah sakit',
                    status: 'paid',
                    paidAt: '2025-09-15T16:45:00.000Z',
                    createdAt: '2025-04-20T11:20:00.000Z'
                },
            ],
            lends: [
                // Ongoing lends
                {
                    id: 1,
                    name: 'Pinjaman Modal Usaha Warung',
                    amount: 5000000,
                    borrower: 'Ibu Ratna',
                    date: '2025-08-20',
                    dueDate: '2026-02-20',
                    source: 'Bank',
                    description: 'Pinjaman untuk modal usaha warung sembako',
                    status: 'ongoing',
                    createdAt: '2025-08-20T09:00:00.000Z'
                },
                {
                    id: 2,
                    name: 'Pinjaman Biaya Pendidikan',
                    amount: 3000000,
                    borrower: 'Andi Wijaya',
                    date: '2025-09-05',
                    dueDate: '2025-12-05',
                    source: 'Cash',
                    description: 'Pinjaman untuk biaya kuliah semester depan',
                    status: 'ongoing',
                    createdAt: '2025-09-05T13:30:00.000Z'
                },
                {
                    id: 3,
                    name: 'Pinjaman Renovasi',
                    amount: 8000000,
                    borrower: 'Pak Joko',
                    date: '2025-07-15',
                    dueDate: null,
                    source: 'Bank',
                    description: 'Pinjaman untuk renovasi rumah',
                    status: 'ongoing',
                    createdAt: '2025-07-15T10:45:00.000Z'
                },
                // Returned lend
                {
                    id: 4,
                    name: 'Pinjaman Darurat',
                    amount: 2000000,
                    borrower: 'Dedi Santoso',
                    date: '2025-05-10',
                    dueDate: '2025-08-10',
                    source: 'Cash',
                    description: 'Pinjaman untuk keperluan mendesak',
                    status: 'returned',
                    returnedAt: '2025-08-05T15:20:00.000Z',
                    createdAt: '2025-05-10T08:15:00.000Z'
                },
            ]
        };
    }

    // Save state to localStorage
    window.saveState = function() {
        localStorage.setItem('duitku_state', JSON.stringify(window.__state));
    };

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
    const toast = document.createElement('div');

    const toastId = 'toast-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9);
    toast.id = toastId;

    const bgColors = {
        success: 'bg-green-600',
        error: 'bg-red-600',
        warning: 'bg-yellow-600',
        info: 'bg-gray-800'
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

    toast.className =
        `toast min-w-[320px] max-w-md p-4 rounded-lg shadow-xl ${bgColors[type] || bgColors.info} text-white transform translate-x-full transition-all duration-300`;

    const title = options.title || titles[type] || titles.info;
    const showProgress = duration > 0 && (options.showProgress !== false);

    toast.innerHTML = `
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas ${icons[type] || icons.info} text-lg"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        ${title ? `<p class="text-sm font-semibold">${title}</p>` : ''}
                        <p class="text-sm ${title ? 'mt-1' : ''}">${message}</p>
                    </div>
                    <button onclick="window.dismissToast('${toastId}')" class="ml-4 flex-shrink-0 text-white hover:text-gray-200 focus:outline-none">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                ${showProgress ? `<div class="toast-progress mt-3 h-1 bg-white/30 rounded-full overflow-hidden"><div class="h-full bg-white/70 rounded-full transition-all duration-linear" style="width: 100%; transition-duration: ${duration}ms;"></div></div>` : ''}
            `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.remove('translate-x-full');
        toast.classList.add('translate-x-0');

        if (showProgress) {
            const progressBar = toast.querySelector('.toast-progress > div');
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

    setTimeout(() => {
        window.location.reload();
    }, duration + 100);
};

window.dismissToast = function (toastId) {
    const toast = document.getElementById(toastId);
    if (toast) {
        toast.classList.add('translate-x-full');
        toast.classList.remove('translate-x-0');

        setTimeout(() => {
            if (toast.parentElement) {
                toast.remove();
            }
        }, 300);
    }
};

window.clearAllToasts = function () {
    const container = document.getElementById('toast-container');
    const toasts = container.querySelectorAll('.toast');

    toasts.forEach(toast => {
        toast.classList.add('translate-x-full');
        toast.classList.remove('translate-x-0');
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

// ===========================
// DEBTS HELPERS
// ===========================
window.calculateTotalDebts = function() {
    if (!window.__state || !window.__state.debts) return 0;

    return window.__state.debts
        .filter(d => d.status === 'ongoing')
        .reduce((total, debt) => total + debt.amount, 0);
};

window.getDebtsCount = function(status = 'all') {
    if (!window.__state || !window.__state.debts) return 0;

    if (status === 'all') return window.__state.debts.length;
    return window.__state.debts.filter(d => d.status === status).length;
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
