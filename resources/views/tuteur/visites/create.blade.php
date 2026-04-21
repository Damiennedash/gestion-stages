{{-- resources/views/tuteur/visites/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Planifier une visite')
@section('page-title', 'Planifier une visite')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header fw-600"><i class="bi bi-calendar-plus me-2 text-info"></i>Nouvelle visite</div>
    <div class="card-body">
        <form action="{{ route('tuteur.visites.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-600" style="font-size:.82rem">Étudiant / Stage *</label>
                    <select name="stage_id" class="form-select" required>
                        <option value="">-- Sélectionner un étudiant --</option>
                        @foreach($stages as $stage)
                        <option value="{{ $stage->id }}" {{ old('stage_id') == $stage->id ? 'selected' : '' }}>
                            {{ $stage->etudiant->user->name }} — {{ $stage->entreprise->nom }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Date et heure *</label>
                    <input type="datetime-local" name="date_visite" class="form-control"
                           value="{{ old('date_visite') }}" min="{{ now()->format('Y-m-d\TH:i') }}" required>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Lieu</label>
                    <input type="text" name="lieu" class="form-control" value="{{ old('lieu') }}"
                           placeholder="ex: Entreprise, Locaux ACE Corporate">
                </div>
                <div class="col-12">
                    <label class="form-label fw-600" style="font-size:.82rem">Objectif de la visite</label>
                    <textarea name="objectif" class="form-control" rows="3"
                              placeholder="Vérification de l'avancement, entretien de suivi...">{{ old('objectif') }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-calendar-check me-2"></i>Planifier la visite
                </button>
                <a href="{{ route('tuteur.visites') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection


{{-- ──────────────────────────────────────────────────────────────────
     resources/views/tuteur/visites/index.blade.php
────────────────────────────────────────────────────────────────── --}}
