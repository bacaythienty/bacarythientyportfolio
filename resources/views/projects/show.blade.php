@extends('layouts.app')

@section('title', $project->title . ' - Bacary Thienty')

@section('content')
<div class="row">
  <div class="col-md-8">
    <img src="{{ $project->image }}" alt="{{ $project->title }}" class="img-fluid mb-3">
    <h1>{{ $project->title }}</h1>
    <p class="text-muted">{{ $project->short_description }}</p>
    <div>{!! nl2br(e($project->description)) !!}</div>

    @if($project->url)
      <p class="mt-3"><a href="{{ $project->url }}" target="_blank" class="btn btn-outline-secondary">Voir le projet</a></p>
    @endif
  </div>
  <div class="col-md-4">
    <h5>Technologies</h5>
    <ul>
      @foreach($project->tech ?? [] as $t)
        <li>{{ $t }}</li>
      @endforeach
    </ul>
  </div>
</div>
@endsection
