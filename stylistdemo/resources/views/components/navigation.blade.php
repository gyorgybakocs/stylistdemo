<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="/images/scai100.png" alt="" height="30" class="d-inline-block align-text-middle">
            {{ config('app.name', 'Laravel') }}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            {{-- Main navigation links on the left --}}
            <ul class="navbar-nav me-auto">
                <x-nav-link route="home">Home</x-nav-link>
                <x-nav-link route="stylist">Stylist App</x-nav-link>
                @auth
                    <x-nav-link route="wardrobe">virtual wardrobe</x-nav-link>
                @endauth
            </ul>

            {{-- Auth links on the right --}}
            <ul class="navbar-nav">
                @guest
                    {{-- Show Login link for guests --}}
                    <x-nav-link route="login">Login</x-nav-link>
                    {{-- You can uncomment this if you want a Register link too --}}
                    <x-nav-link route="register">Register</x-nav-link>
                @else
                    {{-- Show user dropdown for logged-in users --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }} {{-- Display user's name --}}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            {{-- Optional: Link to Dashboard --}}
                            {{-- Uncomment if you want a Dashboard link in the dropdown
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            --}}
                            {{-- Logout Form --}}
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button> {{-- <<< CHANGED TEXT TO ENGLISH --}}
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
