<x-layouts.app>
    @section('Css')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endsection

    <div class="page-header">
        <div>
            <h1 class="page-title">Prospek Tunggu (Waiting List Ekspansi)</h1>
            <p class="page-subtitle">Daftar calon pelanggan ditangguhkan (Unspek) yang menunggu perluasan jaringan, tiang baru, atau penambahan kapasitas ODP.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid mb-5">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef2f2;color:#be123c;">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <div class="stat-val">{{ $totalWaiting }}</div>
                <div class="stat-lbl">Total Waiting List</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fffbeb;color:#b45309;">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div>
                <div class="stat-val">{{ $totalPendingReview }}</div>
                <div class="stat-lbl">Menunggu Review</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#ecfdf5;color:#047857;">
                <i class="fa-solid fa-network-wired"></i>
            </div>
            <div>
                <div class="stat-val">{{ $totalApproved }}</div>
                <div class="stat-lbl">Terverifikasi Ekspansi</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#e0f2fe;color:#0369a1;">
                <i class="fa-solid fa-calendar"></i>
            </div>
            <div>
                <div class="stat-val">{{ $totalThisMonth }}</div>
                <div class="stat-lbl">Masuk Bulan Ini</div>
            </div>
        </div>
    </div>

    <!-- Toolbar & Filters -->
    <div class="table-toolbar">
        <form method="GET" action="{{ route('pre_orders.waiting_list') }}" class="w-full">
            <div class="filter-group">
                <div style="flex: 1; min-width: 170px;">
                    <label class="form-label-custom">Status Review</label>
                    <select name="status_review" class="form-input-custom !h-8.5 !text-xs">
                        <option value="semua" {{ $filterReview === 'semua' ? 'selected' : '' }}>Semua Status</option>
                        <option value="pending" {{ $filterReview === 'pending' ? 'selected' : '' }}>Menunggu Review</option>
                        <option value="approved" {{ $filterReview === 'approved' ? 'selected' : '' }}>Terverifikasi Ekspansi</option>
                    </select>
                </div>
                @if (Auth::user()->isAdmin())
                    <div style="flex: 1; min-width: 170px;">
                        <label class="form-label-custom">Sales</label>
                        <select name="id_sales" class="form-input-custom !h-8.5 !text-xs">
                            <option value="">Semua Sales</option>
                            @foreach ($salesUsers as $sales)
                                <option value="{{ $sales->id }}" {{ $filterSales == $sales->id ? 'selected' : '' }}>
                                    {{ $sales->nama_lengkap }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div style="flex: 1.5; min-width: 200px;">
                    <label class="form-label-custom">Cari Prospek</label>
                    <div class="search-wrap !max-w-full !mb-0">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="search" class="search-input custom-search !h-8.5 !text-xs" id="waiting-list-search" placeholder="Cari nama, alamat, kendala..."
                            autocomplete="off" onkeydown="return event.key != 'Enter';" />
                    </div>
                </div>
                <button type="submit" class="btn-primary-admin !h-8.5 !px-4 text-xs font-semibold flex items-center justify-center gap-1.5 shadow-xs">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="table-card overflow-hidden">
        <div class="table-responsive">
            <table id="waiting-list-table" class="admin-table w-full">
                <thead>
                    <tr>
                        <th style="text-align: center; width: 45px;">#</th>
                        <th style="text-align: center; width: 95px;">Tgl List</th>
                        <th style="text-align: left; min-width: 120px; width: 130px;">Sales</th>
                        <th style="text-align: left; min-width: 200px;">Calon Pelanggan</th>
                        <th style="text-align: center; width: 110px;">Paket</th>
                        <th style="text-align: left; min-width: 180px;">Kendala Lapangan</th>
                        <th style="text-align: center; width: 90px;">Koordinat</th>
                        <th style="text-align: center; width: 120px;">Status</th>
                        <th style="text-align: center; width: 130px;">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($waitingList as $po)
                        <tr>
                            <td style="text-align: center; color: #94a3b8; font-weight: 700;">{{ $loop->iteration }}</td>
                            <td style="text-align: center; font-family: monospace; font-size: 11px; color: #64748b;">
                                {{ $po->updated_at ? $po->updated_at->format('d/m/Y') : ($po->created_at ? $po->created_at->format('d/m/Y') : '-') }}
                            </td>
                            <td style="text-align: left; font-size: 12px; font-weight: 600; color: #334155;">
                                {{ $po->nama_sales ?: ($po->sales ? $po->sales->nama_lengkap : '-') }}
                            </td>
                            <td style="text-align: left;">
                                <div style="font-weight: 700; color: #0f172a; font-size: 12px;">{{ $po->nama_lengkap }}</div>
                                @if ($po->no_whatsapp)
                                    @php
                                        $cleanWa = preg_replace('/[^0-9]/', '', $po->no_whatsapp);
                                        if (str_starts_with($cleanWa, '0')) $cleanWa = '62' . substr($cleanWa, 1);
                                    @endphp
                                    <div class="mt-0.5">
                                        <a href="https://wa.me/{{ $cleanWa }}" target="_blank"
                                            class="text-[11px] font-mono text-emerald-700 hover:underline inline-flex items-center gap-1 font-semibold"
                                            title="Chat via WhatsApp">
                                            {{ $po->no_whatsapp }}
                                        </a>
                                    </div>
                                @endif
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;" class="line-clamp-2">
                                    {{ $po->alamat_lengkap }}
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge" style="background: #f8fafc; color: #334155; border: 1px solid #e2e8f0; font-weight: 600; font-size: 11px;">
                                    {{ $po->paket ? $po->paket->nama_paket : '-' }}
                                </span>
                            </td>
                            <td style="text-align: left;">
                                <div class="p-2 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-xs leading-relaxed">
                                    <div class="font-bold text-[10px] uppercase text-amber-700 mb-0.5">
                                        Catatan Lapangan:
                                    </div>
                                    <div>{{ $po->keterangan_unspek ?: 'Belum ada catatan kendala.' }}</div>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                @if ($po->titik_koordinat && str_contains($po->titik_koordinat, ','))
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $po->titik_koordinat }}" target="_blank"
                                        class="topbar-icon-btn !w-7 !h-7 !rounded-lg inline-flex items-center justify-center text-emerald-600 hover:text-emerald-700"
                                        title="Buka lokasi di Google Maps: {{ $po->titik_koordinat }}">
                                        <i class="fa-solid fa-location-dot text-xs"></i>
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">-</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                @if ($po->is_unspek_approved)
                                    <span class="badge text-[10px] font-bold inline-flex items-center gap-1" style="background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;">
                                        <i class="fa-solid fa-circle-check text-emerald-600"></i> EKSPANSI
                                    </span>
                                @else
                                    <span class="badge text-[10px] font-bold inline-flex items-center gap-1" style="background:#fffbeb;color:#b45309;border:1px solid #fde68a;">
                                        <i class="fa-solid fa-clock text-amber-600"></i> PENDING REVIEW
                                    </span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                    {{-- Re-open & Approve Buttons --}}
                                    @if (Auth::user()->isAdmin() || (auth()->user()->jabatan === 'Sales' && $po->id_sales == auth()->id()))
                                        @if (!$po->is_unspek_approved)
                                            <button type="button" class="topbar-icon-btn !w-8 !h-8 !rounded-lg hover:!bg-emerald-50 hover:!border-emerald-300 inline-flex items-center justify-center"
                                                onclick="openApproveWaitingListModal('{{ route('pre_orders.approve_unspek', $po->id) }}', '{{ addslashes($po->nama_lengkap) }}')"
                                                title="Setujui Masuk Waiting List">
                                                <i class="fa-solid fa-check text-emerald-600"></i>
                                            </button>
                                        @endif
                                        <button type="button" class="topbar-icon-btn !w-8 !h-8 !rounded-lg hover:!bg-sky-50 hover:!border-sky-300 inline-flex items-center justify-center"
                                            onclick="openReopenWaitingListModal('{{ route('pre_orders.reopen_unspek', $po->id) }}', '{{ addslashes($po->nama_lengkap) }}')"
                                            title="Aktifkan ke Pre-Order">
                                            <i class="fa-solid fa-arrow-up-right-from-square text-sky-600"></i>
                                        </button>
                                    @endif

                                    {{-- Detail Button --}}
                                    <button type="button" class="topbar-icon-btn !w-8 !h-8 !rounded-lg hover:!bg-slate-100 hover:!border-slate-300"
                                        onclick="openCustomModal('detailModal', this)"
                                        data-po-id="{{ $po->id }}"
                                        data-nama="{{ $po->nama_lengkap }}"
                                        data-identitas="{{ $po->no_identitas ?: '-' }}"
                                        data-email-lengkap="{{ $po->alamat_email ?: '-' }}"
                                        data-wa="{{ $po->no_whatsapp ?: '-' }}"
                                        data-sales="{{ $po->sales ? $po->sales->nama_lengkap : ($po->nama_sales ?: '-') }}"
                                        data-tgl="{{ $po->created_at ? $po->created_at->format('d/m/Y H:i') : '-' }}"
                                        data-alamat-lengkap="{{ $po->alamat_lengkap ?: '-' }}"
                                        data-paket="{{ $po->paket ? $po->paket->nama_paket : '-' }}"
                                        data-paket-harga="{{ $po->paket ? 'Rp ' . number_format($po->paket->harga, 0, ',', '.') : '' }}"
                                        data-koordinat="{{ $po->titik_koordinat ?: '' }}"
                                        data-status="{{ $po->is_unspek_approved ? 'Waiting List Ekspansi' : 'Menunggu Review Unspek' }}"
                                        data-status-badge="{{ $po->is_unspek_approved ? 'badge-published' : 'badge-warning' }}"
                                        data-foto-ktp="{{ $po->foto_ktp ? Storage::url($po->foto_ktp) : '' }}"
                                        data-foto-rumah="{{ $po->foto_rumah ? Storage::url($po->foto_rumah) : '' }}"
                                        title="Detail Informasi">
                                        <i class="fa-solid fa-circle-info text-slate-500"></i>
                                    </button>

                                    {{-- Delete Button --}}
                                    @if (Auth::user()->isAdmin() || (auth()->user()->jabatan === 'Sales' && $po->id_sales == auth()->id()))
                                        <button type="button" class="topbar-icon-btn !w-8 !h-8 !rounded-lg hover:!border-rose-300 hover:!bg-rose-50 hover:!text-rose-600 inline-flex items-center justify-center"
                                            onclick="confirmGlobalDelete('{{ route('pre_orders.destroy', $po->id) }}', '{{ addslashes($po->nama_lengkap) }}')"
                                            title="Hapus">
                                            <i class="fa-solid fa-trash text-slate-500"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.modal_preorders')

    {{-- Modal Konfirmasi Setujui Masuk Waiting List --}}
    <div class="modal-overlay" id="approveWaitingListModal">
        <div class="modal-box max-w-md bg-white border border-slate-300 shadow-2xl rounded-2xl overflow-hidden">
            <div class="modal-header border-b border-slate-200 bg-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm border border-emerald-100 shrink-0">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 m-0">Setujui Waiting List Ekspansi</h3>
                        <p class="text-xs text-slate-500 m-0 mt-0.5">Konfirmasi verifikasi prospek perluasan jaringan.</p>
                    </div>
                </div>
                <button type="button" class="modal-close" onclick="closeCustomModal('approveWaitingListModal')">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="approveWaitingListForm" method="POST" action="" class="m-0">
                @csrf
                <div class="modal-body p-5 bg-white">
                    <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800 space-y-1">
                        <div class="font-bold flex items-center gap-1.5 text-emerald-900">
                            <i class="fa-solid fa-circle-check"></i> Konfirmasi Persetujuan:
                        </div>
                        <p class="m-0 leading-relaxed text-slate-700">
                            Setujui calon pelanggan <strong id="approve_po_name" class="text-slate-900 font-bold"></strong> resmi masuk ke daftar <strong>Waiting List Ekspansi</strong>?
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-t border-slate-200 bg-slate-50 px-6 py-3 flex items-center justify-between gap-2">
                    <button type="button" class="btn-cancel !h-8.5 !px-4 text-xs font-semibold flex items-center gap-1.5" onclick="closeCustomModal('approveWaitingListModal')">
                        <i class="fa-solid fa-xmark"></i> Batal
                    </button>
                    <button type="submit" class="btn-primary-admin !bg-emerald-600 hover:!bg-emerald-700 !text-white !h-8.5 !px-5 text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-check"></i> Setujui
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi Aktifkan Kembali ke Pre-Order --}}
    <div class="modal-overlay" id="reopenWaitingListModal">
        <div class="modal-box max-w-md bg-white border border-slate-300 shadow-2xl rounded-2xl overflow-hidden">
            <div class="modal-header border-b border-slate-200 bg-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm border border-sky-100 shrink-0">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 m-0">Aktifkan ke Pre-Order</h3>
                        <p class="text-xs text-slate-500 m-0 mt-0.5">Kembalikan prospek ke antrean Pre-Order & Aktivasi.</p>
                    </div>
                </div>
                <button type="button" class="modal-close" onclick="closeCustomModal('reopenWaitingListModal')">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="reopenWaitingListForm" method="POST" action="" class="m-0">
                @csrf
                <div class="modal-body p-5 bg-white">
                    <div class="p-3.5 bg-sky-50 border border-sky-200 rounded-xl text-xs text-sky-800 space-y-1">
                        <div class="font-bold flex items-center gap-1.5 text-sky-900">
                            <i class="fa-solid fa-circle-info"></i> Konfirmasi Pengaktifan:
                        </div>
                        <p class="m-0 leading-relaxed text-slate-700">
                            Aktifkan kembali calon pelanggan <strong id="reopen_po_name" class="text-slate-900 font-bold"></strong> ke antrean <strong>Pre-Order & Aktivasi</strong>?
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-t border-slate-200 bg-slate-50 px-6 py-3 flex items-center justify-between gap-2">
                    <button type="button" class="btn-cancel !h-8.5 !px-4 text-xs font-semibold flex items-center gap-1.5" onclick="closeCustomModal('reopenWaitingListModal')">
                        <i class="fa-solid fa-xmark"></i> Batal
                    </button>
                    <button type="submit" class="btn-primary-admin !bg-sky-600 hover:!bg-sky-700 !text-white !h-8.5 !px-5 text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Aktifkan Kembali
                    </button>
                </div>
            </form>
        </div>
    </div>

    @section('Scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="{{ asset('dist/js/jquery.dataTables.min.js') }}"></script>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        <script>
            function openApproveWaitingListModal(actionUrl, customerName) {
                const form = document.getElementById('approveWaitingListForm');
                const nameEl = document.getElementById('approve_po_name');
                if (form && nameEl) {
                    form.action = actionUrl;
                    nameEl.textContent = customerName || '-';
                    openCustomModal('approveWaitingListModal');
                }
            }

            function openReopenWaitingListModal(actionUrl, customerName) {
                const form = document.getElementById('reopenWaitingListForm');
                const nameEl = document.getElementById('reopen_po_name');
                if (form && nameEl) {
                    form.action = actionUrl;
                    nameEl.textContent = customerName || '-';
                    openCustomModal('reopenWaitingListModal');
                }
            }

            function openCustomModal(modalId, triggerEl = null) {
                const modal = document.getElementById(modalId);
                if (!modal) return;

                if (triggerEl && modalId === 'detailModal') {
                    const $btn = $(triggerEl);
                    $('#detail_nama_lengkap').text($btn.data('nama') || '-');
                    $('#detail_identitas').text($btn.data('identitas') || '-');
                    $('#detail_email').text($btn.data('email-lengkap') || '-');
                    $('#detail_alamat').text($btn.data('alamat-lengkap') || '-');
                    $('#detail_paket').text($btn.data('paket') || '-');
                    $('#detail_paket_harga').text($btn.data('paket-harga') || '');
                    $('#detail_sales').text($btn.data('sales') || '-');
                    $('#detail_tgl').text($btn.data('tgl') || '-');

                    const statusText = $btn.data('status') || 'Pending';
                    const statusBadge = $btn.data('status-badge') || 'badge-draft';
                    $('#detail_status_badge').text(statusText.toUpperCase()).attr('class', `badge ${statusBadge} text-[10px] py-0.5 px-2`);

                    const wa = $btn.data('wa');
                    if (wa && wa !== '-') {
                        $('#detail_wa').text(wa);
                        let cleanWa = String(wa).replace(/[^0-9]/g, '');
                        if (cleanWa.startsWith('0')) cleanWa = '62' + cleanWa.substring(1);
                        $('#detail_wa_btn').attr('href', `https://wa.me/${cleanWa}`).removeClass('hidden');
                    } else {
                        $('#detail_wa').text('-');
                        $('#detail_wa_btn').addClass('hidden');
                    }

                    const coord = $btn.data('koordinat');
                    if (coord && coord !== '-' && String(coord).includes(',')) {
                        $('#detail_koordinat').text(coord);
                        $('#detail_maps_link').attr('href', `https://www.google.com/maps/dir/?api=1&destination=${coord}`).removeClass('hidden');
                    } else {
                        $('#detail_koordinat').text(coord || 'Belum diatur');
                        $('#detail_maps_link').addClass('hidden');
                    }

                    const fotoKtp = $btn.data('foto-ktp');
                    if (fotoKtp) {
                        $('#detail_foto_ktp').attr('src', fotoKtp).removeClass('hidden');
                        $('#no_ktp_placeholder').addClass('hidden');
                    } else {
                        $('#detail_foto_ktp').attr('src', '').addClass('hidden');
                        $('#no_ktp_placeholder').removeClass('hidden');
                    }

                    const fotoRumah = $btn.data('foto-rumah');
                    if (fotoRumah) {
                        $('#detail_foto_rumah').attr('src', fotoRumah).removeClass('hidden');
                        $('#no_rumah_placeholder').addClass('hidden');
                    } else {
                        $('#detail_foto_rumah').attr('src', '').addClass('hidden');
                        $('#no_rumah_placeholder').removeClass('hidden');
                    }
                }

                modal.classList.add('open');
                document.body.style.overflow = 'hidden';
            }

            function closeCustomModal(modalId) {
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.classList.remove('open');
                    document.body.style.overflow = '';
                }
            }

            $(document).on('click', '.modal-overlay', function(e) {
                if (e.target === this) {
                    $(this).removeClass('open');
                    document.body.style.overflow = '';
                }
            });

            $(document).ready(function() {
                const table = $('#waiting-list-table').DataTable({
                    pageLength: 10,
                    lengthChange: false,
                    ordering: false,
                    info: false,
                    responsive: true,
                    dom: 'tpir',
                    language: {
                        emptyTable: "Data tidak ditemukan",
                        zeroRecords: "Data tidak ditemukan",
                        paginate: {
                            previous: '<i class="fa-solid fa-chevron-left"></i>',
                            next: '<i class="fa-solid fa-chevron-right"></i>'
                        }
                    }
                });

                $('#waiting-list-search').on('keyup input', function() {
                    table.search(this.value).draw();
                });
            });
        </script>
    @endsection
</x-layouts.app>
