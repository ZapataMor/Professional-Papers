@php
    $services = [
        [
            'id' => 'asesoria-esencial',
            'category' => 'Asesoría',
            'categoryClass' => 'cat-asesoria',
            'name' => 'Paquete Asesoría Esencial',
            'tag' => 'Mejor para iniciar',
            'target' => 'Ciencias Sociales y Educación',
            'basePrice' => '82',
            'discount' => '45% OFF',
            'discountPrice' => '45',
            'finalPrice' => '53,55',
            'duration' => '1 sesión en vivo de 1 hora',
            'description' => 'Servicio de entrada ideal para ordenar ideas y recibir feedback experto de alto nivel en una sola sesión. La Inteligencia Híbrida permite entregar resultados accionables inmediatos a precio competitivo.',
            'deliverables' => [
                'Grabación completa',
                'Resumen ejecutivo de fortalezas y riesgos',
                'Mapa conceptual o esquema visual',
                'Recomendaciones concretas de próximos pasos',
            ],
            'activities' => [
                'Ordenar ideas',
                'Identificar aportes novedosos',
                'Feedback estratégico',
                'Recepción de documentación',
                'Orientación inicial según necesidades del cliente',
            ],
        ],
        [
            'id' => 'correccion-completa',
            'category' => 'Corrección',
            'categoryClass' => 'cat-correccion',
            'name' => 'Paquete Corrección Completa',
            'tag' => '10% OFF',
            'target' => 'Ciencias Sociales y Educación',
            'basePrice' => '222',
            'discount' => '10% OFF',
            'discountPrice' => '200',
            'finalPrice' => '238',
            'duration' => 'Máximo 15 días hábiles',
            'description' => 'Servicio especializado en pulir y corregir manuscritos para alcanzar estándares académicos en Ciencias Sociales y Educación.',
            'deliverables' => [
                'Manuscrito limpio con comentarios detallados',
                'Recomendaciones de publicación',
                'Grabación de sesión inicial',
                'Compromiso formal de trabajo',
            ],
            'activities' => [
                'Presentación del caso y recepción del manuscrito',
                'Análisis profundo con Inteligencia Híbrida',
                'Corrección de claridad, redacción y coherencia',
                'Recomendaciones de mejora y publicación',
            ],
            'tiers' => [
                ['label' => 'Hasta 40 páginas', 'base' => '222', 'discount' => '200', 'final' => '238'],
                ['label' => 'Hasta 60 páginas', 'base' => '311', 'discount' => '280', 'final' => '333,20'],
                ['label' => 'Hasta 120 páginas', 'base' => '533', 'discount' => '480', 'final' => '571,20'],
            ],
        ],
        [
            'id' => 'premium-publicacion',
            'category' => 'Publicación',
            'categoryClass' => 'cat-publicacion',
            'name' => 'Paquete Premium Publicación Científica',
            'tag' => 'Más completo',
            'featured' => true,
            'target' => 'Ciencias Sociales y Educación',
            'basePrice' => '1.000',
            'discount' => '10% OFF',
            'discountPrice' => '900',
            'finalPrice' => '1.071',
            'duration' => 'Acompañamiento hasta por 1 año',
            'description' => 'Servicio integral que acompaña al cliente desde la recepción del manuscrito hasta la publicación científica, con garantía real de apoyo durante un año.',
            'deliverables' => [
                'Artículo o documento en óptimas condiciones para envío a revista',
                'Resultado de revisión simulada por pares',
                'Plan de acción post-revisión',
                'Selección estratégica de revista',
                'Nuevo manuscrito ajustado si es rechazado',
            ],
            'activities' => [
                'Escucha activa, recepción de documentación y análisis inicial',
                'Discusión de observaciones y selección estratégica de revista',
                'Revisión simulada por pares y plan de acción',
                'Soporte documental para envío a revista',
                'Acompañamiento por 1 año y ajustes necesarios',
            ],
        ],
        [
            'id' => 'segundo-tutor',
            'category' => 'Acompañamiento continuo',
            'categoryClass' => 'cat-acompanamiento',
            'name' => 'Paquete Segundo Tutor',
            'tag' => 'Membresía trimestral',
            'target' => 'Ciencias Sociales y Educación para pregrado, posgrado y doctorado',
            'basePrice' => '926',
            'discount' => '10% OFF',
            'discountPrice' => '833',
            'finalPrice' => '991',
            'duration' => 'Trimestral',
            'description' => 'Acompañamiento continuo y estructurado como un segundo tutor de élite durante todo el trimestre.',
            'deliverables' => [
                'Marco teórico y propuesta metodológica completa',
                'Instrumentos y matriz de análisis',
                'Resultados, discusión o diapositivas con guion de defensa',
                'Producto final pulido hasta 120 páginas',
                'Informe ejecutivo y plan de renovación',
            ],
            'activities' => [
                '4 sesiones sincrónicas de 60 minutos',
                'Feedback asincrónico permanente',
                'Reportes de progreso mensuales',
                'Revisión integral de cierre trimestral',
            ],
            'tiers' => [
                ['label' => 'Pregrado', 'base' => '926', 'discount' => '833', 'final' => '991', 'monthly' => '330'],
                ['label' => 'Posgrado', 'base' => '1.190', 'discount' => '1.071', 'final' => '1.275', 'monthly' => '425'],
                ['label' => 'Doctorado', 'base' => '1.593', 'discount' => '1.434', 'final' => '1.707', 'monthly' => '569'],
            ],
        ],
        [
            'id' => 'redaccion-express',
            'category' => 'Redacción',
            'categoryClass' => 'cat-redaccion',
            'name' => 'Paquete Redacción Express Profesional',
            'tag' => '10% OFF',
            'target' => 'Ciencias Sociales y Educación',
            'basePrice' => '222',
            'discount' => '10% OFF',
            'discountPrice' => '200',
            'finalPrice' => '238',
            'duration' => 'Máximo 15 días hábiles',
            'description' => 'Servicio rápido y eficiente para clientes que entregan material completo y de buena calidad. Ideal para fechas límite ajustadas.',
            'deliverables' => [
                'Grabación y compromisos de la sesión inicial',
                'Manuscrito limpio con comentarios',
                'Recomendaciones académicas',
                'Documento trabajado con Inteligencia Híbrida',
            ],
            'activities' => [
                'Presentación del caso y entrega de material',
                'Análisis y redacción con Inteligencia Híbrida',
                'Entrega de manuscrito limpio',
                'Comentarios y recomendaciones finales',
            ],
            'tiers' => [
                ['label' => 'Documento base', 'base' => '222', 'discount' => '200', 'final' => '238'],
                ['label' => 'Monografía extendida', 'base' => '556', 'discount' => '500', 'final' => '595'],
            ],
        ],
    ];

    $filters = [
        'todos' => 'Todos',
        'asesoria' => 'Asesoría',
        'correccion' => 'Corrección',
        'redaccion' => 'Redacción',
        'publicacion' => 'Publicación',
        'acompanamiento' => 'Acompañamiento continuo',
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Servicios | Professional Papers S.A.S.</title>
        <meta name="description" content="Planes académicos de PROPAPS S.A.S. para asesoría, corrección, redacción, acompañamiento y publicación científica.">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="public-home services-page">
        <header class="public-navbar">
            <div class="public-container navbar-inner">
                <a href="{{ route('home') }}" class="brand-link" aria-label="Ir al inicio de PROPAPS">
                    <span class="brand-seal" aria-hidden="true">PP</span>
                    <span class="brand-copy">
                        <strong>PROPAPS <span>S.A.S.</span></strong>
                        <small>Professional Papers</small>
                    </span>
                </a>

                <input type="checkbox" id="public-menu-toggle" class="menu-toggle" aria-hidden="true">
                <label for="public-menu-toggle" class="menu-button" aria-label="Abrir menú de navegación">
                    <span></span>
                    <span></span>
                    <span></span>
                </label>

                <nav class="public-nav" aria-label="Navegación pública">
                    <a href="{{ route('home') }}">Inicio</a>
                    <a href="{{ route('services.index') }}" class="active">Servicios</a>
                    <a href="{{ route('home') }}#metodologia">Inteligencia Híbrida</a>
                    <a href="{{ route('home') }}#sobre-nosotros">Sobre Nosotros</a>
                    <a href="{{ route('home') }}#recursos">Recursos</a>
                    <a href="#contacto">Contacto</a>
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

        <main>
            <section class="services-hero">
                <div class="public-container services-hero-content">
                    <span class="eyebrow">Portafolio académico 2026</span>
                    <h1>Nuestros servicios para Ciencias Sociales y Educación</h1>
                    <p>
                        Elige el nivel de acompañamiento que necesitas: desde una asesoría puntual hasta publicación científica con garantía de apoyo.
                    </p>
                </div>
            </section>

            <section class="services-catalog">
                <div class="public-container">
                    <div class="filter-shell" aria-label="Filtros de servicios">
                        @foreach ($filters as $value => $label)
                            <input type="radio" name="service-filter" id="filter-{{ $value }}" class="service-filter-input" {{ $loop->first ? 'checked' : '' }}>
                        @endforeach

                        <div class="filter-tabs">
                            @foreach ($filters as $value => $label)
                                <label for="filter-{{ $value }}">{{ $label }}</label>
                            @endforeach
                        </div>

                        <section class="comparison-section">
                            <div class="services-section-heading">
                                <h2>Comparativa rápida</h2>
                                <p>Una vista resumida para escoger el paquete correcto según etapa, entregables y presupuesto.</p>
                            </div>

                            <div class="comparison-table-wrap">
                                <table class="comparison-table">
                                    <thead>
                                        <tr>
                                            <th>Servicio</th>
                                            <th>Ideal para</th>
                                            <th>Entregables principales</th>
                                            <th>Tiempo estimado</th>
                                            <th>Precio desde</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($services as $service)
                                            <tr class="filter-item {{ $service['categoryClass'] }}">
                                                <td>
                                                    <strong>{{ $service['name'] }}</strong>
                                                    <span>{{ $service['category'] }}</span>
                                                </td>
                                                <td>{{ $service['target'] }}</td>
                                                <td>{{ implode(', ', array_slice($service['deliverables'], 0, 2)) }}</td>
                                                <td>{{ $service['duration'] }}</td>
                                                <td>
                                                    <strong>${{ $service['discountPrice'] }} USD</strong>
                                                    <span>+ IVA</span>
                                                </td>
                                                <td><a href="#{{ $service['id'] }}">Ver detalle</a></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <section class="detailed-services">
                            <div class="services-section-heading">
                                <h2>Planes detallados</h2>
                                <p>Cada card muestra descuento, precio final con IVA, entregables, proceso y acciones principales.</p>
                            </div>

                            <div class="services-detail-stack">
                                @foreach ($services as $service)
                                    <article id="{{ $service['id'] }}" class="services-detail-card filter-item {{ $service['categoryClass'] }} {{ ($service['featured'] ?? false) ? 'is-featured' : '' }}">
                                        <div class="service-commercial-panel">
                                            <div class="service-badges">
                                                <span>{{ $service['tag'] }}</span>
                                                <span>{{ $service['discount'] }}</span>
                                            </div>
                                            <h2>{{ $service['name'] }}</h2>
                                            <p>{{ $service['description'] }}</p>

                                            <div class="service-pricing-block">
                                                <div>
                                                    <span class="old-price">${{ $service['basePrice'] }} USD</span>
                                                    <strong>${{ $service['discountPrice'] }}</strong>
                                                    <small>USD sin IVA</small>
                                                </div>
                                                <p>Precio final con IVA: <strong>${{ $service['finalPrice'] }} USD</strong></p>
                                            </div>

                                            <div class="service-card-actions">
                                                <a href="#{{ $service['id'] }}-incluye" class="service-primary-action">Ver detalle completo</a>
                                                <a href="#contacto" class="service-secondary-action">Contratar ahora</a>
                                            </div>
                                        </div>

                                        <div class="service-detail-content" id="{{ $service['id'] }}-incluye">
                                            <div>
                                                <h3>Entregables principales</h3>
                                                <ul class="check-list">
                                                    @foreach ($service['deliverables'] as $deliverable)
                                                        <li>{{ $deliverable }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>

                                            <div>
                                                <h3>Proceso y duración</h3>
                                                <p class="duration-pill">{{ $service['duration'] }}</p>
                                                <ul class="timeline-list">
                                                    @foreach ($service['activities'] as $activity)
                                                        <li><span>{{ $loop->iteration }}</span>{{ $activity }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>

                                            @if (! empty($service['tiers']))
                                                <div class="service-tier-table">
                                                    <h3>Opciones de precio</h3>
                                                    <table>
                                                        <thead>
                                                            <tr>
                                                                <th>Modalidad</th>
                                                                <th>Base</th>
                                                                <th>Con descuento</th>
                                                                <th>Final IVA</th>
                                                                @if (isset($service['tiers'][0]['monthly']))
                                                                    <th>Mensual aprox.</th>
                                                                @endif
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($service['tiers'] as $tier)
                                                                <tr>
                                                                    <td>{{ $tier['label'] }}</td>
                                                                    <td>${{ $tier['base'] }}</td>
                                                                    <td>${{ $tier['discount'] }}</td>
                                                                    <td>${{ $tier['final'] }}</td>
                                                                    @if (isset($tier['monthly']))
                                                                        <td>${{ $tier['monthly'] }}</td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    </div>

                    <aside class="fiscal-note">
                        <strong>Nota fiscal y comercial</strong>
                        <p>Todos los precios se pagan en su totalidad al momento de contratar. Los valores incluyen cálculo de IVA del 19%. Se entrega facturación electrónica y se cumple la normativa fiscal colombiana como S.A.S.</p>
                    </aside>
                </div>
            </section>

            <section class="services-cta" id="contacto">
                <div class="public-container services-cta-panel">
                    <div>
                        <span class="eyebrow">Orientación comercial</span>
                        <h2>¿No sabes qué paquete elegir?</h2>
                        <p>Cuéntanos en qué etapa está tu trabajo y te orientamos hacia el plan más útil para avanzar con claridad.</p>
                    </div>
                    <div class="services-contact-actions">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary">Registrarse ahora</a>
                        @else
                            <a href="mailto:contacto@propaps.com" class="btn-primary">Contactar ahora</a>
                        @endif
                        <a href="mailto:contacto@propaps.com" class="btn-secondary">Escribir a soporte</a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="public-footer">
            <div class="public-container footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="brand-link footer-brand">
                        <span class="brand-seal" aria-hidden="true">PP</span>
                        <span class="brand-copy">
                            <strong>PROPAPS S.A.S.</strong>
                            <small>Professional Papers</small>
                        </span>
                    </a>
                    <p>Inteligencia Híbrida para resultados académicos reales.</p>
                    <div class="legal-points">
                        <span>Facturación electrónica</span>
                        <span>IVA 19% aplicable</span>
                        <span>Cumplimiento fiscal colombiano</span>
                    </div>
                </div>

                <div>
                    <h3>Plataforma</h3>
                    <a href="{{ route('home') }}">Inicio</a>
                    <a href="{{ route('services.index') }}">Servicios</a>
                    <a href="{{ route('home') }}#metodologia">Inteligencia Híbrida</a>
                    <a href="{{ route('home') }}#recursos">Recursos</a>
                </div>

                <div>
                    <h3>Corporativo</h3>
                    <a href="{{ route('home') }}#sobre-nosotros">Sobre Nosotros</a>
                    <a href="#contacto">Contacto</a>
                    <a href="#contacto">Privacidad</a>
                    <a href="#contacto">Términos</a>
                </div>

                <div>
                    <h3>¿Necesitas ayuda?</h3>
                    <p>Escríbenos para recibir orientación sobre el paquete ideal para ti.</p>
                    <a href="mailto:contacto@propaps.com" class="footer-contact">contacto@propaps.com</a>
                </div>
            </div>
            <div class="public-container footer-bottom">
                <span>© 2026 Professional Papers S.A.S. Todos los derechos reservados.</span>
            </div>
        </footer>
    </body>
</html>
