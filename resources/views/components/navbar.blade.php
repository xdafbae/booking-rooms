<nav class="bg-brand-white border-b border-gray-200">
    <div class="container max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <a href="/" class="flex items-center gap-2">
                <span class="text-brand-primary font-heading text-xl">GoStay</span>
            </a>
            <div class="hidden md:flex items-center gap-6 text-brand-text">
                <a href="/" class="hover:text-brand-primary">Home</a>
                <a href="/rooms" class="hover:text-brand-primary">Rooms</a>
                <a href="#about" class="hover:text-brand-primary">About</a>
                <a href="#contact" class="hover:text-brand-primary">Contact</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <span class="text-brand-text">Hi, {{ Auth::user()->name }}</span>
                    <a href="{{ route('dashboard') }}" class="btn-secondary">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-primary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary">Sign Up</a>
                @endauth
            </div>
        </div>
    </div>
</nav>