<x-layouts.app>
  <section class="container max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
      <div class="mb-6">
        <div class="flex items-center">
          <div class="flex-1">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-full bg-brand-primary text-white flex items-center justify-center">1</div>
              <span>Pilih Tanggal & Kamar</span>
            </div>
          </div>
          <div class="w-24 h-1 bg-brand-accent mx-2"></div>
          <div class="flex-1">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-700 flex items-center justify-center">2</div>
              <span>Data Tamu</span>
            </div>
          </div>
          <div class="w-24 h-1 bg-gray-200 mx-2"></div>
          <div class="flex-1">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-700 flex items-center justify-center">3</div>
              <span>Pembayaran</span>
            </div>
          </div>
          <div class="w-24 h-1 bg-gray-200 mx-2"></div>
          <div class="flex-1">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-700 flex items-center justify-center">4</div>
              <span>Konfirmasi</span>
            </div>
          </div>
        </div>
        <div class="mt-4 h-1 bg-brand-accent" style="width: 25%"></div>
      </div>

      <x-card>
        <h3 class="font-heading text-lg mb-3">Step 1: Pilih Tanggal & Kamar</h3>
        <div class="grid grid-cols-2 gap-3">
          <input type="date" class="border rounded-lg p-2" placeholder="Check-in">
          <input type="date" class="border rounded-lg p-2" placeholder="Check-out">
          <select class="border rounded-lg p-2 col-span-2">
            <option>Pilih Kamar</option>
            <option>Deluxe Room</option>
            <option>Suite</option>
          </select>
          <x-button class="col-span-2">Lanjut</x-button>
        </div>
      </x-card>
    </div>

    <aside class="lg:sticky lg:top-6 h-fit">
      <x-card>
        <h3 class="font-heading text-lg mb-3">Ringkasan Booking</h3>
        <ul class="text-sm text-gray-700 space-y-2">
          <li>Tanggal: 12 Jan - 14 Jan</li>
          <li>Kamar: Deluxe Room</li>
          <li>Tamu: 2 orang</li>
          <li>Total: Rp 900.000</li>
        </ul>
      </x-card>
    </aside>
  </section>
</x-layouts.app>