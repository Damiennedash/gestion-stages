<?php $__env->startSection('title', 'Mon Espace'); ?>
<?php $__env->startSection('page-title', 'Mon espace étudiant'); ?>

<?php $__env->startSection('content'); ?>

<?php if($stage): ?>
<div class="card mb-4" style="border-left: 4px solid var(--primary);">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h5 class="mb-1"><?php echo e($stage->sujet); ?></h5>
                <p class="text-muted mb-1" style="font-size:.875rem">
                    <i class="bi bi-building me-1"></i><?php echo e($stage->entreprise->nom); ?> &nbsp;·&nbsp;
                    <i class="bi bi-geo-alt me-1"></i><?php echo e($stage->lieu ?? 'Togo'); ?>

                </p>
                <p class="text-muted mb-2" style="font-size:.82rem">
                    <i class="bi bi-calendar3 me-1"></i><?php echo e($stage->date_debut->format('d/m/Y')); ?> → <?php echo e($stage->date_fin->format('d/m/Y')); ?>

                    <span class="ms-2 fw-500">· <?php echo e($stage->getDureeJours()); ?> jours</span>
                </p>
                <?php if($stage->tuteur): ?>
                <p class="mb-0" style="font-size:.82rem">
                    <i class="bi bi-person-badge me-1 text-primary"></i>
                    Tuteur : <strong><?php echo e($stage->tuteur->user->name); ?></strong>
                </p>
                <?php endif; ?>
            </div>
            <span class="badge bg-<?php echo e($stage->getBadgeClass()); ?> fs-6"><?php echo e(ucfirst(str_replace('_',' ',$stage->statut))); ?></span>
        </div>
        <div class="mt-3">
            <div class="d-flex justify-content-between mb-1" style="font-size:.78rem">
                <span class="text-muted">Progression</span>
                <span class="fw-600"><?php echo e($stage->getProgressionPercent()); ?>%</span>
            </div>
            <div class="progress"><div class="progress-bar" style="width:<?php echo e($stage->getProgressionPercent()); ?>%"></div></div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-info d-flex align-items-center gap-2 mb-4">
    <i class="bi bi-info-circle-fill"></i>
    <div>Vous n'avez pas encore de stage en cours. <a href="<?php echo e(route('etudiant.offres')); ?>">Parcourir les offres →</a></div>
</div>
<?php endif; ?>

<div class="row g-3">
    
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-calendar3 me-2 text-info"></i>Planning des visites</div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $visites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="text-center" style="min-width:44px; background:#EFF6FF; border-radius:8px; padding:.4rem;">
                        <div style="font-size:1rem; font-weight:700; color:#1B4FD8"><?php echo e($visite->date_visite->format('d')); ?></div>
                        <div style="font-size:.65rem; color:#64748B; text-transform:uppercase"><?php echo e($visite->date_visite->format('M')); ?></div>
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size:.85rem; font-weight:500"><?php echo e($visite->objectif ?? 'Visite tuteur'); ?></div>
                        <div class="text-muted" style="font-size:.75rem">
                            <i class="bi bi-clock me-1"></i><?php echo e($visite->date_visite->format('H:i')); ?>

                            <?php if($visite->lieu): ?> · <i class="bi bi-geo-alt me-1"></i><?php echo e($visite->lieu); ?> <?php endif; ?>
                        </div>
                    </div>
                    <span class="badge bg-<?php echo e($visite->getBadgeClass()); ?>"><?php echo e(ucfirst($visite->statut)); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center text-muted py-4" style="font-size:.85rem">Aucune visite planifiée</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-send me-2 text-success"></i>Mes candidatures</span>
                <a href="<?php echo e(route('etudiant.candidatures')); ?>" class="btn btn-sm btn-outline-success">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $candidatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="flex-grow-1">
                        <div style="font-size:.85rem; font-weight:500"><?php echo e($c->offre->titre); ?></div>
                        <div class="text-muted" style="font-size:.75rem"><?php echo e($c->offre->entreprise->nom); ?></div>
                    </div>
                    <span class="badge bg-<?php echo e($c->getBadgeClass()); ?>"><?php echo e(ucfirst(str_replace('_',' ',$c->statut))); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center text-muted py-4" style="font-size:.85rem">
                    Aucune candidature. <a href="<?php echo e(route('etudiant.offres')); ?>">Voir les offres</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-text me-2 text-warning"></i>Mes rapports</span>
                <?php if($stage): ?>
                <a href="<?php echo e(route('etudiant.rapports.create')); ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Déposer un rapport
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $rapports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <i class="bi bi-file-earmark-pdf text-danger fs-4"></i>
                    <div class="flex-grow-1">
                        <div style="font-size:.85rem; font-weight:500"><?php echo e($r->titre); ?></div>
                        <div class="text-muted" style="font-size:.75rem">Soumis le <?php echo e($r->date_soumission->format('d/m/Y')); ?></div>
                    </div>
                    <span class="badge bg-<?php echo e($r->getBadgeClass()); ?>"><?php echo e($r->getLibelleStatut()); ?></span>
                    <?php if($r->commentaire_tuteur): ?>
                    <span title="<?php echo e($r->commentaire_tuteur); ?>"><i class="bi bi-chat-dots text-info"></i></span>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center text-muted py-4" style="font-size:.85rem">Aucun rapport déposé</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/etudiant/dashboard/index.blade.php ENDPATH**/ ?>