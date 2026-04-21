<?php $__env->startSection('title', 'Mes Rapports'); ?>
<?php $__env->startSection('page-title', 'Mes rapports de stage'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-end mb-3">
    <a href="<?php echo e(route('etudiant.rapports.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Déposer un rapport
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php $__empty_1 = true; $__currentLoopData = $rapports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rapport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="d-flex align-items-center gap-3 p-3 border-bottom">
            <div style="font-size:2rem; color:#EF4444;"><i class="bi bi-file-earmark-pdf-fill"></i></div>
            <div class="flex-grow-1">
                <div class="fw-600" style="font-size:.9rem"><?php echo e($rapport->titre); ?></div>
                <div class="text-muted" style="font-size:.78rem">
                    Stage : <?php echo e($rapport->stage->sujet); ?>

                    &nbsp;·&nbsp; Soumis le <?php echo e($rapport->date_soumission->format('d/m/Y')); ?>

                </div>
                <?php if($rapport->commentaire_tuteur): ?>
                <div class="mt-1 p-2 rounded" style="background:#F0FDF4; border-left:3px solid #10B981; font-size:.78rem">
                    <strong>Commentaire tuteur :</strong> <?php echo e($rapport->commentaire_tuteur); ?>

                </div>
                <?php endif; ?>
                <?php if($rapport->commentaire_admin): ?>
                <div class="mt-1 p-2 rounded" style="background:#EFF6FF; border-left:3px solid #1B4FD8; font-size:.78rem">
                    <strong>Commentaire admin :</strong> <?php echo e($rapport->commentaire_admin); ?>

                </div>
                <?php endif; ?>
            </div>
            <div class="d-flex flex-column align-items-end gap-1">
                <span class="badge bg-<?php echo e($rapport->getBadgeClass()); ?>"><?php echo e($rapport->getLibelleStatut()); ?></span>
                <div class="d-flex gap-1 mt-1">
                    <?php if($rapport->fichier_path): ?>
                    <a href="<?php echo e(asset('storage/'.$rapport->fichier_path)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Télécharger">
                        <i class="bi bi-download"></i>
                    </a>
                    <?php endif; ?>
                    <?php if(in_array($rapport->statut, ['soumis','refuse_tuteur','refuse_final'])): ?>
                    <a href="<?php echo e(route('etudiant.rapports.edit', $rapport)); ?>" class="btn btn-sm btn-outline-primary" title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-5">
            <i class="bi bi-file-earmark-text text-muted" style="font-size:3rem"></i>
            <p class="mt-3 text-muted">Aucun rapport déposé. Commencez par déposer votre premier rapport.</p>
            <a href="<?php echo e(route('etudiant.rapports.create')); ?>" class="btn btn-primary">Déposer un rapport</a>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/etudiant/rapports/index.blade.php ENDPATH**/ ?>