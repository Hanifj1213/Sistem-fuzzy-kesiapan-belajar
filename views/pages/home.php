<div class="space-y-12 py-8">
    <section class="text-center space-y-6 max-w-3xl mx-auto">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight">
            Sistem Fuzzy Kesiapan Belajar Mahasiswa
        </h1>
        <p class="text-lg text-gray-600 leading-relaxed md:px-10">
            Ukur tingkat kesiapan Anda dalam menghadapi ujian menggunakan metode
            <span class="font-semibold text-blue-600">Fuzzy Mamdani</span>. Dapatkan evaluasi objektif dan rekomendasi spesifik untuk memaksimalkan hasil belajar Anda.
        </p>
        <div class="pt-4 flex justify-center">
            <a href="<?= $basePath ?>/assessment" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:shadow-xl transition-all hover:-translate-y-0.5">
                Mulai Penilaian <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
        </div>
    </section>

    <div class="border-t border-gray-200"></div>

    <section>
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-10">5 Faktor Penilaian</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 max-w-5xl mx-auto">
            <?php
            $factors = [
                ['icon' => 'clock', 'iconColor' => 'text-indigo-500', 'title' => 'Lama Belajar', 'desc' => 'Durasi belajar efektif dalam hitungan jam per hari.'],
                ['icon' => 'book', 'iconColor' => 'text-blue-500', 'title' => 'Pemahaman Materi', 'desc' => 'Seberapa dalam Anda memahami materi yang dipelajari (0-100).'],
                ['icon' => 'moon', 'iconColor' => 'text-purple-500', 'title' => 'Kualitas Tidur', 'desc' => 'Kecukupan dan kualitas istirahat Anda (0-100).'],
                ['icon' => 'activity', 'iconColor' => 'text-red-500', 'title' => 'Tingkat Stres', 'desc' => 'Level stres yang sedang Anda alami menjelang ujian (0-100).'],
                ['icon' => 'check-circle', 'iconColor' => 'text-green-500', 'title' => 'Materi Dikuasai', 'desc' => 'Persentase materi ujian yang sudah Anda kuasai dengan baik (0-100).'],
            ];
            ?>

            <?php foreach ($factors as $f): ?>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="bg-gray-50 w-12 h-12 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="<?= $f['icon'] ?>" class="w-6 h-6 <?= $f['iconColor'] ?>"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2"><?= htmlspecialchars($f['title']) ?></h3>
                    <p class="text-gray-600 text-sm"><?= htmlspecialchars($f['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>
