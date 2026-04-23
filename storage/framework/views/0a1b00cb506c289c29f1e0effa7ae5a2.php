<?php $__env->startSection('title', 'Espace Entreprise'); ?>
<?php $__env->startSection('page-title', 'Tableau de bord entreprise'); ?>

<?php $__env->startSection('content'); ?>
<?php $entreprise = auth()->user()->entreprise; ?>

<?php if(!$entreprise->verified): ?>
<div class="alert d-flex align-items-center gap-2 mb-4"
     style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:10px; color:#92400E;">
    <i class="bi bi-hourglass-split fs-5"></i>
    <div>
        Votre compte est en attente de <strong>validation par l'administrateur</strong>.
        Vous pourrez publier des offres une fois validé.
    </div>
</div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(27,79,216,.1); color:#1B4FD8;">
                <i class="bi bi-briefcase-fill"></i>
            </div>
            <div>
                <div class="stat-val"><?php echo e($offres->count()); ?></div>
                <div class="stat-label">Offres publiées</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,158,11,.1); color:#F59E0B;">
                <i class="bi bi-inbox-fill"></i>
            </div>
            <div>
                <div class="stat-val"><?php echo e($candidatures->count()); ?></div>
                <div class="stat-label">Candidatures en attente</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(16,185,129,.1); color:#10B981;">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="stat-val"><?php echo e($stagiaires->count()); ?></div>
                <div class="stat-label">Stagiaires actifs</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-briefcase me-2 text-primary"></i>Mes offres</span>
                <a href="<?php echo e(route('entreprise.offres.create')); ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Nouvelle offre
                </a>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $offres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="flex-grow-1">
                        <div class="fw-500" style="font-size:.875rem"><?php echo e($offre->titre); ?></div>
                        <div class="text-muted" style="font-size:.75rem">
                            <?php echo e($offre->candidatures_count); ?> candidature(s) · Expire <?php echo e($offre->date_limite->format('d/m/Y')); ?>

                        </div>
                    </div>
                    <span class="badge bg-<?php echo e($offre->statut === 'ouverte' ? 'success' : 'secondary'); ?>">
                        <?php echo e(ucfirst($offre->statut)); ?>

                    </span>
                    <a href="<?php echo e(route('entreprise.offres')); ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-4 text-muted" style="font-size:.85rem">Aucune offre publiée</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-inbox me-2 text-warning"></i>Nouvelles candidatures</span>
                <a href="<?php echo e(route('entreprise.candidatures')); ?>" class="btn btn-sm btn-outline-warning">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $candidatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="avatar-btn" style="width:36px; height:36px; background:#EFF6FF; color:#1B4FD8; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.85rem; flex-shrink:0;">
                        <?php echo e(strtoupper(substr($c->etudiant->user->name, 0, 1))); ?>

                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-500" style="font-size:.875rem"><?php echo e($c->etudiant->user->name); ?></div>
                        <div class="text-muted" style="font-size:.75rem"><?php echo e($c->offre->titre); ?></div>
                    </div>
                    <a href="<?php echo e(route('entreprise.candidatures.show', $c)); ?>" class="btn btn-sm btn-outline-primary">
                        Voir
                    </a>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-4 text-muted" style="font-size:.85rem">Aucune nouvelle candidature</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/entreprise/dashboard/index.blade.php ENDPATH**/ ?>