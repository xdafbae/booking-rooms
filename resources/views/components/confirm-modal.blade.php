<?php // Modal konfirmasi generik yang fleksibel (judul, pesan, alasan, varian tombol) ?>
<div id="{{ $attributes->get('id', 'confirm-modal') }}" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/40">
    <div class="mx-auto w-[480px] rounded-xl bg-white shadow-lg p-6">
        @php
            $variant = $attributes->get('confirm-variant','red');
            $iconBg = $variant==='green' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600';
            $confirmBtn = $variant==='green' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700';
        @endphp

        <div class="mx-auto mb-4 h-16 w-16 rounded-full flex items-center justify-center {{ $iconBg }}">
            <span class="text-2xl">!</span>
        </div>

        <h2 class="text-center text-xl font-semibold mb-2">
            {{ $attributes->get('title','Konfirmasi') }}
        </h2>

        <p class="text-center text-gray-600 mb-4">
            {{ $attributes->get('question','Hapus') }}
            <span class="font-medium" data-name>item</span>?
        </p>

        @if ($attributes->get('reason'))
            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">
                    {{ $attributes->get('reason-label','Alasan penolakan (opsional)') }}
                </label>
                <textarea
                    name="reason-modal"
                    rows="3"
                    class="w-full border rounded p-2"
                    maxlength="500"
                    placeholder="Tulis alasan singkat"
                ></textarea>
            </div>
        @endif

        <div class="flex gap-3">
            <button type="button" class="flex-1 px-4 py-2 border rounded hover:bg-gray-50" data-cancel>Batal</button>
            <button type="button" class="flex-1 px-4 py-2 text-white rounded {{ $confirmBtn }}" data-confirm>
                {{ $attributes->get('confirm-text', 'Hapus') }}
            </button>
        </div>
    </div>
</div>