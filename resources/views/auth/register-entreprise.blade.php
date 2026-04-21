{{-- resources/views/auth/register-entreprise.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Entreprise — StagesPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family:'Sora',sans-serif; background:#F1F5F9; min-height:100vh; display:flex; align-items:center; padding:2rem 0; }
        .register-card { background:#fff; border-radius:16px; box-shadow:0 4px 24px rgba(0,0,0,.08); padding:2.5rem; max-width:600px; width:100%; margin:auto; }
        .register-card h3 { font-size:1.5rem; font-weight:700; color:#0F172A; }
        .form-control { border:1.5px solid #E2E8F0; border-radius:8px; font-family:'Sora',sans-serif; font-size:.875rem; }
        .form-control:focus { border-color:#1B4FD8; box-shadow:0 0 0 3px rgba(27,79,216,.1); }
        .form-label { font-size:.82rem; font-weight:600; color:#334155; }
        .btn-primary { background:#1B4FD8; border-color:#1B4FD8; font-family:'Sora',sans-serif; font-weight:600; border-radius:8px; }
    </style>
</head>
<body>
<div class="container">
<div class="register-card">
    <div class="text-center mb-4">
        <div style="font-size:2.5rem">🏢</div>
        <h3>Inscrire mon entreprise</h3>
        <p class="text-muted" style="font-size:.875rem">Publiez des offres et gérez vos stagiaires</p>
    </div>
    @if($errors->any())
        <div class="alert alert-danger" style="font-size:.82rem; border-radius:8px;">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    <form action="{{ route('register.entreprise.post') }}" method="POST">
        @csrf
        <h6 class="fw-600 mb-3" style="color:#64748B; font-size:.78rem; text-transform:uppercase; letter-spacing:.05em">Compte administrateur</h6>
        <div class="row g-3 mb-4">
            <div class="col-sm-6"><label class="form-label">Nom du responsable *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
            <div class="col-sm-6"><label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            <div class="col-sm-6"><label class="form-label">Mot de passe *</label>
                <input type="password" name="password" class="form-control" required></div>
            <div class="col-sm-6"><label class="form-label">Confirmer mot de passe *</label>
                <input type="password" name="password_confirmation" class="form-control" required></div>
        </div>
        <h6 class="fw-600 mb-3" style="color:#64748B; font-size:.78rem; text-transform:uppercase; letter-spacing:.05em">Informations de l'entreprise</h6>
        <div class="row g-3">
            <div class="col-sm-6"><label class="form-label">Nom de l'entreprise *</label>
                <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required></div>
            <div class="col-sm-6"><label class="form-label">Secteur d'activité</label>
                <input type="text" name="secteur" class="form-control" value="{{ old('secteur') }}" placeholder="ex: Informatique, Finance..."></div>
            <div class="col-sm-6"><label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control" value="{{ old('adresse') }}"></div>
            <div class="col-sm-6"><label class="form-label">Ville</label>
                <input type="text" name="ville" class="form-control" value="{{ old('ville') }}" placeholder="Lomé"></div>
            <div class="col-12"><label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Présentez votre entreprise...">{{ old('description') }}</textarea></div>
        </div>
        <div class="alert alert-info mt-3 mb-0" style="font-size:.78rem; border-radius:8px; border:none; background:#EFF6FF; color:#1E40AF;">
            <i class="bi bi-info-circle me-2"></i>
            Votre compte sera activé après validation par l'administrateur de la plateforme.
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-4">
            <i class="bi bi-building me-2"></i>Créer le compte entreprise
        </button>
        <p class="text-center mt-3 mb-0" style="font-size:.82rem">
            Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
        </p>
    </form>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
