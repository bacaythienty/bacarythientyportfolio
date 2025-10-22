@extends('layouts.app')

@section('title', 'Projets - Bacary Thienty')

@section('content')
<h1>Mes Projets</h1>

<div class="row">
    @forelse($projects as $project)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="{{ $project->image }}" class="card-img-top" alt="{{ $project->title }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $project->title }}</h5>
                    <p class="card-text">{{ $project->short_description }}</p>
                    <a href="{{ route('projects.show', $project->id) }}" class="btn btn-primary">Voir le projet</a>
                </div>
            </div>
        </div>
    @empty
        <p>Aucun projet pour le moment.</p>
    @endforelse
</div>

<div class="mt-4">
    {{ $projects->links() }} <!-- Pagination -->
</div>
@endsection
