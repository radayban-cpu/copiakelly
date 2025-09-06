@extends('layouts.app')

@section('title', 'Resumen - Mi Sitio')
@section('body-class', 'resume-page')

@section('content')
  <!-- ======= Resume Section ======= -->
  <section id="resume" class="resume section">
    <div class="container" data-aos="fade-up">

      <div class="section-title">
        <h2>Resumen</h2>
        <p>Mi experiencia y formación</p>
      </div>

      <div class="row">
        <div class="col-lg-6">
          <h3 class="resume-title">Educación</h3>
          <div class="resume-item">
            <h4>Licenciatura en Diseño Gráfico</h4>
            <h5>2013 - 2017</h5>
            <p><em>Universidad de Arte, San Francisco, EE.UU.</em></p>
            <p>Formación académica en diseño visual, ilustración digital, y comunicación visual aplicada a proyectos artísticos y comerciales.</p>
          </div>
          <div class="resume-item">
            <h4>Diplomado en Ilustración Digital</h4>
            <h5>2018</h5>
            <p><em>Instituto Creativo Global</em></p>
            <p>Especialización en técnicas digitales, herramientas gráficas avanzadas y narrativa visual.</p>
          </div>
        </div>

        <div class="col-lg-6">
          <h3 class="resume-title">Experiencia Profesional</h3>
          <div class="resume-item">
            <h4>Ilustradora Freelance</h4>
            <h5>2019 - Presente</h5>
            <p><em>San Francisco, EE.UU.</em></p>
            <ul>
              <li>Creación de ilustraciones personalizadas para clientes internacionales.</li>
              <li>Colaboración en proyectos de arte digital y branding visual.</li>
              <li>Desarrollo de personajes y arte conceptual para videojuegos.</li>
            </ul>
          </div>
          <div class="resume-item">
            <h4>Diseñadora Gráfica</h4>
            <h5>2017 - 2019</h5>
            <p><em>Agencia Creativa VisionArt</em></p>
            <ul>
              <li>Diseño de materiales publicitarios y contenido visual para redes sociales.</li>
              <li>Participación en campañas creativas y eventos artísticos.</li>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </section>
  <!-- End Resume Section -->
@endsection
