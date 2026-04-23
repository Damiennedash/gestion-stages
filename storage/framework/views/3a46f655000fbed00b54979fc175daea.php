<?php $__env->startSection('title', 'Mes Offres'); ?>
<?php $__env->startSection('page-title', 'Mes offres de stage'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-end mb-3">
    <a href="<?php echo e(route('entreprise.offres.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Publier une offre
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Titre</th>
                    <th>Durée</th>
                    <th>Candidatures</th>
                    <th>Date limite</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $offres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3">
                            <div class="fw-500" style="font-size:.875rem"><?php echo e($offre->titre); ?></div>
                            <?php if($offre->lieu): ?><div class="text-muted" style="font-size:.75rem"><i class="bi bi-geo-alt me-1"></i><?php echo e($offre->lieu); ?></div><?php endif; ?>
                        </td>
                        <td style="font-size:.85rem"><?php echo e($offre->duree); ?></td>
                        <td>
                            <span class="badge bg-primary rounded-pill"><?php echo e($offre->candidatures_count); ?></span>
                        </td>
                        <td style="font-size:.82rem; <?php echo e($offre->date_limite->isPast() ? 'color:#EF4444' : ''); ?>">
                            <?php echo e($offre->date_limite->format('d/m/Y')); ?>

                        </td>
                        <td>
                            <span class="badge bg-<?php echo e($offre->statut === 'ouverte' ? 'success' : ($offre->statut === 'fermee' ? 'secondary' : 'primary')); ?>">
                                <?php echo e(ucfirst($offre->statut)); ?>

                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('entreprise.candidatures')); ?>" class="btn btn-sm btn-outline-info" title="Candidatures">
                                    <i class="bi bi-people"></i>
                                </a>
                                <a href="<?php echo e(route('entreprise.offres.edit', $offre)); ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?php echo e(route('entreprise.offres.destroy', $offre)); ?>" method="POST"
                                      onsubmit="return confirm('Supprimer cette offre ?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-briefcase fs-3 d-block mb-2"></i>Aucune offre publiée
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($offres->hasPages()): ?><div class="card-footer"><?php echo e($offres->links()); ?></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/entreprise/offres/index.blade.php ENDPATH**/ ?>