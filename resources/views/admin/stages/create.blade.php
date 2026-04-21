{{-- resources/views/admin/stages/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Nouveau Stage')
@section('page-title', 'Créer un Stage')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
    <div class="card-header"><i class="bi bi-briefcase me-2 text-primary"></i>Informations du stage</div>
    <div class="card-body">
        <form action="{{ route('admin.stages.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Étudiant *</label>
                    <select name="etudiant_id" class="form-select form-select-sm" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($etudiants as $e)
                            <option value="{{ $e->id }}" {{ old('etudiant_id')==$e->id?'selected':'' }}>
                                {{ $e->user->name }} ({{ $e->numero_etudiant }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Entreprise *</label>
                    <select name="entreprise_id" class="form-select form-select-sm" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($entreprises as $e)
                            <option value="{{ $e->id }}" {{ old('entreprise_id')==$e->id?'selected':'' }}>
                                {{ $e->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Tuteur</label>
                    <select name="tuteur_id" class="form-select form-select-sm">
                        <option value="">-- À affecter plus tard --</option>
                        @foreach($tuteurs as $t)
                            <option value="{{ $t->id }}" {{ old('tuteur_id')==$t->id?'selected':'' }}>
                                {{ $t->user->name }} ({{ $t->specialite }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Lieu</label>
                    <input type="text" name="lieu" class="form-control form-control-sm" value="{{ old('lieu') }}" placeholder="Lomé, Togo">
                </div>
                <div class="col-12">
                    <label class="form-label fw-600" style="font-size:.82rem">Sujet du stage *</label>
                    <input type="text" name="sujet" class="form-control form-control-sm" value="{{ old('sujet') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-600" style="font-size:.82rem">Description</label>
                    <textarea name="description" class="form-control form-control-sm" rows="3">{{ old('description') }}</textarea>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Date de début *</label>
                    <input type="date" name="date_debut" class="form-control form-control-sm" value="{{ old('date_debut') }}" required>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Date de fin *</label>
                    <input type="date" name="date_fin" class="form-control form-control-sm" value="{{ old('date_fin') }}" required>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Créer le stage
                </button>
                <a href="{{ route('admin.stages') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
