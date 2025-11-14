<x-layouts.app :hideNavbar="true">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-brand-primary text-white flex flex-col">
            <div class="p-4 font-heading text-xl">GoStay Admin</div>
            <nav class="flex-1 p-2 space-y-1">
                <a href="{{ route('admin.home') }}" class="block px-3 py-2 rounded hover:bg-white/10">Dashboard</a>
                <a href="/admin/rooms" class="block px-3 py-2 rounded hover:bg-white/10">Rooms</a>
                <a href="{{ route('admin.transactions.index') }}" class="block px-3 py-2 rounded hover:bg-white/10">Bookings</a>
                <a href="{{ route('admin.transactions.index') }}" class="block px-3 py-2 rounded hover:bg-white/10">Payments</a>
                <a href="/admin/reports" class="block px-3 py-2 rounded hover:bg-white/10">Reports</a>
                <a href="/admin/users" class="block px-3 py-2 rounded hover:bg-white/10">Users</a>
            </nav>
        </aside>
        <div class="flex-1 flex flex-col">
            <header class="h-16 border-b flex items-center justify-between px-6">
                <div class="text-sm text-gray-600">Welcome, Admin</div>
                <div class="flex items-center gap-4">
                    <button class="text-gray-600">🔔</button>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-gray-200"></div>
                        <span>Admin</span>
                    </div>
                
                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-600 hover:text-red-600">
                            Logout
                        </button>
                    </form>
                </div>
            </header>
            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
    @if(session('feedback'))
        <x-feedback-modal
            :type="session('feedback')['type'] ?? 'success'"
            :title="session('feedback')['title'] ?? 'Berhasil'"
            :message="session('feedback')['message'] ?? 'Aksi berhasil dilakukan.'"
            :buttonText="session('feedback')['buttonText'] ?? 'Kembali ke Rooms'"
            :buttonHref="session('feedback')['buttonHref'] ?? route('admin.rooms.index')"
        />
    @endif
</x-layouts.app>
