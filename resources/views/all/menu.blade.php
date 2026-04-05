@php
    $sidebarItems = \App\Support\SidebarMenu::itemsForUser(auth()->user());
@endphp

<aside class="col-md-2 d-none d-md-block sidebar px-2">
    <div class="sidebar-logo-wrap">
        @if (!empty($setting?->website_logo))
            <img src="{{ asset('storage/'.$setting->website_logo) }}" alt="Logo Website" class="sidebar-logo">
        @else
            <div class="sidebar-logo-fallback">LOGO</div>
        @endif
        <div class="sidebar-school-name">{{ $setting->website_name ?? 'Classmeet' }}</div>
    </div>
    <div class="menu-label">Menu Utama</div>
    <ul class="nav flex-column gap-1">
        @foreach ($sidebarItems as $item)
            @if ($item['allowed'])
                @php
                    $isActive = false;
                    foreach ($item['active'] as $pattern) {
                        if (request()->routeIs($pattern)) {
                            $isActive = true;
                            break;
                        }
                    }
                @endphp
                <li class="nav-item">
                    <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ route($item['route']) }}">
                        {{ $item['label'] }}
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</aside>
