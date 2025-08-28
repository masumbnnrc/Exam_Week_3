{{-- resources/views/pages/about.blade.php --}}
@extends('layouts.master')
@section('title', 'About — Personal Portfolio')

@section('content')
<section class="section panel alt">
  <div class="container">
    <h1 class="section-title mb-4">About</h1>
    <div class="row g-4 align-items-center">
      <div class="col-md-4 text-center">
        <img class="img-fluid rounded-4 shadow" src="{{ 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1600&auto=format&fit=crop' }}" alt="About">
      </div>
      <div class="col-md-8">
        <p class="lead">I craft fast, accessible, and maintainable web applications using Laravel and modern front‑end tooling.</p>
        <p class="subtle">From API design to UX polish, I love shipping products that feel delightful and dependable.</p>
        <div class="row g-3 mt-2">
          <div class="col-md-6"><div class="p-3 bg-white border rounded-3 h-100"><i class="fa-solid fa-rocket me-2"></i> 5+ years building production apps</div></div>
          <div class="col-md-6"><div class="p-3 bg-white border rounded-3 h-100"><i class="fa-solid fa-shield-halved me-2"></i> Security‑minded, test‑covered code</div></div>
          <div class="col-md-6"><div class="p-3 bg-white border rounded-3 h-100"><i class="fa-solid fa-layer-group me-2"></i> Clean architecture & reusable components</div></div>
          <div class="col-md-6"><div class="p-3 bg-white border rounded-3 h-100"><i class="fa-solid fa-users me-2"></i> Clear communication & teamwork</div></div>
        </div>
        <a class="btn btn-brand mt-4" href="{{ route('projects') }}"><i class="fa-solid fa-briefcase me-2"></i>See My Work</a>
      </div>
    </div>
  </div>
</section>
@endsection
