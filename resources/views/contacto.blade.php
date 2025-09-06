@extends('layouts.app')

@section('title', 'Contacto - Mi Sitio')
@section('body-class', 'contact-page')

@section('content')
  <!-- ======= Contact Section ======= -->
  <section id="contact" class="contact section">

    <div class="container section-title" data-aos="fade-up">
      <h2>Contacto</h2>
      <p>Podés escribirme directamente con el siguiente formulario o por los medios de contacto.</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row gy-4">

        <div class="col-lg-5">
          <div class="info-wrap">

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Dirección</h3>
                <p>A108 Adam Street, New York, NY 535022</p>
              </div>
            </div>

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Teléfono</h3>
                <p>+1 5589 55488 55</p>
              </div>
            </div>

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email</h3>
                <p>info@example.com</p>
              </div>
            </div>

            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1ses!2sus!4v1676961268712!5m2!1ses!2sus"
              frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy"></iframe>
          </div>
        </div>

        <div class="col-lg-7">
          <form action="{{ asset('forms/contact.php') }}" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
            <div class="row gy-4">

              <div class="col-md-6">
                <label for="name-field" class="pb-2">Tu Nombre</label>
                <input type="text" name="name" id="name-field" class="form-control" required>
              </div>

              <div class="col-md-6">
                <label for="email-field" class="pb-2">Tu Correo</label>
                <input type="email" class="form-control" name="email" id="email-field" required>
              </div>

              <div class="col-md-12">
                <label for="subject-field" class="pb-2">Asunto</label>
                <input type="text" class="form-control" name="subject" id="subject-field" required>
              </div>

              <div class="col-md-12">
                <label for="message-field" class="pb-2">Mensaje</label>
                <textarea class="form-control" name="message" rows="10" id="message-field" required></textarea>
              </div>

              <div class="col-md-12 text-center">
                <div class="loading">Cargando...</div>
                <div class="error-message"></div>
                <div class="sent-message">¡Tu mensaje fue enviado, gracias!</div>

                <button type="submit">Enviar Mensaje</button>
              </div>

            </div>
          </form>
        </div>

      </div>
    </div>
  </section>
  <!-- End Contact Section -->
@endsection
