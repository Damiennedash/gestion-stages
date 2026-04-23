<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — StagesPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh; margin: 0;
            display: flex;
            background: #0F172A;
        }
        .left-panel {
            flex: 1; display: flex; align-items: center; justify-content: center;
            background: url('/images/students.jpg') center center / cover no-repeat;
            padding: 2rem; position: relative; overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(27,79,216,.75) 0%, rgba(15,23,42,.85) 100%);
        }
        .left-content { position: relative; color: #fff; max-width: 400px; }
        .left-content .logo { font-size: 3rem; margin-bottom: 1rem; }
        .left-content h2 { font-size: 2rem; font-weight: 700; margin-bottom: 1rem; }
        .left-content p { color: rgba(255,255,255,.7); font-size: .95rem; line-height: 1.7; }
        .feature-item { display: flex; align-items: center; gap: .75rem; margin-top: .75rem; color: rgba(255,255,255,.85); font-size: .875rem; }
        .feature-item i { color: #F59E0B; font-size: 1rem; }

        .right-panel {
            width: 460px; background: #fff; display: flex; flex-direction: column;
            justify-content: center; padding: 3rem 2.5rem;
        }
        .right-panel h3 { font-size: 1.6rem; font-weight: 700; color: #0F172A; margin-bottom: .4rem; }
        .right-panel .subtitle { color: #64748B; font-size: .875rem; margin-bottom: 2rem; }

        .form-label { font-size: .82rem; font-weight: 600; color: #334155; margin-bottom: .35rem; }
        .form-control {
            border: 1.5px solid #E2E8F0; border-radius: 8px; padding: .65rem .9rem;
            font-size: .875rem; font-family: 'Plus Jakarta Sans', sans-serif;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus { border-color: #1B4FD8; box-shadow: 0 0 0 3px rgba(27,79,216,.12); outline: none; }
        .btn-login {
            background: #1B4FD8; color: #fff; border: none; border-radius: 8px;
            padding: .75rem; font-size: .9rem; font-weight: 600; width: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif; cursor: pointer; transition: background .2s, transform .1s;
        }
        .btn-login:hover { background: #1340B0; }
        .btn-login:active { transform: scale(.99); }
        .divider { display: flex; align-items: center; gap: 1rem; margin: 1.5rem 0; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #E2E8F0; }
        .divider span { color: #94A3B8; font-size: .8rem; }
        .register-links a {
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            padding: .6rem; border: 1.5px solid #E2E8F0; border-radius: 8px;
            font-size: .82rem; font-weight: 500; color: #334155; text-decoration: none;
            transition: all .2s;
        }
        .register-links a:hover { border-color: #1B4FD8; color: #1B4FD8; background: rgba(27,79,216,.04); }
        .alert-danger { background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; font-size: .82rem; border-radius: 8px; padding: .75rem 1rem; }
        .input-group-pw { position: relative; }
        .input-group-pw .form-control { padding-right: 2.75rem; }
        .btn-eye { position: absolute; right: .75rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94A3B8; cursor: pointer; padding: 0; font-size: 1rem; z-index: 5; }
        .btn-eye:hover { color: #1B4FD8; }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .left-panel { min-height: 200px; }
            .right-panel { width: 100%; padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="left-panel">
        <div class="left-content">
            <div class="logo">🎓</div>
            <h2>StagesPro</h2>
            <p>La plateforme complète de gestion des stages — du recrutement à la validation finale.</p>
            <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Espace étudiant, tuteur, entreprise & admin</div>
            <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Suivi temps réel des stages</div>
            <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Génération automatique de PDF</div>
            <div class="feature-item"><i class="bi bi-check-circle-fill"></i> Planning des visites tuteur</div>
        </div>
    </div>

    <div class="right-panel">
        <h3>Bon retour 👋</h3>
        <p class="subtitle">Connectez-vous à votre espace personnel</p>

        <?php if($errors->any()): ?>
            <div class="alert-danger mb-3">
                <i class="bi bi-exclamation-circle me-2"></i><?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="alert alert-success mb-3" style="font-size:.82rem; border-radius:8px;"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.post')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label">Adresse e-mail</label>
                <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" placeholder="vous@exemple.com" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <div class="input-group-pw">
                    <input type="password" name="password" id="pw-login" class="form-control" placeholder="••••••••" required>
                    <button type="button" class="btn-eye" onclick="togglePw('pw-login',this)"><i class="bi bi-eye"></i></button>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check" style="font-size:.82rem">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Se souvenir de moi</label>
                </div>
            </div>
            <button type="submit" class="btn-login">Se connecter <i class="bi bi-arrow-right ms-2"></i></button>
        </form>

        <div class="divider"><span>Pas encore inscrit ?</span></div>

        <div class="register-links d-grid gap-2">
            <a href="<?php echo e(route('register.etudiant')); ?>">
                <i class="bi bi-mortarboard"></i> Créer un compte étudiant
            </a>
            <a href="<?php echo e(route('register.entreprise')); ?>">
                <i class="bi bi-building"></i> Inscrire mon entreprise
            </a>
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
<?php /**PATH C:\gestion-stages\resources\views/auth/login.blade.php ENDPATH**/ ?>