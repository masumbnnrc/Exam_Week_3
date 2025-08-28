{{-- resources/views/pages/home.blade.php --}}
@extends('layouts.master')
@section('title', 'Home — Personal Portfolio')

@section('content')
<section class="masthead text-center">
  <div class="container py-5">
    <img class="rounded-circle avatar mb-4" src="{{ 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=800&auto=format&fit=crop&crop=faces' }}" width="160" height="160" alt="Profile">
    <h1 class="display-5 fw-bold mb-2">MASUM BILLAH</h1>
    <p class="lead subtle mb-4">Full Stack Developer · Open Source Enthusiast · Problem Solver</p>
    <div class="hero-buttons d-flex justify-content-center gap-3 flex-wrap">
      <a class="btn btn-brand btn-lg px-4 me-2" href="{{ route('projects') }}"><i class="fa-solid fa-briefcase me-2"></i>View Projects</a>
      <a class="btn btn-ghost btn-lg px-4" href="{{ route('contact') }}"><i class="fa-solid fa-paper-plane me-2"></i>Hire Me</a>
    </div>
    <div class="social mt-4 d-flex justify-content-center gap-2">
      <a aria-label="GitHub" href="https://github.com/yourname"><i class="fa-brands fa-github"></i></a>
      <a aria-label="LinkedIn" href="https://www.linkedin.com/in/yourname/"><i class="fa-brands fa-linkedin-in"></i></a>
      <a aria-label="Twitter" href="https://twitter.com/yourname"><i class="fa-brands fa-x-twitter"></i></a>
      <a aria-label="Email" href="mailto:you@example.com"><i class="fa-solid fa-envelope"></i></a>
    </div>
  </div>
</section>
<div class="divider"></div>
<section class="section panel">
  <div class="container">
    <h2 class="section-title mb-4">Skills</h2>
    <div class="row g-3">
      @foreach (['Laravel','PHP','MySQL','Vue/React','REST APIs','Bootstrap 5'] as $skill)
      <div class="col-6 col-md-4">
        <div class="d-flex align-items-center justify-content-center"><span class="badge-skill"><i class="fa-solid fa-check"></i>{{ $skill }}</span></div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endsection
