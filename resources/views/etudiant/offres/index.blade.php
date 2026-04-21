{{-- resources/views/etudiant/offres/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Offres de stage')
@section('page-title', 'Offres de stage disponibles')

@section('content')
{{-- Barre de recherche --}}
<div class="card mb-4">
    <div class="card-body py-2">
        <form class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher par titre, compétences..." value="{{ request('search') }}">
            <button class="btn btn-sm btn-primary px-4">Rechercher</button>
            @if(request('search'))<a href="{{ route('etudiant.offres') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
        </form>
    </div>
</div>

@if($offres->isEmpty())
<div class="text-center py-5">
    <i class="bi bi-briefcase text-muted" style="font-size:3rem"></i>
    <p class="mt-3 text-muted">Aucune offre disponible pour le moment.</p>
</div>
@else
<div class="row g-3">
    @foreach($offres as $offre)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100" style="transition: transform .15s, box-shadow .15s;">
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="fw-600" style="font-size:.95rem; line-height:1.3">{{ $offre->titre }}</div>
                    @if(in_array($offre->id, $candidaturesIds))
                        <span class="badge bg-success ms-2 flex-shrink-0">Postulé</span>
                    @endif
                </div>
                <div class="text-muted mb-2" style="font-size:.82rem">
                    <i class="bi bi-building me-1"></i><strong>{{ $offre->entreprise->nom }}</strong>
                </div>
                <p class="text-muted mb-3" style="font-size:.82rem; flex-grow:1">
                    {{ Str::limit($offre->description, 100) }}
                </p>
                <div class="d-flex flex-wrap gap-1 mb-3">
                    @foreach(array_slice(explode(',', $offre->competences ?? ''), 0, 4) as $comp)
                        @if(trim($comp))
                        <span class="badge" style="background:#EFF6FF; color:#1B4FD8; font-weight:500">{{ trim($comp) }}</span>
                        @endif
                    @endforeach
                </div>
                <div class="d-flex justify-content-between align-items-center" style="font-size:.78rem; color:#64748B">
                    <span><i class="bi bi-clock me-1"></i>{{ $offre->duree }}</span>
                    <span><i class="bi bi-calendar-x me-1"></i>{{ $offre->date_limite->format('d/m/Y') }}</span>
                </div>
                @if($offre->lieu)
                <div class="mt-1" style="font-size:.78rem; color:#64748B"><i class="bi bi-geo-alt me-1"></i>{{ $offre->lieu }}</div>
                @endif
            </div>
            <div class="card-footer bg-transparent border-top d-flex justify-content-between align-items-center">
                <a href="{{ route('etudiant.offres.show', $offre) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye me-1"></i>Voir détails
                </a>
                @if(!in_array($offre->id, $candidaturesIds))
                <a href="{{ route('etudiant.offres.show', $offre) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-send me-1"></i>Postuler
                </a>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-4">{{ $offres->withQueryString()->links() }}</div>
@endif
@endsection

@push('styles')
<style>
.card:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(0,0,0,.1); }
</style>
@endpush
