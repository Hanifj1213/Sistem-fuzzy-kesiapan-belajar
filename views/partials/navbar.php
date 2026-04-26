<?php
$currentPath = $currentPath ?? '/';

$navLinks = [
    ['name' => 'Home', 'path' => '/'],
    ['name' => 'Penilaian', 'path' => '/assessment'],
    ['name' => 'Riwayat', 'path' => '/history'],
];
?>
<nav x-data="{ isOpen: false }" class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
  <div class="max-w-6xl mx-auto px-4 md:px-8">
    <div class="flex justify-between h-16">
      <div class="flex items-center">
        <a href="<?= $basePath ?>/" class="flex items-center gap-2">
          <i data-lucide="book-open" class="h-6 w-6 text-blue-600"></i>
          <span class="text-xl font-bold text-gray-900 hidden sm:block">FuzzyReadiness</span>
        </a>
      </div>
      
      <div class="hidden md:flex flex-1 justify-end items-center gap-2">
        <?php foreach ($navLinks as $link): ?>
          <?php
    $isActive = $currentPath === $link['path'] || ($link['path'] !== '/' && str_starts_with($currentPath, $link['path']));
    $activeClass = $isActive ? 'text-blue-600 bg-blue-50 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50';
    ?>
          <a href="<?= $basePath . $link['path'] ?>" class="px-4 py-2 rounded-md transition-colors <?= $activeClass ?>">
            <?= htmlspecialchars($link['name']) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="flex items-center md:hidden">
        <button @click="isOpen = !isOpen" class="text-gray-500 hover:text-gray-900 focus:outline-none p-2 rounded-md hover:bg-gray-100">
          <i x-show="!isOpen" data-lucide="menu" class="h-6 w-6"></i>
          <i x-show="isOpen" data-lucide="x" class="h-6 w-6" style="display: none;"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile menu -->
  <div x-show="isOpen" class="md:hidden border-t border-gray-200 bg-white shadow-lg absolute w-full" style="display: none;">
    <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
      <?php foreach ($navLinks as $link): ?>
        <?php
        $isActive = $currentPath === $link['path'] || ($link['path'] !== '/' && str_starts_with($currentPath, $link['path']));
        $activeClass = $isActive ? 'text-blue-600 bg-blue-50 font-semibold' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50';
        ?>
        <a href="<?= $basePath . $link['path'] ?>" @click="isOpen = false" class="block px-3 py-2 rounded-md text-base font-medium <?= $activeClass ?>">
          <?= htmlspecialchars($link['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</nav>
