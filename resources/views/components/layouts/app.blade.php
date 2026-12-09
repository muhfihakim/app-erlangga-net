<!doctype html>
<html lang="id">
<x-layouts.header />

<body class="bg-slate-100 text-slate-900 antialiased font-sans">
    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar()"></div>

    <div class="admin-layout">
        <!-- Sidebar -->
        <x-layouts.sidebar />

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Navbar -->
            <x-layouts.navbar />

            <!-- Main Content -->
            <main class="page-body relative" role="main">
                <div class="max-w-[1600px] mx-auto w-full">
                    {{ $slot }}
                </div>
            </main>

            <!-- Footer -->
            <x-layouts.footer />
        </div>
    </div>

    <!-- Mobile Navigation -->
    <x-layouts.mobile-nav />

    @stack('modals')

    <!-- Global Delete Confirmation Modal -->
    <div class="modal-overlay" id="globalDeleteModal">
        <div class="modal-box max-w-md bg-white border border-slate-300 shadow-2xl rounded-2xl overflow-hidden">
            <div class="modal-header border-b border-slate-200 bg-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm border border-rose-100 shrink-0">
                        <i class="fa-solid fa-trash"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 m-0">Hapus Data</h3>
                        <p class="text-xs text-slate-500 m-0 mt-0.5">Konfirmasi penghapusan data sistem.</p>
                    </div>
                </div>
                <button type="button" class="modal-close" onclick="closeCustomModal('globalDeleteModal')">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="modal-body p-5 bg-white">
                <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 space-y-1">
                    <div class="font-bold flex items-center gap-1.5 text-rose-900">
                        <i class="fa-solid fa-triangle-exclamation"></i> Peringatan:
                    </div>
                    <p class="m-0 leading-relaxed text-slate-700">
                        Apakah Anda yakin ingin menghapus data <strong class="text-rose-700 font-bold" id="global-delete-name"></strong>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
            <div class="modal-footer border-t border-slate-200 bg-slate-50 px-6 py-3 flex items-center justify-between gap-2">
                <button type="button" class="btn-cancel !h-8.5 !px-4 text-xs font-semibold flex items-center gap-1.5" 
                    onclick="closeCustomModal('globalDeleteModal')">
                    <i class="fa-solid fa-xmark"></i> Batal
                </button>
                <form id="globalDeleteForm" method="POST" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-primary-admin !bg-rose-600 hover:!bg-rose-700 !text-white !h-8.5 !px-5 text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Global Toast Container -->
    <div id="toast-container" class="toast-container" style="z-index: 999999;"></div>

    <!-- Global Page Loader Skeleton -->
    <div id="page-skeleton" class="page-skeleton-overlay hidden">
        <div class="skeleton-header">
            <div class="skeleton-title"></div>
            <div class="skeleton-btn"></div>
        </div>
        <div class="skeleton-card">
            <div class="skeleton-line full"></div>
            <div class="skeleton-line half"></div>
            <div class="skeleton-line three-quarter"></div>
            <div class="skeleton-line full mt-4"></div>
            <div class="skeleton-line full"></div>
            <div class="skeleton-line half"></div>
        </div>
        <div class="skeleton-card mt-4">
            <div class="skeleton-line full"></div>
            <div class="skeleton-line three-quarter"></div>
        </div>
    </div>

    <script>
        function toggleDesktopSidebar() {
            const isCollapsed = document.documentElement.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar_collapsed', isCollapsed ? 'true' : 'false');
            
            document.querySelectorAll('.sidebar-toggle-icon').forEach(icon => {
                if (isCollapsed) {
                    icon.classList.remove('fa-bars-staggered');
                    icon.classList.add('fa-bars');
                } else {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-bars-staggered');
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (document.documentElement.classList.contains('sidebar-collapsed')) {
                document.querySelectorAll('.sidebar-toggle-icon').forEach(icon => {
                    icon.classList.remove('fa-bars-staggered');
                    icon.classList.add('fa-bars');
                });
            }
        });

        function toggleSidebar() {
            const sb = document.getElementById('sidebar');
            const ov = document.getElementById('sidebar-overlay');
            sb.classList.toggle('open');
            ov.classList.toggle('show');
        }

        // Custom Modal Functions
        function openCustomModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('open');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeCustomModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('open');
                // Only restore body scrolling if no other modals are still open
                if (!document.querySelector('.modal-overlay.open')) {
                    document.body.style.overflow = '';
                }
            }
        }

        // Global Delete Confirmation
        function confirmGlobalDelete(actionUrl, itemName) {
            const form = document.getElementById('globalDeleteForm');
            const nameEl = document.getElementById('global-delete-name');
            if (form && nameEl) {
                form.action = actionUrl;
                nameEl.textContent = itemName;
                openCustomModal('globalDeleteModal');
            }
        }

        // Global Toast System
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const normalizedType = type === 'danger' ? 'error' : type;
            const toast = document.createElement('div');
            toast.className = `custom-toast toast-${normalizedType}`;
            
            let icon = 'fa-circle-check';
            let title = 'Berhasil';
            if (normalizedType === 'error') { icon = 'fa-circle-xmark'; title = 'Gagal'; }
            else if (normalizedType === 'warning') { icon = 'fa-triangle-exclamation'; title = 'Peringatan'; }
            else if (normalizedType === 'info') { icon = 'fa-circle-info'; title = 'Informasi'; }

            toast.innerHTML = `
                <div class="toast-icon">
                    <i class="fa-solid ${icon}"></i>
                </div>
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    <div class="toast-message">${message}</div>
                </div>
            `;
            
            container.appendChild(toast);
            
            // Auto remove after 4 seconds
            setTimeout(() => {
                toast.classList.add('out');
                setTimeout(() => {
                    if (toast.parentNode === container) {
                        container.removeChild(toast);
                    }
                }, 400);
            }, 4000);
        }

        // Handle Session Toasts
        $(document).ready(function() {
            @if(session('success'))
                showToast({!! json_encode(session('success')) !!}, 'success');
            @endif
            @if(session('warning'))
                showToast({!! json_encode(session('warning')) !!}, 'warning');
            @endif
            @if(session('info'))
                showToast({!! json_encode(session('info')) !!}, 'info');
            @endif
            @php $sessionError = session('error'); @endphp
            @if($sessionError)
                showToast({!! json_encode($sessionError) !!}, 'error');
            @endif
            @if(isset($errors) && $errors->any())
                @php $plainSessionError = strip_tags((string) $sessionError); @endphp
                @foreach($errors->all() as $error)
                    @if(!$sessionError || !str_contains($plainSessionError, $error))
                        showToast({!! json_encode($error) !!}, 'error');
                    @endif
                @endforeach
            @endif
            @if(session('api_token'))
                localStorage.setItem('app_token', '{{ session('api_token') }}');
            @endif
            
            // Global Modal Backdrop Click Delegation
            $(document).on('click', '.modal-overlay', function(e) {
                if (e.target === this) closeCustomModal(this.id);
            });

            // Global Modal Escape Key Listener
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' || e.keyCode === 27) {
                    const openModals = document.querySelectorAll('.modal-overlay.open');
                    if (openModals.length > 0) {
                        const topModal = openModals[openModals.length - 1];
                        closeCustomModal(topModal.id);
                    }
                }
            });

            // Global Form Validation Interceptor (Smart Client-Side Validation)
            $('form').attr('novalidate', true);
            $(document).on('submit', 'form', function(e) {
                // Skip GET forms and forms with data-no-validation
                if (this.method.toLowerCase() === 'get' || $(this).data('no-validation')) return;

                if (!this.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();

                    let firstInvalid = $(this).find(':invalid').first();
                    
                    if (firstInvalid.length) {
                        // 1. Handle Multi-Tab Support: Automatically switch to the tab containing the error
                        let tabPanel = firstInvalid.closest('.tab-panel');
                        if (tabPanel.length && !tabPanel.hasClass('active')) {
                            let tabId = tabPanel.attr('id');
                            let tabBtn = $('.modal-tab[data-tab="' + tabId + '"]');
                            if (tabBtn.length) {
                                tabBtn.click();
                            }
                        }

                        // 2. Smart Label Discovery
                        let labelText = '';
                        let id = firstInvalid.attr('id');
                        
                        // Prefer explicit data-label if defined
                        if (firstInvalid.attr('data-label')) {
                            labelText = firstInvalid.attr('data-label');
                        }

                        // Try finding associated <label for="...">
                        if (!labelText && id) {
                            let label = $(`label[for="${id}"]`);
                            if (label.length) labelText = label.first().text();
                        }
                        
                        // Fallback: Parent .form-group or common spacing wrappers
                        if (!labelText) {
                            let parentLabel = firstInvalid.closest('.form-group, .space-y-1, .space-y-1\\.5, .mb-2, .mb-3, .mb-4').find('label, .form-label, .form-label-custom');
                            if (parentLabel.length) labelText = parentLabel.first().text();
                        }

                        // Final Fallbacks: Placeholder or cleaned Name
                        if (!labelText) {
                            let rawName = firstInvalid.attr('name') ? firstInvalid.attr('name').replace(/[\[\]]/g, '').replace(/_/g, ' ') : '';
                            labelText = firstInvalid.attr('placeholder') || rawName || 'kolom ini';
                        }

                        // Clean up label text (remove asterisks, colons, and extra whitespace/newlines)
                        labelText = labelText.replace(/\*/g, '').replace(':', '').replace(/\s+/g, ' ').trim();

                        // 3. Build User-Friendly Indonesian Error Message
                        const el = firstInvalid[0];
                        const v = el.validity;
                        let errorMessage = `Kolom "${labelText}" belum diisi dengan benar.`;

                        if (v.valueMissing) {
                            if (el.type === 'file') {
                                errorMessage = `Silakan pilih file untuk "${labelText}".`;
                            } else if (el.type === 'radio' || el.type === 'checkbox') {
                                errorMessage = `Pilihan "${labelText}" wajib dipilih.`;
                            } else if (el.tagName === 'SELECT') {
                                errorMessage = `Silakan pilih "${labelText}" terlebih dahulu.`;
                            } else {
                                errorMessage = `Kolom "${labelText}" wajib diisi.`;
                            }
                        } else if (v.typeMismatch) {
                            if (el.type === 'email') {
                                errorMessage = `Format email pada "${labelText}" tidak valid.`;
                            } else if (el.type === 'url') {
                                errorMessage = `Format URL pada "${labelText}" tidak valid.`;
                            } else {
                                errorMessage = `Format isian "${labelText}" tidak valid.`;
                            }
                        } else if (v.tooShort) {
                            errorMessage = `"${labelText}" minimal harus terdiri dari ${el.minLength} karakter.`;
                        } else if (v.tooLong) {
                            errorMessage = `"${labelText}" maksimal hanya ${el.maxLength} karakter.`;
                        } else if (v.rangeUnderflow) {
                            errorMessage = `Nilai "${labelText}" minimal harus ${el.min}.`;
                        } else if (v.rangeOverflow) {
                            errorMessage = `Nilai "${labelText}" maksimal ${el.max}.`;
                        } else if (v.stepMismatch) {
                            errorMessage = `Nilai "${labelText}" tidak sesuai dengan kelipatan yang ditentukan.`;
                        } else if (v.patternMismatch) {
                            errorMessage = `Format "${labelText}" tidak sesuai ketentuan.`;
                        } else if (v.badInput) {
                            errorMessage = `Input pada "${labelText}" tidak valid.`;
                        }

                        // 4. Visual Feedback & Toast
                        showToast(errorMessage, 'error');
                        
                        setTimeout(() => {
                            firstInvalid.focus();
                            firstInvalid.addClass('!border-rose-500 !ring-2 !ring-rose-200 transition-all');
                            
                            // Shake Effect
                            firstInvalid.css('transition', 'transform 0.1s');
                            let offsets = [5, -5, 5, -5, 0];
                            offsets.forEach((offset, index) => {
                                setTimeout(() => {
                                    firstInvalid.css('transform', `translateX(${offset}px)`);
                                }, index * 100);
                            });
                        }, 50);
                    }
                } else {
                    // Valid form, add loading state to submit button
                    let submitBtn = $(this).find('button[type="submit"]');
                    if (submitBtn.length) {
                        if (submitBtn.data('is-loading')) {
                            e.preventDefault();
                            return;
                        }
                        submitBtn.data('is-loading', true);
                        
                        let originalWidth = submitBtn.outerWidth();
                        if (originalWidth > 0) {
                            submitBtn.css('min-width', originalWidth + 'px');
                        }
                        submitBtn.css('pointer-events', 'none').css('opacity', '0.85').css('justify-content', 'center').css('text-align', 'center');
                        submitBtn.addClass('!inline-flex !items-center !justify-center text-center');
                        
                        let hasText = submitBtn.text().trim().length > 0;
                        if (hasText) {
                            submitBtn.html('<span class="inline-flex items-center justify-center gap-2 w-full text-center leading-none"><i class="fa-solid fa-circle-notch fa-spin text-xs"></i> <span>Memproses...</span></span>');
                        } else {
                            submitBtn.html('<span class="inline-flex items-center justify-center w-full text-center"><i class="fa-solid fa-circle-notch fa-spin text-xs"></i></span>');
                        }
                    }
                }
            });

            // Auto-clear error state when user starts typing/selecting
            $(document).on('input change', 'input, select, textarea', function() {
                $(this).removeClass('!border-rose-500 !ring-2 !ring-rose-200');
            });
        });

        // Global Skeleton Loader Logic
        window.addEventListener('load', () => {
            const skeleton = document.getElementById('page-skeleton');
            if (skeleton) skeleton.classList.add('hidden');
        });

        document.addEventListener('click', (e) => {
            const link = e.target.closest('a');
            if (link && link.href && !link.href.includes('#') && !link.hasAttribute('download') && link.target !== '_blank' && link.origin === window.location.origin) {
                // Abaikan jika URL mengarah ke unduhan atau ekspor file agar halaman tidak blank
                const path = link.pathname.toLowerCase();
                if (path.includes('/export') || path.includes('/download') || path.includes('/backup/')) {
                    return;
                }
                const skeleton = document.getElementById('page-skeleton');
                if (skeleton) skeleton.classList.remove('hidden');
            }
        });

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!form.hasAttribute('target') && !form.classList.contains('no-loader')) {
                const action = (form.action || '').toLowerCase();
                if (action.includes('/export') || action.includes('/download') || action.includes('/backup/')) {
                    return;
                }
                const skeleton = document.getElementById('page-skeleton');
                if (skeleton) skeleton.classList.remove('hidden');
            }
        });
    </script>

    @yield('Scripts')
    @stack('scripts')
    @include('partials.location_scripts')
</body>
</html>
