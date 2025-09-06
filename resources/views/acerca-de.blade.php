@extends('layouts.app')

@section('title', 'Acerca de - Mi Sitio')
@section('body-class', 'about-page')

@section('content')
  <!-- ======= About Section ======= -->
  <section id="about" class="about section">
    <div class="container" data-aos="fade-up">

      <div class="section-title">
        <h2>Acerca de</h2>
        <p>Conóceme mejor</p>
      </div>

      <div class="row">
        <div class="col-lg-4" data-aos="fade-right">
          <img src="{{ asset('assets/img/profile-img.jpg') }}" class="img-fluid" alt="Imagen de perfil">
        </div>
        <div class="col-lg-8 pt-4 pt-lg-0 content" data-aos="fade-left">
          <h3>{{ $dato->nombre }} {{ $dato->apellido }}</h3>
          <p class="fst-italic">
            {{ $dato->descripcion }}
          </p>
          <div class="row">
            <div class="col-lg-6">
              <ul>
                <li><i class="bi bi-chevron-right"></i> <strong>Cumpleaños:</strong> <span>{{ $dato->fecha_nacimiento }}</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Sitio Web:</strong> <span>www.misitio.com</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Teléfono:</strong> <span>+123 456 7890</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Ciudad:</strong> <span>{{ $dato->ciudad_domicilio }}</span></li>
              </ul>
            </div>
            <div class="col-lg-6">
              <ul>
                <li><i class="bi bi-chevron-right"></i> <strong>Edad:</strong> <span>30</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Grado:</strong> <span>Licenciatura</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span>correo@misitio.com</span></li>
                <li><i class="bi bi-chevron-right"></i> <strong>Freelance:</strong> <span>Disponible</span></li>
              </ul>
            </div>
          </div>
          <p>
            {{ $dato->descripcion }}
          </p>
        </div>
      </div>

    </div>
  </section>
  <!-- End About Section -->
@endsection
