@php
    $services = [
        [
            'name' => 'Asesoría Esencial',
            'category' => 'Asesoría',
            'price' => '45',
            'tag' => 'Mejor para iniciar',
            'description' => 'Ordena tus ideas y recibe feedback experto en una sesión clara, estratégica y accionable.',
        ],
        [
            'name' => 'Corrección Completa',
            'category' => 'Corrección',
            'price' => '200',
            'tag' => 'Manuscritos',
            'description' => 'Pulimos redacción, estructura, coherencia y calidad académica de tu documento.',
        ],
        [
            'name' => 'Premium Publicación Científica',
            'category' => 'Publicación',
            'price' => '900',
            'tag' => 'Más completo',
            'featured' => true,
            'description' => 'Acompañamiento integral hasta el envío a revista, con revisión simulada por pares.',
        ],
        [
            'name' => 'Segundo Tutor',
            'category' => 'Acompañamiento',
            'price' => '833',
            'tag' => 'Membresía trimestral',
            'description' => 'Soporte continuo para avanzar con método, entregables mensuales y seguimiento experto.',
        ],
        [
            'name' => 'Redacción Express Profesional',
            'category' => 'Redacción',
            'price' => '200',
            'tag' => 'Fechas límite',
            'description' => 'Redacción académica eficiente a partir de tus insumos y necesidades específicas.',
        ],
    ];

    $whatWeDo = [
        ['icon' => '✦', 'title' => 'Ordenamos ideas', 'description' => 'Convertimos ideas dispersas en una ruta académica clara y defendible.'],
        ['icon' => '✓', 'title' => 'Corregimos manuscritos', 'description' => 'Mejoramos estilo, estructura, coherencia, citas y rigor argumentativo.'],
        ['icon' => '✎', 'title' => 'Redactamos documentos', 'description' => 'Avanzamos en escritura académica con enfoque técnico y profesional.'],
        ['icon' => '★', 'title' => 'Acompañamos publicación', 'description' => 'Preparamos manuscritos para revisión, envío y respuesta editorial.'],
    ];

    $steps = [
        ['title' => 'Seleccionas el servicio', 'description' => 'Elige el paquete que corresponde a tu etapa académica.'],
        ['title' => 'Cargas tus insumos', 'description' => 'Entregas documentos, ideas, datos o avances de forma segura.'],
        ['title' => 'Análisis híbrido', 'description' => 'Combinamos IA con revisión humana experta.'],
        ['title' => 'Recibes entregables', 'description' => 'Obtienes resultados listos para avanzar, sustentar o publicar.'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Professional Papers S.A.S. | PROPAPS S.A.S.</title>
        <meta name="description" content="Servicios académicos para Ciencias Sociales y Educación con Inteligencia Humana + Inteligencia Artificial.">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="public-home">
        <x-public-navbar active="inicio" />

        <main id="inicio">
            <section class="hero-section">
                <div class="hero-visual" aria-hidden="true"></div>
                <div class="public-container hero-grid">
                    <div class="hero-copy">
                        <div class="eyebrow">Ciencias Sociales y Educación</div>
                        <h1>Inteligencia Híbrida para <span>resultados académicos reales</span></h1>
                        <p class="hero-lead">
                            Asesoría, corrección, redacción y publicación científica. Combinamos expertos humanos con inteligencia artificial para entregar claridad, rigor metodológico y productos académicos listos para sustentación o publicación.
                        </p>
                        <div class="hero-actions">
                            <a href="{{ route('services.index') }}" class="btn-primary">Ver planes</a>
                            <a href="#metodologia" class="btn-secondary">Conocer metodología</a>
                        </div>
                    </div>

                    <aside class="portfolio-card" aria-label="Portafolio de servicios">
                        <div class="portfolio-header">
                            <span class="portfolio-icon">★</span>
                            <h2>Portafolio de Servicios</h2>
                        </div>
                        <ul>
                            <li>Asesoría Esencial para ordenar ideas</li>
                            <li>Corrección Completa de manuscritos</li>
                            <li>Redacción Express Profesional</li>
                            <li>Acompañamiento como Segundo Tutor</li>
                            <li>Premium Publicación Científica</li>
                        </ul>
                    </aside>
                </div>
            </section>

            <section class="trust-strip" aria-label="Bloque de confianza">
                <div class="public-container trust-grid">
                    <span>Facturación electrónica</span>
                    <span>Confidencialidad</span>
                    <span>Expertos con maestría o doctorado</span>
                    <span>Ciencias Sociales y Educación</span>
                    <span>Inteligencia Híbrida</span>
                </div>
            </section>

            <section class="public-section" id="sobre-nosotros">
                <div class="public-container">
                    <div class="section-heading">
                        <h2>¿Qué hacemos por tu proyecto?</h2>
                        <p>Intervenimos cada etapa del ciclo de vida de tu documento académico con estándares de excelencia.</p>
                    </div>

                    <div class="feature-grid">
                        @foreach ($whatWeDo as $item)
                            <article class="feature-card">
                                <div class="feature-icon">{{ $item['icon'] }}</div>
                                <h3>{{ $item['title'] }}</h3>
                                <p>{{ $item['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="public-section soft-section" id="servicios">
                <div class="public-container">
                    <div class="section-row">
                        <div>
                            <h2>Planes y Servicios</h2>
                            <p>Soluciones académicas transparentes, especializadas y orientadas a resultados.</p>
                        </div>
                        <a href="#contacto" class="text-link">Solicitar orientación</a>
                    </div>

                    <div class="services-grid">
                        @foreach ($services as $service)
                            <article class="service-card {{ ($service['featured'] ?? false) ? 'featured' : '' }}">
                                <div class="service-topline">
                                    <span>{{ $service['category'] }}</span>
                                    <strong>{{ $service['tag'] }}</strong>
                                </div>
                                <h3>{{ $service['name'] }}</h3>
                                <div class="service-price">
                                    <small>desde</small>
                                    <strong>${{ $service['price'] }}</strong>
                                    <span>USD + IVA</span>
                                </div>
                                <p>{{ $service['description'] }}</p>
                                <a href="#contacto" class="service-button">Ver detalle</a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="public-section" id="metodologia">
                <div class="public-container">
                    <div class="section-heading">
                        <h2>¿Cómo funciona?</h2>
                        <p>Un proceso claro de cuatro pasos hacia la excelencia académica.</p>
                    </div>

                    <div class="steps-grid">
                        @foreach ($steps as $index => $step)
                            <article class="step-card">
                                <span>{{ $index + 1 }}</span>
                                <h3>{{ $step['title'] }}</h3>
                                <p>{{ $step['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="premium-section">
                <div class="public-container premium-panel">
                    <div>
                        <span class="premium-badge">Servicio recomendado para publicar</span>
                        <h2>Paquete Premium Publicación Científica</h2>
                        <p>
                            Servicio integral que acompaña al cliente desde la recepción del manuscrito hasta la publicación científica, con garantía real de apoyo durante un año.
                        </p>
                        <ul>
                            <li>Garantía de acompañamiento por 1 año completo.</li>
                            <li>Revisión simulada por pares académicos.</li>
                            <li>Selección estratégica de la mejor revista científica.</li>
                        </ul>
                        <a href="#contacto" class="btn-light">Ver detalle completo</a>
                    </div>
                    <aside class="price-panel">
                        <span class="discount-badge">10% OFF</span>
                        <h3>Inversión con descuento</h3>
                        <div class="big-price">$900 <span>USD</span></div>
                        <p>Precio base: $1.000 USD</p>
                        <div class="price-breakdown">
                            <div><span>Subtotal</span><strong>$900 USD</strong></div>
                            <div><span>IVA 19%</span><strong>$171 USD</strong></div>
                            <div><span>Total final</span><strong>$1.071 USD</strong></div>
                        </div>
                    </aside>
                </div>
            </section>

            <section class="public-section soft-section" id="recursos">
                <div class="public-container">
                    <div class="section-heading">
                        <h2>Experiencias reales</h2>
                        <p>Lo que estudiantes, docentes e investigadores pueden lograr con acompañamiento experto.</p>
                    </div>

                    <div class="testimonial-grid">
                        <article>
                            <p>“La asesoría me permitió ordenar mi trabajo en una sola sesión. Muy directo y profesional.”</p>
                            <strong>Estudiante de Maestría</strong>
                        </article>
                        <article>
                            <p>“La corrección mejoró completamente la estructura de mi manuscrito y le dio el rigor que faltaba.”</p>
                            <strong>Investigador independiente</strong>
                        </article>
                        <article>
                            <p>“El acompañamiento de publicación fue clave para preparar mi artículo y avanzar con confianza.”</p>
                            <strong>Docente universitario</strong>
                        </article>
                    </div>
                </div>
            </section>

            <section class="final-cta" id="contacto">
                <div class="public-container cta-content">
                    <h2>Empieza hoy tu proceso académico con respaldo profesional.</h2>
                    <p>Facturación electrónica. Confidencialidad garantizada. Resultados reales.</p>
                    <div class="hero-actions centered">
                        <a href="{{ route('services.index') }}" class="btn-dark">Ver servicios</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-white">Registrarse ahora</a>
                        @else
                            <a href="mailto:contacto@propaps.com" class="btn-white">Contactar ahora</a>
                        @endif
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
                    <a href="#inicio">Inicio</a>
                    <a href="{{ route('services.index') }}">Servicios</a>
                    <a href="#metodologia">Inteligencia Híbrida</a>
                    <a href="#recursos">Recursos</a>
                </div>

                <div>
                    <h3>Corporativo</h3>
                    <a href="#sobre-nosotros">Sobre Nosotros</a>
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
