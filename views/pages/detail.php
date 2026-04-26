<?php $assessmentId = $assessmentId ?? null; ?>

<div id="loadingState" class="flex justify-center items-center py-32">
    <i data-lucide="loader-2" class="w-10 h-10 animate-spin text-blue-500"></i>
</div>

<div id="errorState" class="hidden text-center py-20">
    <div class="bg-red-50 text-red-700 p-4 rounded-lg inline-block border border-red-200 mb-4" id="errorMsg"></div>
    <div>
        <a href="<?= $basePath ?>/history" class="text-blue-600 hover:underline inline-flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Riwayat
        </a>
    </div>
</div>

<div id="detailState" class="hidden max-w-4xl mx-auto space-y-8 animate-fade-in-up">
    <div class="flex items-center gap-4 border-b border-gray-200 pb-4">
        <a href="<?= $basePath ?>/history" class="p-2 hover:bg-gray-100 rounded-full transition-colors text-gray-500">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Detail Evaluasi: <span id="studentName"></span></h2>
            <div class="flex items-center gap-2 text-sm text-gray-500 mt-1">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                <span id="dateDisplay"></span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1 space-y-6">
            <div id="resultCard" class="rounded-xl p-6 border shadow-sm text-center">
                <h3 class="text-lg font-medium opacity-80 mb-2 uppercase tracking-wide text-xs">Skor Kesiapan Anda</h3>
                <div id="scoreText" class="text-6xl font-black mb-4 drop-shadow-sm"></div>
                <div id="categoryText" class="inline-block px-4 py-1.5 rounded-full bg-white bg-opacity-50 font-bold text-lg shadow-sm border border-black border-opacity-5"></div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                <h3 class="font-bold text-gray-800 mb-4 pb-2 border-b">Detail Input Asli</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex justify-between"><span class="text-gray-500">Lama Belajar</span> <span class="font-semibold" id="inpStudy"></span></li>
                    <li class="flex justify-between"><span class="text-gray-500">Pemahaman</span> <span class="font-semibold" id="inpMaterial"></span></li>
                    <li class="flex justify-between"><span class="text-gray-500">Kualitas Tidur</span> <span class="font-semibold" id="inpSleep"></span></li>
                    <li class="flex justify-between"><span class="text-gray-500">Tingkat Stres</span> <span class="font-semibold" id="inpStress"></span></li>
                    <li class="flex justify-between"><span class="text-gray-500">Materi Dikuasai</span> <span class="font-semibold" id="inpMastered"></span></li>
                </ul>
            </div>
        </div>

        <div class="md:col-span-2 space-y-6">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 h-[320px] flex flex-col">
                <h3 class="font-bold text-gray-800 mb-4 flex-none">Grafik Input</h3>
                <div class="flex-grow w-full relative">
                    <canvas id="barChart"></canvas>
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
        </div>
    </div>
</div>

<script>
(() => {
    const basePath = <?= json_encode($basePath) ?>;
    const apiBase = `${basePath}/api`;
    const id = <?= json_encode((int) $assessmentId) ?>;

    const loadingState = document.getElementById("loadingState");
    const errorState = document.getElementById("errorState");
    const detailState = document.getElementById("detailState");
    const errorMsg = document.getElementById("errorMsg");

    const getCategoryClass = (category) => {
        if (category === "Tidak Siap") return "bg-red-50 text-red-700 border-red-200";
        if (category === "Cukup Siap") return "bg-yellow-50 text-yellow-700 border-yellow-200";
        if (category === "Siap") return "bg-blue-50 text-blue-700 border-blue-200";
        if (category === "Sangat Siap") return "bg-green-50 text-green-700 border-green-200";
        return "bg-gray-100 text-gray-800 border-gray-200";
    };

    async function loadDetail() {
        try {
            const response = await fetch(`${apiBase}/assessments/${id}`);
            const json = await response.json();
            if (!response.ok) throw new Error(json.message || "Gagal memuat detail assessment.");

            const data = json.data;

            document.getElementById("studentName").textContent = data.name;
            const dateObj = new Date(data.createdAt);
            document.getElementById("dateDisplay").textContent = dateObj.toLocaleDateString("id-ID", {
                weekday: "long", year: "numeric", month: "long", day: "numeric",
                hour: "2-digit", minute: "2-digit"
            });

            document.getElementById("scoreText").textContent = data.readinessScore;
            document.getElementById("categoryText").textContent = data.readinessCategory;
            document.getElementById("recommendationText").textContent = data.recommendation;

            const categoryCard = document.getElementById("resultCard");
            categoryCard.className = `rounded-xl p-6 border shadow-sm text-center ${getCategoryClass(data.readinessCategory)}`;

            document.getElementById("inpStudy").textContent = `${data.studyHours} Jam`;
            document.getElementById("inpMaterial").textContent = `${data.materialUnderstanding} / 100`;
            document.getElementById("inpSleep").textContent = `${data.sleepQuality} / 100`;
            document.getElementById("inpStress").textContent = `${data.stressLevel} / 100`;
            document.getElementById("inpMastered").textContent = `${data.masteredMaterial} / 100`;

            const chartData = [
                data.materialUnderstanding,
                data.sleepQuality,
                data.stressLevel,
                data.masteredMaterial,
                data.studyHours * 12.5,
            ];

            new Chart(document.getElementById("barChart"), {
                type: "bar",
                data: {
                    labels: ["Pemahaman (%)", "Tidur (%)", "Stres (%)", "Dikuasai (%)", "Jam Belajar (x12.5)"],
                    datasets: [{
                        label: "",
                        data: chartData,
                        backgroundColor: "#3B82F6",
                        borderRadius: 4,
                        barPercentage: 0.6
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            min: 0, max: 100,
                            grid: { color: "#E5E7EB", borderDash: [3, 3], drawBorder: false },
                            ticks: { font: { size: 11 }, color: "#6B7280" }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { font: { size: 11 }, color: "#6B7280" }
                        }
                    }
                },
            });

            loadingState.classList.add("hidden");
            detailState.classList.remove("hidden");
            if (window.lucide) lucide.createIcons();

        } catch (error) {
            loadingState.classList.add("hidden");
            errorMsg.textContent = error.message.includes("Failed to fetch")
                ? "Server backend PHP belum berjalan. Pastikan Apache XAMPP aktif."
                : error.message;
            errorState.classList.remove("hidden");
            if (window.lucide) lucide.createIcons();
        }
    }

    loadDetail();
})();
</script>
