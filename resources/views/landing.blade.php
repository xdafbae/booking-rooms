<x-layouts.app>
  <section class="bg-brand-bg">
    <div class="container max-w-7xl mx-auto px-4 py-10 md:py-14">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        <div>
          <h1 class="font-heading text-3xl md:text-4xl mb-4 text-brand-text">
            Still haven't found your <span class="text-brand-primary">home?</span> Easy to contact us!
          </h1>
          <p class="text-gray-700 mb-6">
            Temukan kamar di lokasi dan harga yang sesuai kebutuhan Anda.
          </p>
          <a href="#contact" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-800 text-white hover:bg-gray-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 6.75l8.955 5.373a2.25 2.25 0 002.29 0l8.955-5.373M3.75 18.75h16.5a.75.75 0 00.75-.75V6a.75.75 0 00-.75-.75H3.75A.75.75 0 003 6v12a.75.75 0 00.75.75z" />
            </svg>
            Contact Us!
          </a>
        </div>

        <!-- Banner dari Unsplash -->
        <div class="relative">
          <img
            src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1280&q=80"
            alt="Hotel modern"
            class="h-64 md:h-80 w-full object-cover rounded-lg shadow-sm"
          />
        </div>
      </div>

      <!-- Tabs + Search Card (terhubung ke rooms.index) -->
      <div class="mt-6">
        <div class="inline-flex bg-white rounded-full shadow-sm px-2 py-1 gap-1">
          <button type="button" class="tab-pill-active">RENT</button>
          <button type="button" class="tab-pill">BUY</button>
          <button type="button" class="tab-pill">CO-LIVING</button>
        </div>

        <form method="GET" action="{{ route('rooms.index') }}" class="search-card mt-4">
          <!-- Check-in / Check-out -->
          <div class="search-item">
            <div class="search-label">Check-in</div>
            <input type="date" name="check_in" class="search-input" value="{{ request('check_in') }}">
          </div>
          <div class="search-item">
            <div class="search-label">Check-out</div>
            <input type="date" name="check_out" class="search-input" value="{{ request('check_out') }}">
          </div>

          <!-- Tipe kamar -->
          <div class="search-item">
            <div class="search-label">Property Type</div>
            <select name="type" class="search-input">
              <option value="">Semua tipe</option>
              <option value="single" @selected(request('type')==='single')>Single</option>
              <option value="double" @selected(request('type')==='double')>Double</option>
              <option value="suite" @selected(request('type')==='suite')>Suite</option>
            </select>
          </div>

          <!-- Harga min/max + tombol cari -->
          <div class="search-item">
            <div class="search-label">Pricing</div>
            <div class="flex items-center gap-2">
              <input type="number" name="price_min" min="0" class="search-input" placeholder="Min" value="{{ request('price_min') }}">
              <span class="text-gray-400">—</span>
              <input type="number" name="price_max" min="0" class="search-input" placeholder="Max" value="{{ request('price_max') }}">
              <button type="submit" class="icon-button ml-2" title="Search">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                </svg>
              </button>
            </div>
          </div>
          <!-- Tombol cari (di bawah) dihapus -->
          <!-- HAPUS: blok di bawah ini -->
          <!--
          <div class="search-action">
            <button type="submit" class="icon-button" title="Search">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
              </svg>
            </button>
          </div>
          -->
        </form>
      </div>
    </div>
  </section>

  <!-- Intro section -->
  <section class="container max-w-7xl mx-auto px-4 py-12">
    <h2 class="font-heading text-2xl mb-3 text-brand-text">What is our job</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="text-brand-text">
        <p class="text-xl font-semibold">It's our job to find out which room you're looking for.</p>
      </div>
      <div class="text-gray-700">
        Easily find the room you are looking for. How many rooms do you want? In which city, in which district. We have all the answers to these questions.
      </div>
    </div>
  </section>
</x-layouts.app>