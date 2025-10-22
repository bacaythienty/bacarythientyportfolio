@extends('layouts.app')

@section('title','Accueil - Portfolio Bacary Thienty')

@section('content')
<div class="row align-items-center">
  <div class="col-md-6">
    <h1>Bonjour, je suis <strong>Bacary Thienty</strong></h1>
    <p class="lead">Développeur web & mobile freelance. Je conçois des sites robustes et des applications mobiles performantes.</p>
    

    <p>
      <a href="{{ route('projects.index') }}" class="btn btn-primary">Voir mes projets</a>
      <a href="{{ route('contact') }}" class="btn btn-outline-secondary">Me contacter</a>
    </p>
  </div>
  <div class="col-md-6 text-center">
     <img src="{{ asset('images/baaaaaac.jpg') }}" alt="Bannière Bacary Thienty" class="img-fluid w-100">
</div>
</div>

<hr class="my-5">

<h2>Projets récents</h2>
<div class="row">
  @foreach($projects as $project)
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="{{ $project->image }}" class="card-img-top" alt="{{ $project->title }}">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">{{ $project->title }}</h5>
          <p class="card-text small text-muted">{{ $project->short_description }}</p>
          <a href="{{ route('projects.show', $project) }}" class="mt-auto btn btn-sm btn-outline-primary">Voir</a>
        </div>
      </div>
    </div>
   

  @endforeach
</div>
@endsection
