<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Servicios de Mantenimiento Industrial - CADE</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0A3D62;     
      --accent: #F39C12;      
      --danger: #C0392B;      
      --dark: #1B1B1B;        
      --gray-steel: #4E5D6C;  
      --light-gray: #ECEFF1;  
      --success: #27AE60;
      --white: #FFFFFF;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: var(--light-gray);
      color: var(--dark);
      line-height: 1.6;
      overflow-x: hidden;
    }

    h1, h2, h3 {
      font-family: 'Montserrat', sans-serif;
      font-weight: 700;
      margin: 0 0 1rem 0;
    }

    h1 { font-size: 3rem; }
    h2 { font-size: 2.2rem; }
    h3 { font-size: 1.5rem; }

    header {
      background: var(--dark);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 3rem;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    header h2 { margin: 0; font-size: 1.8rem; }
    header nav {
      display: flex;
      align-items: center;
    }
    header nav a {
      color: white;
      text-decoration: none;
      margin: 0 1rem;
      font-weight: 500;
      transition: color 0.3s ease;
    }
    header nav a:hover { color: var(--accent); }
    header nav a.active { color: var(--accent); border-bottom: 2px solid var(--accent); padding-bottom: 0.5rem; }

    .hero {
      background: linear-gradient(rgba(27,27,27,0.8), rgba(27,27,27,0.8)),
        url('https://picsum.photos/id/1011/1600/800') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 8rem 2rem 6rem;
      position: relative;
    }
    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: inherit;
      z-index: -1;
    }
    .hero h1 { 
      font-size: 3.5rem; 
      color: var(--accent); 
      margin-bottom: 1.5rem;
      animation: fadeInUp 1s ease-out;
    }
    .hero p { 
      font-size: 1.3rem; 
      margin: 1.5rem auto 2rem; 
      max-width: 800px; 
      animation: fadeInUp 1s ease-out 0.2s both;
    }
    .hero button {
      background: var(--accent); 
      border: none; 
      padding: 1.2rem 2.5rem;
      font-size: 1.1rem; 
      font-weight: bold; 
      border-radius: 50px;
      cursor: pointer; 
      transition: all 0.3s ease;
      animation: fadeInUp 1s ease-out 0.4s both;
    }
    .hero button:hover { 
      background: var(--danger); 
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(240, 156, 18, 0.4);
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .features {
      display: grid; 
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2rem; 
      padding: 4rem 3rem; 
      background: var(--white);
    }
    .feature-card {
      background: var(--white); 
      border-left: 5px solid var(--accent);
      border-radius: 15px; 
      padding: 2rem;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      text-align: center;
    }
    .feature-card:hover { 
      transform: translateY(-10px); 
      box-shadow: 0 15px 30px rgba(0,0,0,0.15); 
    }
    .feature-card h3 { 
      color: var(--primary); 
      margin-bottom: 1rem; 
      font-size: 1.8rem;
    }
    .feature-card p {
      color: var(--gray-steel);
      font-size: 1.1rem;
    }

    .services {
      padding: 4rem 3rem;
      background: var(--light-gray);
      text-align: center;
    }
    .services h2 {
      color: var(--primary);
      margin-bottom: 2rem;
    }
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      max-width: 1200px;
      margin: auto;
    }
    .service-item {
      background: var(--white);
      padding: 2rem;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
    }
    .service-item:hover {
      transform: translateY(-5px);
    }
    .service-item h3 {
      color: var(--accent);
      margin-bottom: 1rem;
    }

    .about {
      padding: 4rem 3rem;
      background: var(--gray-steel);
      color: white;
      text-align: center;
    }
    .about h2 { 
      color: var(--accent); 
      margin-bottom: 2rem; 
    }
    .about p { 
      max-width: 900px; 
      margin: 0 auto 2rem; 
      font-size: 1.2rem;
    }

    .about-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px,1fr));
      gap: 2rem;
      margin-top: 3rem;
    }
    .about-card {
      background: rgba(255,255,255,0.15);
      padding: 2rem;
      border-radius: 15px;
      text-align: left;
      transition: all 0.3s ease;
    }
    .about-card:hover {
      background: rgba(255,255,255,0.25);
      transform: translateY(-5px);
    }
    .about-card h3 { 
      color: var(--accent); 
      margin-bottom: 1rem; 
    }

    .safety {
      background: var(--white);
      padding: 4rem 3rem;
      text-align: center;
    }
    .safety h2 { 
      color: var(--primary); 
      margin-bottom: 2rem; 
    }
    .safety ul { 
      list-style: none; 
      padding: 0; 
      max-width: 800px; 
      margin: auto; 
    }
    .safety li { 
      padding: 1rem; 
      text-align: left; 
      background: var(--light-gray);
      margin: 0.5rem 0;
      border-radius: 10px;
      border-left: 4px solid var(--success);
      transition: all 0.3s ease;
    }
    .safety li:hover {
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .testimonials {
      background: var(--white);
      padding: 4rem 3rem;
      text-align: center;
    }

    .testimonials h2 {
      margin-bottom: 3rem;
      color: var(--primary);
    }

    .testimonials-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      max-width: 1200px;
      margin: auto;
    }

    .testimonial {
      background: var(--light-gray);
      border-left: 5px solid var(--primary);
      padding: 2rem;
      border-radius: 15px;
      font-style: italic;
      text-align: left;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      position: relative;
    }

    .testimonial::before {
      content: '"';
      font-size: 4rem;
      color: var(--accent);
      position: absolute;
      top: -10px;
      left: 20px;
      font-family: serif;
    }

    .testimonial:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .testimonial strong {
      display: block;
      margin-top: 1rem;
      font-style: normal;
      color: var(--dark);
      font-weight: 600;
      font-size: 1.1rem;
    }

    .cta {
      text-align: center; 
      background: linear-gradient(135deg, var(--primary), var(--gray-steel));
      color: white; 
      padding: 5rem 3rem;
      position: relative;
      overflow: hidden;
    }
    .cta::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(243,156,18,0.1) 0%, transparent 70%);
      animation: rotate 20s linear infinite;
    }
    @keyframes rotate {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    .cta h2 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      position: relative;
      z-index: 1;
    }
    .cta p {
      font-size: 1.2rem;
      margin-bottom: 2rem;
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
      position: relative;
      z-index: 1;
    }
    .cta button {
      background: var(--accent); 
      border: none;
      padding: 1.2rem 3rem; 
      font-size: 1.1rem; 
      font-weight: bold;
      border-radius: 50px; 
      cursor: pointer; 
      transition: all 0.3s ease;
      position: relative;
      z-index: 1;
    }
    .cta button:hover { 
      background: var(--danger); 
      transform: scale(1.05);
      box-shadow: 0 10px 25px rgba(240, 156, 18, 0.4);
    }

    .contact {
      background: var(--white);
      padding: 4rem 3rem;
      text-align: center;
    }
    .contact h2 {
      color: var(--primary);
      margin-bottom: 2rem;
    }
    .contact form {
      max-width: 700px;
      margin: auto;
      display: grid;
      gap: 1.5rem;
    }
    .contact input, 
    .contact textarea {
      padding: 1rem;
      border: 2px solid var(--light-gray);
      border-radius: 10px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
    }
    .contact input:focus, 
    .contact textarea:focus {
      outline: none;
      border-color: var(--accent);
    }
    .contact textarea {
      min-height: 120px;
      resize: vertical;
    }
    .contact button {
      background: var(--accent); 
      border: none; 
      padding: 1.2rem;
      font-size: 1.1rem; 
      font-weight: bold; 
      border-radius: 10px; 
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .contact button:hover { 
      background: var(--danger); 
      color: var(--white); 
      transform: translateY(-2px);
    }

    footer {
      background: var(--dark); 
      color: white;
      text-align: center; 
      padding: 2rem; 
      font-size: 0.95rem;
      position: relative;
    }
    footer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 1px;
      background: var(--gray-steel);
    }
    .footer-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      margin: auto;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .social-links a {
      color: white;
      margin: 0 0.5rem;
      font-size: 1.5rem;
      transition: color 0.3s ease;
    }
    .social-links a:hover {
      color: var(--accent);
    }

    /* Responsividad */
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        padding: 1rem;
        gap: 1rem;
      }
      header nav {
        flex-wrap: wrap;
        justify-content: center;
      }
      .hero h1 { font-size: 2.5rem; }
      .features, .services, .about, .safety, .testimonials, .cta, .contact {
        padding: 2rem 1rem;
      }
      .about-grid, .testimonials-grid, .services-grid {
        grid-template-columns: 1fr;
      }
      .footer-content {
        flex-direction: column;
        text-align: center;
      }
    }

    /* Smooth scroll */
    html {
      scroll-behavior: smooth;
    }
  </style>
</head>
<body>

  <header>
    <h2>⚙️ CADE</h2>
    <nav>
      <a href="#inicio" class="active">Inicio</a>
      <a href="#servicios">Servicios</a>
      <a href="#nosotros">Nosotros</a>
      <a href="#seguridad">Seguridad</a>
      <a href="#testimonios">Testimonios</a>
      <a href="#contacto">Contacto</a>
    </nav>
  </header>

  <section id="inicio" class="hero">
    <h1>Fuerza, Ingenio y Determinación</h1>
    <p>
      Cada máquina cuenta una historia de sacrificio y constancia.  
      Nuestro compromiso es mantener en movimiento los engranajes que sostienen a las empresas.  
      Con ingenio y precisión, transformamos el esfuerzo en resultados que perduran.  
      En CADE, combinamos experiencia técnica con un enfoque innovador para asegurar la máxima eficiencia en tu operación industrial.
    </p>
    <button onclick="document.getElementById('contacto').scrollIntoView({behavior: 'smooth'})">Solicitar Cotización Gratuita</button>
  </section>

  <section class="features" id="servicios">
    <div class="feature-card">
      <h3>🔧 Mantenimiento Preventivo</h3>
      <p>Planes personalizados para prolongar la vida útil de tu maquinaria, evitando paradas inesperadas y optimizando costos operativos a largo plazo.</p>
    </div>
    <div class="feature-card">
      <h3>⚡ Reparaciones Express</h3>
      <p>Respuesta inmediata 24/7 ante emergencias, con técnicos certificados que minimizan tiempos de inactividad y restauran la producción rápidamente.</p>
    </div>
    <div class="feature-card">
      <h3>🏭 Proyectos Industriales</h3>
      <p>Asesoría integral y ejecución de proyectos de optimización en planta, desde instalación hasta modernización de sistemas automatizados.</p>
    </div>
    <div class="feature-card">
      <h3>📊 Análisis Predictivo</h3>
      <p>Utilizando IoT y datos en tiempo real para predecir fallos antes de que ocurran, reduciendo riesgos y mejorando la eficiencia energética.</p>
    </div>
    <div class="feature-card">
      <h3>🛡️ Capacitación Técnica</h3>
      <p>Programas de entrenamiento para tu equipo, enfocados en mejores prácticas de mantenimiento y uso seguro de equipos industriales.</p>
    </div>
    <div class="feature-card">
      <h3>🌿 Sostenibilidad Industrial</h3>
      <p>Soluciones ecológicas para reducir el impacto ambiental, incluyendo auditorías energéticas y mantenimiento de sistemas de reciclaje.</p>
    </div>
  </section>

  <section class="services">
    <h2>Nuestros Servicios Detallados</h2>
    <div class="services-grid">
      <div class="service-item">
        <h3>Mantenimiento Eléctrico</h3>
        <p>Diagnóstico y reparación de sistemas eléctricos, PLC y controles automatizados. Garantizamos cumplimiento con normas internacionales como IEC y NFPA.</p>
      </div>
      <div class="service-item">
        <h3>Mantenimiento Mecánico</h3>
