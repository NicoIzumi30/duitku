@php
    $currentRoute = Route::currentRouteName();
    $navItems = [
        ['route' => 'home', 'icon' => 'fa-home', 'label' => 'Home'],
        ['route' => 'accounts.index', 'icon' => 'fa-wallet', 'label' => 'Akun'],
        ['route' => 'transfers.index', 'icon' => 'fa-exchange-alt', 'label' => 'Transfer'],
        ['route' => 'profile.index', 'icon' => 'fa-user', 'label' => 'Profil'],
    ];
@endphp

<nav class="bottom-nav">
    @foreach($navItems as $item)
        @php
            $isActive = $currentRoute === $item['route'];
        @endphp
        <a href="{{ route($item['route']) }}" class="bottom-nav-item {{ $isActive ? 'active' : '' }}">
            <i class="fas {{ $item['icon'] }}"></i>
        </a>
    @endforeach

    <!-- Logout Button -->
    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
        @csrf
        <button type="submit" class="bottom-nav-item" style="background: none; border: none; cursor: pointer; color: var(--color-text); padding: 0; width: 100%; height: 100%;">
            <i class="fas fa-sign-out-alt"></i>
        </button>
    </form>
</nav>
