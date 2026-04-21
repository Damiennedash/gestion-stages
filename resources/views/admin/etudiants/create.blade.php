{{-- resources/views/admin/etudiants/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Créer un étudiant')
@section('page-title', 'Créer un étudiant')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header fw-600"><i class="bi bi-person-plus me-2 text-primary"></i>Nouveau compte étudiant</div>
    <div class="card-body">
        <form action="{{ route('admin.etudiants.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Nom complet *</label>
                    <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name') }}" required></div>
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Email *</label>
                    <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email') }}" required></div>
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Mot de passe *</label>
                    <input type="password" name="password" class="form-control form-control-sm" value="password" required></div>
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Téléphone</label>
                    <input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone') }}"></div>
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">N° Étudiant *</label>
                    <input type="text" name="numero_etudiant" class="form-control form-control-sm" value="{{ old('numero_etudiant') }}" required></div>
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Filière *</label>
                    <input type="text" name="filiere" class="form-control form-control-sm" value="{{ old('filiere') }}" placeholder="ex: Informatique" required></div>
                <div class="col-sm-6"><label class="form-label fw-600" style="font-size:.82rem">Niveau *</label>
                    <select name="niveau" class="form-select form-select-sm" required>
                        @foreach(['B1','B2','B3','M1','M2'] as $n)
                        <option value="{{ $n }}" {{ old('niveau')==$n?'selected':'' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Créer l'étudiant</button>
                <a href="{{ route('admin.etudiants') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
