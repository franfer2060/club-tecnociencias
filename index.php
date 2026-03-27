<?php
$status = $_GET['status'] ?? '';
$allowedStatus = ['ok', 'error', 'invalid'];
if (!in_array($status, $allowedStatus, true)) {
    $status = '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Club de Tecnociencias: formación presencial y virtual en electrónica, robótica, impresión 3D y desarrollo web para niñas, niños, adolescentes y jóvenes.">
  <meta name="keywords" content="electrónica, robótica, impresión 3D, desarrollo web, niños, adolescentes, jóvenes, clases virtuales, clases presenciales, Tumaco, Club de Tecnociencias">
  <meta name="author" content="Club de Tecnociencias">
  <title>Club de Tecnociencias | Formación en robótica, electrónica, impresión 3D y desarrollo web</title>
  <link rel="icon" href="favicon.ico">
  <link rel="preload" href="assets/fonts/Kanit-ExtraBold.ttf" as="font" type="font/ttf" crossorigin>
  <link rel="preload" href="assets/fonts/Kanit-Medium.ttf" as="font" type="font/ttf" crossorigin>
  <link rel="preload" href="assets/fonts/Kanit-Light.ttf" as="font" type="font/ttf" crossorigin>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <a class="skip-link" href="#contenido">Saltar al contenido principal</a>

  <header class="site-header" id="inicio">
    <div class="container header-inner">
      <a class="brand" href="#inicio" aria-label="Ir al inicio">
        <img src="assets/images/log.png" alt="Logo Club de Tecnociencias">
        <div>
          <span class="brand-title">Club de Tecnociencias</span>
          <span class="brand-subtitle">Aprender creando para transformar</span>
        </div>
      </a>

      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Abrir menú">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <nav class="main-nav" id="main-nav" aria-label="Navegación principal">
        <a href="#inicio">Inicio</a>
        <a href="#servicios">Servicios</a>
        <a href="#modalidades">Modalidades</a>
        <a href="#nosotros">Nosotros</a>
        <a href="#faq">Preguntas frecuentes</a>
        <a href="#contacto">Contacto</a>
        <a class="nav-highlight" href="pages/boletin.html" target="_blank" rel="noopener">Boletín</a>
      </nav>
    </div>
  </header>

  <main id="contenido">
    <section class="hero section">
      <div class="container hero-grid">
        <div class="hero-copy">
          <span class="eyebrow">Formación presencial y virtual</span>
          <h1>Electrónica, robótica, impresión 3D y desarrollo web para niñas, niños, adolescentes y jóvenes</h1>
          <p class="lead">Ofrecemos experiencias de aprendizaje prácticas, creativas y guiadas, diseñadas para fortalecer habilidades tecnológicas, pensamiento lógico, trabajo colaborativo e innovación desde edades tempranas.</p>
          <div class="hero-actions">
            <a class="btn btn-primary" href="#contacto">Solicitar información</a>
            <a class="btn btn-secondary" href="https://docs.google.com/forms/d/1Ebp2P6o6tvgMv9VDDyL-pfnM8TQrV0GYLZuRMplOivg/edit" target="_blank" rel="noopener">Agendar clase de cortesía</a>
          </div>
          <ul class="hero-highlights" aria-label="Beneficios principales">
            <li>Metodología práctica y activa</li>
            <li>Clases adaptadas por edad y nivel</li>
            <li>Atención presencial y virtual</li>
          </ul>
        </div>

        <div class="hero-visual">
          <div class="hero-card">
            <img id="hero-slider-image" src="assets/images/Compa.jpg" alt="Estudiantes participando en actividades del Club de Tecnociencias">
            <div class="hero-card-content">
              <p class="hero-card-label">Aprendizaje con propósito</p>
              <h2>Explorar, crear y resolver problemas reales</h2>
            </div>
          </div>
          <div class="slider-dots" aria-hidden="true">
            <button class="dot active" data-slide="0"></button>
            <button class="dot" data-slide="1"></button>
            <button class="dot" data-slide="2"></button>
            <button class="dot" data-slide="3"></button>
          </div>
        </div>
      </div>
    </section>

    <section class="trust-bar">
      <div class="container trust-grid">
        <article>
          <strong>Enfoque STEAM</strong>
          <span>Aprender haciendo, integrando ciencia, tecnología, arte e innovación.</span>
        </article>
        <article>
          <strong>Experiencias significativas</strong>
          <span>Procesos formativos orientados a la creatividad, la autonomía y la resolución de retos.</span>
        </article>
        <article>
          <strong>Acompañamiento cercano</strong>
          <span>Orientación pedagógica para estudiantes, familias e instituciones.</span>
        </article>
      </div>
    </section>

    <section class="section" id="servicios">
      <div class="container">
        <div class="section-heading">
          <span class="eyebrow">Servicios</span>
          <h2>Programas diseñados para aprender con claridad y motivación</h2>
          <p>La oferta puede desarrollarse por módulos, talleres, cursos o experiencias introductorias, de acuerdo con la edad, el nivel y los objetivos del grupo.</p>
        </div>

        <div class="cards-grid">
          <article class="service-card">
            <img src="assets/images/Wedo.jpg" alt="Taller de robótica educativa Wedo 2.0">
            <div>
              <h3>Robótica educativa inicial</h3>
              <p>Introducción al pensamiento computacional y la construcción de soluciones mediante kits como Wedo 2.0, favoreciendo la exploración, la secuencia lógica y el trabajo en equipo.</p>
            </div>
          </article>

          <article class="service-card">
            <img src="assets/images/Spike.jpg" alt="Taller de robótica educativa avanzada Spike Prime">
            <div>
              <h3>Robótica aplicada con Spike Prime</h3>
              <p>Experiencias más avanzadas para desarrollar programación, resolución de desafíos y prototipado con enfoque en innovación y tecnología aplicada.</p>
            </div>
          </article>

          <article class="service-card">
            <img src="assets/images/Kevin.jpg" alt="Taller de electrónica para principiantes">
            <div>
              <h3>Electrónica para principiantes</h3>
              <p>Fundamentos de circuitos, componentes y principios eléctricos para comprender cómo funcionan los dispositivos y construir proyectos básicos con sentido práctico.</p>
            </div>
          </article>

          <article class="service-card">
            <img src="assets/images/ploter.jpg" alt="Impresión 3D y prototipado creativo">
            <div>
              <h3>Impresión 3D y prototipado</h3>
              <p>Acercamiento al diseño y fabricación de piezas, estimulando la creatividad, la visualización espacial y la materialización de ideas tecnológicas.</p>
            </div>
          </article>

          <article class="service-card">
            <img src="assets/images/Crea.jpg" alt="Desarrollo web para jóvenes">
            <div>
              <h3>Desarrollo web creativo</h3>
              <p>Introducción a HTML, CSS y JavaScript para crear páginas web funcionales, visuales y usables, fortaleciendo competencias digitales para el presente y el futuro.</p>
            </div>
          </article>

          <article class="service-card">
            <img src="assets/images/Artes.jpg" alt="Actividades creativas complementarias del Club de Tecnociencias">
            <div>
              <h3>Experiencias creativas complementarias</h3>
              <p>Actividades que integran arte, diseño y pensamiento visual para enriquecer los procesos tecnológicos y favorecer aprendizajes más integrales.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="section section-alt" id="modalidades">
      <div class="container two-column">
        <div>
          <div class="section-heading left">
            <span class="eyebrow">Cómo se ofrece el servicio</span>
            <h2>Modalidades flexibles y navegación clara para el usuario</h2>
          </div>
          <div class="feature-list">
            <article>
              <h3>Presencial</h3>
              <p>Ideal para talleres prácticos, laboratorios, experiencias con kits de robótica, electrónica e impresión 3D.</p>
            </article>
            <article>
              <h3>Virtual</h3>
              <p>Clases sincrónicas con apoyo de recursos visuales, guías y seguimiento, pensadas para facilitar el acceso desde distintos lugares.</p>
            </article>
            <article>
              <h3>Por edades y niveles</h3>
              <p>Rutas para infancia, adolescencia y juventud, con contenidos ajustados al nivel de entrada del participante.</p>
            </article>
            <article>
              <h3>Para familias e instituciones</h3>
              <p>Se pueden estructurar procesos para grupos, colegios, proyectos comunitarios y experiencias especiales.</p>
            </article>
          </div>
        </div>

        <aside class="info-panel">
          <h3>Lo que una familia o institución necesita saber rápido</h3>
          <ul>
            <li>Qué aprende el estudiante</li>
            <li>Cómo se desarrolla cada clase</li>
            <li>Si la modalidad es presencial o virtual</li>
            <li>Para qué edades aplica</li>
            <li>Cómo solicitar información o agendar</li>
          </ul>
          <p>Por eso la web fue reorganizada con una navegación simple, llamadas a la acción visibles y secciones mejor jerarquizadas.</p>
        </aside>
      </div>
    </section>

    <section class="section" id="nosotros">
      <div class="container about-grid">
        <div class="about-image-wrap">
          <img src="assets/images/GrupLeg.jpg" alt="Equipo y participantes del Club de Tecnociencias">
        </div>
        <div>
          <div class="section-heading left">
            <span class="eyebrow">Nosotros</span>
            <h2>Una propuesta educativa que une tecnología, creatividad y formación humana</h2>
          </div>
          <p>En el Club de Tecnociencias promovemos experiencias de aprendizaje donde cada participante pueda imaginar, crear, experimentar y fortalecer habilidades del siglo XXI desde contextos cercanos y significativos.</p>
          <p>Nuestro propósito es acercar la tecnología a niñas, niños, adolescentes y jóvenes mediante procesos comprensibles, motivadores y prácticos, que además contribuyan a romper estereotipos y ampliar oportunidades formativas.</p>
          <div class="pill-row">
            <span>Creatividad</span>
            <span>Pensamiento lógico</span>
            <span>Trabajo colaborativo</span>
            <span>Innovación</span>
          </div>
        </div>
      </div>
    </section>

    <section class="section section-alt" id="faq">
      <div class="container">
        <div class="section-heading">
          <span class="eyebrow">Preguntas frecuentes</span>
          <h2>Información clara y oportuna para tomar decisiones</h2>
        </div>
        <div class="faq-list">
          <details>
            <summary>¿A quiénes están dirigidos los servicios?</summary>
            <p>A niñas, niños, adolescentes y jóvenes. Los contenidos pueden organizarse según la edad, el nivel de experiencia y el objetivo del proceso formativo.</p>
          </details>
          <details>
            <summary>¿Las clases pueden ser virtuales?</summary>
            <p>Sí. El servicio contempla modalidad presencial y virtual, dependiendo del tipo de taller, los recursos disponibles y las necesidades del grupo.</p>
          </details>
          <details>
            <summary>¿Qué áreas se trabajan?</summary>
            <p>Electrónica, robótica, impresión 3D, desarrollo web y experiencias complementarias de creatividad y diseño.</p>
          </details>
          <details>
            <summary>¿Cómo puedo solicitar información?</summary>
            <p>Puedes usar el formulario de contacto de esta página, escribir por WhatsApp o agendar una clase de cortesía mediante el enlace visible en la web.</p>
          </details>
        </div>
      </div>
    </section>

    <section class="section cta-band">
      <div class="container cta-band-inner">
        <div>
          <span class="eyebrow">Da el siguiente paso</span>
          <h2>Convierte la curiosidad en aprendizaje real</h2>
          <p>Solicita información y conoce la modalidad, enfoque y ruta formativa que mejor se adapta a tu necesidad.</p>
        </div>
        <a class="btn btn-primary" href="https://docs.google.com/forms/d/1Ebp2P6o6tvgMv9VDDyL-pfnM8TQrV0GYLZuRMplOivg/edit" target="_blank" rel="noopener">Agendar ahora</a>
      </div>
    </section>

    <section class="section" id="contacto">
      <div class="container contact-grid">
        <div>
          <div class="section-heading left">
            <span class="eyebrow">Contacto</span>
            <h2>Hablemos sobre el proceso que necesitas</h2>
            <p>Déjanos tus datos y tu mensaje. La página incluye un formulario más seguro y organizado para facilitar el contacto.</p>
          </div>

          <div class="contact-cards">
            <article>
              <h3>WhatsApp</h3>
              <a href="https://wa.me/573245656508" target="_blank" rel="noopener">324 565 6508</a>
            </article>
            <article>
              <h3>Correo</h3>
              <a href="mailto:clubdttumaco@gmail.com">clubdttumaco@gmail.com</a>
            </article>
            <article>
              <h3>Redes</h3>
              <div class="social-links">
                <a href="https://www.facebook.com/Club-de-Tecnociencias-Tumaco-104482512505601/" target="_blank" rel="noopener">Facebook</a>
                <a href="https://www.youtube.com/" target="_blank" rel="noopener">YouTube</a>
              </div>
            </article>
          </div>
        </div>

        <div class="form-panel">
          <?php if ($status === 'ok'): ?>
            <div class="alert success">Tu mensaje fue enviado correctamente.</div>
          <?php elseif ($status === 'invalid'): ?>
            <div class="alert warning">Por favor completa correctamente los campos obligatorios.</div>
          <?php elseif ($status === 'error'): ?>
            <div class="alert error">No fue posible enviar el mensaje en este momento. Intenta nuevamente.</div>
          <?php endif; ?>

          <form action="php/contacto.php" method="post" class="contact-form" novalidate>
            <div class="form-group">
              <label for="name">Nombre completo</label>
              <input type="text" id="name" name="name" placeholder="Escribe tu nombre" required>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="mail">Correo electrónico</label>
                <input type="email" id="mail" name="mail" placeholder="nombre@correo.com" required>
              </div>
              <div class="form-group">
                <label for="phone">Teléfono</label>
                <input type="tel" id="phone" name="phone" placeholder="Número de contacto" required>
              </div>
            </div>

            <div class="form-group">
              <label for="service">Servicio de interés</label>
              <select id="service" name="service">
                <option value="">Selecciona una opción</option>
                <option>Electrónica</option>
                <option>Robótica</option>
                <option>Impresión 3D</option>
                <option>Desarrollo web</option>
                <option>Información general</option>
              </select>
            </div>

            <div class="form-group">
              <label for="message">Mensaje</label>
              <textarea id="message" name="message" rows="6" placeholder="Cuéntanos qué necesitas" required></textarea>
            </div>

            <button class="btn btn-primary btn-block" type="submit">Enviar mensaje</button>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <div>
        <strong>Club de Tecnociencias</strong>
        <p>Formación tecnológica con enfoque creativo y pedagógico.</p>
      </div>
      <div>
        <p>&copy; <?php echo date('Y'); ?> Club de Tecnociencias. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>
