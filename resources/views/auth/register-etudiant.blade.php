{{-- resources/views/auth/register-etudiant.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Étudiant — StagesPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; display:flex; }

        /* ── Panneau gauche : photo ── */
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
            background:linear-gradient(to bottom, rgba(15,23,42,.25) 0%, rgba(15,23,42,.75) 100%);
        }
        .panel-left-content { position:relative; z-index:1; color:#fff; }
        .panel-left-content .badge-sp {
            display:inline-flex; align-items:center; gap:.5rem;
            background:rgba(255,255,255,.15); backdrop-filter:blur(8px);
            border:1px solid rgba(255,255,255,.25);
            border-radius:50px; padding:.35rem 1rem;
            font-size:.78rem; font-weight:600; color:#fff; margin-bottom:1.5rem;
        }
        .panel-left-content h2 { font-size:2rem; font-weight:700; line-height:1.25; margin-bottom:.75rem; }
        .panel-left-content p  { font-size:.9rem; opacity:.85; max-width:380px; }

        /* ── Panneau droit : formulaire ── */
        .panel-right {
            width:480px; min-width:420px;
            background:#fff; overflow-y:auto;
            display:flex; align-items:center; padding:2.5rem;
        }
        .form-inner { width:100%; }
        .form-inner h3 { font-size:1.35rem; font-weight:700; color:#0F172A; }
        .form-inner .sub { font-size:.82rem; color:#64748B; margin-bottom:1.5rem; }

        .form-label { font-size:.78rem; font-weight:600; color:#334155; margin-bottom:.3rem; }
        .form-control, .form-select {
            border:1.5px solid #E2E8F0; border-radius:8px;
            font-family:'Plus Jakarta Sans',sans-serif; font-size:.85rem;
            padding:.5rem .75rem;
        }
        .form-control:focus, .form-select:focus { border-color:#1B4FD8; box-shadow:0 0 0 3px rgba(27,79,216,.1); outline:none; }
        .input-group .form-control { border-right:none; border-radius:8px 0 0 8px; }
        .btn-eye {
            border:1.5px solid #E2E8F0; border-left:none; border-radius:0 8px 8px 0;
            background:#fff; color:#94A3B8; padding:0 .75rem; cursor:pointer;
            transition:color .2s;
        }
        .btn-eye:hover { color:#1B4FD8; }
        .input-group:focus-within .form-control,
        .input-group:focus-within .btn-eye { border-color:#1B4FD8; }

        .btn-submit {
            background:#1B4FD8; color:#fff; border:none; border-radius:8px;
            font-family:'Plus Jakarta Sans',sans-serif; font-weight:600; font-size:.9rem;
            padding:.7rem; width:100%; margin-top:1.25rem;
            transition:background .2s;
        }
        .btn-submit:hover { background:#1340B0; }

        @media (max-width:768px) {
            .panel-left { display:none; }
            .panel-right { width:100%; min-width:0; }
        }
    </style>
</head>
<body>

{{-- Panneau gauche --}}
<div class="panel-left">
    <div class="panel-left-content">
        <div class="badge-sp"><i class="bi bi-mortarboard-fill"></i> StagesPro</div>
        <h2>Trouvez votre stage<br>idéal au Togo</h2>
        <p>Connectez-vous aux meilleures entreprises et lancez votre carrière professionnelle.</p>
    </div>
</div>

{{-- Panneau droit --}}
<div class="panel-right">
<div class="form-inner">

    <div class="mb-4">
        <div style="font-size:2rem; margin-bottom:.5rem">🎓</div>
        <h3>Créer un compte étudiant</h3>
        <p class="sub">Rejoignez la plateforme StagesPro</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="font-size:.8rem; border-radius:8px; padding:.75rem 1rem;">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('register.etudiant.post') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-6">
                <label class="form-label">Nom complet *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Ex: Akossiwa Kpegba" required>
            </div>
            <div class="col-6">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@exemple.com" required>
            </div>
            <div class="col-6">
                <label class="form-label">Mot de passe *</label>
                <div class="input-group">
                    <input type="password" name="password" id="pwd" class="form-control" placeholder="6 caractères min." required>
                    <button type="button" class="btn-eye" onclick="togglePwd('pwd','eye1')"><i class="bi bi-eye" id="eye1"></i></button>
                </div>
            </div>
            <div class="col-6">
                <label class="form-label">Confirmer mot de passe *</label>
                <div class="input-group">
                    <input type="password" name="password_confirmation" id="pwd2" class="form-control" placeholder="Répéter" required>
                    <button type="button" class="btn-eye" onclick="togglePwd('pwd2','eye2')"><i class="bi bi-eye" id="eye2"></i></button>
                </div>
            </div>
            <div class="col-6">
                <label class="form-label">Téléphone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+228 90 00 00 00">
            </div>
            <div class="col-6">
                <label class="form-label">N° étudiant *</label>
                <input type="text" name="numero_etudiant" class="form-control" value="{{ old('numero_etudiant') }}" placeholder="Ex: 23BS1068" required>
            </div>
            <div class="col-6">
                <label class="form-label">Filière *</label>
                <input type="text" name="filiere" class="form-control" value="{{ old('filiere') }}" placeholder="Ex: Informatique" required>
            </div>
            <div class="col-6">
                <label class="form-label">Niveau *</label>
                <select name="niveau" class="form-control" required>
                    <option value="">-- Choisir --</option>
                    @foreach(['B1','B2','B3','M1','M2'] as $n)
                        <option value="{{ $n }}" {{ old('niveau') == $n ? 'selected':'' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <i class="bi bi-person-plus me-2"></i>Créer mon compte
        </button>

        <p class="text-center mt-3 mb-0" style="font-size:.8rem; color:#64748B">
            Déjà inscrit ? <a href="{{ route('login') }}" style="color:#1B4FD8; font-weight:600">Se connecter</a>
        </p>
    </form>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePwd(fieldId, iconId) {
    const f = document.getElementById(fieldId);
    const i = document.getElementById(iconId);
    if (f.type === 'password') { f.type = 'text'; i.className = 'bi bi-eye-slash'; }
    else { f.type = 'password'; i.className = 'bi bi-eye'; }
}
</script>
</body>
</html>
