<?php $__env->startSection('title', 'Mes Candidatures'); ?>
<?php $__env->startSection('page-title', 'Mes candidatures'); ?>

<?php $__env->startSection('content'); ?>
<?php if($candidatures->isEmpty()): ?>
<div class="text-center py-5">
    <i class="bi bi-send text-muted" style="font-size:3rem"></i>
    <p class="mt-3 text-muted">Vous n'avez encore postulé à aucune offre.</p>
    <a href="<?php echo e(route('etudiant.offres')); ?>" class="btn btn-primary">Parcourir les offres</a>
</div>
<?php else: ?>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Offre</th>
                    <th>Entreprise</th>
                    <th>Date candidature</th>
                    <th>Statut</th>
                    <th>Documents</th>
                </tr></thead>
                <tbody>
                    <?php $__currentLoopData = $candidatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="ps-3">
                            <div class="fw-500" style="font-size:.875rem"><?php echo e($c->offre->titre); ?></div>
                            <div class="text-muted" style="font-size:.75rem">Durée : <?php echo e($c->offre->duree); ?></div>
                        </td>
                        <td style="font-size:.875rem"><?php echo e($c->offre->entreprise->nom); ?></td>
                        <td style="font-size:.82rem"><?php echo e($c->date_postulation->format('d/m/Y')); ?></td>
                        <td>
                            <span class="badge bg-<?php echo e($c->getBadgeClass()); ?>">
                                <?php echo e(ucfirst(str_replace('_',' ',$c->statut))); ?>

                            </span>
                            <?php if($c->motif_refus): ?>
                            <div class="text-muted mt-1" style="font-size:.72rem" title="<?php echo e($c->motif_refus); ?>">
                                <i class="bi bi-info-circle me-1"></i>Voir motif
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <?php if($c->cv_path): ?>
                                <a href="<?php echo e(asset('storage/'.$c->cv_path)); ?>" target="_blank"
                                   class="btn btn-sm btn-outline-secondary" title="CV">
                                    <i class="bi bi-file-person"></i> CV
                                </a>
                                <?php endif; ?>
                                <?php if($c->lettre_path): ?>
                                <a href="<?php echo e(asset('storage/'.$c->lettre_path)); ?>" target="_blank"
                                   class="btn btn-sm btn-outline-secondary" title="Lettre">
                                    <i class="bi bi-file-text"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($candidatures->hasPages()): ?>
    <div class="card-footer"><?php echo e($candidatures->links()); ?></div>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/etudiant/candidatures/index.blade.php ENDPATH**/ ?>