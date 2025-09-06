@extends('layouts.app')

@section('title', 'Inicio - Mi Sitio')
@section('body-class', 'index-page')

@section('content')
  <!-- Hero Section -->
  <section id="hero" class="hero section light-background">
    <img src="{{ asset('assets/img/hero-bg.jpg') }}" alt="Hero Background" data-aos="fade-in">

    <div class="container text-center" data-aos="zoom-out" data-aos-delay="100">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h2>Bienvenido a Mi Sitio</h2>
          <p>Soy una ilustradora profesional de San Francisco</p>
          <a href="{{ route('acerca-de') }}" class="btn-get-started">Sobre mí</a>
        </div>
      </div>
    </div>
  </section>
  <!-- /Hero Section -->
@endsection
