<x-layouts.app title="Pengaturan Sistem & Integrasi Server">
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-5">
        <div>
            <h1 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-2">
                Pengaturan Sistem & Integrasi Server
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola konfigurasi parameter MikroTik, OLT, FreeRADIUS, Xendit, WhatsApp Gateway, GenieACS, dan Firebase FCM.
            </p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    @php
        $activeTab = request('tab', 'mikrotik');
    @endphp
    <div class="modal-tabs bg-white border border-slate-200 rounded-xl p-1 mb-4 flex gap-1.5 flex-wrap shadow-sm"
        role="tablist" aria-label="Kategori Pengaturan">
        <button type="button" class="modal-tab {{ $activeTab === 'mikrotik' ? 'active' : '' }} !rounded-lg !py-1.5 !px-3.5 !text-xs font-semibold"
            data-tab="tab-mikrotik" id="tab-btn-mikrotik" role="tab"
            aria-selected="{{ $activeTab === 'mikrotik' ? 'true' : 'false' }}" aria-controls="tab-mikrotik">
            <i class="fa-solid fa-microchip mr-1.5 text-indigo-500" aria-hidden="true"></i> MikroTik RouterOS
        </button>
        <button type="button" class="modal-tab {{ $activeTab === 'script-mikrotik' ? 'active' : '' }} !rounded-lg !py-1.5 !px-3.5 !text-xs font-semibold"
            data-tab="tab-script-mikrotik" id="tab-btn-script-mikrotik" role="tab"
            aria-selected="{{ $activeTab === 'script-mikrotik' ? 'true' : 'false' }}" aria-controls="tab-script-mikrotik">
            <i class="fa-solid fa-terminal mr-1.5 text-indigo-500" aria-hidden="true"></i> Script MikroTik
        </button>
        <button type="button" class="modal-tab {{ $activeTab === 'olt' ? 'active' : '' }} !rounded-lg !py-1.5 !px-3.5 !text-xs font-semibold"
            data-tab="tab-olt" id="tab-btn-olt" role="tab"
            aria-selected="{{ $activeTab === 'olt' ? 'true' : 'false' }}" aria-controls="tab-olt">
            <i class="fa-solid fa-server mr-1.5 text-sky-500" aria-hidden="true"></i> OLT Telnet
        </button>
        <button type="button" class="modal-tab {{ $activeTab === 'radius' ? 'active' : '' }} !rounded-lg !py-1.5 !px-3.5 !text-xs font-semibold"
            data-tab="tab-radius" id="tab-btn-radius" role="tab"
            aria-selected="{{ $activeTab === 'radius' ? 'true' : 'false' }}" aria-controls="tab-radius">
            <i class="fa-solid fa-database mr-1.5 text-emerald-500" aria-hidden="true"></i> Server RADIUS
        </button>
        <button type="button" class="modal-tab {{ $activeTab === 'xendit' ? 'active' : '' }} !rounded-lg !py-1.5 !px-3.5 !text-xs font-semibold"
            data-tab="tab-xendit" id="tab-btn-xendit" role="tab"
            aria-selected="{{ $activeTab === 'xendit' ? 'true' : 'false' }}" aria-controls="tab-xendit">
            <i class="fa-solid fa-credit-card mr-1.5 text-amber-500" aria-hidden="true"></i> Xendit Payment
        </button>
        <button type="button"
            class="modal-tab {{ $activeTab === 'whatsapp' ? 'active' : '' }} !rounded-lg !py-1.5 !px-3.5 !text-xs font-semibold"
            data-tab="tab-whatsapp" id="tab-btn-whatsapp" role="tab"
            aria-selected="{{ $activeTab === 'whatsapp' ? 'true' : 'false' }}" aria-controls="tab-whatsapp">
            <i class="fa-brands fa-whatsapp mr-1.5 text-emerald-500" aria-hidden="true"></i> WhatsApp Gateway
        </button>
        <button type="button"
            class="modal-tab {{ $activeTab === 'genieacs' ? 'active' : '' }} !rounded-lg !py-1.5 !px-3.5 !text-xs font-semibold"
            data-tab="tab-genieacs" id="tab-btn-genieacs" role="tab"
            aria-selected="{{ $activeTab === 'genieacs' ? 'true' : 'false' }}" aria-controls="tab-genieacs">
            <i class="fa-solid fa-satellite-dish mr-1.5 text-rose-500" aria-hidden="true"></i> GenieACS (TR-069)
        </button>
        <button type="button"
            class="modal-tab {{ $activeTab === 'firebase' ? 'active' : '' }} !rounded-lg !py-1.5 !px-3.5 !text-xs font-semibold"
            data-tab="tab-firebase" id="tab-btn-firebase" role="tab"
            aria-selected="{{ $activeTab === 'firebase' ? 'true' : 'false' }}" aria-controls="tab-firebase">
            <i class="fa-solid fa-bell mr-1.5 text-amber-500" aria-hidden="true"></i> Firebase FCM
        </button>
    </div>

    <!-- Tab 1: MikroTik -->
    <div class="tab-panel {{ $activeTab === 'mikrotik' ? 'active' : '' }}" id="tab-mikrotik" role="tabpanel"
        aria-labelledby="tab-btn-mikrotik" tabindex="0">
        <div class="table-card p-4 sm:p-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-microchip text-indigo-600" aria-hidden="true"></i> Konfigurasi API
                        MikroTik RouterOS
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Digunakan untuk monitoring realtime traffic, sinkronisasi
                        profile PPPoE, dan pengecekan interface.</p>
                </div>
                <span
                    class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                    Port Default: 8728 (API)
                </span>
            </div>

            <!-- Petunjuk Konfigurasi MikroTik RouterOS -->
            <div class="bg-indigo-50/50 border border-indigo-200/80 rounded-xl p-3.5 mb-4 text-xs text-slate-700">
                <div class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-indigo-600 mt-0.5 text-sm"></i>
                    <div>
                        <span class="font-bold text-slate-800">Petunjuk Konfigurasi API MikroTik RouterOS:</span>
                        <ol class="list-decimal ml-4 mt-1 space-y-1 text-slate-600">
                            <li>Pastikan service API MikroTik aktif di Winbox: menu <strong>IP &gt; Services</strong>, aktifkan service <strong>api</strong> (port default <strong>8728</strong>) atau <strong>api-ssl</strong> (port 8729).</li>
                            <li>Buat user khusus aplikasi di menu <strong>System &gt; Users</strong> dengan grup permission <strong>full</strong> atau <strong>write</strong>.</li>
                            <li>Pastikan IP Server web aplikasi Laravel dapat menjangkau IP router MikroTik tanpa terhalang firewall/NAT.</li>
                            <li>Isi parameter koneksi API dan rentang IP Pool PPPoE di bawah, lalu klik <strong>Uji Koneksi</strong> dan <strong>Simpan</strong>.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <form action="{{ route('settings.update') }}" method="POST" id="form-mikrotik">
                @csrf
                <input type="hidden" name="tab" value="mikrotik">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="mikrotik_host" class="form-label font-bold text-slate-700">Host / IP Router MikroTik
                            <span class="text-rose-500">*</span></label>
                        <input type="text" name="mikrotik_host" id="mikrotik_host" class="form-input"
                            value="{{ old('mikrotik_host', $settings['mikrotik']['host']) }}"
                            placeholder="misal: 192.168.10.1 atau 10.10.10.1" required>
                        <small class="text-slate-500 text-xs mt-1 block">IP Address atau hostname router yang dapat
                            diakses dari server Laravel.</small>
                    </div>
                    <div class="form-group !mb-0">
                        <label for="mikrotik_port" class="form-label font-bold text-slate-700">Port API MikroTik <span
                                class="text-rose-500">*</span></label>
                        <input type="number" name="mikrotik_port" id="mikrotik_port" class="form-input"
                            value="{{ old('mikrotik_port', $settings['mikrotik']['port']) }}" placeholder="8728"
                            required>
                        <small class="text-slate-500 text-xs mt-1 block">Port service API RouterOS (default: 8728 atau
                            8729 untuk SSL).</small>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="mikrotik_user" class="form-label font-bold text-slate-700">Username API <span
                                class="text-rose-500">*</span></label>
                        <input type="text" name="mikrotik_user" id="mikrotik_user" class="form-input"
                            value="{{ old('mikrotik_user', $settings['mikrotik']['user']) }}" placeholder="admin"
                            required>
                    </div>
                    <div class="form-group !mb-0">
                        <label for="mikrotik_pass" class="form-label font-bold text-slate-700">Password API</label>
                        <div class="relative">
                            <input type="password" name="mikrotik_pass" id="mikrotik_pass" class="form-input !pr-10"
                                value="{{ old('mikrotik_pass', $settings['mikrotik']['pass']) }}"
                                placeholder="Kosongkan jika tidak ingin mengubah password">
                            <button type="button"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 focus:outline-none"
                                aria-label="Tampilkan atau sembunyikan password API MikroTik"
                                title="Tampilkan password" onclick="togglePasswordVisibility('mikrotik_pass', this)">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="mikrotik_interface" class="form-label font-bold text-slate-700">Default Interface
                            PPPoE / Traffic</label>
                        <input type="text" name="mikrotik_interface" id="mikrotik_interface" class="form-input"
                            value="{{ old('mikrotik_interface', $settings['mikrotik']['interface']) }}"
                            placeholder="ether2">
                        <small class="text-slate-500 text-xs mt-1 block">Interface tempat PPPoE Server berjalan dan
                            monitoring traffic.</small>
                    </div>
                    <div class="form-group !mb-0">
                        <label for="mikrotik_timeout" class="form-label font-bold text-slate-700">Timeout Koneksi API
                            (detik)</label>
                        <input type="number" name="mikrotik_timeout" id="mikrotik_timeout" class="form-input"
                            value="{{ old('mikrotik_timeout', $settings['mikrotik']['timeout']) }}" placeholder="10">
                    </div>
                </div>

                <!-- Section: Server RADIUS Client (NAS) -->
                <div class="border-t border-slate-100 pt-3.5 mt-3.5 mb-3.5">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
                        <i class="fa-solid fa-server text-emerald-600" aria-hidden="true"></i> Server RADIUS Client
                        (NAS di MikroTik)
                    </h3>
                    <p class="text-xs text-slate-500 mb-4">Pengaturan IP dan Shared Secret RADIUS yang akan
                        dikonfigurasikan di MikroTik Server.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="form-group !mb-0">
                            <label for="radius_server_ip" class="form-label font-bold text-slate-700">IP Server
                                RADIUS <span class="text-rose-500">*</span></label>
                            <input type="text" name="radius_server_ip" id="radius_server_ip"
                                class="form-input font-mono"
                                value="{{ old('radius_server_ip', $settings['mikrotik']['radius_server_ip']) }}"
                                placeholder="192.168.21.202" required>
                            <small class="text-slate-500 text-xs mt-1 block">IP Server RADIUS tempat MikroTik
                                meminta autentikasi (port 1812/1813).</small>
                        </div>
                        <div class="form-group !mb-0">
                            <label for="radius_secret" class="form-label font-bold text-slate-700">Secret RADIUS <span
                                    class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input type="password" name="radius_secret" id="radius_secret"
                                    class="form-input !pr-10 font-mono"
                                    value="{{ old('radius_secret', $settings['mikrotik']['radius_secret']) }}"
                                    placeholder="testing123" required>
                                <button type="button"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 focus:outline-none"
                                    aria-label="Tampilkan atau sembunyikan secret RADIUS" title="Tampilkan secret"
                                    onclick="togglePasswordVisibility('radius_secret', this)">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <small class="text-slate-500 text-xs mt-1 block">Shared secret yang sama dengan konfigurasi
                                clients.conf atau tabel nas.</small>
                        </div>
                    </div>
                </div>

                <!-- Section: Konfigurasi IP Pool & Gateway PNP -->
                <div class="border-t border-slate-100 pt-3.5 mt-3.5 mb-3.5">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
                        <i class="fa-solid fa-network-wired text-indigo-600" aria-hidden="true"></i> Konfigurasi IP
                        Pool & Profile (Normal & Isolir)
                    </h3>
                    <p class="text-xs text-slate-500 mb-4">Pengaturan segmen IP pool otomatis (Plug & Play) untuk
                        pelanggan aktif normal dan pelanggan menunggak (isolir).</p>

                    <!-- Row 1: Pool Normal -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 mb-3.5">
                        <div class="form-group !mb-0">
                            <label for="pool_normal_name" class="form-label font-bold text-slate-700">Nama Pool Normal
                                (Default Fallback)</label>
                            <input type="text" name="pool_normal_name" id="pool_normal_name"
                                class="form-input font-mono"
                                value="{{ old('pool_normal_name', $settings['mikrotik']['pool_normal_name']) }}"
                                placeholder="pool-normal">
                            <small class="text-slate-500 text-xs mt-1 block">Pool utama/fallback jika paket layanan
                                tidak menentukan pool tersendiri.</small>
                        </div>
                        <div class="form-group !mb-0">
                            <label for="pool_normal_range" class="form-label font-bold text-slate-700">Rentang IP Pool
                                Normal</label>
                            <input type="text" name="pool_normal_range" id="pool_normal_range"
                                class="form-input font-mono"
                                value="{{ old('pool_normal_range', $settings['mikrotik']['pool_normal_range']) }}"
                                placeholder="10.10.0.2-10.10.15.254">
                            <small class="text-slate-500 text-xs mt-1 block">Rentang alokasi IP PPPoE pelanggan
                                normal.</small>
                        </div>
                        <div class="form-group !mb-0">
                            <label for="pool_normal_gateway" class="form-label font-bold text-slate-700">Local IP /
                                Gateway Normal</label>
                            <input type="text" name="pool_normal_gateway" id="pool_normal_gateway"
                                class="form-input font-mono"
                                value="{{ old('pool_normal_gateway', $settings['mikrotik']['pool_normal_gateway']) }}"
                                placeholder="10.10.0.1">
                            <small class="text-slate-500 text-xs mt-1 block">IP Gateway sisi router
                                (local-address).</small>
                        </div>
                    </div>

                    <!-- Row 2: Pool Isolir -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 mb-3.5">
                        <div class="form-group !mb-0">
                            <label for="pool_isolir_name" class="form-label font-bold text-slate-700">Nama Pool
                                Isolir</label>
                            <input type="text" name="pool_isolir_name" id="pool_isolir_name"
                                class="form-input font-mono"
                                value="{{ old('pool_isolir_name', $settings['mikrotik']['pool_isolir_name']) }}"
                                placeholder="pool-isolir">
                            <small class="text-slate-500 text-xs mt-1 block">Pool isolir untuk pelanggan jatuh
                                tempo/menunggak.</small>
                        </div>
                        <div class="form-group !mb-0">
                            <label for="pool_isolir_range" class="form-label font-bold text-slate-700">Rentang IP Pool
                                Isolir</label>
                            <input type="text" name="pool_isolir_range" id="pool_isolir_range"
                                class="form-input font-mono"
                                value="{{ old('pool_isolir_range', $settings['mikrotik']['pool_isolir_range']) }}"
                                placeholder="172.30.0.2-172.30.255.254">
                            <small class="text-slate-500 text-xs mt-1 block">Subnet IP terisolir yang diarahkan ke web
                                portal.</small>
                        </div>
                        <div class="form-group !mb-0">
                            <label for="pool_isolir_gateway" class="form-label font-bold text-slate-700">Local IP /
                                Gateway Isolir</label>
                            <input type="text" name="pool_isolir_gateway" id="pool_isolir_gateway"
                                class="form-input font-mono"
                                value="{{ old('pool_isolir_gateway', $settings['mikrotik']['pool_isolir_gateway']) }}"
                                placeholder="172.30.0.1">
                            <small class="text-slate-500 text-xs mt-1 block">IP Gateway sisi router untuk pool
                                isolir.</small>
                        </div>
                    </div>

                    <!-- Row 3: DNS & Web Portal Isolir -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="form-group !mb-0">
                            <label for="mikrotik_dns_servers" class="form-label font-bold text-slate-700">DNS Servers
                                PPPoE</label>
                            <input type="text" name="mikrotik_dns_servers" id="mikrotik_dns_servers"
                                class="form-input font-mono"
                                value="{{ old('mikrotik_dns_servers', $settings['mikrotik']['dns_servers']) }}"
                                placeholder="8.8.8.8,1.1.1.1">
                            <small class="text-slate-500 text-xs mt-1 block">Daftar server DNS yang diberikan ke client
                                router.</small>
                        </div>
                        <div class="form-group !mb-0">
                            <label for="web_portal_ip" class="form-label font-bold text-slate-700">IP / Domain Server
                                Portal Isolir</label>
                            <input type="text" name="web_portal_ip" id="web_portal_ip"
                                class="form-input font-mono"
                                value="{{ old('web_portal_ip', $settings['mikrotik']['web_portal_ip']) }}"
                                placeholder="192.168.21.202 atau app.erlangga.net">
                            <small class="text-slate-500 text-xs mt-1 block">Tujuan redirect port 80 untuk pelanggan
                                yang menunggak.</small>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3.5 mt-3.5 border-t border-slate-100">
                    <button type="button" onclick="testConnectionAjax('mikrotik')"
                        class="btn-primary-admin !bg-slate-700 hover:!bg-slate-800 !h-8.5 !px-4 text-xs font-semibold flex items-center gap-1.5">
                        <i class="fa-solid fa-bolt"></i> <span id="btn-test-mikrotik-text">Uji Koneksi</span>
                    </button>
                    <button type="submit" class="btn-primary-admin !h-8.5 !px-5 text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab 2: Script MikroTik -->
    <div class="tab-panel {{ $activeTab === 'script-mikrotik' ? 'active' : '' }}" id="tab-script-mikrotik" role="tabpanel"
        aria-labelledby="tab-btn-script-mikrotik" tabindex="0">
        <div class="table-card p-4 sm:p-5">
            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-3 mb-4 gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-terminal text-indigo-600" aria-hidden="true"></i> Generator & Panduan
                        Script Terminal MikroTik
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Script PNP (Plug & Play) RouterOS sesuai dengan parameter di tab MikroTik. Cukup salin dan jalankan
                        langsung di New Terminal WinBox.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                        <i class="fa-solid fa-code mr-1.5" aria-hidden="true"></i> RouterOS v6 / v7 CLI
                    </span>
                </div>
            </div>

            <!-- Petunjuk Menjalankan Script Terminal MikroTik -->
            <div class="bg-indigo-50/50 border border-indigo-200/80 rounded-xl p-3.5 mb-3 text-xs text-slate-700">
                <div class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-indigo-600 mt-0.5 text-sm"></i>
                    <div>
                        <span class="font-bold text-slate-800">Petunjuk Menjalankan Script Terminal MikroTik:</span>
                        <ol class="list-decimal ml-4 mt-1 space-y-1 text-slate-600">
                            <li>Script di bawah otomatis mengompilasi parameter dari tab <strong>MikroTik RouterOS</strong> dan paket layanan aktif.</li>
                            <li>Buka aplikasi <strong>Winbox</strong> lalu login ke router MikroTik Anda.</li>
                            <li>Buka menu <strong>New Terminal</strong> pada panel sebelah kiri Winbox.</li>
                            <li>Pilih tab <strong>5. Script Lengkap (All-in-One)</strong> (atau bagian yang dibutuhkan) di bawah, lalu klik tombol <strong>Salin Script</strong> atau <strong>Unduh .rsc</strong>.</li>
                            <li>Jika menyalin: Klik kanan di jendela terminal Winbox &gt; pilih <strong>Paste</strong>, lalu tekan <strong>Enter</strong>. Jika mengunduh: Drag file <code>.rsc</code> ke menu <strong>Files</strong> di Winbox, lalu ketik <code>/import namafile.rsc</code> di terminal.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Penjelasan Hirarki IP Pool -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 mb-4 text-xs text-slate-700 flex items-start gap-2.5">
                <i class="fa-solid fa-circle-question text-indigo-500 mt-0.5 text-sm"></i>
                <div class="space-y-1">
                    <span class="font-bold text-slate-800">Penjelasan Hirarki IP Pool (Normal vs Per-Paket vs Isolir):</span>
                    <ul class="list-disc ml-4 space-y-1 text-slate-600">
                        <li><strong>Pool Per-Paket (misal: <code>pool-10m</code>, <code>pool-20m</code>):</strong> Alokasi IP utama untuk tiap paket langganan aktif. Pelanggan PPPoE otomatis mendapatkan IP dari segmen paketnya masing-masing.</li>
                        <li><strong>Pool Normal (<code>pool-normal</code>):</strong> Berfungsi sebagai <em>Default Fallback Pool</em> untuk profile <code>default</code> pada PPPoE Server MikroTik. Digunakan jika ada akun/paket baru tanpa segmen IP khusus atau untuk akun pengujian teknisi.</li>
                        <li><strong>Pool Isolir (<code>pool-isolir</code>):</strong> Alokasi IP khusus bagi pelanggan jatuh tempo/menunggak (kecepatan dicekik 128k dan otomatis di-redirect ke portal tagihan/isolir).</li>
                    </ul>
                </div>
            </div>

            <!-- Script Tabs Navigation -->
            <div class="flex gap-1.5 mb-3.5 flex-wrap" role="tablist" aria-label="Kategori Script Terminal MikroTik">
                <button type="button"
                    class="script-tab-btn active px-3 py-1.5 rounded-lg text-xs font-semibold transition-all bg-indigo-600 text-white shadow-sm"
                    data-target="script-section-pool" id="tab-btn-script-pool" role="tab" aria-selected="true"
                    aria-controls="script-section-pool">
                    1. IP Pool & Server
                </button>
                <button type="button"
                    class="script-tab-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition-all bg-slate-100 text-slate-600 hover:bg-slate-200"
                    data-target="script-section-radius" id="tab-btn-script-radius" role="tab"
                    aria-selected="false" aria-controls="script-section-radius">
                    2. RADIUS & CoA
                </button>
                <button type="button"
                    class="script-tab-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition-all bg-slate-100 text-slate-600 hover:bg-slate-200"
                    data-target="script-section-api" id="tab-btn-script-api" role="tab" aria-selected="false"
                    aria-controls="script-section-api">
                    3. API Service
                </button>
                <button type="button"
                    class="script-tab-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition-all bg-slate-100 text-slate-600 hover:bg-slate-200"
                    data-target="script-section-isolir" id="tab-btn-script-isolir" role="tab"
                    aria-selected="false" aria-controls="script-section-isolir">
                    4. Filter & NAT Isolir
                </button>
                <button type="button"
                    class="script-tab-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition-all bg-slate-100 text-slate-600 hover:bg-slate-200"
                    data-target="script-section-all" id="tab-btn-script-all" role="tab" aria-selected="false"
                    aria-controls="script-section-all">
                    5. Script Lengkap (All-in-One)
                </button>
            </div>

            <!-- Script 1: IP Pool, Profile & PPPoE Server -->
            <div class="script-panel active" id="script-section-pool" role="tabpanel"
                aria-labelledby="tab-btn-script-pool" tabindex="0">
                <div class="relative bg-slate-950 rounded-2xl p-4 sm:p-5 border border-slate-800 shadow-inner">
                    <div class="flex flex-wrap items-center justify-between mb-3 border-b border-slate-800/80 pb-2.5 gap-2">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-terminal text-emerald-400 text-xs" aria-hidden="true"></i>
                            <span class="text-slate-400 text-xs font-mono ml-1">mikrotik-terminal ~ pool-pppoe.rsc</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="toggleWrapScript('code-script-pool', this)"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-align-left"></i> <span>Wrap Teks</span>
                            </button>
                            <button type="button" onclick="downloadScriptFile('code-script-pool', 'pool-pppoe.rsc')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-download"></i> Unduh .rsc
                            </button>
                            <button type="button" onclick="copyScriptToClipboard('code-script-pool', this)"
                                aria-label="Salin script IP Pool ke clipboard"
                                class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold flex items-center gap-1.5 transition-all shadow">
                                <i class="fa-solid fa-copy" aria-hidden="true"></i> <span>Salin Script</span>
                            </button>
                        </div>
                    </div>
                    <pre class="overflow-auto text-emerald-400 font-mono text-xs leading-relaxed min-h-[180px] max-h-[500px] p-2 selection:bg-rose-500 selection:text-white whitespace-pre rounded-lg border border-slate-800/60 bg-slate-950/80"><code id="code-script-pool"></code></pre>
                </div>
            </div>

            <!-- Script 2: Server RADIUS & CoA -->
            <div class="script-panel hidden" id="script-section-radius" role="tabpanel"
                aria-labelledby="tab-btn-script-radius" tabindex="0">
                <div class="relative bg-slate-950 rounded-2xl p-4 sm:p-5 border border-slate-800 shadow-inner">
                    <div class="flex flex-wrap items-center justify-between mb-3 border-b border-slate-800/80 pb-2.5 gap-2">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-terminal text-emerald-400 text-xs" aria-hidden="true"></i>
                            <span class="text-slate-400 text-xs font-mono ml-1">mikrotik-terminal ~ radius-coa.rsc</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="toggleWrapScript('code-script-radius', this)"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-align-left"></i> <span>Wrap Teks</span>
                            </button>
                            <button type="button" onclick="downloadScriptFile('code-script-radius', 'radius-coa.rsc')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-download"></i> Unduh .rsc
                            </button>
                            <button type="button" onclick="copyScriptToClipboard('code-script-radius', this)"
                                aria-label="Salin script RADIUS CoA ke clipboard"
                                class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold flex items-center gap-1.5 transition-all shadow">
                                <i class="fa-solid fa-copy" aria-hidden="true"></i> <span>Salin Script</span>
                            </button>
                        </div>
                    </div>
                    <pre class="overflow-auto text-emerald-400 font-mono text-xs leading-relaxed min-h-[180px] max-h-[500px] p-2 selection:bg-rose-500 selection:text-white whitespace-pre rounded-lg border border-slate-800/60 bg-slate-950/80"><code id="code-script-radius"></code></pre>
                </div>
            </div>

            <!-- Script 3: API Service & User -->
            <div class="script-panel hidden" id="script-section-api" role="tabpanel"
                aria-labelledby="tab-btn-script-api" tabindex="0">
                <div class="relative bg-slate-950 rounded-2xl p-4 sm:p-5 border border-slate-800 shadow-inner">
                    <div class="flex flex-wrap items-center justify-between mb-3 border-b border-slate-800/80 pb-2.5 gap-2">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-terminal text-emerald-400 text-xs" aria-hidden="true"></i>
                            <span class="text-slate-400 text-xs font-mono ml-1">mikrotik-terminal ~ api-setup.rsc</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="toggleWrapScript('code-script-api', this)"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-align-left"></i> <span>Wrap Teks</span>
                            </button>
                            <button type="button" onclick="downloadScriptFile('code-script-api', 'api-setup.rsc')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-download"></i> Unduh .rsc
                            </button>
                            <button type="button" onclick="copyScriptToClipboard('code-script-api', this)"
                                aria-label="Salin script API Service ke clipboard"
                                class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold flex items-center gap-1.5 transition-all shadow">
                                <i class="fa-solid fa-copy" aria-hidden="true"></i> <span>Salin Script</span>
                            </button>
                        </div>
                    </div>
                    <pre class="overflow-auto text-emerald-400 font-mono text-xs leading-relaxed min-h-[180px] max-h-[500px] p-2 selection:bg-rose-500 selection:text-white whitespace-pre rounded-lg border border-slate-800/60 bg-slate-950/80"><code id="code-script-api"></code></pre>
                </div>
            </div>

            <!-- Script 4: Firewall Filter & NAT Isolir -->
            <div class="script-panel hidden" id="script-section-isolir" role="tabpanel"
                aria-labelledby="tab-btn-script-isolir" tabindex="0">
                <div class="relative bg-slate-950 rounded-2xl p-4 sm:p-5 border border-slate-800 shadow-inner">
                    <div class="flex flex-wrap items-center justify-between mb-3 border-b border-slate-800/80 pb-2.5 gap-2">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-terminal text-emerald-400 text-xs" aria-hidden="true"></i>
                            <span class="text-slate-400 text-xs font-mono ml-1">mikrotik-terminal ~ firewall-isolir.rsc</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="toggleWrapScript('code-script-isolir', this)"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-align-left"></i> <span>Wrap Teks</span>
                            </button>
                            <button type="button" onclick="downloadScriptFile('code-script-isolir', 'firewall-isolir.rsc')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-download"></i> Unduh .rsc
                            </button>
                            <button type="button" onclick="copyScriptToClipboard('code-script-isolir', this)"
                                aria-label="Salin script Firewall Isolir ke clipboard"
                                class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold flex items-center gap-1.5 transition-all shadow">
                                <i class="fa-solid fa-copy" aria-hidden="true"></i> <span>Salin Script</span>
                            </button>
                        </div>
                    </div>
                    <pre class="overflow-auto text-emerald-400 font-mono text-xs leading-relaxed min-h-[180px] max-h-[500px] p-2 selection:bg-rose-500 selection:text-white whitespace-pre rounded-lg border border-slate-800/60 bg-slate-950/80"><code id="code-script-isolir"></code></pre>
                </div>
            </div>

            <!-- Script 5: All-in-One Full Script PNP -->
            <div class="script-panel hidden" id="script-section-all" role="tabpanel"
                aria-labelledby="tab-btn-script-all" tabindex="0">
                <div class="relative bg-slate-950 rounded-2xl p-4 sm:p-5 border border-slate-800 shadow-inner">
                    <div class="flex flex-wrap items-center justify-between mb-3 border-b border-slate-800/80 pb-2.5 gap-2">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-terminal text-emerald-400 text-xs" aria-hidden="true"></i>
                            <span class="text-slate-400 text-xs font-mono ml-1">mikrotik-terminal ~ full-setup-pnp.rsc</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="toggleWrapScript('code-script-all', this)"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-align-left"></i> <span>Wrap Teks</span>
                            </button>
                            <button type="button" onclick="downloadScriptFile('code-script-all', 'full-setup-pnp.rsc')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-download"></i> Unduh .rsc
                            </button>
                            <button type="button" onclick="copyScriptToClipboard('code-script-all', this)"
                                aria-label="Salin semua script PNP ke clipboard"
                                class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold flex items-center gap-1.5 transition-all shadow">
                                <i class="fa-solid fa-copy" aria-hidden="true"></i> <span>Salin Semua Script PNP</span>
                            </button>
                        </div>
                    </div>
                    <pre class="overflow-auto text-emerald-400 font-mono text-xs leading-relaxed min-h-[180px] max-h-[500px] p-2 selection:bg-rose-500 selection:text-white whitespace-pre rounded-lg border border-slate-800/60 bg-slate-950/80"><code id="code-script-all"></code></pre>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 3: OLT -->
    <div class="tab-panel {{ $activeTab === 'olt' ? 'active' : '' }}" id="tab-olt" role="tabpanel"
        aria-labelledby="tab-btn-olt" tabindex="0">
        <div class="table-card p-4 sm:p-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-server text-sky-600" aria-hidden="true"></i> Konfigurasi OLT Telnet (ZTE
                        / Fiberhome / HSGQ)
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Digunakan untuk manajemen ONU, pengecekan redaman optik (RX
                        Power), dan registrasi otomatis.</p>
                </div>
                <span
                    class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-sky-50 text-sky-700 border border-sky-100">
                    Port Default: 23 (Telnet)
                </span>
            </div>

            <!-- Petunjuk Konfigurasi Telnet OLT -->
            <div class="bg-sky-50/50 border border-sky-200/80 rounded-xl p-3.5 mb-4 text-xs text-slate-700">
                <div class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-sky-600 mt-0.5 text-sm"></i>
                    <div>
                        <span class="font-bold text-slate-800">Petunjuk Konfigurasi Telnet OLT:</span>
                        <ol class="list-decimal ml-4 mt-1 space-y-1 text-slate-600">
                            <li>Pastikan service <strong>Telnet</strong> (port 23) aktif pada perangkat OLT dan dapat dijangkau dari server aplikasi.</li>
                            <li>Gunakan user kredensial administrator OLT yang memiliki izin membaca data ONU/ONT dan status redaman optik (RX Power).</li>
                            <li>Untuk OLT ZTE, Fiberhome, atau HSGQ, pastikan jalur routing atau VPN antara server Laravel dan IP OLT telah terhubung.</li>
                            <li>Klik tombol <strong>Uji Koneksi</strong> untuk memverifikasi handshake Telnet sebelum menyimpan konfigurasi.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <form action="{{ route('settings.update') }}" method="POST" id="form-olt">
                @csrf
                <input type="hidden" name="tab" value="olt">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="olt_host" class="form-label font-bold text-slate-700">Host / IP OLT <span
                                class="text-rose-500">*</span></label>
                        <input type="text" name="olt_host" id="olt_host" class="form-input"
                            value="{{ old('olt_host', $settings['olt']['host']) }}" placeholder="misal: 10.10.10.2"
                            required>
                    </div>
                    <div class="form-group !mb-0">
                        <label for="olt_port" class="form-label font-bold text-slate-700">Port Telnet OLT <span
                                class="text-rose-500">*</span></label>
                        <input type="number" name="olt_port" id="olt_port" class="form-input"
                            value="{{ old('olt_port', $settings['olt']['port']) }}" placeholder="23" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="olt_username" class="form-label font-bold text-slate-700">Username Telnet OLT
                            <span class="text-rose-500">*</span></label>
                        <input type="text" name="olt_username" id="olt_username" class="form-input"
                            value="{{ old('olt_username', $settings['olt']['username']) }}" placeholder="admin"
                            required>
                    </div>
                    <div class="form-group !mb-0">
                        <label for="olt_password" class="form-label font-bold text-slate-700">Password Telnet
                            OLT</label>
                        <div class="relative">
                            <input type="password" name="olt_password" id="olt_password" class="form-input !pr-10"
                                value="{{ old('olt_password', $settings['olt']['password']) }}"
                                placeholder="Kosongkan jika tidak ingin mengubah password">
                            <button type="button"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 focus:outline-none"
                                aria-label="Tampilkan atau sembunyikan password Telnet OLT" title="Tampilkan password"
                                onclick="togglePasswordVisibility('olt_password', this)">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3.5 mt-3.5 border-t border-slate-100">
                    <button type="button" onclick="testConnectionAjax('olt')"
                        class="btn-primary-admin !bg-slate-700 hover:!bg-slate-800 !h-8.5 !px-4 text-xs font-semibold flex items-center gap-1.5">
                        <i class="fa-solid fa-bolt"></i> <span id="btn-test-olt-text">Uji Koneksi</span>
                    </button>
                    <button type="submit" class="btn-primary-admin !h-8.5 !px-5 text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab 4: RADIUS -->
    <div class="tab-panel {{ $activeTab === 'radius' ? 'active' : '' }}" id="tab-radius" role="tabpanel"
        aria-labelledby="tab-btn-radius" tabindex="0">
        <div class="table-card p-4 sm:p-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-database text-emerald-600" aria-hidden="true"></i> Database Server
                        RADIUS
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Koneksi database MySQL server RADIUS untuk autentikasi user
                        PPPoE (radcheck, radreply, userinfo).</p>
                </div>
                <span
                    class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                    Koneksi DB Terpisah
                </span>
            </div>

            <!-- Petunjuk Konfigurasi Database RADIUS -->
            <div class="bg-emerald-50/50 border border-emerald-200/80 rounded-xl p-3.5 mb-4 text-xs text-slate-700">
                <div class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-emerald-600 mt-0.5 text-sm"></i>
                    <div>
                        <span class="font-bold text-slate-800">Petunjuk Konfigurasi Database FreeRADIUS:</span>
                        <ol class="list-decimal ml-4 mt-1 space-y-1 text-slate-600">
                            <li>Pastikan service MySQL / MariaDB FreeRADIUS mengizinkan remote connection (cek <code>bind-address = 0.0.0.0</code> di file <code>my.cnf</code>).</li>
                            <li>Beri hak akses user database MySQL untuk remote IP server aplikasi (<code>GRANT ALL ON radius.* TO 'user'@'%'</code>).</li>
                            <li>Pastikan skema tabel FreeRADIUS standar telah dibuat (<code>radcheck</code>, <code>radreply</code>, <code>radacct</code>, <code>nas</code>).</li>
                            <li>Klik tombol <strong>Uji Koneksi</strong> untuk memverifikasi respon koneksi database MySQL RADIUS sebelum menyimpan.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <form action="{{ route('settings.update') }}" method="POST" id="form-radius">
                @csrf
                <input type="hidden" name="tab" value="radius">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="db_radius_host" class="form-label font-bold text-slate-700">Host / IP Database
                            RADIUS <span class="text-rose-500">*</span></label>
                        <input type="text" name="db_radius_host" id="db_radius_host" class="form-input"
                            value="{{ old('db_radius_host', $settings['radius']['host']) }}"
                            placeholder="misal: 203.2.151.130 atau 127.0.0.1" required>
                    </div>
                    <div class="form-group !mb-0">
                        <label for="db_radius_port" class="form-label font-bold text-slate-700">Port MySQL Database
                            <span class="text-rose-500">*</span></label>
                        <input type="number" name="db_radius_port" id="db_radius_port" class="form-input"
                            value="{{ old('db_radius_port', $settings['radius']['port']) }}"
                            placeholder="3306 atau 3002" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="db_radius_database" class="form-label font-bold text-slate-700">Nama Database
                            <span class="text-rose-500">*</span></label>
                        <input type="text" name="db_radius_database" id="db_radius_database" class="form-input"
                            value="{{ old('db_radius_database', $settings['radius']['database']) }}"
                            placeholder="radius" required>
                    </div>
                    <div class="form-group !mb-0">
                        <label for="db_radius_username" class="form-label font-bold text-slate-700">Username DB <span
                                class="text-rose-500">*</span></label>
                        <input type="text" name="db_radius_username" id="db_radius_username" class="form-input"
                            value="{{ old('db_radius_username', $settings['radius']['username']) }}"
                            placeholder="root" required>
                    </div>
                    <div class="form-group !mb-0">
                        <label for="db_radius_password" class="form-label font-bold text-slate-700">Password
                            DB</label>
                        <div class="relative">
                            <input type="password" name="db_radius_password" id="db_radius_password"
                                class="form-input !pr-10"
                                value="{{ old('db_radius_password', $settings['radius']['password']) }}"
                                placeholder="Kosongkan jika tidak ingin mengubah password">
                            <button type="button"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 focus:outline-none"
                                aria-label="Tampilkan atau sembunyikan password database RADIUS"
                                title="Tampilkan password"
                                onclick="togglePasswordVisibility('db_radius_password', this)">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3.5 mt-3.5 border-t border-slate-100">
                    <button type="button" onclick="testConnectionAjax('radius')"
                        class="btn-primary-admin !bg-slate-700 hover:!bg-slate-800 !h-8.5 !px-4 text-xs font-semibold flex items-center gap-1.5">
                        <i class="fa-solid fa-bolt"></i> <span id="btn-test-radius-text">Uji Koneksi</span>
                    </button>
                    <button type="submit" class="btn-primary-admin !h-8.5 !px-5 text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab 5: Xendit Payment Gateway -->
    <div class="tab-panel {{ $activeTab === 'xendit' ? 'active' : '' }}" id="tab-xendit" role="tabpanel"
        aria-labelledby="tab-btn-xendit" tabindex="0">
        <div class="table-card p-4 sm:p-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-credit-card text-amber-600" aria-hidden="true"></i> Payment Gateway
                        Xendit
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Digunakan untuk pembuatan link pembayaran invoice otomatis
                        (VA BCA, Mandiri, BRI, QRIS, OVO, dll).</p>
                </div>
                <div class="flex items-center gap-2">
                    @if(!empty($settings['xendit']['is_env_locked']))
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <i class="fa-solid fa-shield-halved mr-1.5 text-emerald-600"></i> Terkonfigurasi Aman (.env)
                        </span>
                    @endif
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">
                        API v7 Ready
                    </span>
                </div>
            </div>

            @if(!empty($settings['xendit']['is_env_locked']))
            <div class="bg-emerald-50/70 border border-emerald-200 rounded-xl p-3.5 mb-4 text-xs text-slate-700">
                <div class="flex items-start gap-2.5">
                    <i class="fa-solid fa-shield-halved text-emerald-600 mt-0.5 text-sm"></i>
                    <div>
                        <span class="font-bold text-slate-800">Kredensial Keuangan Terkunci di .env:</span>
                        <p class="text-slate-600 mt-0.5">Xendit Secret Key dimuat langsung dari file konfigurasi server <code>.env</code> untuk proteksi maksimal. Kolom terkunci secara otomatis agar tidak terekspos di database.</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Petunjuk Konfigurasi Xendit -->
            <div class="bg-amber-50/50 border border-amber-200/80 rounded-xl p-3.5 mb-4 text-xs text-slate-700">
                <div class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-amber-600 mt-0.5 text-sm"></i>
                    <div>
                        <span class="font-bold text-slate-800">Petunjuk Konfigurasi Payment Gateway Xendit:</span>
                        <ol class="list-decimal ml-4 mt-1 space-y-1 text-slate-600">
                            <li>Buka <a href="https://dashboard.xendit.co" target="_blank" class="text-amber-700 font-semibold underline">Dashboard Xendit</a> &gt; <strong>Settings &gt; Developers &gt; API Keys</strong>.</li>
                            <li>Buat atau salin <strong>Secret API Key</strong> (berawalan <code>xnd_production_</code> atau <code>xnd_development_</code>) dengan hak akses <i>Money-in Write</i>.</li>
                            <li>Salin <strong>Webhook Callback URL</strong> di bawah, lalu buka menu <strong>Settings &gt; Webhooks &gt; Invoices (Paid)</strong> di Xendit dan tempelkan URL tersebut.</li>
                            <li>Salin <strong>Webhook Verification Token</strong> dari dashboard Xendit dan masukkan ke kolom form di bawah.</li>
                            <li>Klik tombol <strong>Uji Koneksi</strong> untuk memverifikasi Secret Key Xendit.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <form action="{{ route('settings.update') }}" method="POST" id="form-xendit">
                @csrf
                <input type="hidden" name="tab" value="xendit">

                <div class="form-group mb-3.5">
                    <label for="xendit_secret_key" class="form-label font-bold text-slate-700">Xendit Secret API
                        Key</label>
                    <div class="relative">
                        <input type="password" name="xendit_secret_key" id="xendit_secret_key"
                            class="form-input !pr-10 font-mono {{ !empty($settings['xendit']['is_env_locked']) ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : '' }}"
                            value="{{ old('xendit_secret_key', $settings['xendit']['secret_key']) }}"
                            placeholder="xnd_development_... atau xnd_production_..."
                            {{ !empty($settings['xendit']['is_env_locked']) ? 'readonly' : '' }}>
                        <button type="button"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 focus:outline-none"
                            aria-label="Tampilkan atau sembunyikan secret API key Xendit" title="Tampilkan secret key"
                            onclick="togglePasswordVisibility('xendit_secret_key', this)">
                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <small class="text-slate-500 text-xs mt-1 block">
                        @if(!empty($settings['xendit']['is_env_locked']))
                            <i class="fa-solid fa-lock text-emerald-600 mr-1"></i> Nilai dimuat dari <code>XENDIT_SECRET_KEY</code> pada file .env server VPS.
                        @else
                            Dapatkan dari Dashboard Xendit -> Settings -> Developers -> API Keys (Secret Key). Kosongkan jika tidak ingin mengubah.
                        @endif
                    </small>
                </div>

                <div class="form-group mb-3.5">
                    <label for="xendit_webhook_token" class="form-label font-bold text-slate-700">Xendit Webhook
                        Verification Token</label>
                    <div class="relative">
                        <input type="password" name="xendit_webhook_token" id="xendit_webhook_token"
                            class="form-input !pr-10 font-mono"
                            value="{{ old('xendit_webhook_token', $settings['xendit']['webhook_token']) }}"
                            placeholder="Kosongkan jika tidak ingin mengubah token">
                        <button type="button"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 focus:outline-none"
                            aria-label="Tampilkan atau sembunyikan webhook verification token Xendit"
                            title="Tampilkan webhook token"
                            onclick="togglePasswordVisibility('xendit_webhook_token', this)">
                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <small class="text-slate-500 text-xs mt-1 block">Token verifikasi webhook untuk memvalidasi
                        callback pembayaran otomatis.</small>
                </div>

                <div class="form-group mb-3.5 p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <label for="xendit_webhook_url"
                        class="form-label font-bold text-slate-700 flex items-center justify-between">
                        <span>Webhook Callback URL (Pasang di Dashboard Xendit)</span>
                        <button type="button" onclick="copyToClipboard('{{ $settings['xendit']['webhook_url'] }}')"
                            aria-label="Salin webhook callback URL ke clipboard"
                            class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1 focus:outline-none">
                            <i class="fa-solid fa-copy" aria-hidden="true"></i> Salin URL
                        </button>
                    </label>
                    <input type="text" id="xendit_webhook_url"
                        class="form-input bg-white font-mono text-xs text-slate-600"
                        value="{{ $settings['xendit']['webhook_url'] }}" readonly>
                    <small class="text-slate-500 text-xs mt-1 block">
                        Daftarkan URL di atas pada menu <strong>Xendit Dashboard -> Settings -> Webhooks -> Invoice
                            Paid</strong>.
                    </small>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3.5 mt-3.5 border-t border-slate-100">
                    <button type="button" onclick="testConnectionAjax('xendit')"
                        class="btn-primary-admin !bg-slate-700 hover:!bg-slate-800 !h-8.5 !px-4 text-xs font-semibold flex items-center gap-1.5">
                        <i class="fa-solid fa-bolt"></i> <span id="btn-test-xendit-text">Uji Koneksi</span>
                    </button>
                    <button type="submit" class="btn-primary-admin !h-8.5 !px-5 text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab 6: WhatsApp Gateway -->
    <div class="tab-panel {{ $activeTab === 'whatsapp' ? 'active' : '' }}" id="tab-whatsapp" role="tabpanel"
        aria-labelledby="tab-btn-whatsapp" tabindex="0">
        <div class="table-card p-4 sm:p-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-brands fa-whatsapp text-emerald-600" aria-hidden="true"></i> Integrasi WhatsApp
                        Gateway & OTP
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Digunakan untuk pengiriman notifikasi transaksi, tagihan,
                        dan kode OTP verifikasi penarikan saldo Super Admin.</p>
                </div>
                <span
                    class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                    WhatsApp Gateway
                </span>
            </div>

            <!-- Petunjuk Konfigurasi WhatsApp Gateway -->
            <div class="bg-emerald-50/50 border border-emerald-200/80 rounded-xl p-3.5 mb-4 text-xs text-slate-700">
                <div class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-emerald-600 mt-0.5 text-sm"></i>
                    <div>
                        <span class="font-bold text-slate-800">Petunjuk Konfigurasi WhatsApp Gateway &amp; OTP:</span>
                        <ol class="list-decimal ml-4 mt-1 space-y-1 text-slate-600">
                            <li>Daftar akun gateway WhatsApp (contoh: <a href="https://api.co.id" target="_blank" class="text-emerald-700 font-semibold underline">Api.co.id</a> atau self-hosted WAHA / Fonnte).</li>
                            <li>Masukkan <strong>Endpoint URL</strong> pesan keluar (default Api.co.id: <code>https://chat.api.co.id/api/v1/public/messages/send</code>).</li>
                            <li>Salin <strong>API Key / Bearer Token</strong> dari dashboard penyedia gateway lalu tempelkan ke kolom form di bawah.</li>
                            <li>Jika menggunakan webhook pesan masuk / status pesan, daftarkan URL: <code>{{ url('/api/webhooks/whatsapp') }}</code>.</li>
                            <li>Klik tombol <strong>Uji Koneksi</strong> untuk mencoba mengirim pesan tes WhatsApp langsung ke nomor Anda.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <form action="{{ route('settings.update') }}" method="POST" id="form-whatsapp">
                @csrf
                <input type="hidden" name="tab" value="whatsapp">

                <div class="form-group mb-3.5">
                    <label for="whatsapp_api_url" class="form-label font-bold text-slate-700">WhatsApp API Endpoint
                        URL <span class="text-rose-500">*</span></label>
                    <input type="text" name="whatsapp_api_url" id="whatsapp_api_url"
                        class="form-input font-mono text-xs"
                        value="{{ old('whatsapp_api_url', $settings['whatsapp']['api_url'] ?: 'https://chat.api.co.id/api/v1/public/messages/send') }}"
                        placeholder="https://chat.api.co.id/api/v1/public/messages/send" required>
                    <small class="text-slate-500 text-xs mt-1 block">Endpoint URL gateway WhatsApp (Contoh resmi Api.co.id: <code>https://chat.api.co.id/api/v1/public/messages/send</code>).</small>
                </div>

                <div class="form-group mb-3.5">
                    <label for="whatsapp_api_key" class="form-label font-bold text-slate-700">API Key / Bearer Token
                        Authorization</label>
                    <div class="relative">
                        <input type="password" name="whatsapp_api_key" id="whatsapp_api_key"
                            class="form-input !pr-10 font-mono"
                            value="{{ old('whatsapp_api_key', $settings['whatsapp']['api_key']) }}"
                            placeholder="Kosongkan jika tidak ingin mengubah API key">
                        <button type="button"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 focus:outline-none"
                            aria-label="Tampilkan atau sembunyikan API key WhatsApp" title="Tampilkan API key"
                            onclick="togglePasswordVisibility('whatsapp_api_key', this)">
                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <small class="text-slate-500 text-xs mt-1 block">API Key atau Bearer Token dari akun Api.co.id (Chat API > API Keys). Webhook URL pesan masuk: <code>{{ url('/api/webhooks/whatsapp') }}</code></small>
                </div>

                <div class="form-group mb-3.5">
                    <label for="whatsapp_sender" class="form-label font-bold text-slate-700">Sender / Device ID
                        (Opsional)</label>
                    <input type="text" name="whatsapp_sender" id="whatsapp_sender" class="form-input font-mono"
                        value="{{ old('whatsapp_sender', $settings['whatsapp']['sender']) }}"
                        placeholder="misal: 6281234567890">
                    <small class="text-slate-500 text-xs mt-1 block">Nomor pengirim atau ID perangkat gateway WhatsApp.
                        Digunakan untuk notifikasi penagihan pelanggan, kwitansi invoice, dan OTP penarikan.</small>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3.5 mt-3.5 border-t border-slate-100">
                    <button type="button" onclick="testConnectionAjax('whatsapp')"
                        class="btn-primary-admin !bg-slate-700 hover:!bg-slate-800 !h-8.5 !px-4 text-xs font-semibold flex items-center gap-1.5">
                        <i class="fa-solid fa-bolt"></i> <span id="btn-test-whatsapp-text">Uji Koneksi</span>
                    </button>
                    <button type="submit" class="btn-primary-admin !h-8.5 !px-5 text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab 7: GenieACS (TR-069) -->
    <div class="tab-panel {{ $activeTab === 'genieacs' ? 'active' : '' }}" id="tab-genieacs" role="tabpanel"
        aria-labelledby="tab-btn-genieacs" tabindex="0">
        <div class="table-card p-4 sm:p-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-satellite-dish text-rose-600" aria-hidden="true"></i> Integrasi Server
                        GenieACS (TR-069 / CWMP)
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Digunakan untuk remote manajemen ONT/CPE pelanggan: ganti
                        SSID & Password Wi-Fi, monitoring perangkat terhubung, redaman optik, dan suhu perangkat.</p>
                </div>
                <span
                    class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-700 border border-rose-100">
                    Port Default: 3000 (UI API) / 7557 (NBI)
                </span>
            </div>

            <!-- Petunjuk Konfigurasi GenieACS -->
            <div class="bg-rose-50/50 border border-rose-200/80 rounded-xl p-3.5 mb-4 text-xs text-slate-700">
                <div class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-rose-600 mt-0.5 text-sm"></i>
                    <div>
                        <span class="font-bold text-slate-800">Petunjuk Konfigurasi Server GenieACS (TR-069):</span>
                        <ol class="list-decimal ml-4 mt-1 space-y-1 text-slate-600">
                            <li>Pastikan service GenieACS berjalan pada server (port default <strong>3000</strong> untuk UI API dan <strong>7557</strong> untuk NBI REST API).</li>
                            <li>Masukkan URL lengkap server GenieACS (contoh: <code>http://203.2.151.130:3000</code>).</li>
                            <li>Masukkan kredensial akun administrator GenieACS (username dan password).</li>
                            <li>Pastikan konfigurasi CWMP URL pada modem ONT/CPE pelanggan mengarah ke port ACS (default: <code>http://[ip-genieacs]:7547/</code>).</li>
                            <li>Klik tombol <strong>Uji Koneksi</strong> untuk memverifikasi respon REST API server GenieACS.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <form action="{{ route('settings.update') }}" method="POST" id="form-genieacs">
                @csrf
                <input type="hidden" name="tab" value="genieacs">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="genieacs_url" class="form-label font-bold text-slate-700">GenieACS Server URL / IP
                            <span class="text-rose-500">*</span></label>
                        <input type="text" name="genieacs_url" id="genieacs_url"
                            class="form-input font-mono text-xs"
                            value="{{ old('genieacs_url', $settings['genieacs']['url']) }}"
                            placeholder="http://203.2.151.130:3000" required>
                        <small class="text-slate-500 text-xs mt-1 block">URL server GenieACS UI atau NBI (contoh:
                            <code>http://203.2.151.130:3000</code>).</small>
                    </div>

                    <div class="form-group !mb-0">
                        <label for="genieacs_timeout" class="form-label font-bold text-slate-700">Timeout Koneksi
                            (detik)</label>
                        <input type="number" name="genieacs_timeout" id="genieacs_timeout" class="form-input"
                            value="{{ old('genieacs_timeout', $settings['genieacs']['timeout']) }}" placeholder="10">
                        <small class="text-slate-500 text-xs mt-1 block">Batas waktu timeout HTTP request ke server
                            GenieACS.</small>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="genieacs_username" class="form-label font-bold text-slate-700">Username GenieACS
                            <span class="text-rose-500">*</span></label>
                        <input type="text" name="genieacs_username" id="genieacs_username"
                            class="form-input font-mono"
                            value="{{ old('genieacs_username', $settings['genieacs']['username']) }}"
                            placeholder="admin" required>
                        <small class="text-slate-500 text-xs mt-1 block">Username akun administrator GenieACS.</small>
                    </div>

                    <div class="form-group !mb-0">
                        <label for="genieacs_password" class="form-label font-bold text-slate-700">Password
                            GenieACS</label>
                        <div class="relative">
                            <input type="password" name="genieacs_password" id="genieacs_password"
                                class="form-input !pr-10 font-mono"
                                value="{{ old('genieacs_password', $settings['genieacs']['password']) }}"
                                placeholder="Kosongkan jika tidak ingin mengubah password">
                            <button type="button"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 focus:outline-none"
                                aria-label="Tampilkan atau sembunyikan password GenieACS" title="Tampilkan password"
                                onclick="togglePasswordVisibility('genieacs_password', this)">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        <small class="text-slate-500 text-xs mt-1 block">Password akun administrator GenieACS.</small>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3.5 mt-3.5 border-t border-slate-100">
                    <button type="button" onclick="testConnectionAjax('genieacs')"
                        class="btn-primary-admin !bg-slate-700 hover:!bg-slate-800 !h-8.5 !px-4 text-xs font-semibold flex items-center gap-1.5">
                        <i class="fa-solid fa-bolt"></i> <span id="btn-test-genieacs-text">Uji Koneksi</span>
                    </button>
                    <button type="submit" class="btn-primary-admin !h-8.5 !px-5 text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab 8: Firebase Cloud Messaging (FCM) -->
    <div class="tab-panel {{ $activeTab === 'firebase' ? 'active' : '' }}" id="tab-firebase" role="tabpanel"
        aria-labelledby="tab-btn-firebase" tabindex="0">
        <div class="table-card p-4 sm:p-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-bell text-amber-500" aria-hidden="true"></i> Konfigurasi Firebase Cloud Messaging (FCM)
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Digunakan untuk mengirim notifikasi push ke aplikasi mobile pelanggan (Android & iOS): tagihan jatuh tempo, konfirmasi pembayaran, dan pengumuman pemeliharaan.
                    </p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                    FCM HTTP v1 (OAuth2) & Legacy
                </span>
            </div>

            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" id="form-firebase">
                @csrf
                <input type="hidden" name="tab" value="firebase">

                <div class="bg-amber-50/50 border border-amber-200/80 rounded-xl p-3.5 mb-4 text-xs text-slate-700">
                    <div class="flex items-start gap-2.5">
                        <i class="fa-solid fa-circle-info text-amber-600 mt-0.5 text-sm"></i>
                        <div>
                            <span class="font-bold text-slate-800">Petunjuk Konfigurasi Firebase HTTP v1:</span>
                            <ol class="list-decimal ml-4 mt-1 space-y-1 text-slate-600">
                                <li>Buka <a href="https://console.firebase.google.com" target="_blank" class="text-amber-700 font-semibold underline">Firebase Console</a> &gt; Project Settings &gt; <strong>Service Accounts</strong>.</li>
                                <li>Klik <strong>"Generate New Private Key"</strong> untuk mendownload file credentials JSON.</li>
                                <li>Unggah file JSON tersebut melalui tombol di bawah atau copy-paste isinya ke kolom JSON.</li>
                                <li>Klik tombol <strong>Uji Koneksi</strong> untuk memvalidasi kredensial Google Service Account sebelum menyimpan.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="firebase_enabled" class="form-label font-bold text-slate-700">Status Push Notification</label>
                        <div class="flex items-center gap-3 mt-2">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="firebase_enabled" id="firebase_enabled" value="1"
                                    {{ old('firebase_enabled', $settings['firebase']['enabled']) == '1' ? 'checked' : '' }}
                                    class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                                <span class="ml-3 text-xs font-semibold text-slate-700">Aktifkan Notifikasi Firebase FCM</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group !mb-0">
                        <label for="firebase_project_id" class="form-label font-bold text-slate-700">Firebase Project ID</label>
                        <input type="text" name="firebase_project_id" id="firebase_project_id" class="form-input font-mono text-xs"
                            value="{{ old('firebase_project_id', $settings['firebase']['project_id']) }}"
                            placeholder="misal: erlangga-net-app">
                        <small class="text-slate-500 text-xs mt-1 block">Otomatis terisi jika mengunggah file JSON Service Account.</small>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-3.5">
                    <div class="form-group !mb-0">
                        <label for="firebase_credentials_file" class="form-label font-bold text-slate-700">Unggah File Credentials (JSON)</label>
                        <input type="file" name="firebase_credentials_file" id="firebase_credentials_file"
                            accept=".json,application/json,text/plain"
                            class="form-input text-xs file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-amber-100 file:text-amber-800 hover:file:bg-amber-200">
                        <small class="text-slate-500 text-xs mt-1 block">File service account private key yang di-download dari Firebase Console.</small>
                    </div>

                    <div class="form-group !mb-0">
                        <label for="firebase_server_key" class="form-label font-bold text-slate-700">Legacy Server Key <span class="text-slate-400 font-normal">(Opsional Fallback)</span></label>
                        <input type="text" name="firebase_server_key" id="firebase_server_key" class="form-input font-mono text-xs"
                            value="{{ old('firebase_server_key', $settings['firebase']['server_key']) }}"
                            placeholder="AAAA... (Cloud Messaging Legacy Server Key)">
                        <small class="text-slate-500 text-xs mt-1 block">Digunakan sebagai cadangan jika HTTP v1 API tidak diatur.</small>
                    </div>
                </div>

                <div class="form-group mb-3.5">
                    <label for="firebase_service_account" class="form-label font-bold text-slate-700">Konten Service Account JSON <span class="text-slate-400 font-normal">(Otomatis Terisi saat Upload)</span></label>
                    <textarea name="firebase_service_account" id="firebase_service_account" rows="4"
                        class="form-input font-mono text-xs leading-relaxed"
                        placeholder='{"type": "service_account", "project_id": "...", "private_key": "-----BEGIN PRIVATE KEY-----\n..."}'>{{ old('firebase_service_account', $settings['firebase']['service_account']) }}</textarea>
                    <small class="text-slate-500 text-xs mt-1 block">Tersimpan dengan aman di database server dan digunakan untuk otentikasi OAuth2 HTTP v1.</small>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3.5 mt-3.5 border-t border-slate-100">
                    <button type="button" onclick="testConnectionAjax('firebase')"
                        class="btn-primary-admin !bg-slate-700 hover:!bg-slate-800 !h-8.5 !px-4 text-xs font-semibold flex items-center gap-1.5">
                        <i class="fa-solid fa-bolt"></i> <span id="btn-test-firebase-text">Uji Koneksi</span>
                    </button>
                    <button type="submit" class="btn-primary-admin !h-8.5 !px-5 text-xs font-semibold shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @section('Scripts')
        <script>
            // Debounce helper to optimize input performance and INP
            function debounce(func, wait) {
                let timeout;
                return function(...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

            // Tab switching with full WAI-ARIA and keyboard accessibility
            $(document).on('click', '.modal-tab', function() {
                const tabId = $(this).data('tab');
                $('.modal-tab').removeClass('active').attr('aria-selected', 'false');
                $(this).addClass('active').attr('aria-selected', 'true');
                $('.tab-panel').removeClass('active');
                $('#' + tabId).addClass('active');

                // Update URL query parameter without page reload
                const tabName = tabId.replace('tab-', '');
                const url = new URL(window.location);
                url.searchParams.set('tab', tabName);
                window.history.replaceState({}, '', url);
            });

            // Keyboard navigation for main tabs (ArrowLeft, ArrowRight, Home, End)
            $('.modal-tabs').on('keydown', '.modal-tab', function(e) {
                const tabs = $('.modal-tabs .modal-tab');
                let index = tabs.index(this);
                if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    index = (index + 1) % tabs.length;
                    tabs.eq(index).focus().click();
                } else if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    index = (index - 1 + tabs.length) % tabs.length;
                    tabs.eq(index).focus().click();
                } else if (e.key === 'Home') {
                    e.preventDefault();
                    tabs.first().focus().click();
                } else if (e.key === 'End') {
                    e.preventDefault();
                    tabs.last().focus().click();
                }
            });

            // Toggle password visibility
            function togglePasswordVisibility(fieldId, btn) {
                const field = document.getElementById(fieldId);
                if (!field) return;
                const icon = btn.querySelector('i');
                if (field.type === 'password') {
                    field.type = 'text';
                    if (icon) {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    }
                    btn.setAttribute('aria-label', 'Sembunyikan password');
                    btn.setAttribute('title', 'Sembunyikan password');
                } else {
                    field.type = 'password';
                    if (icon) {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                    btn.setAttribute('aria-label', 'Tampilkan password');
                    btn.setAttribute('title', 'Tampilkan password');
                }
            }

            // Copy to clipboard with Toast
            function copyToClipboard(text) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(() => {
                        showToast('Webhook URL berhasil disalin ke clipboard!', 'success');
                    }).catch(() => {
                        legacyCopyToClipboard(text, 'Webhook URL berhasil disalin!');
                    });
                } else {
                    legacyCopyToClipboard(text, 'Webhook URL berhasil disalin!');
                }
            }

            // Copy terminal script to clipboard with button feedback
            function copyScriptToClipboard(elementId, btn) {
                const text = document.getElementById(elementId)?.textContent || '';
                if (!text) {
                    showToast('Konten script kosong atau belum siap.', 'warning');
                    return;
                }

                const originalHtml = btn ? btn.innerHTML : '';
                const onCopied = () => {
                    showToast('Script MikroTik berhasil disalin ke clipboard!', 'success');
                    if (btn) {
                        btn.innerHTML = '<i class="fa-solid fa-check text-emerald-300"></i> <span>Tersalin!</span>';
                        btn.classList.add('!bg-emerald-600');
                        setTimeout(() => {
                            btn.innerHTML = originalHtml;
                            btn.classList.remove('!bg-emerald-600');
                        }, 2000);
                    }
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(onCopied).catch(() => {
                        legacyCopyToClipboard(text, 'Script MikroTik berhasil disalin!');
                        if (btn) {
                            btn.innerHTML = '<i class="fa-solid fa-check text-emerald-300"></i> <span>Tersalin!</span>';
                            setTimeout(() => { btn.innerHTML = originalHtml; }, 2000);
                        }
                    });
                } else {
                    legacyCopyToClipboard(text, 'Script MikroTik berhasil disalin!');
                    if (btn) {
                        btn.innerHTML = '<i class="fa-solid fa-check text-emerald-300"></i> <span>Tersalin!</span>';
                        setTimeout(() => { btn.innerHTML = originalHtml; }, 2000);
                    }
                }
            }

            // Download terminal script as .rsc file (for direct import into MikroTik Winbox)
            function downloadScriptFile(elementId, filename) {
                const text = document.getElementById(elementId)?.textContent || '';
                if (!text) {
                    showToast('Konten script belum siap.', 'warning');
                    return;
                }
                const blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = filename || 'mikrotik-script.rsc';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
                showToast('File ' + filename + ' berhasil diunduh! Siap di-import ke Winbox.', 'success');
            }

            // Toggle word wrap inside terminal pre
            function toggleWrapScript(elementId, btn) {
                const codeEl = document.getElementById(elementId);
                const pre = codeEl ? codeEl.closest('pre') : null;
                if (!pre) return;

                if (pre.classList.contains('whitespace-pre-wrap')) {
                    pre.classList.remove('whitespace-pre-wrap');
                    pre.classList.add('whitespace-pre');
                    btn.innerHTML = '<i class="fa-solid fa-align-left"></i> <span>Wrap Teks</span>';
                    btn.classList.remove('!bg-slate-700', 'text-indigo-300');
                } else {
                    pre.classList.remove('whitespace-pre');
                    pre.classList.add('whitespace-pre-wrap');
                    btn.innerHTML = '<i class="fa-solid fa-bars"></i> <span>No-Wrap</span>';
                    btn.classList.add('!bg-slate-700', 'text-indigo-300');
                }
            }

            // Fallback copy for environments without Clipboard API
            function legacyCopyToClipboard(text, successMsg) {
                const textArea = document.createElement('textarea');
                textArea.value = text;
                textArea.style.position = 'fixed';
                textArea.style.opacity = '0';
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    showToast(successMsg, 'success');
                } catch (err) {
                    showToast('Gagal menyalin teks ke clipboard.', 'error');
                }
                document.body.removeChild(textArea);
            }

            // MikroTik Script Tabs Switching
            $(document).on('click', '.script-tab-btn', function() {
                const targetId = $(this).data('target');
                $('.script-tab-btn')
                    .removeClass('active bg-indigo-600 text-white shadow-sm')
                    .addClass('bg-slate-100 text-slate-600')
                    .attr('aria-selected', 'false');
                $(this)
                    .addClass('active bg-indigo-600 text-white shadow-sm')
                    .removeClass('bg-slate-100 text-slate-600')
                    .attr('aria-selected', 'true');

                $('.script-panel').addClass('hidden').removeClass('active');
                $('#' + targetId).removeClass('hidden').addClass('active');
            });

            // Dynamic MikroTik Script Generator
            function updateMikrotikScripts() {
                // Form field values with robust fallbacks
                const apiPort = document.getElementById('mikrotik_port')?.value.trim() || '8728';
                const apiUser = document.getElementById('mikrotik_user')?.value.trim() || 'app_erlangga';
                const apiPass = document.getElementById('mikrotik_pass')?.value.trim() || 'PasswordApi123';
                const iface = document.getElementById('mikrotik_interface')?.value.trim() || 'ether2';

                const radiusServerIp = document.getElementById('radius_server_ip')?.value.trim() || '192.168.21.202';
                const radiusSecret = document.getElementById('radius_secret')?.value.trim() || 'testing123';

                const poolNormalName = document.getElementById('pool_normal_name')?.value.trim() || 'pool-normal';
                const poolNormalRange = document.getElementById('pool_normal_range')?.value.trim() || '10.10.0.2-10.10.15.254';
                const poolNormalGateway = document.getElementById('pool_normal_gateway')?.value.trim() || '10.10.0.1';

                const poolIsolirName = document.getElementById('pool_isolir_name')?.value.trim() || 'pool-isolir';
                const poolIsolirRange = document.getElementById('pool_isolir_range')?.value.trim() ||
                    '172.30.0.2-172.30.255.254';
                const poolIsolirGateway = document.getElementById('pool_isolir_gateway')?.value.trim() || '172.30.0.1';

                const dnsServers = document.getElementById('mikrotik_dns_servers')?.value.trim() || '8.8.8.8,1.1.1.1';
                const rawWebPortal = document.getElementById('web_portal_ip')?.value.trim() || window.location.hostname ||
                    '192.168.21.202';
                const cleanWebPortal = rawWebPortal.replace(/^https?:\/\//i, '').split('/')[0];
                const [webPortalHost, webPortalPort] = cleanWebPortal.split(':');
                const isPortalIp = /^(25[0-5]|2[0-4]\d|[01]?\d\d?)(\.(25[0-5]|2[0-4]\d|[01]?\d\d?)){3}$/.test(webPortalHost);

                // Determine Isolir Subnet from gateway or range
                let isolirSubnet = '172.30.0.0/16';
                if (poolIsolirGateway) {
                    const parts = poolIsolirGateway.split('.');
                    if (parts.length === 4) {
                        if (parts[0] === '172') {
                            isolirSubnet = `${parts[0]}.${parts[1]}.0.0/16`;
                        } else if (parts[0] === '10') {
                            isolirSubnet = `${parts[0]}.${parts[1]}.${parts[2]}.0/24`;
                        } else if (parts[0] === '192') {
                            isolirSubnet = `${parts[0]}.${parts[1]}.${parts[2]}.0/24`;
                        }
                    }
                }

                const serverPakets = @json($pakets ?? []);
                let paketPoolsScript = '';
                let paketProfilesScript = '';
                if (serverPakets && serverPakets.length > 0) {
                    serverPakets.forEach(p => {
                        if (p.ip_pool && p.pool_range) {
                            paketPoolsScript += `/ip pool add name=${p.ip_pool} ranges=${p.pool_range}\n`;
                        }
                        const pLocal = p.local_address || poolNormalGateway;
                        const pRemote = p.ip_pool || poolNormalName;
                        const pRate = p.rate_limit ? ` rate-limit="${p.rate_limit}"` : '';
                        paketProfilesScript +=
                            `/ppp profile add name="${p.nama_paket}" local-address=${pLocal} remote-address=${pRemote}${pRate} dns-server=${dnsServers} comment="Paket: ${p.nama_paket}"\n`;
                    });
                }

                // 1. Script IP Pool, Profile & PPPoE Server
                const scriptPool =
                    `# ================================================================
# 1. BUAT IP POOL (NORMAL, ISOLIR & PER-PAKET)
# ================================================================
/ip pool add name=${poolNormalName} ranges=${poolNormalRange}
/ip pool add name=${poolIsolirName} ranges=${poolIsolirRange}
${paketPoolsScript}
# ================================================================
# 2. BUAT PPP PROFILE (DEFAULT, ISOLIR & PER-PAKET)
# ================================================================
/ppp profile add name=default local-address=${poolNormalGateway} remote-address=${poolNormalName} dns-server=${dnsServers} comment="Profile Pelanggan Normal"
/ppp profile add name=profile-isolir local-address=${poolIsolirGateway} remote-address=${poolIsolirName} rate-limit=128k/128k comment="Profile Pelanggan Isolir"
${paketProfilesScript}
# ================================================================
# 3. AKTIFKAN PPPOE SERVER PADA INTERFACE (${iface})
# ================================================================
/interface pppoe-server server add service-name=pppoe-server interface=${iface} one-session-per-host=no max-sessions=3000 authentication=pap,chap keepalive-timeout=60 default-profile=default disabled=no`;

                // 2. Script Server RADIUS & CoA (Auto-Kick)
                const scriptRadius = `# ================================================================
# 1. TAMBAHKAN SERVER RADIUS CLIENT (RADIUS)
# ================================================================
/radius add service=ppp address=${radiusServerIp} secret="${radiusSecret}" authentication-port=1812 accounting-port=1813 timeout=3000ms comment="RADIUS Server App"

# ================================================================
# 2. AKTIFKAN RADIUS PADA PPPOE SERVER (AAA)
# ================================================================
/ppp aaa set use-radius=yes accounting=yes interim-update=1m

# ================================================================
# 3. AKTIFKAN RADIUS INCOMING (CoA / Disconnect Requests)
# ================================================================
/radius incoming set accept=yes port=3799`;

                // 3. Script API Service & User
                const scriptApi = `# ================================================================
# 1. AKTIFKAN SERVICE API ROUTEROS (PORT ${apiPort})
# ================================================================
/ip service set api port=${apiPort} disabled=no

# ================================================================
# 2. BUAT USER API UNTUK APLIKASI LARAVEL
# ================================================================
/user add name=${apiUser} password="${apiPass}" group=full comment="API User App Erlangga Net"`;

                // 4. Script Firewall Filter & NAT Isolir (Support IP Statis maupun Domain Dinamis / Cloudflare CDN)
                const portalPort = webPortalPort || '80';
                const redirectDomainUrl = `${webPortalHost}${webPortalPort ? ':' + webPortalPort : ''}/isolir`;
                const natRedirectSection = isPortalIp
                    ? `# ================================================================
# 4. FIREWALL NAT: REDIRECT PORT 80 KE WEB PORTAL ISOLIR
# ================================================================
/ip firewall nat remove [find comment="Redirect ke Web Isolir"]
/ip firewall nat add chain=dstnat src-address=${isolirSubnet} dst-address-list=!web-isolir protocol=tcp dst-port=80 action=dst-nat to-addresses=${webPortalHost} to-ports=${portalPort} comment="Redirect ke Web Isolir"`
                    : `# ================================================================
# 4. WEB PROXY & NAT: REDIRECT PORT 80 KE DOMAIN PORTAL (SUPPORT CDN)
# ================================================================
/ip proxy set enabled=yes port=8080
/ip proxy access remove [find comment~"Web Isolir"]
/ip proxy access add src-address=${isolirSubnet} dst-host="${webPortalHost}" action=allow comment="Allow Web Isolir"
/ip proxy access add src-address=${isolirSubnet} action=deny redirect-to="${redirectDomainUrl}" comment="Redirect Web Isolir"
/ip proxy access add action=deny comment="Block Proxy Non-Isolir Web Isolir"
/ip firewall nat remove [find comment="Redirect ke Web Isolir"]
/ip firewall nat add chain=dstnat src-address=${isolirSubnet} dst-address-list=!web-isolir protocol=tcp dst-port=80 action=redirect to-ports=8080 comment="Redirect ke Web Isolir"`;

                const scriptIsolir =
                    `# ================================================================
# 1. ADDRESS LIST WEB PORTAL ISOLIR (OTOMATIS RESOLVE DOMAIN/CDN)
# ================================================================
# Pastikan /ip dns MikroTik sudah aktif agar domain ter-resolve ke IP Address List
/ip firewall address-list remove [find list=web-isolir]
/ip firewall address-list add list=web-isolir address=${webPortalHost} comment="Web Portal Isolir"

# ================================================================
# 2. FIREWALL FILTER: IZINKAN AKSES KE DNS & WEB PORTAL ISOLIR
# ================================================================
/ip firewall filter remove [find comment="Allow DNS UDP Isolir"]
/ip firewall filter remove [find comment="Allow DNS TCP Isolir"]
/ip firewall filter remove [find comment="Allow Isolir ke Web Portal"]
/ip firewall filter remove [find comment="Drop Internet Isolir"]
/ip firewall filter add chain=forward src-address=${isolirSubnet} protocol=udp dst-port=53 action=accept comment="Allow DNS UDP Isolir"
/ip firewall filter add chain=forward src-address=${isolirSubnet} protocol=tcp dst-port=53 action=accept comment="Allow DNS TCP Isolir"
/ip firewall filter add chain=forward src-address=${isolirSubnet} dst-address-list=web-isolir action=accept comment="Allow Isolir ke Web Portal"

# ================================================================
# 3. FIREWALL FILTER: BLOKIR SELURUH INTERNET LAIN PELANGGAN ISOLIR
# ================================================================
/ip firewall filter add chain=forward src-address=${isolirSubnet} action=drop comment="Drop Internet Isolir"

${natRedirectSection}`;

                // 5. Script All-in-One Full Plug & Play
                const scriptAll = `# ================================================================
# SCRIPT LENGKAP ROUTEROS (ALL-IN-ONE PLUG & PLAY)
# SISTEM BILLING & AUTO-ISOLIR ERLANGGA NET
# ================================================================

# --- [1/4] IP POOL, PROFILE & PPPOE SERVER ---
${scriptPool}

# --- [2/4] SERVER RADIUS CLIENT & COA ---
${scriptRadius}

# --- [3/4] SERVICE API ROUTEROS & USER ---
${scriptApi}

# --- [4/4] FIREWALL FILTER & NAT ISOLIR ---
${scriptIsolir}`;

                const codePool = document.getElementById('code-script-pool');
                const codeRadius = document.getElementById('code-script-radius');
                const codeApi = document.getElementById('code-script-api');
                const codeIsolir = document.getElementById('code-script-isolir');
                const codeAll = document.getElementById('code-script-all');

                if (codePool) codePool.textContent = scriptPool;
                if (codeRadius) codeRadius.textContent = scriptRadius;
                if (codeApi) codeApi.textContent = scriptApi;
                if (codeIsolir) codeIsolir.textContent = scriptIsolir;
                if (codeAll) codeAll.textContent = scriptAll;
            }

            // Inisialisasi script pada page load & event listener live update dengan debouncing (INP optimization)
            $(document).ready(function() {
                updateMikrotikScripts();
                const debouncedUpdateScripts = debounce(updateMikrotikScripts, 200);
                $('#form-mikrotik input').on('input change', debouncedUpdateScripts);
            });

            // AJAX test connection with Toast feedback
            function testConnectionAjax(type) {
                const btnText = document.getElementById('btn-test-' + type + '-text');
                const originalBtnText = btnText ? btnText.innerHTML : '';
                if (btnText) {
                    btnText.innerHTML = 'Menguji...';
                }

                let payload = {
                    type: type,
                    _token: '{{ csrf_token() }}'
                };

                if (type === 'mikrotik') {
                    payload.host = document.getElementById('mikrotik_host')?.value || '';
                    payload.port = document.getElementById('mikrotik_port')?.value || '';
                    payload.user = document.getElementById('mikrotik_user')?.value || '';
                    payload.pass = document.getElementById('mikrotik_pass')?.value || '';
                } else if (type === 'olt') {
                    payload.host = document.getElementById('olt_host')?.value || '';
                    payload.port = document.getElementById('olt_port')?.value || '';
                    payload.username = document.getElementById('olt_username')?.value || '';
                    payload.password = document.getElementById('olt_password')?.value || '';
                } else if (type === 'radius') {
                    payload.host = document.getElementById('db_radius_host')?.value || '';
                    payload.port = document.getElementById('db_radius_port')?.value || '';
                    payload.database = document.getElementById('db_radius_database')?.value || '';
                    payload.username = document.getElementById('db_radius_username')?.value || '';
                    payload.password = document.getElementById('db_radius_password')?.value || '';
                } else if (type === 'xendit') {
                    payload.secret_key = document.getElementById('xendit_secret_key')?.value || '';
                } else if (type === 'whatsapp') {
                    const defaultPhone =
                        '{{ auth()->user()->no_whatsapp ?? \App\Models\Setting::get('company_phone', '081234567890') }}';
                    const testPhone = window.prompt('Masukkan nomor WhatsApp tujuan untuk tes pengiriman pesan:', defaultPhone);
                    if (!testPhone) {
                        if (btnText) btnText.innerHTML = originalBtnText;
                        return;
                    }
                    payload.target = testPhone;
                } else if (type === 'genieacs') {
                    payload.url = document.getElementById('genieacs_url')?.value || '';
                    payload.username = document.getElementById('genieacs_username')?.value || '';
                    payload.password = document.getElementById('genieacs_password')?.value || '';
                } else if (type === 'firebase') {
                    payload.project_id = document.getElementById('firebase_project_id')?.value || '';
                    payload.service_account = document.getElementById('firebase_service_account')?.value || '';
                    payload.server_key = document.getElementById('firebase_server_key')?.value || '';
                }

                fetch('{{ route('settings.test_connection') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(res => res.json().then(data => ({
                        status: res.status,
                        body: data
                    })))
                    .then(res => {
                        if (btnText) btnText.innerHTML = originalBtnText;

                        if (res.status === 200 && res.body.success) {
                            showToast(res.body.message, 'success');
                        } else {
                            showToast(res.body.message || 'Terjadi kesalahan saat menguji koneksi.', 'error');
                        }
                    })
                    .catch(err => {
                        if (btnText) btnText.innerHTML = originalBtnText;
                        showToast('Terjadi kesalahan jaringan / endpoint gagal dihubungi.', 'error');
                    });
            }

            // Auto-parse uploaded Firebase Service Account JSON file ke form
            document.getElementById('firebase_credentials_file')?.addEventListener('change', function(e) {
                const file = e.target.files && e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        try {
                            const content = event.target.result;
                            const parsed = JSON.parse(content);
                            document.getElementById('firebase_service_account').value = content;
                            if (parsed.project_id) {
                                document.getElementById('firebase_project_id').value = parsed.project_id;
                            }
                            showToast('File JSON Service Account berhasil dimuat ke form.', 'info');
                        } catch (err) {
                            showToast('Format file bukan JSON yang valid.', 'error');
                        }
                    };
                    reader.readAsText(file);
                }
            });
        </script>
    @endsection
</x-layouts.app>
