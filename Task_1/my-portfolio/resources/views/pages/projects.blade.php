
@extends('layouts.master')
@section('title', 'Projects — Personal Portfolio')

@section('content')
<section class="section panel alt">
  <div class="container">
    <h1 class="section-title mb-4">Projects</h1>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card project-card h-100 shadow-sm">
          <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=1600&auto=format&fit=crop" class="card-img-top" alt="Project 1">
          <div class="card-body">
            <h5 class="card-title">Project 1</h5>
            <p class="card-text">Short description of project 1, stack, and impact.</p>
            <a href="#" class="btn btn-outline-primary btn-sm">View</a>
          </div>
        </div>
      </div>
          <div class="col-md-4">
        <div class="card project-card h-100 shadow-sm">
          <img src="https://images.unsplash.com/photo-1487058792275-0ad4aaf24ca7?q=80&w=1600&auto=format&fit=crop" class="card-img-top" alt="Project 2">
          <div class="card-body">
            <h5 class="card-title">Project 2</h5>
            <p class="card-text">Short description of project 2, stack, and impact.</p>
            <a href="#" class="btn btn-outline-primary btn-sm">View</a>
          </div>
        </div>
      </div>
          <div class="col-md-4">
        <div class="card project-card h-100 shadow-sm">
          <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=1600&auto=format&fit=crop" class="card-img-top" alt="Project 3">
          <div class="card-body">
            <h5 class="card-title">Project 3</h5>
            <p class="card-text">Short description of project 3, stack, and impact.</p>
            <a href="#" class="btn btn-outline-primary btn-sm">View</a>
          </div>
        </div>
      </div>
    
    </div>
  </div>
</section>
@endsection
