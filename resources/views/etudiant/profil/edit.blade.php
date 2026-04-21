@extends('layouts.app')
@section('title','Mon Profil')
@section('page-title','Mon profil')
@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
  <div class="card-header fw-600"><i class="bi bi-person-circle me-2 text-primary"></i>Modifier mon profil</div>
  <div class="card-body">
    <form action="{{ route('etudiant.profil.update') }}" method="POST" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div class="row g-3">
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Nom complet *</label>
          <input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}" required>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Téléphone</label>
          <input type="text" name="phone" class="form-control" value="{{ old('phone',$user->phone) }}">
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Filière</label>
          <input type="text" class="form-control" value="{{ $etudiant->filiere }}" disabled>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Niveau</label>
          <input type="text" class="form-control" value="{{ $etudiant->niveau }}" disabled>
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Adresse</label>
          <input type="text" name="adresse" class="form-control" value="{{ old('adresse',$etudiant->adresse) }}" placeholder="Votre adresse">
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Bio / Présentation</label>
          <textarea name="bio" class="form-control" rows="4"
            placeholder="Parlez de vous, vos compétences, vos projets...">{{ old('bio',$etudiant->bio) }}</textarea>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">CV (PDF/Word)</label>
          @if($etudiant->cv_path)
          <div class="mb-2">
            <a href="{{ asset('storage/'.$etudiant->cv_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-download me-1"></i>CV actuel
            </a>
          </div>
          @endif
          <input type="file" name="cv" class="form-control form-control-sm" accept=".pdf,.doc,.docx">
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Lettre de motivation</label>
          @if($etudiant->lettre_path)
          <div class="mb-2">
            <a href="{{ asset('storage/'.$etudiant->lettre_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-download me-1"></i>Lettre actuelle
            </a>
          </div>
          @endif
          <input type="file" name="lettre" class="form-control form-control-sm" accept=".pdf,.doc,.docx">
        </div>
      </div>
      <button type="submit" class="btn btn-primary mt-4">
        <i class="bi bi-save me-2"></i>Enregistrer les modifications
      </button>
    </form>
  </div>
</div>
</div>
</div>
@endsection
