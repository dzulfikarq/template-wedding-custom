<?php
require_once 'config/conn.php';
// ==============================================
//  HANDLE FORM SUBMIT
// ==============================================
$rsvp_success = false;
$rsvp_error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rsvp_submit'])) {
    $nama        = trim($_POST['nama']        ?? '');
    $jumlah      = (int) ($_POST['jumlah_tamu'] ?? 1);
    $kehadiran   = $_POST['kehadiran']         ?? '';
    $pesan       = trim($_POST['pesan']        ?? '');

    if (empty($nama) || empty($kehadiran)) {
        $rsvp_error = 'Nama dan konfirmasi kehadiran wajib diisi.';
    } elseif (!in_array($kehadiran, ['hadir', 'tidak_hadir'])) {
        $rsvp_error = 'Pilihan kehadiran tidak valid.';
    } elseif ($jumlah < 1 || $jumlah > 10) {
        $rsvp_error = 'Jumlah tamu harus antara 1 - 10.';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO rsvp (nama, jumlah_tamu, kehadiran, pesan)
                VALUES (:nama, :jumlah, :kehadiran, :pesan)
            ");
            $stmt->execute([
                ':nama'      => $nama,
                ':jumlah'    => $jumlah,
                ':kehadiran' => $kehadiran,
                ':pesan'     => $pesan,
            ]);
            $rsvp_success = true;
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?rsvp=success#rsvp');
            exit;
        } catch (PDOException $e) {
            $rsvp_error = 'Gagal menyimpan data. Silakan coba lagi.';
        }
    }
}

$rsvp_success = isset($_GET['rsvp']) && $_GET['rsvp'] === 'success';

// ==============================================
//  AMBIL DATA RSVP
// ==============================================
$rsvp_list   = [];
$total_hadir = 0;
$total_tidak = 0;

if (isset($pdo)) {
    $rsvp_list   = $pdo->query("SELECT * FROM rsvp ORDER BY created_at DESC")->fetchAll();
    $total_hadir = $pdo->query("SELECT COALESCE(SUM(jumlah_tamu),0) FROM rsvp WHERE kehadiran='hadir'")->fetchColumn();
    $total_tidak = $pdo->query("SELECT COUNT(*) FROM rsvp WHERE kehadiran='tidak_hadir'")->fetchColumn();
}

$couple_name        = "Desy & Danny";
$wedding_date       = "11 April 2026";
$wedding_time       = "08.00 - 09.30 WIB";
$wedding_venue      = "Waroeng Tani - Pan Java Mulyoagung";

$after_wedding_date  = "11 April 2026";
$after_wedding_time  = "10.00 - 13.30 WIB";
$after_wedding_city  = "Dau, Kabupaten Malang";

$groom = [
    'name'       => 'Danny Akhmad Zulfikar',
    'nickname'   => 'Danny',
    'father'     => 'Alm. Bapak Suhariono',
    'mother'     => 'Almh. Ibu Suciati',
    'photo'      => 'assets/img/groom-2.jpg',
];

$bride = [
    'name'       => 'Desy Amalia Hidayati',
    'nickname'   => 'Desy',
    'father'     => 'Bapak Sudarwoto',
    'mother'     => 'Ibu Lucky Hidajanti',
    'photo'      => 'assets/img/bride-2.jpg',
];

$images = [
    'hero'          => 'assets/img/img-2.png',
    'wedding_day'   => 'assets/img/img-5.png',
];

$gallery = [
    ['img' => 'https://picsum.photos/seed/gallery-1/600/800', 'alt' => 'Foto 1'],
    ['img' => 'https://picsum.photos/seed/gallery-2/600/600', 'alt' => 'Foto 2'],
    ['img' => 'https://picsum.photos/seed/gallery-3/800/600', 'alt' => 'Foto 3'],
    ['img' => 'https://picsum.photos/seed/gallery-4/600/800', 'alt' => 'Foto 4'],
    ['img' => 'https://picsum.photos/seed/gallery-5/600/600', 'alt' => 'Foto 5'],
    ['img' => 'https://picsum.photos/seed/gallery-6/800/600', 'alt' => 'Foto 6'],
    ['img' => 'https://picsum.photos/seed/gallery-7/800/600', 'alt' => 'Foto 7'],
    ['img' => 'https://picsum.photos/seed/gallery-8/800/600', 'alt' => 'Foto 8'],
    ['img' => 'https://picsum.photos/seed/gallery-9/800/600', 'alt' => 'Foto 9'],
    ['img' => 'https://picsum.photos/seed/gallery-10/800/600', 'alt' => 'Foto 10'],

];

$rekening = [
    [
        'bank'    => 'Mandiri',
        'nama'    => 'Danny Pratama',
        'nomor'   => '1234567890',
        'logo'    => 'assets/img/mandiri.png',
    ],
    [
        'bank'    => 'Mandiri',
        'nama'    => 'Desy Rahmawati',
        'nomor'   => '0987654321',
        'logo'    => 'assets/img/mandiri.png',
    ],
];

$alamat_hadiah = 'Jl. Contoh No. 123, Kota Anda, 12345';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($couple_name) ?> — Wedding</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#f9f6f0',
                        sage: '#8a9e7c',
                        'sage-light': '#b8c9a8',
                        gold: '#c9a96e',
                        'gold-light': '#e8d5b0',
                        'warm-gray': '#8a7f74',
                        'dark-brown': '#3d3028',
                    },
                    fontFamily: {
                        playfair: ['"Playfair Display"', 'serif'],
                        cormorant: ['"Cormorant Garamond"', 'serif'],
                        montserrat: ['Montserrat', 'sans-serif'],
                    },
                }
            }
        }

        // Ganti tanggal sesuai pernikahan: 'YYYY-MM-DDTHH:MM:SS'
        const weddingDate = new Date('2026-04-11T08:00:00');

        function updateCountdown() {
            const now = new Date();
            const diff = weddingDate - now;

            const elDays = document.getElementById('countdown-days');
            const elHours = document.getElementById('countdown-hours');
            const elMinutes = document.getElementById('countdown-minutes');
            const elSeconds = document.getElementById('countdown-seconds');

            // Keluar jika elemen belum ada di DOM
            if (!elDays || !elHours || !elMinutes || !elSeconds) return;

            if (diff <= 0) {
                elDays.textContent = '00';
                elHours.textContent = '00';
                elMinutes.textContent = '00';
                elSeconds.textContent = '00';
                document.getElementById('countdown-done')?.classList.remove('hidden');
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            elDays.textContent = String(days).padStart(2, '0');
            elHours.textContent = String(hours).padStart(2, '0');
            elMinutes.textContent = String(minutes).padStart(2, '0');
            elSeconds.textContent = String(seconds).padStart(2, '0');
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    </script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="font-cormorant">
    <section class="relative flex flex-col items-center justify-end" style="min-height: 100vh; background-color: #f5f2eb;">

        <div class="relative flex items-center justify-center w-full min-h-screen md:min-h-0" style="flex: 1;">

            <!-- LAYER 1 — Rectangle: absolute/full di mobile, relative di desktop -->
            <img src="assets/img/Rectangle.png"
                alt="Arch watercolor"
                class="absolute inset-0 w-full h-full object-cover
            md:relative md:inset-auto md:w-full md:h-auto md:object-contain md:max-h-[75vh] lg:max-h-[85vh]"
                style="z-index: 1;">

            <!-- LAYER 2 — Pasangan -->
            <img src="assets/img/img-couple.png"
                alt="Foto pasangan"
                class="absolute top-[55%] md:top-[58%] left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain h-auto
            w-[100%] md:w-[45%] lg:w-[25%]"
                style="z-index: 2;">

            <!-- LAYER 3 — Teks di dalam frame, bagian bawah -->
            <div class="absolute bottom-0 left-0 right-0 text-center px-6 pb-6"
                style="z-index: 3;">

                <p class="animate-fade-up font-montserrat text-warm-gray text-xs tracking-[0.3em] uppercase mb-2">
                    Wedding of
                </p>

                <h1 class="animate-fade-up delay-1 font-playfair italic text-dark-brown mb-2"
                    style="font-size: clamp(2rem, 6vw, 4rem); font-weight: 400; line-height: 1.1;">
                    <?= htmlspecialchars($couple_name) ?>
                </h1>

                <p class="animate-fade-up delay-2 font-cormorant text-warm-gray mb-3"
                    style="font-size: 1rem; font-weight: 300;">
                    You're invited to our wedding
                </p>

                <p class="animate-fade-up delay-2 font-montserrat text-dark-brown text-xs tracking-[0.2em] uppercase font-medium mb-6">
                    <?= strtoupper($wedding_date) ?>
                </p>

                <div class="animate-fade-up delay-3">
                    <a href="#our-couple"
                        class="inline-block font-montserrat text-white text-xs tracking-[0.15em] uppercase px-8 py-3 rounded-full transition-all duration-300 hover:opacity-80"
                        style="background-color: #2d4a2d;">
                        Scroll Down
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-6" style="background-color: #511B22;">
        <div class="max-w-3xl mx-auto text-center">

            <!-- Ornamen atas -->
            <div class="reveal flex items-center justify-center gap-3 mb-10">
                <div class="h-px w-16 bg-gold-light"></div>
                <span class="ornament text-2xl">✦</span>
                <div class="h-px w-16 bg-gold-light"></div>
            </div>

            <!-- Ayat Arab -->
            <p class="reveal font-cormorant text-white leading-loose mb-8"
                style="font-size: clamp(1.6rem, 4vw, 2.2rem); direction: rtl; font-family: 'Amiri', 'Scheherazade New', serif; line-height: 2.2;">
                وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُمْ مِنْ أَنْفُسِكُمْ أَزْوَاجًا لِتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُمْ مَوَدَّةً وَرَحْمَةً ۚ إِنَّ فِي ذَٰلِكَ لَآيَاتٍ لِقَوْمٍ يَتَفَكَّرُونَ
            </p>

            <!-- Garis pemisah -->
            <div class="reveal w-16 h-px bg-gold mx-auto mb-8"></div>

            <!-- Terjemahan -->
            <p class="reveal font-cormorant text-white italic leading-relaxed mb-6"
                style="font-size: clamp(1rem, 2.5vw, 1.25rem); font-weight: 300;">
                "Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sesungguhnya pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir."
            </p>

            <!-- Sumber -->
            <p class="reveal font-montserrat text-white text-xs tracking-[0.25em] uppercase">
                QS. Ar-Rum : 21
            </p>

            <!-- Ornamen bawah -->
            <div class="reveal flex items-center justify-center gap-3 mt-10">
                <div class="h-px w-16 bg-gold-light"></div>
                <span class="ornament text-2xl">✦</span>
                <div class="h-px w-16 bg-gold-light"></div>
            </div>

        </div>
    </section>

    <section id="our-couple" class="min-h-screen flex flex-col justify-center py-20 px-6" style="background-color: #f5f2eb;">
        <div class="max-w-5xl mx-auto w-full">

            <!-- Judul -->
            <div class="reveal text-center mb-14">
                <p class="font-montserrat text-warm-gray text-xs tracking-[0.3em] uppercase mb-3">
                    Yang Berbahagia
                </p>
                <h2 class="section-title text-5xl mb-4">Our Couple</h2>
                <div class="floral-divider"><span class="ornament">✦</span></div>
            </div>

            <div class="flex flex-col md:flex-row items-stretch gap-10 md:gap-16">

                <!-- MEMPELAI WANITA -->
                <div class="reveal w-full md:w-1/2 flex flex-col items-center text-center
                        rounded-3xl py-10 px-6">

                    <!-- Foto -->
                    <div class="relative mb-8" style="width: 220px; height: 280px;">
                        <img src="<?= htmlspecialchars($bride['photo']) ?>"
                            alt="Foto <?= htmlspecialchars($bride['nickname']) ?>"
                            class="w-full h-full object-cover"
                            style="border-radius: 40% 60% 40% 60% / 50% 50% 50% 50%;">
                        <div class="absolute -top-3 -right-3 w-10 h-10 rounded-full border border-sage-light opacity-60"></div>
                    </div>

                    <!-- Nama & Info -->
                    <p class="font-montserrat text-warm-gray text-xs tracking-[0.25em] uppercase mb-3">
                        Mempelai Wanita
                    </p>
                    <h3 class="font-playfair italic text-dark-brown mb-1"
                        style="font-size: clamp(1.6rem, 4vw, 2.2rem);">
                        <?= htmlspecialchars($bride['name']) ?>
                    </h3>
                    <div class="w-10 h-px bg-gold mx-auto my-4"></div>
                    <p class="font-cormorant text-warm-gray mb-2" style="font-size: 1rem;">
                        Putri kedua dari
                    </p>
                    <p class="font-montserrat text-dark-brown text-xs tracking-wide">
                        <?= htmlspecialchars($bride['father']) ?> & <?= htmlspecialchars($bride['mother']) ?>
                    </p>
                </div>

                <!-- ORNAMEN TENGAH desktop -->
                <div class="hidden md:flex flex-col items-center justify-center gap-3 px-2">
                    <div class="w-px h-20 bg-gold-light"></div>
                    <span class="font-playfair italic text-gold text-3xl">&</span>
                    <div class="w-px h-20 bg-gold-light"></div>
                </div>
                <!-- Mobile divider -->
                <div class="flex md:hidden w-full items-center justify-center gap-4">
                    <div class="h-px flex-1 bg-gold-light"></div>
                    <span class="font-playfair italic text-gold text-3xl">&</span>
                    <div class="h-px flex-1 bg-gold-light"></div>
                </div>

                <!-- MEMPELAI PRIA -->
                <div class="reveal w-full md:w-1/2 flex flex-col items-center text-center
                        rounded-3xl py-10 px-6">

                    <!-- Foto -->
                    <div class="relative mb-8" style="width: 220px; height: 280px;">
                        <img src="<?= htmlspecialchars($groom['photo']) ?>"
                            alt="Foto <?= htmlspecialchars($groom['nickname']) ?>"
                            class="w-full h-full object-cover"
                            style="border-radius: 60% 40% 60% 40% / 50% 50% 50% 50%;">

                        <div class="absolute -top-3 -left-3 w-10 h-10 rounded-full border border-sage-light opacity-60"></div>
                    </div>

                    <!-- Nama & Info -->
                    <p class="font-montserrat text-warm-gray text-xs tracking-[0.25em] uppercase mb-3">
                        Mempelai Pria
                    </p>
                    <h3 class="font-playfair italic text-dark-brown mb-1"
                        style="font-size: clamp(1.6rem, 4vw, 2.2rem);">
                        <?= htmlspecialchars($groom['name']) ?>
                    </h3>
                    <div class="w-10 h-px bg-gold mx-auto my-4"></div>
                    <p class="font-cormorant text-warm-gray mb-2" style="font-size: 1rem;">
                        Putra ketiga dari
                    </p>
                    <p class="font-montserrat text-dark-brown text-xs tracking-wide">
                        <?= htmlspecialchars($groom['father']) ?> & <?= htmlspecialchars($groom['mother']) ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="wedding-day" class="min-h-screen flex flex-col justify-center py-20 px-6" style="background-color: #f0ebe0;">
        <div class="max-w-5xl mx-auto w-full">

            <!-- Judul -->
            <div class="reveal text-center mb-12">
                <p class="font-montserrat text-warm-gray text-xs tracking-[0.3em] uppercase mb-3">Menuju Hari Bahagia</p>
                <h2 class="section-title text-5xl mb-4">Save the Date</h2>
                <div class="floral-divider"><span class="ornament">✦</span></div>
            </div>

            <!-- Akad | Resepsi -->
            <div class="flex flex-col md:flex-row items-stretch gap-0 md:divide-x divide-gold-light mb-12">

                <!-- Akad -->
                <div class="reveal w-full md:w-1/2 text-center px-8 py-8">
                    <div class="text-3xl mb-4">🕌</div>
                    <h2 class="section-title text-4xl mb-2">Akad Nikah</h2>
                    <div class="floral-divider"><span class="ornament">✦</span></div>
                    <div class="space-y-2">
                        <p class="font-playfair italic text-dark-brown text-lg"><?= htmlspecialchars($wedding_date) ?></p>
                        <p class="font-montserrat text-warm-gray text-xs tracking-widest uppercase"><?= htmlspecialchars($wedding_time) ?></p>
                    </div>
                </div>

                <!-- Divider mobile -->
                <div class="block md:hidden">
                    <div class="floral-divider"><span class="ornament">✦</span></div>
                </div>

                <!-- Resepsi -->
                <div class="reveal w-full md:w-1/2 text-center px-8 py-8">
                    <div class="text-3xl mb-4">🌸</div>
                    <h2 class="section-title text-4xl mb-2">Resepsi</h2>
                    <div class="floral-divider"><span class="ornament">✦</span></div>
                    <div class="space-y-2">
                        <p class="font-playfair italic text-dark-brown text-lg"><?= htmlspecialchars($after_wedding_date) ?></p>
                        <p class="font-montserrat text-warm-gray text-xs tracking-widest uppercase"><?= htmlspecialchars($after_wedding_time) ?></p>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="reveal floral-divider mb-10"><span class="ornament">✦</span></div>

            <!-- Countdown -->
            <div class="reveal flex items-center justify-center gap-2 md:gap-8">

                <div class="flex flex-col items-center">
                    <div class="flex items-center justify-center border border-gold-light rounded-2xl bg-white/60"
                        style="width: clamp(70px, 18vw, 110px); height: clamp(70px, 18vw, 110px);">
                        <span id="countdown-days" class="font-montserrat text-dark-brown"
                            style="font-size: clamp(1.8rem, 6vw, 3.5rem); line-height: 1;">00</span>
                    </div>
                    <p class="font-montserrat text-warm-gray text-xs tracking-[0.2em] uppercase mt-3">Hari</p>
                </div>

                <span class="font-playfair text-gold-light text-3xl mb-6">:</span>

                <div class="flex flex-col items-center">
                    <div class="flex items-center justify-center border border-gold-light rounded-2xl bg-white/60"
                        style="width: clamp(70px, 18vw, 110px); height: clamp(70px, 18vw, 110px);">
                        <span id="countdown-hours" class="font-montserrat text-dark-brown"
                            style="font-size: clamp(1.8rem, 6vw, 3.5rem); line-height: 1;">00</span>
                    </div>
                    <p class="font-montserrat text-warm-gray text-xs tracking-[0.2em] uppercase mt-3">Jam</p>
                </div>

                <span class="font-playfair text-gold-light text-3xl mb-6">:</span>

                <div class="flex flex-col items-center">
                    <div class="flex items-center justify-center border border-gold-light rounded-2xl bg-white/60"
                        style="width: clamp(70px, 18vw, 110px); height: clamp(70px, 18vw, 110px);">
                        <span id="countdown-minutes" class="font-montserrat text-dark-brown"
                            style="font-size: clamp(1.8rem, 6vw, 3.5rem); line-height: 1;">00</span>
                    </div>
                    <p class="font-montserrat text-warm-gray text-xs tracking-[0.2em] uppercase mt-3">Menit</p>
                </div>

                <span class="font-playfair text-gold-light text-3xl mb-6">:</span>

                <div class="flex flex-col items-center">
                    <div class="flex items-center justify-center border border-gold-light rounded-2xl bg-white/60"
                        style="width: clamp(70px, 18vw, 110px); height: clamp(70px, 18vw, 110px);">
                        <span id="countdown-seconds" class="font-montserrat text-dark-brown"
                            style="font-size: clamp(1.8rem, 6vw, 3.5rem); line-height: 1;">00</span>
                    </div>
                    <p class="font-montserrat text-warm-gray text-xs tracking-[0.2em] uppercase mt-3">Detik</p>
                </div>
            </div>

            <!-- Pesan selesai -->
            <div id="countdown-done" class="hidden text-center mt-8">
                <p class="font-playfair italic text-dark-brown text-2xl">Hari yang dinanti telah tiba! 🎉</p>
            </div>

        </div>
    </section>

    <!-- ===========================================
     SECTION 2: Lokasi + Map
=========================================== -->
    <section id="location" class="min-h-screen flex flex-col justify-center py-20 px-6" style="background-color: #511B22;">
        <div class="max-w-5xl mx-auto w-full">

            <!-- Judul -->
            <div class="reveal text-center mb-12">
                <p class="font-montserrat text-warm-gray text-xs tracking-[0.3em] uppercase mb-3">Lokasi Acara</p>
                <h2 class="section-title text-white text-5xl mb-4">Venue</h2>
                <div class="floral-divider"><span class="ornament">✦</span></div>
                <p class="font-montserrat text-white text-xs tracking-widest uppercase mb-1 mt-2">
                    <?= htmlspecialchars($wedding_venue) ?>
                </p>
                <p class="font-montserrat text-white text-xs tracking-widest uppercase">
                    <?= htmlspecialchars($after_wedding_city) ?>
                </p>
            </div>

            <!-- Map -->
            <div class="reveal rounded-2xl overflow-hidden shadow-md mb-8 w-full" style="height: 400px;">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3667.3!2d75.8577!3d22.7196!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjLCsDQzJzEwLjYiTiA3NcKwNTEnMjcuNyJF!5e0!3m2!1sen!2sin!4v1234567890"
                    width="100%" height="400"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <div class="reveal text-center">
                <a href="https://maps.google.com" target="_blank" class="btn-outline text-white">Buka di Google Maps</a>
            </div>

        </div>
    </section>

    <section id="gallery" class="min-h-screen flex flex-col justify-center py-20 px-6" style="background-color: #f0ebe0;">
        <div class="max-w-5xl mx-auto w-full">

            <!-- Judul -->
            <div class="reveal text-center mb-12">
                <p class="font-montserrat text-warm-gray text-xs tracking-[0.3em] uppercase mb-3">Momen Berharga</p>
                <h2 class="section-title text-5xl mb-4">Our Gallery</h2>
                <div class="floral-divider"><span class="ornament">✦</span></div>
            </div>

            <!-- Grid Gallery -->
            <div class="columns-2 md:columns-3 gap-4 space-y-4">
                <?php foreach ($gallery as $i => $photo): ?>
                    <div class="reveal break-inside-avoid cursor-pointer group relative overflow-hidden rounded-2xl shadow-sm"
                        onclick="openLightbox(<?= $i ?>)">
                        <!-- DUMMY: ganti $photo['img'] dengan foto asli -->
                        <img src="<?= htmlspecialchars($photo['img']) ?>"
                            alt="<?= htmlspecialchars($photo['alt']) ?>"
                            class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                        <!-- Hover overlay -->
                        <div class="absolute inset-0 bg-dark-brown/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white text-2xl">🔍</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- LIGHTBOX -->
    <div id="lightbox" class="fixed inset-0 z-50 hidden items-center justify-center"
        style="background: rgba(0,0,0,0.9);"
        onclick="closeLightbox()">

        <!-- Tombol tutup -->
        <button class="absolute top-6 right-6 text-white text-3xl font-light hover:opacity-70 transition-opacity"
            onclick="closeLightbox()">✕</button>

        <!-- Tombol prev -->
        <button class="absolute left-4 md:left-8 text-white text-4xl font-light hover:opacity-70 transition-opacity z-10"
            onclick="event.stopPropagation(); changePhoto(-1)">‹</button>

        <!-- Gambar -->
        <img id="lightbox-img"
            src=""
            alt=""
            class="max-w-[90vw] max-h-[85vh] object-contain rounded-xl shadow-2xl"
            onclick="event.stopPropagation()">

        <!-- Tombol next -->
        <button class="absolute right-4 md:right-8 text-white text-4xl font-light hover:opacity-70 transition-opacity z-10"
            onclick="event.stopPropagation(); changePhoto(1)">›</button>

        <!-- Counter -->
        <p id="lightbox-counter"
            class="absolute bottom-6 left-1/2 -translate-x-1/2 font-montserrat text-white/60 text-xs tracking-widest uppercase">
        </p>
    </div>

    <!-- ===========================================
     FOOTER
     ↳ Ganti $images['footer_flower'] dengan foto dekorasi
=========================================== -->

    <section id="rsvp" class="min-h-screen flex flex-col justify-center py-20 px-6" style="background-color: #f5f2eb;">
        <div class="max-w-3xl mx-auto w-full">

            <!-- Judul -->
            <div class="reveal text-center mb-12">
                <p class="font-montserrat text-warm-gray text-xs tracking-[0.3em] uppercase mb-3">Konfirmasi Kehadiran</p>
                <h2 class="section-title text-5xl mb-4">RSVP</h2>
                <div class="floral-divider"><span class="ornament">✦</span></div>
            </div>

            <!-- Notifikasi sukses -->
            <?php if ($rsvp_success): ?>
                <div class="reveal mb-8 text-center py-6 px-8 rounded-2xl border border-sage-light bg-white/60">
                    <p class="text-3xl mb-2">🎉</p>
                    <p class="font-playfair italic text-dark-brown text-xl mb-1">Terima kasih!</p>
                    <p class="font-montserrat text-warm-gray text-xs tracking-wide">
                        Konfirmasi kehadiran Anda telah kami terima.
                    </p>
                </div>
            <?php endif; ?>

            <!-- Notifikasi error -->
            <?php if (!empty($rsvp_error)): ?>
                <div class="reveal mb-8 py-4 px-6 rounded-2xl border border-red-200 bg-red-50 text-center">
                    <p class="font-montserrat text-red-500 text-xs"><?= htmlspecialchars($rsvp_error) ?></p>
                </div>
            <?php endif; ?>

            <!-- Form RSVP -->
            <div class="reveal bg-white/60 backdrop-blur border border-gold-light/50 rounded-3xl p-8 md:p-10 mb-12 shadow-sm">
                <form method="POST" action="#rsvp">

                    <!-- Nama -->
                    <div class="mb-6">
                        <label class="block font-montserrat text-warm-gray text-xs tracking-[0.2em] uppercase mb-2">
                            Nama Lengkap <span class="text-red-400">*</span>
                        </label>
                        <input type="text"
                            name="nama"
                            placeholder="Masukkan nama Anda"
                            value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                            class="w-full px-4 py-3 rounded-xl border border-gold-light/70 bg-white/80 font-cormorant text-dark-brown placeholder-warm-gray/50 focus:outline-none focus:border-sage transition-colors"
                            style="font-size: 1rem;">
                    </div>

                    <!-- Jumlah Tamu -->
                    <div class="mb-6">
                        <label class="block font-montserrat text-warm-gray text-xs tracking-[0.2em] uppercase mb-2">
                            Jumlah Tamu
                        </label>
                        <select name="jumlah_tamu"
                            class="w-full px-4 py-3 rounded-xl border border-gold-light/70 bg-white/80 font-cormorant text-dark-brown focus:outline-none focus:border-sage transition-colors"
                            style="font-size: 1rem;">
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                                <option value="<?= $i ?>" <?= (($_POST['jumlah_tamu'] ?? 1) == $i) ? 'selected' : '' ?>>
                                    <?= $i ?> orang
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <!-- Kehadiran -->
                    <div class="mb-6">
                        <label class="block font-montserrat text-warm-gray text-xs tracking-[0.2em] uppercase mb-3">
                            Konfirmasi Kehadiran <span class="text-red-400">*</span>
                        </label>
                        <div class="flex gap-4">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="kehadiran" value="hadir"
                                    class="hidden peer"
                                    <?= (($_POST['kehadiran'] ?? '') === 'hadir') ? 'checked' : '' ?>>
                                <div class="text-center py-3 px-4 rounded-xl border border-gold-light/70 bg-white/80
                                        peer-checked:border-sage peer-checked:bg-sage/10
                                        font-montserrat text-xs tracking-wide uppercase text-warm-gray
                                        peer-checked:text-sage transition-all cursor-pointer hover:border-sage/50">
                                    ✓ &nbsp;Hadir
                                </div>
                            </label>
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="kehadiran" value="tidak_hadir"
                                    class="hidden peer"
                                    <?= (($_POST['kehadiran'] ?? '') === 'tidak_hadir') ? 'checked' : '' ?>>
                                <div class="text-center py-3 px-4 rounded-xl border border-gold-light/70 bg-white/80
                                        peer-checked:border-red-300 peer-checked:bg-red-50
                                        font-montserrat text-xs tracking-wide uppercase text-warm-gray
                                        peer-checked:text-red-400 transition-all cursor-pointer hover:border-red-200">
                                    ✕ &nbsp;Tidak Hadir
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Pesan / Ucapan -->
                    <div class="mb-8">
                        <label class="block font-montserrat text-warm-gray text-xs tracking-[0.2em] uppercase mb-2">
                            Ucapan & Doa
                        </label>
                        <textarea name="pesan"
                            rows="3"
                            placeholder="Tuliskan ucapan dan doa untuk kedua mempelai..."
                            class="w-full px-4 py-3 rounded-xl border border-gold-light/70 bg-white/80 font-cormorant text-dark-brown placeholder-warm-gray/50 focus:outline-none focus:border-sage transition-colors resize-none"
                            style="font-size: 1rem;"><?= htmlspecialchars($_POST['pesan'] ?? '') ?></textarea>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        name="rsvp_submit"
                        class="w-full btn-primary py-4 text-sm">
                        Kirim Konfirmasi
                    </button>

                </form>
            </div>

            <!-- Statistik -->
            <?php if (!empty($rsvp_list)): ?>
                <div class="reveal grid grid-cols-2 gap-4 mb-10">
                    <div class="text-center py-6 px-4 rounded-2xl border border-gold-light/50 bg-white/60">
                        <p class="font-playfair italic text-dark-brown text-4xl mb-1"><?= $total_hadir ?></p>
                        <p class="font-montserrat text-warm-gray text-xs tracking-widest uppercase">Tamu Hadir</p>
                    </div>
                    <div class="text-center py-6 px-4 rounded-2xl border border-gold-light/50 bg-white/60">
                        <p class="font-playfair italic text-dark-brown text-4xl mb-1"><?= $total_tidak ?></p>
                        <p class="font-montserrat text-warm-gray text-xs tracking-widest uppercase">Tidak Hadir</p>
                    </div>
                </div>

                <!-- List Ucapan -->
                <div class="reveal">
                    <h3 class="font-playfair italic text-dark-brown text-2xl text-center mb-6">Ucapan & Doa 💌</h3>
                    <div class="space-y-4 max-h-96 overflow-y-auto pr-1">
                        <?php foreach ($rsvp_list as $rsvp): ?>
                            <?php if (!empty($rsvp['pesan'])): ?>
                                <div class="bg-white/60 border border-gold-light/40 rounded-2xl px-6 py-5">
                                    <div class="flex items-center justify-between mb-2">
                                        <p class="font-playfair italic text-dark-brown text-base"><?= htmlspecialchars($rsvp['nama']) ?></p>
                                        <span class="font-montserrat text-xs px-3 py-1 rounded-full <?= $rsvp['kehadiran'] === 'hadir' ? 'bg-sage/10 text-sage' : 'bg-red-50 text-red-400' ?>">
                                            <?= $rsvp['kehadiran'] === 'hadir' ? '✓ Hadir' : '✕ Tidak Hadir' ?>
                                        </span>
                                    </div>
                                    <p class="font-cormorant text-warm-gray italic" style="font-size: 1rem;">
                                        "<?= htmlspecialchars($rsvp['pesan']) ?>"
                                    </p>
                                    <p class="font-montserrat text-warm-gray/50 text-xs mt-2">
                                        <?= date('d M Y, H:i', strtotime($rsvp['created_at'])) ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <section class="min-h-screen flex flex-col justify-center py-20 px-6" style="background-color: #f0ebe0;">
        <div class="max-w-3xl mx-auto w-full">

            <!-- Judul -->
            <div class="reveal text-center mb-12">
                <p class="font-montserrat text-warm-gray text-xs tracking-[0.3em] uppercase mb-3">
                    Turut Berbagi Kebahagiaan
                </p>
                <h2 class="section-title text-5xl mb-4">Wedding Gift</h2>
                <div class="floral-divider"><span class="ornament">✦</span></div>
                <p class="font-cormorant text-warm-gray mt-2 max-w-md mx-auto" style="font-size: 1rem;">
                    Doa restu Anda adalah hadiah terindah bagi kami. Namun jika Anda ingin memberikan tanda kasih, kami dengan rendah hati menerima melalui:
                </p>
            </div>

            <!-- Tab: Transfer / Kirim Hadiah -->
            <div class="reveal flex rounded-full border border-gold-light overflow-hidden mb-10 max-w-xs mx-auto">
                <button onclick="switchTab('transfer')" id="tab-transfer"
                    class="flex-1 py-2 font-montserrat text-xs tracking-widest uppercase transition-all duration-300 bg-sage text-white">
                    Transfer
                </button>
                <button onclick="switchTab('hadiah')" id="tab-hadiah"
                    class="flex-1 py-2 font-montserrat text-xs tracking-widest uppercase transition-all duration-300 text-warm-gray">
                    Kirim Hadiah
                </button>
            </div>

            <!-- PANEL: Transfer -->
            <div id="panel-transfer">
                <div class="space-y-4">
                    <?php foreach ($rekening as $rek): ?>
                        <div class="reveal bg-white/60 border border-gold-light/50 rounded-2xl px-8 py-6 shadow-sm">
                            <div class="flex items-center justify-between mb-4">
                                <!-- Logo bank -->
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-white border border-gold-light/30 flex items-center justify-center overflow-hidden">
                                        <!-- DUMMY: ganti dengan logo bank Anda -->
                                        <img src="<?= htmlspecialchars($rek['logo']) ?>"
                                            alt="<?= htmlspecialchars($rek['bank']) ?>"
                                            class="w-full h-full object-contain p-1"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                        <span style="display:none;" class="font-montserrat text-dark-brown text-xs font-bold">
                                            <?= htmlspecialchars($rek['bank']) ?>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="font-montserrat text-dark-brown text-xs font-medium tracking-widest uppercase">
                                            Bank <?= htmlspecialchars($rek['bank']) ?>
                                        </p>
                                        <p class="font-cormorant text-warm-gray" style="font-size: 0.9rem;">
                                            a.n <?= htmlspecialchars($rek['nama']) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Nomor rekening -->
                            <div class="flex items-center justify-between bg-cream rounded-xl px-4 py-3 border border-gold-light/30">
                                <span id="rek-<?= $loop = isset($loop) ? $loop + 1 : 0 ?>"
                                    class="font-playfair text-dark-brown tracking-widest text-lg">
                                    <?= htmlspecialchars($rek['nomor']) ?>
                                </span>
                                <button onclick="copyRekening('<?= htmlspecialchars($rek['nomor']) ?>', this)"
                                    class="font-montserrat text-sage text-xs tracking-widest uppercase hover:text-dark-brown transition-colors ml-4 flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    <span>Salin</span>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- PANEL: Kirim Hadiah -->
            <div id="panel-hadiah" class="hidden">
                <div class="reveal bg-white/60 border border-gold-light/50 rounded-2xl px-8 py-8 shadow-sm text-center">
                    <div class="text-5xl mb-4">📦</div>
                    <h3 class="font-playfair italic text-dark-brown text-2xl mb-2">Kirim ke Alamat</h3>
                    <div class="w-10 h-px bg-gold mx-auto my-4"></div>
                    <p class="font-cormorant text-warm-gray mb-4" style="font-size: 1.1rem;">
                        <?= htmlspecialchars($alamat_hadiah) ?>
                    </p>
                    <button onclick="copyAlamat()"
                        class="btn-outline inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        Salin Alamat
                    </button>
                    <p id="copy-alamat-msg" class="hidden font-montserrat text-sage text-xs mt-3 tracking-wide">
                        ✓ Alamat berhasil disalin!
                    </p>
                </div>
            </div>

            <!-- Ornamen bawah -->
            <div class="reveal flex items-center justify-center gap-3 mt-12">
                <div class="h-px w-16 bg-gold-light"></div>
                <span class="ornament text-xl">✦</span>
                <div class="h-px w-16 bg-gold-light"></div>
            </div>
            <p class="reveal font-cormorant italic text-warm-gray text-center mt-4" style="font-size: 1rem;">
                Terima kasih atas perhatian dan kasih sayang Anda 🤍
            </p>

        </div>
    </section>


    <footer class="py-16 px-6 text-center" style="background-color: #511B22;">
        <div class="max-w-2xl mx-auto">

            <p class="font-montserrat text-warm-gray text-xs tracking-widest uppercase mb-2">
                We can't wait to celebrate with you
            </p>
            <p class="font-montserrat text-warm-gray text-xs tracking-widest uppercase mb-8">
                <?= htmlspecialchars($wedding_date) ?> — <?= htmlspecialchars($after_wedding_city) ?>
            </p>

            <h2 class="section-title text-white text-4xl md:text-5xl mb-6">
                <?= htmlspecialchars($couple_name) ?>
            </h2>

            <div class="floral-divider"><span class="ornament">✦</span></div>

            <p class="font-montserrat text-warm-gray text-xs mt-4">
                &copy; <?= date('Y') ?> <?= htmlspecialchars($couple_name) ?> — With Love
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) e.target.classList.add('visible');
            });
        }, {
            threshold: 0.1
        });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                e.preventDefault();
                const t = document.querySelector(a.getAttribute('href'));
                if (t) t.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });

        const photos = <?= json_encode(array_column($gallery, 'img')) ?>;
        let current = 0;

        function openLightbox(index) {
            current = index;
            updateLightbox();
            const lb = document.getElementById('lightbox');
            lb.classList.remove('hidden');
            lb.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            const lb = document.getElementById('lightbox');
            lb.classList.add('hidden');
            lb.classList.remove('flex');
            document.body.style.overflow = '';
        }

        function changePhoto(dir) {
            current = (current + dir + photos.length) % photos.length;
            updateLightbox();
        }

        function updateLightbox() {
            document.getElementById('lightbox-img').src = photos[current];
            document.getElementById('lightbox-counter').textContent = (current + 1) + ' / ' + photos.length;
        }

        // Navigasi keyboard
        document.addEventListener('keydown', function(e) {
            if (document.getElementById('lightbox').classList.contains('flex')) {
                if (e.key === 'ArrowRight') changePhoto(1);
                if (e.key === 'ArrowLeft') changePhoto(-1);
                if (e.key === 'Escape') closeLightbox();
            }
        });

        function switchTab(tab) {
            const panelTransfer = document.getElementById('panel-transfer');
            const panelHadiah = document.getElementById('panel-hadiah');
            const tabTransfer = document.getElementById('tab-transfer');
            const tabHadiah = document.getElementById('tab-hadiah');

            if (tab === 'transfer') {
                panelTransfer.classList.remove('hidden');
                panelHadiah.classList.add('hidden');
                tabTransfer.classList.add('bg-sage', 'text-white');
                tabTransfer.classList.remove('text-warm-gray');
                tabHadiah.classList.remove('bg-sage', 'text-white');
                tabHadiah.classList.add('text-warm-gray');
            } else {
                panelHadiah.classList.remove('hidden');
                panelTransfer.classList.add('hidden');
                tabHadiah.classList.add('bg-sage', 'text-white');
                tabHadiah.classList.remove('text-warm-gray');
                tabTransfer.classList.remove('bg-sage', 'text-white');
                tabTransfer.classList.add('text-warm-gray');
            }
        }

        // Salin nomor rekening
        function copyRekening(nomor, btn) {
            navigator.clipboard.writeText(nomor).then(() => {
                const span = btn.querySelector('span');
                span.textContent = '✓ Tersalin!';
                btn.classList.add('text-dark-brown');
                setTimeout(() => {
                    span.textContent = 'Salin';
                    btn.classList.remove('text-dark-brown');
                }, 2000);
            });
        }

        // Salin alamat
        function copyAlamat() {
            const alamat = <?= json_encode($alamat_hadiah) ?>;
            navigator.clipboard.writeText(alamat).then(() => {
                const msg = document.getElementById('copy-alamat-msg');
                msg.classList.remove('hidden');
                setTimeout(() => msg.classList.add('hidden'), 2000);
            });
        }
    </script>
</body>

</html>