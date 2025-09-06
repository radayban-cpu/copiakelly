@extends('layouts.app')

@section('title', 'Servicios - Mi Sitio')
@section('body-class', 'services-page')

@section('content')
  <!-- ======= Services Section ======= -->
  <section id="services" class="services section light-background">
    <div class="container" data-aos="fade-up">

      <div class="section-title">
        <h2>Servicios</h2>
        <p>Lo que ofrezco</p>
      </div>

      <div class="row gy-4">
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="service-item position-relative">
            <div class="icon"><i class="bi bi-brush"></i></div>
            <h4>Ilustración Personalizada</h4>
            <p>Creación de ilustraciones únicas adaptadas a las necesidades de cada cliente.</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="service-item position-relative">
            <div class="icon"><i class="bi bi-palette"></i></div>
            <h4>Diseño Digital</h4>
            <p>Diseño de material gráfico para redes sociales, marcas y proyectos comerciales.</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="service-item position-relative">
            <div class="icon"><i class="bi bi-camera"></i></div>
            <h4>Arte Conceptual</h4>
            <p>Desarrollo de personajes, escenarios y conceptos visuales para videojuegos y animaciones.</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
          <div class="service-item position-relative">
            <div class="icon"><i class="bi bi-card-image"></i></div>
            <h4>Ilustración Editorial</h4>
            <p>Arte visual para libros, revistas y proyectos editoriales en distintos formatos.</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
          <div class="service-item position-relative">
            <div class="icon"><i class="bi bi-laptop"></i></div>
            <h4>Diseño Web Creativo</h4>
            <p>Elementos visuales y recursos gráficos para potenciar la identidad en línea de marcas.</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
          <div class="service-item position-relative">
            <div class="icon"><i class="bi bi-heart"></i></div>
            <h4>Proyectos a Medida</h4>
            <p>Colaboración personalizada en proyectos creativos, artísticos y comerciales.</p>
          </div>
        </div>
      </div>

    </div>
  </section>
  <!-- End Services Section -->
@endsection
