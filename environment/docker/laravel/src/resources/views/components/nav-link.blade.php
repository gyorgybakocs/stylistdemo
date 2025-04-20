<li class="nav-item">
    <a class="nav-link {{ $active ? 'active fw-bold' : '' }}" href="{{ route($route) }}">
        {{ $slot }}
    </a>
</li>
