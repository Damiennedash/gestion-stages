{{-- resources/views/entreprise/offres/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Publier une offre')
@section('page-title', 'Publier une offre de stage')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
    <div class="card-header fw-600"><i class="bi bi-briefcase-fill me-2 text-primary"></i>Nouvelle offre de stage</div>
    <div class="card-body">
        <form action="{{ route('entreprise.offres.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-600" style="font-size:.82rem">Titre du poste *</label>
                    <input type="text" name="titre" class="form-control" value="{{ old('titre') }}"
                           placeholder="ex: Stage Développeur Full-Stack Laravel" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-600" style="font-size:.82rem">Description du poste *</label>
                    <textarea name="description" class="form-control" rows="5" required
                              placeholder="Décrivez les missions, l'environnement de travail, les objectifs...">{{ old('description') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-600" style="font-size:.82rem">Compétences requises</label>
                    <input type="text" name="competences" class="form-control" value="{{ old('competences') }}"
                           placeholder="PHP, Laravel, MySQL, Git (séparées par des virgules)">
                    <div class="form-text">Séparer les compétences par des virgules</div>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Durée *</label>
                    <input type="text" name="duree" class="form-control" value="{{ old('duree') }}"
                           placeholder="ex: 3 mois, 6 semaines" required>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Lieu</label>
                    <input type="text" name="lieu" class="form-control" value="{{ old('lieu') }}"
                           placeholder="ex: Lomé, Togo">
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Rémunération</label>
                    <input type="text" name="remuneration" class="form-control" value="{{ old('remuneration') }}"
                           placeholder="ex: 50 000 FCFA / mois">
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Nombre de postes</label>
                    <input type="number" name="nb_postes" class="form-control" value="{{ old('nb_postes', 1) }}" min="1">
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Date limite de candidature *</label>
                    <input type="date" name="date_limite" class="form-control"
                           value="{{ old('date_limite') }}" min="{{ now()->addDay()->format('Y-m-d') }}" required>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-2"></i>Publier l'offre
                </button>
                <a href="{{ route('entreprise.offres') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
