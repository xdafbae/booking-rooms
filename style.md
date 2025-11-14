1) Prinsip UI Utama

Clean & minimal: ruang putih (whitespace) banyak, teks mudah dibaca.

Hierarchy visual jelas: judul, subjudul, CTA (call-to-action) dominan.

Consistency: warna, radius, spacing konsisten di semua halaman.

Mobile-first / responsive: desain harus nyaman di ponsel.

Accessibility: kontras warna cukup, tombol dapat diakses keyboard, label form jelas.

2) Palet Warna & Tipografi (referensi)

Primary: #1E3A8A (Navy Blue) — tombol utama, header.

Accent: #FBBF24 (Gold) — highlight, badge, CTA sekunder.

Background: #FFFFFF (White) & #F3F4F6 (Light Gray) untuk cards.

Text: #374151 (Dark Gray) untuk teks utama.

Font: Poppins (heading) + Inter / Open Sans (body).

Radius: rounded-lg (10px).

Shadow: shadow-sm / shadow-md untuk cards.

3) Layout Global

Header: logo kiri, search (opsional), menu (Home, Rooms, About, Contact), kanan → Login / User avatar (dropdown).

Footer: kontak, social, copyright.

Two main zones:

User-facing pages: landing, rooms list, room detail, booking flow, profile.

Admin dashboard: sidebar vertical (kiri), topbar (notifikasi + user), content area kanan.

Grid system: gunakan container max-w-7xl mx-auto px-4 + grid -> responsive columns (e.g., grid-cols-1 md:grid-cols-3).

4) Halaman Penting & UI Detail
A. Landing Page / Home

Hero section: gambar hotel besar (carousel), headline, search bar (date picker + guests + search button).

Section: fitur hotel (cards), testimoni (carousel), CTA “Pesan Sekarang”.

Layout: hero full-width, content cards grid 3 kolom (desktop).

B. Rooms Listing (Search Results)

Top: filter bar horizontal (date range, tipe kamar, price slider, fasilitas).

List: cards vertikal atau grid:

Gambar thumbnail, badge status (Available / Booked), title, price per night, short facilities, CTA “Lihat Detail” & “Pesan Sekarang”.

Pagination di bawah atau infinite scroll untuk UX modern.

C. Room Detail

Left: image gallery (carousel) + thumbnails (klik untuk lightbox).

Right: title, rating (opsional), price per night, short description, fasilitas icons, calendar mini (show booked dates), input date picker, select qty, CTA besar Pesan Sekarang (gold).

Sticky booking box di kanan (desktop) agar CTA selalu terlihat.

D. Booking Flow (Multi-step)

Gunakan wizard 3–4 langkah:

Pilih tanggal & kamar (review price)

Isi data tamu & pilihan tambahan (breakfast, extra bed)

Pembayaran / Upload bukti

Konfirmasi & invoice

UI tips:

Stepper di atas (1 → 2 → 3) dengan progress bar.

Ringkasan booking di sidebar (price breakdown).

Validasi langsung di tiap step, tampilkan error message di bawah field.

E. User Dashboard (My Bookings)

Tab: Upcoming, Past, Cancelled.

Tabel/list card per booking: tanggal, room, status badge (warna berbeda), tombol Download Invoice, Upload Bukti, Cancel.

Mobile: cards stacked, tiap card collapsible untuk detail.

F. Admin Dashboard

Sidebar (kiri): Dashboard, Rooms, Bookings, Payments, Reports, Users, Settings.

Topbar: search global, notifications bell, user avatar dropdown.

Main content: Grid cards KPI (Total Bookings, Occupancy Rate, Revenue Today, Available Rooms).

Detail: Table transaksi (filter by date/status), tombol aksi (confirm/cancel), modal konfirmasi.

Laporan: Chart area (line chart revenue), controls for date range, export buttons.

5) Komponen UI Utama (Re-usable)

Primary Button: btn-primary (bg-primary, text-white, rounded-lg, py-2 px-4)

Secondary Button: outline or gold accent border-gold text-gold

Card: bg-white rounded-lg shadow-sm p-4

Badge/Status: small rounded badge (bg-green-100 text-green-800)

Data Table: sortable columns, search, per-page dropdown; actions column with icons (lihat, edit, delete).

Modal: center modal with overlay, accessible (focus trap), confirm/cancel buttons.

Toast: top-right, auto-dismiss (success/error).

Date Picker: gunakan plugin (flatpickr / Pikaday / flowbite datepicker integrated with Tailwind).

Image Gallery: lightbox (photoswipe) + lazy-loading.

6) Interaksi & Microcopy

Feedback realtime: show spinner on submit, disable button after click.

Tooltips: untuk icon yang kurang jelas (e.g., kapasitas, fasilitas).

Confirmation dialogs: sebelum cancel booking / delete room.

Empty states: kalau belum ada data (books = 0), tampilkan ilustrasi + CTA “Buat Booking”.

Error states: jelas, warna merah, teks singkat (mis. “Tanggal tidak tersedia — pilih tanggal lain”).

7) Forms & Validation UX

Label di atas field, placeholder tambahan.

Inline validation: ketika blur, tunjukkan feedback.

For file upload (bukti transfer): drag & drop area + preview thumbnail.

Use aria-* attributes untuk aksesibilitas.

8) Responsiveness & Mobile Considerations

Mobile navbar: hamburger menu, slide-out sidebar for admin (or bottom nav for user).

Booking sticky CTA: di mobile, tampilkan fixed bottom bar dengan summary & tombol “Pesan Sekarang”.

Tables → on mobile become cards or horizontal scroll with overflow-x-auto.

9) Dashboard Data Visualization

KPI cards: big number, small sparkline.

Charts: Line (revenue), Bar (bookings per room type), Pie (occupancy by room type).

Interactions: hover tooltip, legend toggle.

10) Design System & Reusability

Buat component library (Blade components + Tailwind): x-button, x-card, x-modal, x-badge, x-table.

Gunakan tokens untuk warna dan spacing di tailwind.config.js supaya konsisten.