@php
    $currentRoute = Route::currentRouteName();
    $navItems = [
        ['route' => 'home', 'icon' => 'fa-home', 'label' => 'Home'],
        ['route' => 'income.index', 'icon' => 'fa-arrow-down', 'label' => 'Pemasukan'],
        ['route' => 'expense.index', 'icon' => 'fa-arrow-up', 'label' => 'Pengeluaran'],
        ['route' => 'categories.index', 'icon' => 'fa-tags', 'label' => 'Kategori'],
        ['route' => 'debts.index', 'icon' => 'fa-hand-holding-usd', 'label' => 'Hutang'],
        ['route' => 'lends.index', 'icon' => 'fa-handshake', 'label' => 'Dihutangkan'],
        ['route' => 'ai.index', 'icon' => 'fa-robot', 'label' => 'AI Chat'],
        ['route' => 'profile.index', 'icon' => 'fa-user', 'label' => 'Profil'],
    ];
@endphp

<aside class="sidebar">
    <div class="sidebar-brand">
        <span class="font-bold">duit.ku</span>
    </div>

    <nav class="sidebar-nav">
        @foreach($navItems as $item)
            @php
                $isActive = $currentRoute === $item['route'];
            @endphp
            <a href="{{ route($item['route']) }}" class="sidebar-item {{ $isActive ? 'active' : '' }}">
                <i class="fas {{ $item['icon'] }}"></i>
                <span class="sidebar-label">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>
</aside>
