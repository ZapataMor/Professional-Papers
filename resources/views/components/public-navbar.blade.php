@props([
    'active' => 'inicio',
    'menuId' => 'public-menu-toggle',
    'navItems' => null,
])

@php
    $homeAnchor = fn (string $anchor) => request()->routeIs('home') ? "#{$anchor}" : route('home')."#{$anchor}";

    $navItems ??= [
        ['key' => 'inicio', 'href' => $homeAnchor('inicio'), 'label' => 'Inicio'],
        ['key' => 'servicios', 'href' => route('services.index'), 'label' => 'Servicios'],
        ['key' => 'metodologia', 'href' => $homeAnchor('metodologia'), 'label' => 'Inteligencia Híbrida'],
        ['key' => 'sobre-nosotros', 'href' => $homeAnchor('sobre-nosotros'), 'label' => 'Sobre Nosotros'],
        ['key' => 'recursos', 'href' => $homeAnchor('recursos'), 'label' => 'Recursos'],
        ['key' => 'contacto', 'href' => $homeAnchor('contacto'), 'label' => 'Contacto'],
    ];
@endphp

<header {{ $attributes->class('public-navbar') }}>
    <div class="public-container navbar-inner">
        <a href="{{ route('home') }}" class="brand-link" aria-label="Ir al inicio de PROPAPS">
            <span class="brand-seal" aria-hidden="true">PP</span>
            <span class="brand-copy">
                <strong>PROPAPS <span>S.A.S.</span></strong>
                <small>Professional Papers</small>
            </span>
        </a>

        <input type="checkbox" id="{{ $menuId }}" class="menu-toggle" aria-hidden="true">
        <label for="{{ $menuId }}" class="menu-button" aria-label="Abrir menú de navegación">
            <span></span>
            <span></span>
            <span></span>
        </label>

        <nav class="public-nav" aria-label="Navegación pública">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" @class(['active' => $active === $item['key']])>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="navbar-actions">
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="nav-login">Iniciar sesión</a>
            @else
                <a href="#contacto" class="nav-login">Iniciar sesión</a>
            @endif

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="nav-register">Registrarse</a>
            @else
                <a href="#contacto" class="nav-register">Registrarse</a>
            @endif
        </div>
    </div>
</header>
