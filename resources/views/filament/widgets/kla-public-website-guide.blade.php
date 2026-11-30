<x-filament-widgets::widget>
    <div class="kla-guide-widget">
        <style>
            .kla-guide-widget .kla-quick-banner {
                margin-bottom: 1.25rem;
                padding: 1rem 1.25rem;
                border-radius: 0.75rem;
                background: linear-gradient(90deg, #ecfdf5 0%, #f0fdfa 50%, #f0f9ff 100%);
                border: 1px solid #d1fae5;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 0.875rem 1.25rem;
            }
            .dark .kla-guide-widget .kla-quick-banner {
                background: linear-gradient(90deg, rgba(6, 78, 59, 0.28) 0%, rgba(17, 24, 39, 0.85) 100%);
                border-color: rgba(16, 185, 129, 0.25);
            }
            .kla-guide-widget .kla-quick-title {
                font-size: 0.875rem;
                font-weight: 700;
                color: #064e3b;
                line-height: 1.35;
            }
            .dark .kla-guide-widget .kla-quick-title {
                color: #6ee7b7;
            }
            .kla-guide-widget .kla-quick-desc {
                font-size: 0.75rem;
                color: #047857;
                margin-top: 0.15rem;
                line-height: 1.4;
            }
            .dark .kla-guide-widget .kla-quick-desc {
                color: #a7f3d0;
                opacity: 0.8;
            }
            .kla-guide-widget .kla-quick-links {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 0.5rem;
            }
            .kla-guide-widget .kla-table-wrap {
                overflow-x: auto;
                border-radius: 0.75rem;
                border: 1px solid #e5e7eb;
            }
            .dark .kla-guide-widget .kla-table-wrap {
                border-color: rgba(255, 255, 255, 0.1);
            }
            .kla-guide-widget .kla-table {
                width: 100%;
                border-collapse: collapse;
                text-align: left;
                font-size: 0.8125rem;
                line-height: 1.5;
            }
            .kla-guide-widget .kla-table thead {
                background-color: #f9fafb;
                border-bottom: 1px solid #e5e7eb;
            }
            .dark .kla-guide-widget .kla-table thead {
                background-color: rgba(255, 255, 255, 0.04);
                border-bottom-color: rgba(255, 255, 255, 0.1);
            }
            .kla-guide-widget .kla-table th {
                padding: 0.75rem 1rem;
                font-size: 0.7rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #4b5563;
                white-space: nowrap;
            }
            .dark .kla-guide-widget .kla-table th {
                color: #d1d5db;
            }
            .kla-guide-widget .kla-table td {
                padding: 0.875rem 1rem;
                vertical-align: top;
                border-top: 1px solid #f3f4f6;
                color: #4b5563;
            }
            .dark .kla-guide-widget .kla-table td {
                border-top-color: rgba(255, 255, 255, 0.06);
                color: #d1d5db;
            }
            .kla-guide-widget .kla-table tbody tr {
                transition: background-color 0.15s ease;
            }
            .kla-guide-widget .kla-table tbody tr:hover {
                background-color: rgba(16, 185, 129, 0.04);
            }
            .dark .kla-guide-widget .kla-table tbody tr:hover {
                background-color: rgba(255, 255, 255, 0.03);
            }
            .kla-guide-widget .kla-menu-cell {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                font-weight: 700;
                color: #111827;
                white-space: nowrap;
            }
            .dark .kla-guide-widget .kla-menu-cell {
                color: #ffffff;
            }
            .kla-guide-widget .kla-dot {
                width: 0.5rem;
                height: 0.5rem;
                border-radius: 9999px;
                flex-shrink: 0;
            }
            .kla-guide-widget .kla-badges {
                display: flex;
                flex-wrap: wrap;
                gap: 0.35rem;
                margin-bottom: 0.35rem;
            }
            .kla-guide-widget .kla-subtext {
                font-size: 0.75rem;
                color: #6b7280;
                line-height: 1.45;
            }
            .dark .kla-guide-widget .kla-subtext {
                color: #9ca3af;
            }
            .kla-guide-widget .kla-code {
                font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                font-size: 0.7rem;
                background-color: #f3f4f6;
                color: #1f2937;
                padding: 0.1rem 0.35rem;
                border-radius: 0.25rem;
            }
            .dark .kla-guide-widget .kla-code {
                background-color: rgba(255, 255, 255, 0.1);
                color: #e5e7eb;
            }
            .kla-guide-widget .kla-action-link {
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
                font-weight: 600;
                font-size: 0.75rem;
                color: #059669;
                text-decoration: none;
                white-space: nowrap;
            }
            .kla-guide-widget .kla-action-link:hover {
                text-decoration: underline;
                color: #047857;
            }
            .dark .kla-guide-widget .kla-action-link {
                color: #34d399;
            }
            .dark .kla-guide-widget .kla-action-link:hover {
                color: #6ee7b7;
            }
        </style>

        <x-filament::section
            icon="heroicon-o-globe-alt"
            icon-color="primary"
            heading="Peta Integrasi Data Admin & Website Publik KLA"
            description="Panduan hubungan antara input data di panel admin ini dengan halaman yang dilihat oleh pengunjung dan anak-anak."
        >
            <!-- Quick Links to Public Website -->
            <div class="kla-quick-banner">
                <div>
                    <div class="kla-quick-title">Akses Langsung Halaman Publik Pengunjung</div>
                    <div class="kla-quick-desc">Klik tombol di samping untuk melihat langsung tampilan website yang diakses masyarakat:</div>
                </div>
                <div class="kla-quick-links">
                    <x-filament::button
                        tag="a"
                        :href="url('/')"
                        target="_blank"
                        rel="noopener noreferrer"
                        size="xs"
                        color="gray"
                        outlined
                        icon="heroicon-m-arrow-top-right-on-square"
                        icon-position="after"
                    >
                        Beranda Utama
                    </x-filament::button>
                    <x-filament::button
                        tag="a"
                        :href="url('/tentang-kla')"
                        target="_blank"
                        rel="noopener noreferrer"
                        size="xs"
                        color="gray"
                        outlined
                        icon="heroicon-m-arrow-top-right-on-square"
                        icon-position="after"
                    >
                        Tentang KLA
                    </x-filament::button>
                    <x-filament::button
                        tag="a"
                        :href="url('/layanan')"
                        target="_blank"
                        rel="noopener noreferrer"
                        size="xs"
                        color="gray"
                        outlined
                        icon="heroicon-m-arrow-top-right-on-square"
                        icon-position="after"
                    >
                        Layanan Anak
                    </x-filament::button>
                    <x-filament::button
                        tag="a"
                        :href="url('/fasilitas')"
                        target="_blank"
                        rel="noopener noreferrer"
                        size="xs"
                        color="gray"
                        outlined
                        icon="heroicon-m-arrow-top-right-on-square"
                        icon-position="after"
                    >
                        Fasilitas Ramah Anak
                    </x-filament::button>
                    <x-filament::button
                        tag="a"
                        :href="url('/berita')"
                        target="_blank"
                        rel="noopener noreferrer"
                        size="xs"
                        color="gray"
                        outlined
                        icon="heroicon-m-arrow-top-right-on-square"
                        icon-position="after"
                    >
                        Berita &amp; Edukasi
                    </x-filament::button>
                    <x-filament::button
                        tag="a"
                        :href="url('/publikasi')"
                        target="_blank"
                        rel="noopener noreferrer"
                        size="xs"
                        color="gray"
                        outlined
                        icon="heroicon-m-arrow-top-right-on-square"
                        icon-position="after"
                    >
                        Regulasi &amp; Laporan
                    </x-filament::button>
                </div>
            </div>

            <!-- Purpose & Mapping Table -->
            <div class="kla-table-wrap">
                <table class="kla-table">
                    <thead>
                        <tr>
                            <th>Menu Panel Admin</th>
                            <th>Tujuan Utama KLA</th>
                            <th>Tampilan di Website Pengunjung</th>
                            <th>Aksi Pengelola</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="kla-menu-cell">
                                    <span class="kla-dot" style="background-color: #10b981;"></span>
                                    <span>Layanan Ramah Anak</span>
                                </div>
                            </td>
                            <td>
                                Memberikan informasi langsung kepada keluarga &amp; anak tentang layanan pemenuhan hak anak (adminduk KIA, faskes anak, konseling, bantuan hukum UPTD PPA).
                            </td>
                            <td>
                                <div class="kla-badges">
                                    <x-filament::badge color="success" size="sm">/layanan</x-filament::badge>
                                </div>
                                <div class="kla-subtext">Direktori pencarian, tombol kontak WA langsung, dan info OPD pengampu.</div>
                            </td>
                            <td>
                                <a href="{{ route('filament.admin.resources.services.index') }}" class="kla-action-link">Kelola Layanan &rarr;</a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="kla-menu-cell">
                                    <span class="kla-dot" style="background-color: #059669;"></span>
                                    <span>Fasilitas Ramah Anak</span>
                                </div>
                            </td>
                            <td>
                                Memetakan ruang publik, sekolah, puskesmas, dan taman bermain di Konawe yang aman dan terstandarisasi ramah anak.
                            </td>
                            <td>
                                <div class="kla-badges">
                                    <x-filament::badge color="primary" size="sm">/fasilitas</x-filament::badge>
                                </div>
                                <div class="kla-subtext">Daftar kartu fasilitas, badge "Ramah Anak", dan tautan navigasi Google Maps.</div>
                            </td>
                            <td>
                                <a href="{{ route('filament.admin.resources.facilities.index') }}" class="kla-action-link">Kelola Fasilitas &rarr;</a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="kla-menu-cell">
                                    <span class="kla-dot" style="background-color: #3b82f6;"></span>
                                    <span>Berita &amp; Artikel KLA</span>
                                </div>
                            </td>
                            <td>
                                Publikasi liputan kegiatan KLA Konawe, sosialisasi hak anak, dan kegiatan pelopor Forum Anak.
                            </td>
                            <td>
                                <div class="kla-badges">
                                    <x-filament::badge color="info" size="sm">/berita</x-filament::badge>
                                </div>
                                <div class="kla-subtext">Artikel edukasi, estimasi waktu baca, tombol bagikan WA, dan berita terkait.</div>
                            </td>
                            <td>
                                <a href="{{ route('filament.admin.resources.posts.index') }}" class="kla-action-link">Kelola Berita &rarr;</a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="kla-menu-cell">
                                    <span class="kla-dot" style="background-color: #f97316;"></span>
                                    <span>Publikasi &amp; Regulasi</span>
                                </div>
                            </td>
                            <td>
                                Transparansi dasar hukum KLA (Perda, SK Bupati), Rencana Aksi Daerah (RAD), panduan, dan laporan tahunan.
                            </td>
                            <td>
                                <div class="kla-badges">
                                    <x-filament::badge color="warning" size="sm">/publikasi</x-filament::badge>
                                </div>
                                <div class="kla-subtext">Daftar dokumen resmi dengan tombol unduh berkas PDF bagi publik.</div>
                            </td>
                            <td>
                                <a href="{{ route('filament.admin.resources.publications.index') }}" class="kla-action-link">Kelola Dokumen &rarr;</a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="kla-menu-cell">
                                    <span class="kla-dot" style="background-color: #06b6d4;"></span>
                                    <span>Data &amp; Indikator KLA</span>
                                </div>
                            </td>
                            <td>
                                Mempublikasikan capaian realisasi 24 indikator evaluasi KLA per klaster (Cakupan Akta Lahir, KIA, Puskesmas Ramah Anak, Sekolah Ramah Anak, Penanganan Kasus) yang diampu oleh OPD terkait.
                            </td>
                            <td>
                                <div class="kla-badges">
                                    <x-filament::badge color="info" size="sm">Beranda (#indikator-kla)</x-filament::badge>
                                    <x-filament::badge color="warning" size="sm">/publikasi (Tab Data)</x-filament::badge>
                                </div>
                                <div class="kla-subtext">Kartu capaian interaktif, angka persentase/unit, tahun evaluasi, dan OPD pengampu.</div>
                            </td>
                            <td>
                                <a href="{{ route('filament.admin.resources.statistics.index') }}" class="kla-action-link">Kelola Indikator &rarr;</a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="kla-menu-cell">
                                    <span class="kla-dot" style="background-color: #a855f7;"></span>
                                    <span>Halaman &amp; Profil KLA</span>
                                </div>
                            </td>
                            <td>
                                Menyajikan profil kelembagaan, visi-misi, 5 klaster KLA, 24 indikator evaluasi, dan struktur Gugus Tugas KLA.
                            </td>
                            <td>
                                <div class="kla-badges">
                                    <x-filament::badge color="primary" size="sm">/tentang-kla</x-filament::badge>
                                </div>
                                <div class="kla-subtext">
                                    Slug <code class="kla-code">tentang-kla</code> mengisi profil; slug lain tampil di <code class="kla-code">/halaman/{slug}</code>.
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('filament.admin.resources.pages.index') }}" class="kla-action-link">Kelola Halaman &rarr;</a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="kla-menu-cell">
                                    <span class="kla-dot" style="background-color: #f59e0b;"></span>
                                    <span>Aspirasi Suara Anak</span>
                                </div>
                            </td>
                            <td>
                                Wadah partisipasi murni anak &amp; remaja untuk menyampaikan aspirasi, saran, dan ide bagi pembangunan Konawe.
                            </td>
                            <td>
                                <div class="kla-badges">
                                    <x-filament::badge color="warning" size="sm">Partisipasi Anak</x-filament::badge>
                                </div>
                                <div class="kla-subtext">Ditinjau oleh petugas sebelum dipublikasikan atau diteruskan ke Gugus Tugas.</div>
                            </td>
                            <td>
                                <a href="{{ route('filament.admin.resources.aspirations.index') }}" class="kla-action-link">Moderasi Aspirasi &rarr;</a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="kla-menu-cell">
                                    <span class="kla-dot" style="background-color: #64748b;"></span>
                                    <span>Gugus Tugas / OPD KLA</span>
                                </div>
                            </td>
                            <td>
                                Instansi pemerintah penanggung jawab klaster &amp; penyedia layanan anak (DP3A, Dinkes, Disdik, Dukcapil, dll).
                            </td>
                            <td>
                                <div class="kla-badges">
                                    <x-filament::badge color="gray" size="sm">Badge Instansi</x-filament::badge>
                                </div>
                                <div class="kla-subtext">Ditampilkan pada kartu layanan, fasilitas, dan kontak penanggung jawab.</div>
                            </td>
                            <td>
                                <a href="{{ route('filament.admin.resources.organizations.index') }}" class="kla-action-link">Kelola OPD &rarr;</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-widgets::widget>
