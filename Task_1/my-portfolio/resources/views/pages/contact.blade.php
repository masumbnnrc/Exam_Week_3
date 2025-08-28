{{-- resources/views/pages/contact.blade.php --}}
@extends('layouts.master')
@section('title', 'Contact — Personal Portfolio')

@section('content')
<section class="section panel alt">
  <div class="container">
    <h1 class="section-title mb-4">Contact</h1>
    <div class="row">
      <div class="col-lg-8">
        <form method="post" action="#">
          @csrf
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" placeholder="Your name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" placeholder="name@example.com" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea class="form-control" rows="5" placeholder="How can I help?"></textarea>
          </div>
          <button class="btn btn-primary">Send</button>
        </form>
      </div>
      <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="p-3 bg-light rounded-3">
          <p class="mb-1"><i class="fa-solid fa-location-dot me-2"></i>Dhaka, Bangladesh</p>
          <p class="mb-1"><i class="fa-solid fa-envelope me-2"></i>you@example.com</p>
          <p class="mb-0"><i class="fa-brands fa-github me-2"></i>github.com/yourname</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
