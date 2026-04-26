<section class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-xl font-bold">Riwayat Assessment</h2>
            <p class="text-sm text-slate-600">Data hasil penilaian yang tersimpan.</p>
        </div>
        <button id="reloadBtn" class="text-sm bg-slate-100 hover:bg-slate-200 px-3 py-2 rounded-lg">Refresh</button>
    </div>

    <div id="errorBox" class="hidden mb-4 bg-red-50 text-red-700 border border-red-200 rounded-lg p-3 text-sm"></div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b bg-slate-50">
                    <th class="p-3 text-left">No</th>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Skor</th>
                    <th class="p-3 text-left">Kategori</th>
                    <th class="p-3 text-left">Tanggal</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody id="historyBody"></tbody>
        </table>
    </div>

    <div id="emptyState" class="hidden text-center text-slate-500 py-8">Belum ada data assessment.</div>
</section>

<script>
(() => {
    const basePath = <?= json_encode($basePath) ?>;
    const apiBase = `${basePath}/api`;
    const historyBody = document.getElementById('historyBody');
    const emptyState = document.getElementById('emptyState');
    const errorBox = document.getElementById('errorBox');

    const categoryBadge = (category) => {
        if (category === 'Tidak Siap') return 'bg-red-100 text-red-700';
        if (category === 'Cukup Siap') return 'bg-yellow-100 text-yellow-700';
        if (category === 'Siap') return 'bg-blue-100 text-blue-700';
        return 'bg-green-100 text-green-700';
    };

    async function loadData() {
        errorBox.classList.add('hidden');
        historyBody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-slate-500">Loading...</td></tr>';

        try {
            const response = await fetch(`${apiBase}/assessments`);
            const json = await response.json();
            if (!response.ok) throw new Error(json.message || 'Gagal mengambil data');

            const data = json.data || [];

            if (data.length === 0) {
                historyBody.innerHTML = '';
                emptyState.classList.remove('hidden');
                return;
            }

            emptyState.classList.add('hidden');
            historyBody.innerHTML = data.map((item, index) => `
                <tr class="border-b hover:bg-slate-50">
                    <td class="p-3">${index + 1}</td>
                    <td class="p-3">${item.name}</td>
                    <td class="p-3 font-semibold">${item.readinessScore}</td>
                    <td class="p-3"><span class="px-2 py-1 rounded-full text-xs ${categoryBadge(item.readinessCategory)}">${item.readinessCategory}</span></td>
                    <td class="p-3">${new Date(item.createdAt).toLocaleString('id-ID')}</td>
                    <td class="p-3 space-x-2">
                        <a class="text-blue-700 hover:underline" href="${basePath}/detail/${item.id}">Detail</a>
                        <button class="text-red-700 hover:underline" onclick="window.deleteAssessment(${item.id})">Hapus</button>
                    </td>
                </tr>
            `).join('');
        } catch (error) {
            historyBody.innerHTML = '';
            errorBox.textContent = error.message.includes('Failed to fetch')
                ? 'Server backend PHP belum berjalan. Pastikan Apache XAMPP aktif.'
                : error.message;
            errorBox.classList.remove('hidden');
        }
    }

    window.deleteAssessment = async (id) => {
        if (!confirm('Yakin ingin menghapus data ini?')) return;

        try {
            const response = await fetch(`${apiBase}/assessments/${id}`, { method: 'DELETE' });
            const json = await response.json();
            if (!response.ok) throw new Error(json.message || 'Gagal menghapus data');
            await loadData();
        } catch (error) {
            alert(error.message);
        }
    };

    document.getElementById('reloadBtn').addEventListener('click', loadData);
    loadData();
})();
</script>
