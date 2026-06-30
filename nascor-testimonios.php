<?php
/**
 * Plugin Name:       Nascor Futuristic Showcase
 * Plugin URI:        https://nascor.ar
 * Description:       Módulo unificado de Testimonios y Portafolio 3D. Diseño Glassmorphism, 100% hardcoded (sin BD) para máximo rendimiento.
 * Version:           3.0.0
 * Author:            Fernando Fersaca & Vivy
 * Author URI:        https://nascor.ar
 * License:           GPL-2.0+
 * Text Domain:       nascor-showcase
 */

if (!defined('ABSPATH')) {
    exit; // Seguridad: Evita el acceso directo
}

class Nascor_Futuristic_Showcase {

    public function __construct() {
        add_shortcode('nascor_testimonios', [$this, 'render_testimonios']);
        add_shortcode('nascor_proyectos', [$this, 'render_proyectos']);
        add_action('wp_enqueue_scripts', [$this, 'inyectar_estilos_globales']);
    }

    /**
     * Inyecta las variables CSS globales para mantener coherencia en ambos shortcodes
     */
    public function inyectar_estilos_globales() {
        $css = "
            :root {
                --nsc-glass-bg: rgba(15, 23, 42, 0.65);
                --nsc-glass-border: rgba(15, 235, 244, 0.25);
                --nsc-glass-border-hover: rgba(15, 235, 244, 0.6);
                --nsc-neon-cyan: #0febf4;
                --nsc-neon-magenta: #cc99cc;
                --nsc-text-main: #e2e8f0;
                --nsc-text-muted: #94a3b8;
                --nsc-font-title: 'Fraunces', serif;
                --nsc-font-text: 'Figtree', system-ui, sans-serif;
            }
        ";
        wp_register_style('nascor-showcase-global', false);
        wp_enqueue_style('nascor-showcase-global');
        wp_add_inline_style('nascor-showcase-global', $css);
    }

    /**
     * SHORTCODE 1: TESTIMONIOS [nascor_testimonios]
     */
    public function render_testimonios() {
        $testimonios = [
            ['title' => 'Optimización de Carga Perfecta', 'text' => 'Nuestro PageSpeed subió de 45 a 98 en móvil. El rendimiento extremo que logró Fernando transformó nuestra retención de usuarios. 100% recomendado.', 'name' => 'Pablo Hernández', 'role' => 'CTO, NovaTech', 'icon' => '🚀'],
            ['title' => 'Ecosistemas Inteligentes n8n', 'text' => 'Automatizaron todo nuestro flujo de pedidos y sincronización de CRM con n8n. Un ahorro de tiempo monumental y sin errores humanos.', 'name' => 'Ángela Lorenzo', 'role' => 'Founder, SparkLogistics', 'icon' => '⚙️'],
            ['title' => 'Branding de Autoridad', 'text' => 'La identidad visual y el manual de marca que creó Ariana nos posicionó en el mercado premium de inmediato. El diseño respira profesionalismo.', 'name' => 'Ricardo Díaz', 'role' => 'CEO, Momentum Partners', 'icon' => '💎'],
            ['title' => 'Scrollytelling Inmersivo', 'text' => 'El efecto 3D Parallax y la experiencia de usuario que inyectaron en nuestra landing dejaron a nuestra competencia totalmente obsoleta.', 'name' => 'Alba Gutiérrez', 'role' => 'Marketing Director, Creativa Hub', 'icon' => '🌌'],
            ['title' => 'E-commerce de Alta Conversión', 'text' => 'Nuestra tienda en WooCommerce ahora vuela. Las ventas aumentaron un 40% simplemente porque la página ya no se cuelga en el checkout.', 'name' => 'Marcos Silva', 'role' => 'E-commerce Manager, RetailMax', 'icon' => '🛒'],
            ['title' => 'Desarrollo Zero Dependencies', 'text' => 'Desarrollaron plugins a medida sin inflar el código con constructores pesados. El backend de nuestro sitio nunca fue tan ligero.', 'name' => 'Laura Gómez', 'role' => 'Lead Developer, TechSolutions', 'icon' => '💻'],
            ['title' => 'Servidores Inquebrantables', 'text' => 'Configuraron Cloudflare y WP Rocket con una precisión quirúrgica. Cero caídas durante nuestra campaña de Black Friday.', 'name' => 'Javier Montes', 'role' => 'Ops Manager, GlobalShop', 'icon' => '🛡️'],
            ['title' => 'Estrategia Omnicanal', 'text' => 'Entendieron perfectamente cómo adaptar nuestro mensaje desde la dopamina de TikTok hasta la autoridad en LinkedIn. El ROI es brutal.', 'name' => 'Sofía Castro', 'role' => 'CMO, Visionary Brands', 'icon' => '📈'],
            ['title' => 'Soporte y Consultoría', 'text' => 'No solo ejecutan, asesoran. La visión estratégica del equipo de Nascor transformó nuestro modelo de negocio digital.', 'name' => 'Martín Rojas', 'role' => 'Founder, StartUp Gen', 'icon' => '🤝'],
            ['title' => 'Seguridad Impecable', 'text' => 'Implementaron políticas HSTS y CSP estrictas. Ahora dormimos tranquilos sabiendo que nuestro portal es impenetrable frente a ataques.', 'name' => 'Elena Vargas', 'role' => 'IT Director, SecureNet', 'icon' => '🔒'],
            ['title' => 'Diseño UI/UX Vanguardista', 'text' => 'La estética de cristal esmerilado y bordes neón le dio a nuestra plataforma web el toque futurista exacto que buscábamos.', 'name' => 'Diego Ferraro', 'role' => 'Creative Lead, DesignPro', 'icon' => '✨'],
            ['title' => 'Ventas 24/7 en WhatsApp', 'text' => 'El ecosistema automatizado atiende prospectos y agenda reuniones de madrugada. Literalmente hacemos dinero mientras dormimos.', 'name' => 'Camila Ortiz', 'role' => 'Sales VP, ConvertLatam', 'icon' => '🤖'],
            ['title' => 'Accesibilidad Perfecta', 'text' => 'Lograron 100 puntos de accesibilidad en Lighthouse sin sacrificar ni un solo efecto visual inmersivo. Un trabajo de ingeniería web impecable.', 'name' => 'Roberto Pineda', 'role' => 'UX Researcher, AccessWeb', 'icon' => '♿']
        ];

        ob_start();
        ?>
        <style>
            .nascor-testimonials-wrapper { width: 100%; max-width: 1400px; margin: 0 auto; padding: 2rem 0; overflow: hidden; font-family: var(--nsc-font-text); }
            .nascor-testimonials-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding: 0 1rem; }
            .nascor-testimonials-title { font-family: var(--nsc-font-title); font-size: 2.5rem; color: #ffffff; margin: 0; text-shadow: 0 0 15px rgba(15, 235, 244, 0.3); }
            .nascor-controls { display: flex; gap: 1rem; }
            .nascor-btn { background: var(--nsc-glass-bg); border: 1px solid var(--nsc-glass-border); backdrop-filter: blur(10px); color: var(--nsc-neon-cyan); width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; font-size: 1.2rem; will-change: transform; }
            .nascor-btn:hover { background: rgba(15, 235, 244, 0.1); border-color: var(--nsc-neon-cyan); box-shadow: 0 0 15px rgba(15, 235, 244, 0.4); transform: scale(1.1); }
            
            .nascor-slider-track { display: flex; gap: 2rem; padding: 1rem; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; scrollbar-width: none; -ms-overflow-style: none; }
            .nascor-slider-track::-webkit-scrollbar { display: none; }
            
            .nascor-glass-card { flex: 0 0 350px; scroll-snap-align: center; background: var(--nsc-glass-bg); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border: 1px solid var(--nsc-glass-border); border-radius: 24px; padding: 2.5rem 2rem; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37); transition: transform 0.4s ease, border-color 0.4s ease; position: relative; overflow: hidden; }
            .nascor-glass-card::before { content: ''; position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(15,235,244,0.15) 0%, rgba(0,0,0,0) 70%); border-radius: 50%; z-index: 0; pointer-events: none; }
            .nascor-glass-card:hover { transform: translateY(-10px); border-color: var(--nsc-glass-border-hover); box-shadow: 0 15px 40px rgba(15, 235, 244, 0.15); }
            
            .nascor-card-content { position: relative; z-index: 1; }
            .nascor-quote-icon { font-size: 3rem; color: var(--nsc-neon-cyan); opacity: 0.5; margin-bottom: 1rem; line-height: 1; text-shadow: 0 0 10px rgba(15, 235, 244, 0.4); }
            .nascor-card-title { font-size: 1.25rem; color: #ffffff; font-weight: 700; margin-bottom: 1rem; line-height: 1.3; }
            .nascor-card-text { font-size: 0.95rem; color: var(--nsc-text-main); line-height: 1.6; margin-bottom: 2rem; }
            .nascor-card-footer { display: flex; align-items: center; gap: 1rem; position: relative; z-index: 1; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 1.5rem; }
            .nascor-client-img { width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--nsc-neon-cyan), var(--nsc-neon-magenta)); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; border: 2px solid rgba(255,255,255,0.1); }
            .nascor-client-info h4 { margin: 0; color: var(--nsc-neon-cyan); font-size: 1rem; font-weight: 600; }
            .nascor-client-info p { margin: 0; color: var(--nsc-text-muted); font-size: 0.8rem; }
            .nascor-stars { color: #fbbf24; font-size: 0.9rem; letter-spacing: 2px; margin-bottom: 1rem; }

            @media (max-width: 768px) {
                .nascor-testimonials-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
                .nascor-glass-card { flex: 0 0 85vw; }
                .nascor-testimonials-title { font-size: 2rem; }
            }
        </style>

        <div class="nascor-testimonials-wrapper">
            <div class="nascor-testimonials-header">
                <h2 class="nascor-testimonials-title">Clientes con requerimiento de mejoras</h2>
                <div class="nascor-controls">
                    <button class="nascor-btn" id="nsc-prev" aria-label="Anterior">❮</button>
                    <button class="nascor-btn" id="nsc-next" aria-label="Siguiente">❯</button>
                </div>
            </div>

            <div class="nascor-slider-track" id="nsc-slider-track">
                <?php foreach ($testimonios as $testimonio) : ?>
                    <div class="nascor-glass-card">
                        <div class="nascor-card-content">
                            <div class="nascor-quote-icon">❝</div>
                            <h3 class="nascor-card-title"><?php echo esc_html($testimonio['title']); ?></h3>
                            <div class="nascor-stars">★★★★★</div>
                            <p class="nascor-card-text"><?php echo esc_html($testimonio['text']); ?></p>
                        </div>
                        <div class="nascor-card-footer">
                            <div class="nascor-client-img"><?php echo esc_html($testimonio['icon']); ?></div>
                            <div class="nascor-client-info">
                                <h4><?php echo esc_html($testimonio['name']); ?></h4>
                                <p><?php echo esc_html($testimonio['role']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const track = document.getElementById('nsc-slider-track');
                if(!track) return;
                const btnNext = document.getElementById('nsc-next');
                const btnPrev = document.getElementById('nsc-prev');
                
                const scrollAmount = () => {
                    const card = track.querySelector('.nascor-glass-card');
                    const gap = parseInt(window.getComputedStyle(track).gap) || 0;
                    return card.offsetWidth + gap;
                };

                btnNext.addEventListener('click', () => track.scrollBy({ left: scrollAmount(), behavior: 'smooth' }));
                btnPrev.addEventListener('click', () => track.scrollBy({ left: -scrollAmount(), behavior: 'smooth' }));

                let autoPlay = setInterval(() => {
                    if(track.scrollLeft + track.clientWidth >= track.scrollWidth - 10) {
                        track.scrollTo({ left: 0, behavior: 'smooth' });
                    } else {
                        track.scrollBy({ left: scrollAmount(), behavior: 'smooth' });
                    }
                }, 4000);

                track.addEventListener('mouseenter', () => clearInterval(autoPlay));
                track.addEventListener('touchstart', () => clearInterval(autoPlay));
            });
        </script>
        <?php
        return ob_get_clean();
    }

    /**
     * SHORTCODE 2: PORTAFOLIO 3D [nascor_proyectos]
     */
    public function render_proyectos() {
        // Información inyectada directamente en código (Cero latencia de BD)
        $proyectos = [
            [
                'id' => 1,
                'status' => 'Finalizado',
                'title' => 'GamerslandPro',
                'desc' => 'Cliente solicitó dominio gratuito por lo cual le creamos un subdominio. Sitio web de compra de juegos digitales con sistema de suscripción y foro.',
                'link' => 'https://gamerslandpro.nascor.ar',
                'logo' => 'https://nascor.ar/wp-content/uploads/2026/03/gamerslandpro.png'
            ],
            [
                'id' => 2,
                'status' => 'Finalizado',
                'title' => 'NumeroloGuia',
                'desc' => 'Proyecto personal de nuestro cliente, desarrollado con tienda online, agenda automatizada mediante Google Calendar con sistema avanzado y seguro de automatización de reserva.',
                'link' => 'https://numerologuia.net',
                'logo' => 'https://nascor.ar/wp-content/uploads/2026/03/logo-numerologuia.png'
            ],
            [
                'id' => 3,
                'status' => 'Finalizado',
                'title' => 'Reskata',
                'desc' => 'Evento de Basketball en Caracas, estrategia avanzada en redes sociales, caso de éxito con más de 2 millones de reproducciones en Facebook y un millón de reproducciones en TikTok.',
                'link' => 'https://reskataofficial.com',
                'logo' => 'https://nascor.ar/wp-content/uploads/2026/03/Reskata-Logo-final.webp'
            ],
            [
                'id' => 4,
                'status' => 'En progreso',
                'title' => 'Red Telecom & System, C.A.',
                'desc' => 'Empresa en Venezuela de telecomunicaciones: cableado y seguridad.',
                'link' => '',
                'logo' => 'https://nascor.ar/wp-content/uploads/2026/06/RTS-350px.webp'
            ],
            [
                'id' => 5,
                'status' => 'En progreso',
                'title' => 'Clases de inglés',
                'desc' => 'Proyecto personal del cliente sobre cursos, herramientas dinámicas y conexiones con IA, automatización de mail y paneles personalizados para alumnos y administrador.',
                'link' => '',
                'logo' => 'https://ingles.nascor.ar/wp-content/uploads/2020/04/vanessa-morado-a.png'
            ]
        ];

        // Preparar JSON para el Frontend
        $json_data = htmlspecialchars(json_encode($proyectos), ENT_QUOTES, 'UTF-8');

        ob_start();
        ?>
        <style>
            /* Portafolio 3D con estilo Glassmorphism integrado */
            .portafolio-360-container { width: 100%; max-width: 1400px; margin: 0 auto; overflow: hidden; padding: 40px 0; font-family: var(--nsc-font-text); }
            .p360-header { margin-bottom: 2rem; padding: 0 1rem; }
            .p360-main-title { font-family: var(--nsc-font-title); font-size: 2.5rem; color: #ffffff; margin: 0; text-shadow: 0 0 15px rgba(15, 235, 244, 0.3); }

            .p360-escenario { position: relative; height: 450px; perspective: 1200px; display: flex; justify-content: center; align-items: center; margin-bottom: 20px; }
            .p360-carrusel { position: relative; width: 300px; height: 180px; transform-style: preserve-3d; transition: transform 0.8s cubic-bezier(0.25, 0.8, 0.25, 1); }
            
            .p360-item { 
                position: absolute; 
                width: 300px; height: 180px; 
                cursor: pointer; transition: opacity 0.3s ease, transform 0.3s ease; 
                -webkit-box-reflect: below 5px linear-gradient(transparent, transparent, rgba(0,0,0,0.2));
            }
            .p360-item img {
                width: 100%; height: 100%; object-fit: contain; border-radius: 16px;
                background: var(--nsc-glass-bg); backdrop-filter: blur(10px);
                border: 1px solid var(--nsc-glass-border);
                box-shadow: 0 10px 30px rgba(0,0,0,0.5); padding: 15px;
                transition: all 0.3s ease;
            }
            .p360-item:hover img { border-color: var(--nsc-neon-cyan); box-shadow: 0 0 20px rgba(15, 235, 244, 0.3); filter: brightness(1.2); }

            .p360-nav-btn {
                position: absolute; top: 50%; transform: translateY(-50%);
                background: var(--nsc-glass-bg); border: 1px solid var(--nsc-glass-border);
                backdrop-filter: blur(10px); color: var(--nsc-neon-cyan);
                width: 50px; height: 50px; border-radius: 50%; font-size: 1.5rem;
                display: flex; align-items: center; justify-content: center;
                cursor: pointer; transition: all 0.3s ease; z-index: 100;
            }
            .p360-nav-btn:hover { background: rgba(15, 235, 244, 0.1); border-color: var(--nsc-neon-cyan); box-shadow: 0 0 15px rgba(15, 235, 244, 0.4); }
            .p360-prev { left: 5%; }
            .p360-next { right: 5%; }

            /* Panel de detalles estilo Glassmorphism */
            .p360-detalles { 
                position: relative; background: var(--nsc-glass-bg); backdrop-filter: blur(15px);
                border: 1px solid var(--nsc-glass-border); padding: 40px; border-radius: 24px;
                box-shadow: 0 15px 40px rgba(0,0,0,0.5); animation: fadeIn 0.5s ease; margin-top: 40px; 
            }
            .p360-cerrar { position: absolute; top: 20px; right: 25px; background: transparent; border: none; font-size: 32px; color: var(--nsc-neon-magenta); cursor: pointer; transition: 0.2s; }
            .p360-cerrar:hover { color: var(--nsc-neon-cyan); transform: scale(1.1); }
            
            .p360-top-section { display: flex; flex-wrap: wrap; gap: 40px; align-items: center; }
            .p360-texto-izq { flex: 1; min-width: 300px; }
            .p360-img-der { flex: 1; min-width: 300px; display: flex; justify-content: center; align-items: center; background: rgba(0,0,0,0.2); padding: 20px; border-radius: 16px; border: 1px solid rgba(255,255,255,0.05); }
            .p360-img-der img { max-width: 100%; height: auto; border-radius: 8px; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.4)); }
            
            .p360-status-badge { display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; text-transform: uppercase; margin-bottom: 15px; letter-spacing: 1px; }
            .status-finalizado { background: rgba(15, 235, 244, 0.15); color: var(--nsc-neon-cyan); border: 1px solid var(--nsc-neon-cyan); }
            .status-progreso { background: rgba(204, 153, 204, 0.15); color: var(--nsc-neon-magenta); border: 1px solid var(--nsc-neon-magenta); }

            .p360-titulo { font-family: var(--nsc-font-title); font-size: 2rem; color: #fff; margin-bottom: 15px; }
            .p360-desc { color: var(--nsc-text-main); line-height: 1.6; margin-bottom: 25px; font-size: 1.05rem; }
            
            .p360-enlace-btn { 
                display: inline-block; padding: 12px 28px; border-radius: 30px; font-weight: bold; text-decoration: none;
                background: linear-gradient(135deg, var(--nsc-neon-cyan), var(--nsc-neon-magenta));
                color: #0f172a !important; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(15, 235, 244, 0.3);
            }
            .p360-enlace-btn:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(204, 153, 204, 0.5); }

            @keyframes fadeIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

            @media (max-width: 768px) {
                .p360-escenario { height: 350px; }
                .p360-carrusel, .p360-item { width: 220px; height: 130px; }
                .p360-top-section { flex-direction: column; text-align: center; }
                .p360-main-title { font-size: 2rem; }
                .p360-titulo { font-size: 1.6rem; }
            }
        </style>

        <div class="portafolio-360-container" data-proyectos="<?php echo $json_data; ?>">
            <div class="p360-header">
                <h2 class="p360-main-title">Proyectos desarrollados desde 0</h2>
            </div>

            <div class="p360-escenario">
                <div class="p360-carrusel">
                    <?php 
                    $contador = 0;
                    foreach ($proyectos as $p) {
                        $loading = ($contador < 3) ? 'fetchpriority="high"' : 'loading="lazy"';
                        echo sprintf(
                            '<div class="p360-item" data-id="%d">
                                <img src="%s" alt="%s" %s decoding="async">
                            </div>',
                            $p['id'], esc_url($p['logo']), esc_attr($p['title']), $loading
                        );
                        $contador++;
                    }
                    ?>
                </div>
                <button class="p360-nav-btn p360-prev" aria-label="Anterior">❮</button>
                <button class="p360-nav-btn p360-next" aria-label="Siguiente">❯</button>
            </div>

            <div class="p360-detalles" style="display: none;">
                <button class="p360-cerrar" aria-label="Cerrar">&times;</button>
                <div class="p360-top-section">
                    <div class="p360-texto-izq">
                        <span class="p360-status-badge"></span>
                        <h3 class="p360-titulo"></h3>
                        <div class="p360-desc"></div>
                        <a href="#" class="p360-enlace-btn" target="_blank" rel="noopener noreferrer">Ver Sitio Web</a>
                    </div>
                    <div class="p360-img-der">
                        <img src="" alt="Logo del proyecto" loading="lazy" decoding="async" />
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const container = document.querySelector(".portafolio-360-container");
                if (!container) return;
                
                const dataRaw = container.getAttribute("data-proyectos");
                const proyectos = JSON.parse(dataRaw);
                const carrusel = container.querySelector(".p360-carrusel");
                const items = container.querySelectorAll(".p360-item");
                const btnPrev = container.querySelector(".p360-prev");
                const btnNext = container.querySelector(".p360-next");
                const panelDetalles = container.querySelector(".p360-detalles");
                const btnCerrar = container.querySelector(".p360-cerrar");
                
                const elTitulo = container.querySelector(".p360-titulo");
                const elDesc = container.querySelector(".p360-desc");
                const elStatus = container.querySelector(".p360-status-badge");
                const elImg = container.querySelector(".p360-img-der img");
                const elBtnLink = container.querySelector(".p360-enlace-btn");

                let anguloActual = 0;
                const totalItems = items.length;
                const anguloPorItem = totalItems > 0 ? 360 / totalItems : 0;
                const anchoItem = window.innerWidth < 768 ? 240 : 320; 
                const radio = totalItems <= 1 ? 0 : Math.max(anchoItem, (totalItems * anchoItem) / (2 * Math.PI));

                items.forEach((item, index) => {
                    const angulo = index * anguloPorItem;
                    item.style.transform = `rotateY(${angulo}deg) translateZ(${radio}px)`;
                    
                    item.addEventListener("click", () => {
                        anguloActual = -angulo;
                        carrusel.style.transform = `rotateY(${anguloActual}deg)`;
                        mostrarDetalles(proyectos.find(p => p.id == item.getAttribute("data-id")));
                    });
                });

                btnNext.addEventListener("click", () => {
                    anguloActual -= anguloPorItem;
                    carrusel.style.transform = `rotateY(${anguloActual}deg)`;
                });

                btnPrev.addEventListener("click", () => {
                    anguloActual += anguloPorItem;
                    carrusel.style.transform = `rotateY(${anguloActual}deg)`;
                });

                btnCerrar.addEventListener("click", () => {
                    panelDetalles.style.display = "none";
                });

                function mostrarDetalles(proyecto) {
                    if(!proyecto) return;
                    
                    panelDetalles.style.display = "block";
                    panelDetalles.style.animation = "none";
                    setTimeout(() => panelDetalles.style.animation = "", 10);

                    elTitulo.textContent = proyecto.title;
                    elDesc.innerHTML = proyecto.desc;
                    elImg.src = proyecto.logo;
                    
                    // Lógica del Badge (Estado)
                    elStatus.textContent = proyecto.status;
                    elStatus.className = 'p360-status-badge ' + (proyecto.status === 'Finalizado' ? 'status-finalizado' : 'status-progreso');
                    
                    if (proyecto.link && proyecto.link !== "") {
                        elBtnLink.href = proyecto.link;
                        elBtnLink.style.display = "inline-block";
                    } else {
                        elBtnLink.style.display = "none";
                    }
                    
                    // Auto-scroll suave hacia los detalles
                    panelDetalles.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        </script>
        <?php
        return ob_get_clean();
    }
}

new Nascor_Futuristic_Showcase();