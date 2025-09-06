@extends('layouts.app')

@section('title', 'Portafolio - Mi Sitio')
@section('body-class', 'portfolio-page')

@section('content')
  <!-- ======= Portfolio Section ======= -->
  <section id="portfolio" class="portfolio section">
    <div class="container" data-aos="fade-up">

      <div class="section-title">
        <h2>Portafolio</h2>
        <p>Mis trabajos recientes</p>
      </div>

      <!-- Filtros -->
      <div class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
        <ul>
          <li data-filter="*" class="filter-active">Todos</li>
          <li data-filter=".filter-app">Aplicaciones</li>
          <li data-filter=".filter-product">Productos</li>
          <li data-filter=".filter-branding">Web</li>
        </ul>
      </div>

      <!-- Items -->
      <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
          <img src="{{ asset('assets/img/masonry-portfolio/masonry-portfolio-1.jpg') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>App 1</h4>
            <p>Ejemplo de aplicación</p>
            <a href="{{ asset('assets/img/masonry-portfolio/masonry-portfolio-1.jpg') }}" title="App 1" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
          </div>
        </div><!-- End Portfolio Item -->

        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
          <img src="{{ asset('assets/img/masonry-portfolio/masonry-portfolio-2.jpg') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>Producto 1</h4>
            <p>Ejemplo de producto</p>
            <a href="{{ asset('assets/img/masonry-portfolio/masonry-portfolio-2.jpg') }}" title="Producto 1" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
          </div>
        </div><!-- End Portfolio Item -->

        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
          <img src="{{ asset('assets/img/masonry-portfolio/masonry-portfolio-3.jpg') }}" class="img-fluid" alt="">
          <div class="portfolio-info">
            <h4>Web 1</h4>
            <p>Ejemplo de sitio web</p>
            <a href="{{ asset('assets/img/masonry-portfolio/masonry-portfolio-3.jpg') }}" title="Web 1" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
          </div>
        </div><!-- End Portfolio Item -->

      </div><!-- End Portfolio Container -->

    </div>
  </section>
  <!-- End Portfolio Section -->
@endsection
