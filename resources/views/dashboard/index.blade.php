<x-layouts.app>
  <section class="container max-w-7xl mx-auto px-4 py-8">
    <h1 class="font-heading text-2xl mb-4">My Bookings</h1>
    <div class="flex gap-2 mb-6">
      <a class="btn-secondary">Upcoming</a>
      <a class="btn-secondary">Past</a>
      <a class="btn-secondary">Cancelled</a>
    </div>

    <div class="space-y-4">
      @for ($i = 0; $i < 3; $i++)
        <x-card>
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
              <div class="font-medium">12 Jan 2025 - 14 Jan 2025</div>
              <div class="text-sm text-gray-600">Deluxe Room • 2 tamu</div>
            </div>
            <div class="flex items-center gap-2">
              <x-badge color="yellow">Pending</x-badge>
              <a class="btn-secondary">Upload Bukti</a>
              <a class="btn-primary">Download Invoice</a>
              <a class="text-red-600">Cancel</a>
            </div>
          </div>
        </x-card>
      @endfor
    </div>
  </section>
</x-layouts.app>