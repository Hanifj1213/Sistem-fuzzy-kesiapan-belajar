<?php
$title = $title ?? 'Sistem Fuzzy';
$viewFile = $viewFile ?? null;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($title) ?> | Sistem Fuzzy</title>
    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js (state management ringan pengganti React state) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Chart.js (pengganti Recharts) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">
    <div id="root">
        <?php require __DIR__ . '/partials/navbar.php'; ?>

        <main class="max-w-6xl mx-auto px-4 md:px-8 py-8">
            <?php if ($viewFile): ?>
                <?php require $viewFile; ?>
            <?php endif; ?>
        </main>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
