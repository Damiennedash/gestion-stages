{{-- resources/views/etudiant/offres/show.blade.php --}}
@extends('layouts.app')
@section('title', $offre->titre)
@section('page-title', 'Détail de l\'offre')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body">
                <h4 class="mb-1">{{ $offre->titre }}</h4>
                <div class="text-muted mb-3" style="font-size:.875rem">
                    <i class="bi bi-building me-1"></i><strong>{{ $offre->entreprise->nom }}</strong>
                    @if($offre->lieu) &nbsp;·&nbsp; <i class="bi bi-geo-alt me-1"></i>{{ $offre->lieu }} @endif
                    &nbsp;·&nbsp; <i class="bi bi-clock me-1"></i>{{ $offre->duree }}
                </div>
                <h6 class="fw-600 mb-2">Description</h6>
                <p style="font-size:.875rem; line-height:1.7">{{ $offre->description }}</p>
                @if($offre->competences)
                <h6 class="fw-600 mb-2 mt-3">Compétences requises</h6>
                <div class="d-flex flex-wrap gap-2">
                    @foreach(explode(',', $offre->competences) as $comp)
                        @if(trim($comp))
                        <span class="badge" style="background:#EFF6FF; color:#1B4FD8; font-size:.8rem; padding:.4em .8em">{{ trim($comp) }}</span>
                        @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Formulaire de candidature --}}
        @if(!$candidature)
        <div class="card">
            <div class="card-header fw-600"><i class="bi bi-send me-2 text-primary"></i>Postuler à cette offre</div>
            <div class="card-body">
                <form action="{{ route('etudiant.offres.postuler', $offre) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">Lettre de motivation</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Expliquez votre motivation et vos atouts pour ce stage..."></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label fw-600" style="font-size:.82rem">CV (PDF, DOC) — optionnel si déjà en profil</label>
                            <input type="file" name="cv" class="form-control form-control-sm" accept=".pdf,.doc,.docx">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-600" style="font-size:.82rem">Lettre de motivation (PDF) — optionnel</label>
                            <input type="file" name="lettre" class="form-control form-control-sm" accept=".pdf,.doc,.docx">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">
                        <i class="bi bi-send me-2"></i>Envoyer ma candidature
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="alert alert-info d-flex align-items-center gap-2">
            <i class="bi bi-info-circle-fill fs-5"></i>
            <div>
                Vous avez déjà postulé à cette offre le <strong>{{ $candidature->date_postulation->format('d/m/Y') }}</strong>.
                Statut : <span class="badge bg-{{ $candidature->getBadgeClass() }}">{{ ucfirst(str_replace('_',' ',$candidature->statut)) }}</span>
            </div>
        </div>
        @endif
    </div>

    {{-- Sidebar info entreprise --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header fw-600"><i class="bi bi-building me-2"></i>L'entreprise</div>
            <div class="card-body">
                <h6 class="mb-1">{{ $offre->entreprise->nom }}</h6>
                @if($offre->entreprise->secteur)
                <p class="text-muted mb-1" style="font-size:.82rem"><i class="bi bi-tag me-1"></i>{{ $offre->entreprise->secteur }}</p>
                @endif
                @if($offre->entreprise->adresse)
                <p class="text-muted mb-1" style="font-size:.82rem"><i class="bi bi-geo-alt me-1"></i>{{ $offre->entreprise->adresse }}</p>
                @endif
                @if($offre->entreprise->description)
                <p class="text-muted mb-0" style="font-size:.82rem">{{ Str::limit($offre->entreprise->description, 150) }}</p>
                @endif
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2" style="font-size:.82rem">
                    <span class="text-muted">Durée</span><strong>{{ $offre->duree }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2" style="font-size:.82rem">
                    <span class="text-muted">Postes</span><strong>{{ $offre->nb_postes }}</strong>
                </div>
                @if($offre->remuneration)
                <div class="d-flex justify-content-between mb-2" style="font-size:.82rem">
                    <span class="text-muted">Rémunération</span><strong>{{ $offre->remuneration }}</strong>
                </div>
                @endif
                <div class="d-flex justify-content-between" style="font-size:.82rem">
                    <span class="text-muted">Date limite</span>
                    <strong class="{{ $offre->date_limite->isPast() ? 'text-danger':'' }}">{{ $offre->date_limite->format('d/m/Y') }}</strong>
                </div>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('etudiant.offres') }}" class="btn btn-outline-secondary w-100">
                <i class="bi bi-arrow-left me-2"></i>Retour aux offres
            </a>
        </div>
    </div>
</div>
@endsection
