<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'StagesPro'); ?> — Gestion des Stages</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary:    #1B4FD8;
            --primary-dk: #1340B0;
            --accent:     #F59E0B;
            --success:    #10B981;
            --danger:     #EF4444;
            --sidebar-w:  260px;
            --sidebar-bg: #0F172A;
            --sidebar-txt:#CBD5E1;
            --sidebar-act:#1B4FD8;
            --body-bg:    #F1F5F9;
            --card-bg:    #FFFFFF;
            --border:     #E2E8F0;
            --text-main:  #1E293B;
            --text-muted: #64748B;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Sora', sans-serif; background: var(--body-bg); color: var(--text-main); margin: 0; }
        code, .mono { font-family: 'DM Mono', monospace; }

        /* ── Sidebar ── */
        #sidebar {
            position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-w);
            background: var(--sidebar-bg); color: var(--sidebar-txt);
            display: flex; flex-direction: column; z-index: 1000;
            transition: transform .3s ease;
        }
        #sidebar .brand {
            padding: 1.5rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,.08);
        }
        #sidebar .brand h4 { color: #fff; font-weight: 700; font-size: 1.1rem; margin: 0; }
        #sidebar .brand span { font-size: .75rem; color: var(--accent); font-weight: 500; }
        #sidebar .nav-section { padding: .5rem 1rem; font-size: .65rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: #475569; margin-top: .75rem; }
        #sidebar .nav-link {
            display: flex; align-items: center; gap: .75rem;
            padding: .6rem 1.25rem; color: var(--sidebar-txt);
            font-size: .875rem; font-weight: 500; border-radius: 0;
            transition: all .2s; text-decoration: none; position: relative;
        }
        #sidebar .nav-link:hover { background: rgba(255,255,255,.06); color: #fff; }
        #sidebar .nav-link.active {
            background: var(--sidebar-act); color: #fff;
            border-right: 3px solid var(--accent);
        }
        #sidebar .nav-link i { font-size: 1rem; width: 20px; text-align: center; }
        #sidebar .badge-notif {
            margin-left: auto; background: var(--danger); color: #fff;
            font-size: .65rem; padding: .15rem .4rem; border-radius: 999px;
        }

        /* ── Main content ── */
        #main { margin-left: var(--sidebar-w); min-height: 100vh; }

        /* ── Topbar ── */
        .topbar {
            background: var(--card-bg); border-bottom: 1px solid var(--border);
            padding: .75rem 1.5rem; display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 900;
        }
        .topbar .page-title { font-size: 1.1rem; font-weight: 600; margin: 0; }
        .topbar .topbar-right { display: flex; align-items: center; gap: 1rem; }
        .topbar .avatar-btn {
            width: 36px; height: 36px; border-radius: 50%; background: var(--primary);
            color: #fff; border: none; font-weight: 700; font-size: .85rem;
            display: flex; align-items: center; justify-content: center; cursor: pointer;
        }

        /* ── Content ── */
        .content { padding: 1.5rem; }

        /* ── Cards ── */
        .card { border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.04); }
        .card-header { border-bottom: 1px solid var(--border); padding: 1rem 1.25rem; font-weight: 600; background: transparent; }

        /* ── Stat cards ── */
        .stat-card {
            background: var(--card-bg); border: 1px solid var(--border);
            border-radius: 12px; padding: 1.25rem; display: flex; align-items: center; gap: 1rem;
        }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 1.4rem;
            flex-shrink: 0;
        }
        .stat-card .stat-val { font-size: 1.75rem; font-weight: 700; line-height: 1; }
        .stat-card .stat-label { font-size: .8rem; color: var(--text-muted); margin-top: .15rem; }

        /* ── Badges ── */
        .badge { font-weight: 500; font-size: .72rem; padding: .3em .65em; border-radius: 6px; }

        /* ── Tables ── */
        .table { font-size: .875rem; }
        .table th { font-weight: 600; font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; color: var(--text-muted); border-bottom: 2px solid var(--border); }

        /* ── Buttons ── */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dk); border-color: var(--primary-dk); }
        .btn-sm { font-size: .78rem; padding: .3rem .75rem; border-radius: 6px; }

        /* ── Progress ── */
        .progress { height: 6px; border-radius: 999px; background: #E2E8F0; }
        .progress-bar { border-radius: 999px; background: var(--primary); }

        /* ── Alerts ── */
        .alert { border: none; border-radius: 10px; font-size: .875rem; }

        /* ── Mobile ── */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #main { margin-left: 0; }
            .topbar .menu-toggle { display: flex !important; }
        }
        .menu-toggle { display: none; background: none; border: none; font-size: 1.4rem; cursor: pointer; }

        /* ── Role badge in sidebar ── */
        .role-chip {
            display: inline-block; padding: .2em .7em; border-radius: 999px;
            font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em;
        }
        .role-admin      { background: rgba(239,68,68,.15);  color: #FCA5A5; }
        .role-etudiant   { background: rgba(16,185,129,.15); color: #6EE7B7; }
        .role-tuteur     { background: rgba(245,158,11,.15); color: #FCD34D; }
        .role-entreprise { background: rgba(99,102,241,.15); color: #A5B4FC; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<!-- ── Sidebar ───────────────────────────────────────────────────── -->
<div id="sidebar">
    <div class="brand">
        <h4><i class="bi bi-mortarboard-fill me-2" style="color:var(--accent)"></i>StagesPro</h4>
        <span class="role-chip role-<?php echo e(auth()->user()->role); ?>"><?php echo e(ucfirst(auth()->user()->role)); ?></span>
    </div>

    <nav class="flex-grow-1 overflow-auto py-2">
        <?php if(auth()->user()->isAdmin()): ?>
            <?php echo $__env->make('layouts.partials.nav-admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif(auth()->user()->isEtudiant()): ?>
            <?php echo $__env->make('layouts.partials.nav-etudiant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif(auth()->user()->isTuteur()): ?>
            <?php echo $__env->make('layouts.partials.nav-tuteur', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif(auth()->user()->isEntreprise()): ?>
            <?php echo $__env->make('layouts.partials.nav-entreprise', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>
    </nav>

    <!-- Logout -->
    <div style="padding:1rem; border-top:1px solid rgba(255,255,255,.08)">
        <form action="<?php echo e(route('logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="nav-link w-100" style="background:none;border:none;">
                <i class="bi bi-box-arrow-left"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

<!-- ── Main ───────────────────────────────────────────────────────── -->
<div id="main">
    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="page-title"><?php echo $__env->yieldContent('page-title', 'Tableau de bord'); ?></h1>
        </div>
        <div class="topbar-right">
            <!-- Notifications -->
            <?php $nbNotifs = auth()->user()->notificationsNonLues()->count(); ?>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary position-relative" data-bs-toggle="dropdown">
                    <i class="bi bi-bell"></i>
                    <?php if($nbNotifs > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem"><?php echo e($nbNotifs); ?></span>
                    <?php endif; ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" style="min-width:300px; max-height:350px; overflow-y:auto">
                    <?php $__empty_1 = true; $__currentLoopData = auth()->user()->notificationsNonLues()->latest()->take(8)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li>
                            <a class="dropdown-item py-2" href="#">
                                <div class="fw-500" style="font-size:.82rem"><?php echo e($notif->titre); ?></div>
                                <div class="text-muted" style="font-size:.75rem"><?php echo e($notif->message); ?></div>
                                <div class="text-muted" style="font-size:.7rem"><?php echo e($notif->created_at->diffForHumans()); ?></div>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-0"></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li><span class="dropdown-item text-muted" style="font-size:.82rem">Aucune notification</span></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- User menu -->
            <div class="dropdown">
                <button class="avatar-btn" data-bs-toggle="dropdown">
                    <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text fw-600" style="font-size:.85rem"><?php echo e(auth()->user()->name); ?></span></li>
                    <li><span class="dropdown-item-text text-muted" style="font-size:.78rem"><?php echo e(auth()->user()->email); ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-left me-2"></i>Déconnexion</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <div class="content pb-0">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <ul class="mb-0 ps-3"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Page Content -->
    <div class="content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\gestion-stages\resources\views/layouts/app.blade.php ENDPATH**/ ?>