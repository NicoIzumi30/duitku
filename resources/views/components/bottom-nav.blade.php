@php
    $currentRoute = Route::currentRouteName();
    $navItems = [
        ['route' => 'home', 'icon' => 'fa-home', 'label' => 'Home'],
        ['route' => 'income.index', 'icon' => 'fa-arrow-down', 'label' => 'Pemasukan'],
        ['route' => 'expense.index', 'icon' => 'fa-arrow-up', 'label' => 'Pengeluaran'],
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
</nav>
