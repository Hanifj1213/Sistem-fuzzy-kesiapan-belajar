<div id="formContainer" class="max-w-2xl mx-auto bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-200 sm:my-4">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Mulai Penilaian Baru</h2>
        <p class="text-gray-500 text-sm mt-1">Lengkapi form di bawah ini sesuai dengan kondisi Anda sebenarnya untuk mendapatkan hasil evaluasi yang akurat.</p>
    </div>

    <div id="errorBox" class="hidden bg-red-50 text-red-700 p-4 rounded-lg mb-6 border border-red-200 text-sm">
        <strong>Error:</strong> <span id="errorText"></span>
    </div>

    <form id="assessmentForm" class="space-y-2">
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Mahasiswa</label>
            <input id="name" type="text" required class="w-full px-4 py-2 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Masukkan nama Anda" />
        </div>

        <?php
        $sliders = [
            ['studyHours', 'Lama Belajar (Jam per Hari)', 0, 8, 0.5, 4, 'Waktu efektif belajar Anda rata-rata dalam sehari menjelang ujian.'],
            ['materialUnderstanding', 'Pemahaman Materi (%)', 0, 100, 1, 50, ''],
            ['sleepQuality', 'Kualitas Tidur (%)', 0, 100, 1, 50, ''],
            ['stressLevel', 'Tingkat Stres (%)', 0, 100, 1, 50, ''],
            ['masteredMaterial', 'Materi yang Dikuasai (%)', 0, 100, 1, 50, ''],
        ];
        ?>

        <?php foreach ($sliders as [$id, $label, $min, $max, $step, $value, $helper]): ?>
            <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                    <label for="<?= $id ?>" class="block text-sm font-medium text-gray-700"><?= htmlspecialchars($label) ?></label>
                    <span id="<?= $id ?>Value" class="text-sm font-bold text-blue-600"><?= $value ?></span>
                </div>
                <input
                    id="<?= $id ?>"
                    type="range"
                    min="<?= $min ?>"
                    max="<?= $max ?>"
                    step="<?= $step ?>"
                    value="<?= $value ?>"
                    class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600"
                />
                <?php if ($helper): ?>
                    <p class="mt-1 text-xs text-gray-500"><?= htmlspecialchars($helper) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="pt-6">
            <button id="submitBtn" type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl shadow focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 disabled:opacity-50 transition-all">
                Hitung Kesiapan Ujian
            </button>
        </div>
    </form>
</div>

<div id="resultContainer" class="hidden max-w-4xl mx-auto space-y-8">
    <div class="text-center">
        <h2 class="text-3xl font-bold text-gray-900">Hasil Penilaian: <span id="resName"></span></h2>
        <p class="text-gray-500 mt-2">Dihitung menggunakan metode Fuzzy Mamdani</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <div id="resultCard" class="rounded-xl p-6 border shadow-sm text-center">
                <h3 class="text-lg font-medium opacity-80 mb-2 uppercase tracking-wide text-xs">Skor Kesiapan Anda</h3>
                <div id="scoreText" class="text-6xl font-black mb-4 drop-shadow-sm"></div>
                <div id="categoryText" class="inline-block px-4 py-1.5 rounded-full bg-white bg-opacity-50 font-bold text-lg shadow-sm border border-black border-opacity-5"></div>
            </div>
        </div>
        
        <div class="md:col-span-2">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 h-64 flex justify-center items-center">
                <canvas id="radarChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="border border-blue-200 bg-blue-50 rounded-xl p-6 mt-6 shadow-sm">
        <div class="flex items-center gap-3 mb-3">
            <div class="bg-blue-100 p-2 rounded-full text-blue-600">
                <i data-lucide="lightbulb" class="w-5 h-5"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800">Rekomendasi Belajar</h3>
        </div>
        <p id="recommendationText" class="text-gray-700 leading-relaxed text-sm md:text-base border-l-4 border-blue-400 pl-4 py-1"></p>
    </div>

    <div class="flex flex-wrap justify-center gap-4 mt-8 pt-6 border-t border-gray-200">
        <button id="resetBtn" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-medium transition-colors">
            Ukur Lagi
        </button>
        <a href="<?= $basePath ?>/history" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium shadow-sm transition-colors">
            Lihat Riwayat
        </a>
    </div>
</div>

<script>
(() => {
    const basePath = <?= json_encode($basePath) ?>;
    const apiBase = `${basePath}/api`;

    const form = document.getElementById('assessmentForm');
    const formContainer = document.getElementById('formContainer');
    const resultContainer = document.getElementById('resultContainer');
    
    const errorBox = document.getElementById('errorBox');
    const errorText = document.getElementById('errorText');
    const submitBtn = document.getElementById('submitBtn');
    const resetBtn = document.getElementById('resetBtn');

    const fields = ['studyHours', 'materialUnderstanding', 'sleepQuality', 'stressLevel', 'masteredMaterial'];
    
    fields.forEach((id) => {
        const slider = document.getElementById(id);
        const out = document.getElementById(`${id}Value`);
        slider.addEventListener('input', () => { out.textContent = slider.value; });
    });

    let radarChartInstance;

    const getCategoryClass = (category) => {
        if (category === "Tidak Siap") {
            return "bg-red-50 text-red-700 border-red-200";
        } else if (category === "Cukup Siap") {
            return "bg-yellow-50 text-yellow-700 border-yellow-200";
        } else if (category === "Siap") {
            return "bg-blue-50 text-blue-700 border-blue-200";
        } else if (category === "Sangat Siap") {
            return "bg-green-50 text-green-700 border-green-200";
        }
        return "bg-gray-100 text-gray-800 border-gray-200";
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.classList.add('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sedang Menghitung...';

        const payload = {
            name: document.getElementById('name').value,
            studyHours: Number(document.getElementById('studyHours').value),
            materialUnderstanding: Number(document.getElementById('materialUnderstanding').value),
            sleepQuality: Number(document.getElementById('sleepQuality').value),
            stressLevel: Number(document.getElementById('stressLevel').value),
            masteredMaterial: Number(document.getElementById('masteredMaterial').value),
        };

        try {
            const response = await fetch(`${apiBase}/assessments`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });

            const json = await response.json();

            if (!response.ok) {
                throw new Error(json.errors ? json.errors.join(', ') : (json.message || 'Terjadi kesalahan'));
            }

            const data = json.data;
            
            document.getElementById('resName').textContent = data.name;
            document.getElementById('scoreText').textContent = data.readinessScore;
            document.getElementById('categoryText').textContent = data.readinessCategory;
            document.getElementById('recommendationText').textContent = data.recommendation;

            const categoryCard = document.getElementById('resultCard');
            categoryCard.className = `rounded-xl p-6 border shadow-sm text-center ${getCategoryClass(data.readinessCategory)}`;

            const chartData = [
                payload.materialUnderstanding,
                payload.sleepQuality,
                payload.stressLevel,
                payload.masteredMaterial,
                payload.studyHours * 12.5,
            ];

            if (radarChartInstance) radarChartInstance.destroy();
            radarChartInstance = new Chart(document.getElementById('radarChart'), {
                type: 'radar',
                data: {
                    labels: ['Pemahaman Materi', 'Kualitas Tidur', 'Tingkat Stres', 'Materi Dikuasai', 'Lama Belajar (x12.5)'],
                    datasets: [{
                        label: data.name,
                        data: chartData,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.4)',
                        borderWidth: 2,
                        pointRadius: 0,
                        pointHoverRadius: 0
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: { 
                        r: { 
                            min: 0, 
                            max: 100, 
                            ticks: { 
                                stepSize: 25,
                                font: {
                                    size: 10
                                },
                                color: '#666'
                            },
                            pointLabels: {
                                font: {
                                    size: 10
                                },
                                color: '#666'
                            }
                        } 
                    } 
                },
            });

            formContainer.classList.add('hidden');
            resultContainer.classList.remove('hidden');
            lucide.createIcons();
            window.scrollTo({ top: 0, behavior: 'smooth' });

        } catch (error) {
            errorText.textContent = error.message.includes('Failed to fetch')
                ? 'Server backend PHP belum berjalan. Pastikan Apache XAMPP aktif.'
                : error.message;
            errorBox.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Hitung Kesiapan Ujian';
        }
    });

    resetBtn.addEventListener('click', () => {
        resultContainer.classList.add('hidden');
        formContainer.classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
})();
</script>
