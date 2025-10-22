@extends('layouts.app')

@section('title','Projets - Bacary Thienty')

@section('content')
<h1>Projets</h1>

<div class="row">
  @forelse($projects as $project)
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="{{ $project->image }}" class="card-img-top" alt="{{ $project->title }}">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">{{ $project->title }}</h5>
          <p class="card-text">{{ $project->short_description }}</p>
          <a href="{{ route('projects.show', $project) }}" class="mt-auto btn btn-primary btn-sm">Détails</a>
        </div>
      </div>
    </div>
  @empty
    <p>Aucun projet pour l'instant.</p>
  @endforelse
</div>

<div class="d-flex justify-content-center">
  {{ $projects->links() }}
</div>
@endsection
