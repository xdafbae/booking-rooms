<?php
// Komponen modal feedback (sukses/gagal)
?>
<div class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative bg-white rounded-xl shadow-lg w-[420px] p-6">
        <?php
        // Props sederhana via variables dari include
        $type = $type ?? 'success';
        $title = $title ?? 'Berhasil';
        $message = $message ?? 'Aksi berhasil dilakukan.';
        $buttonText = $buttonText ?? 'Kembali ke dashboard';
        $buttonHref = $buttonHref ?? '#';
        $accentClasses = $type === 'error' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600';
        ?>
        <div class="mx-auto mb-4 h-16 w-16 rounded-full flex items-center justify-center {{ $accentClasses }}">
            <span class="text-2xl">✓</span>
        </div>

        <h2 class="text-center text-xl font-semibold mb-2">{{ $title }}</h2>
        <p class="text-center text-gray-600 mb-4">{{ $message }}</p>

        <a href="{{ $buttonHref }}" class="mt-4 block w-full btn-primary text-center">
            {{ $buttonText }}
        </a>
    </div>
</div>