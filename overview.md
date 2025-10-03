Dokumen 1 — Frontend Project Detail (Laravel Blade-only)
1) Tujuan & Prinsip

Tujuan: UI lengkap untuk duit.ku (auth mock, onboarding saldo awal, dashboard, pemasukan, pengeluaran, kategori, hutang, dihutangkan, AI chat, profil, export trigger) — tanpa koneksi DB/API.

Prinsip: mobile-first, dark minimal, card ber-border, komponen Blade reusable, zero-JS framework (vanilla JS), siap dihubungkan ke backend nanti.

2) Desain

Palet: bg #000, card #171717, teks #fff, border #262626, muted #a3a3a3.

Font: Inter (Google Fonts). Ikon: Font Awesome.

Komponen diberi radius besar (16px) + border & subtle shadow.

Navigasi:

Mobile (≤ md): bottom-nav ikon saja (fixed).

Desktop (≥ md): sidebar kiri (fixed, ikon saja), bottom-nav disembunyikan.

3) Halaman/Section (UI & interaksi)

Auth (mock): Register & Login → redirect ke Onboarding (tanpa validasi server).

Onboarding Saldo Awal: 2 input wajib (Bank, Cash). Simpan ke window.__state (sementara). Setelah submit → Home.

Home/Dashboard:

Carousel 4 card (swipeable di mobile, grid 4 kolom di desktop): Bank, Cash, Hutang, Di-hutangkan. Tiap card: jumlah, CTA “Detail”.

Menu grid (4 ikon): Kategori, Hutang, Di-hutangkan, AI Chat.

Chart: Pengeluaran 7 hari & 12 bulan (Chart.js, data dummy dari __state).

Pemasukan:

Toolbar: Tambah, Export CSV, Export PDF, Filter (7d/30d/12m), Search.

Tabel responsif (No, Nama, Nominal, Kategori, Detail).

Form Tambah/Edit: Nama, Tanggal, Nominal, Kategori, Deskripsi (opsional), Upload foto (preview modern), Sumber Dana: Bank/Cash (wajib).

Detail: tampil data + tombol Edit & Hapus (aksi hanya memodifikasi state dummy).

Pengeluaran: identik Pemasukan.

Kategori: daftar, Tambah, Edit, Nonaktifkan (toggle) — tidak ada hapus.

Hutang: daftar; Tambah (nama, nominal, tanggal, kepada siapa, due opsional, foto, sumber dana); Detail (Edit, Lunas, Hapus*). *Secara UX tampil, namun beri catatan “pada versi final disarankan tak bisa hapus jika paid”.

Di-hutangkan: sama dengan Hutang; aksi Kembali alih-alih Lunas.

AI Chat: tampilan chat + daftar sesi; form Gemini API key (disimpan di memori sementara; agar UX terlihat).

Profil: foto profil (preview), identitas, ubah password (mock), API key.

4) Komponen Reusable (Blade)

x-card (varian: default/hoverable/compact; selalu border).

x-button (primary/ghost/outline, full-width opsional).

x-input, x-select, x-textarea, x-field (label + help + error).

x-upload (drag-drop + preview).

x-table (scrollable + sticky header di desktop).

x-badge (status ongoing/paid/returned).

x-modal (konfirmasi).

x-navbar-bottom (mobile), x-sidebar (desktop).

x-chart (canvas + hook JS).

x-filter-chips (7d/30d/12m).

5) Responsif

Layout container: pada desktop, pl-20/pl-24 menyesuaikan lebar sidebar; bottom-nav hidden.

Grid kartu: mobile snap-x; desktop grid-cols-4.

Tabel: di mobile scroll-x; di desktop lebar penuh.

6) Performa & Aksesibilitas

CDN (Inter, Font Awesome, Chart.js). JS di-defer.

Target sentuh ≥ 44px; label terasosiasi dengan input; ikon punya aria-label.

Tanpa library besar lain (≤ 100KB initial).



1. Overview Project

Nama: duit.ku — antarmuka web untuk manajemen keuangan personal.

Ruang lingkup: hanya frontend Laravel (Blade templates, komponen reusable, CSS/JS ringan). Data masih dummy/mock untuk demonstrasi UI dan alur.

Fitur UI: Auth mock, onboarding saldo awal (Bank & Cash), Dashboard (4 kartu: Bank, Cash, Hutang, Di-hutangkan), menu grid (Kategori, Hutang, Di-hutangkan, AI Chat), grafik pengeluaran 7 hari & 12 bulan, halaman Pemasukan & Pengeluaran (list, filter, search, tambah, detail, edit, ekspor), Kategori (tambah, edit, nonaktif), Hutang & Di-hutangkan (CRUD + Lunas/Kembali), AI Chat (UI & penyimpanan API key user secara dummy), Profil (foto, identitas, ubah password mock, API key).

Desain: dark minimal, warna utama latar gelap (#000), kartu (#171717), teks (#fff), border kartu (#262626), font Inter, ikon Font Awesome, tanpa emoji/bubble.

Responsif: mobile-first; di mobile menggunakan bottom-nav ikon saja (tetap), di desktop beralih ke sidebar kiri (ikon saja). Kartu diberi border agar tidak polos.

2. Technology Stack

Framework: Laravel (versi terbaru stabil) — dipakai untuk routing view-only dan sistem komponen Blade.

Templating: Blade components untuk UI reusable (card, button, form field, upload, table, badge, modal, chart, nav).

CSS: file token/utility custom (tanpa Tailwind), fokus pada desain gelap dan aksesibilitas.

JavaScript: vanilla ES6 untuk interaksi ringan (carousel, upload preview, filter, chart init).

Ikon & Font: Font Awesome (ikon), Google Fonts Inter.

Grafik: Chart.js (dimuat hanya pada halaman yang butuh).

Notifikasi: simple-notify (toast ringan).

Tanggal: dayjs (manipulasi/format tanggal ringan).

Ekspor (opsional prototipe): SheetJS untuk CSV/XLSX, jsPDF untuk PDF.

PWA: manifest dan service worker sederhana untuk cache aset dan halaman inti (opsional pada prototipe).

3. Architecture and Project Structure

Arsitektur tampilan: layout utama berisi header minimal, kontainer konten, bottom-nav (mobile) dan sidebar (desktop).

Komponen Blade reusable: card (dengan border), button (varian primary/ghost/outline), input/select/textarea/field wrapper, upload (drag-drop + preview), table (scrollable/sticky), badge status, modal konfirmasi, chart wrapper, filter chips, nav bottom & sidebar.

Halaman: home/dashboard, income (index/create/edit/show), expense (index/create/edit/show), categories (index), debts (index/create/edit/show), lends (index/create/edit/show), ai (index), profile (index).

Aset: folder CSS untuk tokens dan styling global; folder JS untuk init global, modul UI (upload, charts, modal), dan adapter data dummy (state sementara di memori/LocalStorage jika diperlukan untuk demo).

Routing: view-only route yang memetakan path ke Blade view; tanpa controller bisnis dan tanpa model.

Responsif: grid kartu horizontal (snap) di mobile, grid kolom di desktop; tabel scroll-x di mobile, penuh di desktop; sidebar menggantikan bottom-nav di viewport desktop.

4. Key Development Commands

(Disajikan sebagai langkah, tanpa perintah literal.)

Buat proyek Laravel baru dan siapkan environment lokal.

Tambahkan dependensi front-end via CDN pada layout (font, ikon, Chart.js, simple-notify, dayjs).

Definisikan rute view-only untuk setiap halaman.

Buat komponen Blade UI inti dan daftarkan pada layout.

Siapkan berkas CSS tokens dan gaya global; siapkan berkas JS inisialisasi.

Jalankan server pengembangan Laravel dan uji di perangkat/viewport berbeda.

Untuk PWA: aktifkan manifest dan service worker, lalu uji mode offline dengan hard reload.

5. CRITICAL CODING WORKFLOW

Tahap 1: Fondasi desain

Tetapkan tokens warna/spacing/typography, aturan border kartu, radius, dan shadow.

Bangun layout utama (container responsif, bottom-nav mobile, sidebar desktop).

Tahap 2: Komponen inti

Card, button, input/select/textarea, field wrapper (label, hint, error), upload (preview), table, badge, modal, chart wrapper, filter chips, nav.

Jaga konsistensi spacing dan states (hover, focus, disabled).

Tahap 3: Halaman prioritas

Onboarding saldo awal (form Bank & Cash), Home/Dashboard (carousel 4 kartu + 2 grafik).

Income & Expense: index dengan filter 7d/30d/12m, search, tabel; halaman create/edit/show; ekspor (UI + hook dummy).

Tahap 4: Hutang & Di-hutangkan

Index, create/edit/show; aksi Lunas/Kembali pada detail (UI/konfirmasi).

Tahap 5: Kategori, AI Chat, Profil

Kategori: list, tambah, edit, toggle nonaktif.

AI Chat: UI percakapan, form API key (dummy), daftar sesi (dummy).

Profil: foto (preview), identitas, ubah password mock, API key.

Tahap 6: Responsif, aksesibilitas, performa

Audit semua halaman untuk mobile/desktop; tambahkan aria-label pada ikon, fokus ring, ukuran target sentuh; lazy-load lib berat hanya saat perlu.

Tahap 7: PWA & QA ringkas

Tambahkan manifest dan service worker dasar; uji cache aset; validasi flow UI kritikal (onboarding, tambah transaksi, preview upload, grafik tampil).

6. Tool, API, and Testing

Tools UI: Chart.js (grafik), simple-notify (toast), dayjs (tanggal), Font Awesome, Inter.

API: belum ada integrasi; untuk AI Chat tampilkan UI dan penyimpanan key secara dummy lokal (sebagai placeholder; backend akan menggantikan).

Testing manual:

Responsivitas: mobile vs desktop (sidebar/bottom-nav), grid kartu, tabel scroll-x.

Aksesibilitas: kontras, fokus, aria-label ikon nav, hierarki heading.

Interaksi: carousel kartu, preview upload, modal konfirmasi, filter 7d/30d/12m, search.

Performa: muat halaman tanpa lib yang tidak diperlukan; load grafik hanya di dashboard.

PWA (opsional): halaman inti dapat dibuka saat offline; hard reload untuk memverifikasi update service worker.

7. Cornerstone Files & Code

(Tanpa isi kode; hanya daftar dan peran file.)

Layout utama: file layout Blade berisi struktur dasar, tautan CDN, referensi CSS/JS, penyisipan nav bottom dan sidebar.

Halaman: berkas Blade untuk home, income (index/create/edit/show), expense (index/create/edit/show), categories (index), debts (index/create/edit/show), lends (index/create/edit/show), ai (index), profile (index).

Komponen Blade: card, button, input, select, textarea, field wrapper, upload, table, badge, modal, chart, filter chips, nav bottom, nav sidebar.

Aset CSS: berkas tokens dan gaya global (termasuk aturan border kartu, radius, shadow, responsif).

Aset JS: berkas inisialisasi global, modul charts, modul upload preview, modul modal/konfirmasi, adaptor data dummy untuk demo UI.

PWA: berkas manifest dan service worker sederhana untuk cache aset dan halaman inti.

Routing: definisi rute view-only yang memetakan URL ke masing-masing halaman Blade.

8. Coding Standards & Design Philosophy

Mobile-first, desktop-ready: bottom-nav ikon saja di mobile, sidebar ikon saja di desktop; tidak ada label teks pada nav; tanpa emoji/bubble.

Konsistensi visual: gunakan tokens untuk warna, border, radius, shadow; jangan menulis warna bebas di komponen.

Reusability: semua pola UI menjadi komponen Blade; hindari style/skrip spesifik per halaman bila bisa dijadikan komponen.

Aksesibilitas: kontras tinggi, fokus ring terlihat, aria-label untuk ikon, target sentuh minimal, struktur heading rapi.

Performa: muat library eksternal hanya saat diperlukan; tunda eksekusi JS; optimalkan gambar/ikon.

UX formulir: validasi visual jelas; upload dengan preview modern; tombol utama memiliki hierarki visual yang konsisten.

Pengelolaan state prototipe: jika diperlukan, gunakan objek/mekanisme sederhana untuk demo tanpa menyusup ke markup; siap diganti backend.

9. DO NOT TOUCH

Palet warna, tipografi, ikon: latar gelap, kartu, teks, border sesuai spesifikasi; font Inter; ikon Font Awesome; tanpa emoji/bubble.

Navigasi: mobile memakai bottom-nav ikon saja; desktop memakai sidebar ikon saja; pola ini tidak boleh diubah.

Kartu: seluruh kartu wajib memiliki border yang konsisten di seluruh aplikasi.

Arsitektur: komponen Blade wajib digunakan untuk pola UI berulang; dilarang menyalin markup panjang antar halaman.

Ruang lingkup: tidak ada Livewire; tidak ada logic backend; tidak ada koneksi database pada tahap ini.

Aturan responsif: grid kartu horizontal di mobile dan grid kolom di desktop; tabel responsif dengan scroll-x di mobile.

Formulir transaksi: selalu menyediakan pilihan sumber dana (Bank/Cash) pada UI; kategori tidak memiliki aksi hapus, hanya nonaktif.

AI Chat: UI saja; penyimpanan API key hanya dummy; tidak menanamkan kunci asli ke aset publik.
