<?php $__env->startSection('title', 'Gestion des Rapports'); ?>
<?php $__env->startSection('page-title', 'Gestion des rapports'); ?>

<?php $__env->startSection('content'); ?>
<div class="card mb-3">
    <div class="card-body py-2">
        <form class="d-flex gap-2">
            <select name="statut" class="form-select form-select-sm" style="max-width:200px">
                <option value="">Tous les statuts</option>
                <?php $__currentLoopData = ['soumis','en_revision','valide_tuteur','refuse_tuteur','valide_final','refuse_final']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s); ?>" <?php echo e(request('statut')==$s?'selected':''); ?>><?php echo e(ucfirst(str_replace('_',' ',$s))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn btn-sm btn-outline-primary">Filtrer</button>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Rapport</th>
                    <th>Étudiant</th>
                    <th>Entreprise</th>
                    <th>Note tuteur</th>
                    <th>Soumis le</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $rapports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3">
                            <div class="fw-500" style="font-size:.875rem"><?php echo e($r->titre); ?></div>
                            <?php if($r->fichier_path): ?>
                            <a href="<?php echo e(asset('storage/'.$r->fichier_path)); ?>" target="_blank" style="font-size:.75rem; color:#64748B">
                                <i class="bi bi-file-earmark-pdf me-1 text-danger"></i>Voir le fichier
                            </a>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:.85rem"><?php echo e($r->etudiant->user->name); ?></td>
                        <td style="font-size:.82rem"><?php echo e($r->stage->entreprise->nom); ?></td>
                        <td>
                            <?php if($r->note !== null): ?>
                                <span class="badge bg-primary"><?php echo e(number_format($r->note,1)); ?>/20</span>
                                <div style="font-size:.72rem; color:#64748B"><?php echo e($r->mention); ?></div>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:.78rem">—</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:.82rem"><?php echo e($r->date_soumission->format('d/m/Y')); ?></td>
                        <td><span class="badge bg-<?php echo e($r->getBadgeClass()); ?>"><?php echo e($r->getLibelleStatut()); ?></span></td>
                        <td>
                            <a href="<?php echo e(route('admin.rapports.show', $r)); ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i>Voir
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-muted py-5">Aucun rapport trouvé</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($rapports->hasPages()): ?><div class="card-footer"><?php echo e($rapports->links()); ?></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/admin/rapports/index.blade.php ENDPATH**/ ?>