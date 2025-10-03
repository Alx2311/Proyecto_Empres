<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mantenimiento Industrial</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Global palette (applies to the whole page) */
    :root{
      --red-dark: #8B0000; /* Fuerza */
      --charcoal: #1C1C1C; /* Determinación */
      --steel: #4B4B4B; /* Perseverancia */
      --orange-intense: #FF6F00; /* Ingenio */
      --smoke: #F5F5F5; /* Blanco humo */
      /* semantic tokens */
      --primary: var(--red-dark);
      --accent: var(--orange-intense);
      --muted: var(--steel);
      --bg: #ffffff;
    }
    /* Global base styles using the palette */
    body { background: var(--smoke); color: var(--charcoal); }
    h1,h2,h3,h4,h5,h6 { color: var(--charcoal); font-family: 'Poppins', sans-serif; }
    p, .text-muted { color: var(--steel); }
    a { color: var(--red-dark); }
    a:hover, a:focus { color: var(--orange-intense); text-decoration: none; }

    /* Buttons: primary uses red-dark, accents use orange */
    .btn-primary { background: var(--red-dark); border-color: var(--red-dark); color: #fff; }
    .btn-primary:hover, .btn-primary:focus { background: var(--charcoal); border-color: var(--charcoal); }
    .btn-outline-primary { border-color: var(--red-dark); color: var(--red-dark); }
    .btn-outline-primary:hover { background: rgba(139,0,0,0.06); }

    /* Navbar adjustments to integrate palette */
    .navbar-custom { background: var(--charcoal); }
    .navbar-custom .navbar-brand { color: #fff; }
    .navbar-custom .nav-link { color: rgba(255,255,255,0.9); }

    /* Cards and panels */
    .card { background: #fff; border: 1px solid rgba(75,75,75,0.06); }
    .feature-card { background: #fff; }

    /* CTA strip uses palette gradient if not already set */
    .cta-strip { background: linear-gradient(90deg,var(--red-dark), var(--orange-intense)); }

    /* Footer-ish small blocks (if placed inside pages) */
    .page-legal { background: transparent; color: var(--steel); }
    /* Navbar enhancements */
  .navbar-custom .navbar-nav { display:flex; gap: .9rem; align-items: center; }
    .navbar-custom .navbar-brand { margin-right: 1rem; }
  .navbar-custom { transition: padding .25s ease, background-color .25s ease, box-shadow .25s ease; padding: 1rem 1rem; background-color: var(--charcoal); }
    .navbar-custom .navbar-brand { font-size: 1.6rem; font-weight: 700; letter-spacing: .6px; transition: font-size .25s ease; }
  .navbar-custom .nav-link { position: relative; transition: color .18s ease; padding: .45rem .6rem; color: #fff; }
  .navbar-custom .nav-link::after { content: ''; position: absolute; left: 0; bottom: -6px; width: 0; height: 2px; background: var(--accent); transition: width .18s ease; }
    .navbar-custom .nav-link:hover::after, .navbar-custom .nav-link:focus::after { width: 100%; }

    /* Shrinked state when scrolled */
  .navbar-scrolled { padding: .45rem 1rem !important; box-shadow: 0 6px 18px rgba(0,0,0,.15); background-color: rgba(28,28,28,.06); }
    .navbar-scrolled .navbar-brand { font-size: 1.25rem; }

    /* Search box styles */
    .nav-search { position: relative; }
    .nav-search-input { width: 0; opacity: 0; transition: width .22s ease, opacity .22s ease; border-radius: 20px; padding: .375rem .75rem; }
    .nav-search.open .nav-search-input { width: 220px; opacity: 1; }
  .search-suggestions { position: absolute; right: 0; top: 44px; background: var(--smoke); border: 1px solid rgba(75,75,75,.08); box-shadow: 0 6px 20px rgba(0,0,0,.06); width: 100%; max-width: 320px; z-index: 1050; display: none; }
    .search-suggestions ul { list-style: none; margin: 0; padding: .25rem 0; }
    .search-suggestions li { padding: .5rem .75rem; cursor: pointer; }
  .search-suggestions li:hover { background: rgba(0,0,0,0.03); }

    /* Small screens adjustments */
    @media (max-width: 576px) {
      .navbar-custom .navbar-brand { font-size: 1.25rem; }
      .nav-search.open .nav-search-input { width: 140px; }
      /* On small screens the collapse stacks links vertically - remove horizontal gap to avoid extra spacing */
      .navbar-custom .navbar-nav { gap: 0; }
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark navbar-custom fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">CADE</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="?controller=cliente&action=listar">Clientes</a></li>
        <li class="nav-item"><a class="nav-link" href="?controller=servicio&action=listar">Servicios</a></li>
        <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
      </ul>

      <!-- Search control -->
      <div class="d-flex align-items-center ms-3">
        <div class="nav-search" id="navSearch">
          <button class="btn btn-sm btn-outline-light me-2" id="searchToggle" aria-label="Abrir búsqueda">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
              <path d="M11.742 10.344a6.5 6.5 0 10-1.397 1.398h-.001l3.85 3.85a1 1 0 001.415-1.415l-3.85-3.85zM12 6.5a5.5 5.5 0 11-11 0 5.5 5.5 0 0111 0z"/>
            </svg>
          </button>
          <div class="d-inline-block nav-search-wrapper">
            <input id="navSearchInput" class="form-control nav-search-input" type="search" placeholder="Buscar servicios..." aria-label="Buscar servicios">
            <div class="search-suggestions bg-white rounded" id="searchSuggestions">
              <ul id="suggestionsList"></ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- small script to handle navbar animations and search suggestions -->
<script>
  (function(){
    var navbar = document.querySelector('.navbar-custom');
    var searchToggle = document.getElementById('searchToggle');
    var navSearch = document.getElementById('navSearch');
    var navInput = document.getElementById('navSearchInput');
    var suggestions = document.getElementById('searchSuggestions');
    var suggestionsList = document.getElementById('suggestionsList');

    // shrink navbar on scroll
    function onScroll(){
      if (window.scrollY > 60) navbar.classList.add('navbar-scrolled');
      else navbar.classList.remove('navbar-scrolled');
    }
    document.addEventListener('scroll', onScroll, {passive:true});
    onScroll();

    // search toggle
    searchToggle && searchToggle.addEventListener('click', function(e){
      e.preventDefault();
      navSearch.classList.toggle('open');
      if (navSearch.classList.contains('open')) { setTimeout(function(){ navInput.focus(); },120); }
      else { navInput.blur(); hideSuggestions(); }
    });

    // basic suggestions (example static list) - replace with dynamic source if needed
    var sample = ['Gemelos digitales','Inspección termográfica','Mantenimiento predictivo','Monitoreo de condición','Servicios a medida'];
    function showSuggestions(filtered){
      suggestions.style.display = 'block';
      suggestionsList.innerHTML = '';
      (filtered.length ? filtered : sample).forEach(function(item){
        var li = document.createElement('li'); li.textContent = item;
        li.addEventListener('click', function(){ navInput.value = item; submitSearch(); });
        suggestionsList.appendChild(li);
      });
    }
    function hideSuggestions(){ suggestions.style.display = 'none'; }

    navInput && navInput.addEventListener('input', function(e){
      var v = this.value.trim().toLowerCase();
      if (!v) { hideSuggestions(); return; }
      var filtered = sample.filter(function(s){ return s.toLowerCase().indexOf(v) !== -1; });
      showSuggestions(filtered);
    });

    // submit search: redirect to servicios list with query param
    function submitSearch(){
      var q = encodeURIComponent(navInput.value.trim());
      if (!q) return;
      window.location.href = '?controller=servicio&action=listar&query=' + q;
    }
    navInput && navInput.addEventListener('keydown', function(e){ if (e.key === 'Enter') { submitSearch(); } });

    // click outside closes suggestions and search
    document.addEventListener('click', function(e){
      if (!navSearch.contains(e.target)) { navSearch.classList.remove('open'); hideSuggestions(); }
    });
  })();
</script>

<div class="container my-5">
