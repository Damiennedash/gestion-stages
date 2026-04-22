{{-- resources/views/auth/register-entreprise.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Entreprise — StagesPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; display:flex; background:#0F172A; }

        .panel-left {
            flex:1;
            background: url('/images/students.jpg') center center / cover no-repeat;
            position:relative;
            display:flex; flex-direction:column; justify-content:flex-end;
            padding:2.5rem;
        }
        .panel-left::before {
            content:'';
            position:absolute; inset:0;
            background:linear-gradient(135deg, rgba(27,79,216,.7) 0%, rgba(15,23,42,.88) 100%);
        }
        .panel-left-content { position:relative; z-index:1; color:#fff; }
        .badge-sp {
            display:inline-flex; align-items:center; gap:.5rem;
            background:rgba(255,255,255,.15); backdrop-filter:blur(8px);
            border:1px solid rgba(255,255,255,.25);
            border-radius:50px; padding:.35rem 1rem;
            font-size:.78rem; font-weight:600; color:#fff; margin-bottom:1.5rem;
        }
        .panel-left-content h2 { font-size:2rem; font-weight:800; line-height:1.25; margin-bottom:.75rem; }
        .panel-left-content p  { font-size:.9rem; opacity:.8; max-width:380px; line-height:1.6; }
        .feature-item { display:flex; align-items:center; gap:.6rem; margin-top:.65rem; font-size:.84rem; opacity:.85; }
        .feature-item i { color:#F59E0B; }

        .panel-right {
            width:520px; min-width:420px;
            background:#fff; overflow-y:auto;
            padding:2.5rem 2.75rem;
            display:flex; flex-direction:column; justify-content:center;
        }
        .form-inner h3 { font-size:1.35rem; font-weight:700; color:#0F172A; }
        .form-inner .sub { font-size:.82rem; color:#64748B; margin-bottom:1.5rem; }

        .section-label {
            font-size:.7rem; font-weight:700; text-transform:uppercase;
            letter-spacing:.08em; color:#94A3B8; margin-bottom:.75rem;
            display:flex; align-items:center; gap:.5rem;
        }
        .section-label::after { content:''; flex:1; height:1px; background:#F1F5F9; }

        .form-label { font-size:.78rem; font-weight:600; color:#334155; margin-bottom:.3rem; }
        .form-control, .form-select {
            border:1.5px solid #E2E8F0; border-radius:8px;
            font-family:'Plus Jakarta Sans',sans-serif; font-size:.85rem;
            padding:.5rem .75rem;
            transition:border-color .2s, box-shadow .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color:#1B4FD8; box-shadow:0 0 0 3px rgba(27,79,216,.1); outline:none;
        }
        textarea.form-control { resize:vertical; }

        .input-group-pw { position:relative; }
        .input-group-pw .form-control { padding-right:2.75rem; }
        .btn-eye { position:absolute; right:.75rem; top:50%; transform:translateY(-50%); background:none; border:none; color:#94A3B8; cursor:pointer; padding:0; font-size:1rem; z-index:5; }
        .btn-eye:hover { color:#1B4FD8; }

        .btn-submit {
            background:linear-gradient(135deg, #1B4FD8, #4F46E5); color:#fff; border:none; border-radius:8px;
            font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; font-size:.9rem;
            padding:.75rem; width:100%; margin-top:1.25rem;
            transition:opacity .2s, transform .1s;
        }
        .btn-submit:hover { opacity:.92; }
        .btn-submit:active { transform:scale(.99); }

        .info-badge {
            background:#EFF6FF; color:#1E40AF; border-radius:8px;
            padding:.65rem .9rem; font-size:.78rem; margin-top:1rem;
            display:flex; align-items:flex-start; gap:.5rem;
        }

        @media (max-width:768px) {
            .panel-left { display:none; }
            .panel-right { width:100%; min-width:0; }
        }
    </style>
</head>
<body>

<div class="panel-left">
    <div class="panel-left-content">
        <div class="badge-sp"><i class="bi bi-building"></i> StagesPro Entreprises</div>
        <h2>Trouvez vos<br>futurs talents</h2>
        <p>Publiez vos offres de stage et connectez-vous aux étudiants de Lomé Business School.</p>
        <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Gestion des candidatures simplifiée</div>
        <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Suivi des stagiaires en temps réel</div>
        <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Communication directe avec les étudiants</div>
    </div>
</div>

<div class="panel-right">
<div class="form-inner">

    <div class="mb-4">
        <div style="font-size:2rem; margin-bottom:.5rem">🏢</div>
        <h3>Inscrire mon entreprise</h3>
        <p class="sub">Créez votre espace entreprise sur StagesPro</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="font-size:.8rem; border-radius:8px; padding:.75rem 1rem;">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('register.entreprise.post') }}" method="POST">
        @csrf

        <div class="section-label"><i class="bi bi-person"></i> Compte administrateur</div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label class="form-label">Nom du responsable *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Prénom Nom" required>
            </div>
            <div class="col-sm-6">
                <label class="form-label">Adresse email *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="contact@entreprise.com" required>
            </div>
            <div class="col-sm-6">
                <label class="form-label">Mot de passe *</label>
                <div class="input-group-pw">
                    <input type="password" name="password" id="pw1" class="form-control" placeholder="6 caractères min." required>
                    <button type="button" class="btn-eye" onclick="togglePw('pw1',this)"><i class="bi bi-eye"></i></button>
                </div>
            </div>
            <div class="col-sm-6">
                <label class="form-label">Confirmer mot de passe *</label>
                <div class="input-group-pw">
                    <input type="password" name="password_confirmation" id="pw2" class="form-control" placeholder="Répéter" required>
                    <button type="button" class="btn-eye" onclick="togglePw('pw2',this)"><i class="bi bi-eye"></i></button>
                </div>
            </div>
        </div>

        <div class="section-label"><i class="bi bi-building"></i> Informations de l'entreprise</div>
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label">Nom de l'entreprise *</label>
                <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
            </div>
            <div class="col-sm-6">
                <label class="form-label">Secteur d'activité</label>
                <input type="text" name="secteur" class="form-control" value="{{ old('secteur') }}" placeholder="ex: Informatique, Finance...">
            </div>
            <div class="col-sm-6">
                <label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control" value="{{ old('adresse') }}">
            </div>
            <div class="col-sm-6">
                <label class="form-label">Ville</label>
                <input type="text" name="ville" class="form-control" value="{{ old('ville') }}" placeholder="Lomé">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Présentez votre entreprise...">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="info-badge">
            <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
            <span>Votre compte sera activé après validation par l'administrateur de la plateforme.</span>
        </div>

        <button type="submit" class="btn-submit">
            <i class="bi bi-building-check me-2"></i>Créer le compte entreprise
        </button>

        <p class="text-center mt-3 mb-0" style="font-size:.8rem; color:#64748B">
            Déjà inscrit ? <a href="{{ route('login') }}" style="color:#1B4FD8; font-weight:600">Se connecter</a>
        </p>
    </form>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePw(id, btn) {
    const inp = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
</body>
</html>
