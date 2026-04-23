<?php $__env->startSection('title', 'Étudiants'); ?>
<?php $__env->startSection('page-title', 'Gestion des étudiants'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher..." value="<?php echo e(request('search')); ?>" style="max-width:250px">
        <select name="niveau" class="form-select form-select-sm" style="max-width:120px">
            <option value="">Niveau</option>
            <?php $__currentLoopData = ['B1','B2','B3','M1','M2']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($n); ?>" <?php echo e(request('niveau')==$n?'selected':''); ?>><?php echo e($n); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="btn btn-sm btn-outline-primary">Filtrer</button>
        <?php if(request()->hasAny(['search','niveau'])): ?><a href="<?php echo e(route('admin.etudiants')); ?>" class="btn btn-sm btn-outline-secondary">Reset</a><?php endif; ?>
    </form>
    <a href="<?php echo e(route('admin.etudiants.create')); ?>" class="btn btn-primary">
        <i class="bi bi-person-plus me-2"></i>Nouvel étudiant
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Étudiant</th>
                    <th>N° Étudiant</th>
                    <th>Filière</th>
                    <th>Niveau</th>
                    <th>Stage actuel</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $etudiants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $etudiant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:50%;background:#EFF6FF;color:#1B4FD8;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;flex-shrink:0;">
                                    <?php echo e(strtoupper(substr($etudiant->user->name,0,1))); ?>

                                </div>
                                <div>
                                    <div class="fw-500" style="font-size:.875rem"><?php echo e($etudiant->user->name); ?></div>
                                    <div class="text-muted" style="font-size:.75rem"><?php echo e($etudiant->user->email); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="mono" style="font-size:.82rem"><?php echo e($etudiant->numero_etudiant); ?></td>
                        <td style="font-size:.85rem"><?php echo e($etudiant->filiere); ?></td>
                        <td><span class="badge bg-primary"><?php echo e($etudiant->niveau); ?></span></td>
                        <td style="font-size:.82rem">
                            <?php $stageActuel = $etudiant->stageEnCours()->with('entreprise')->first(); ?>
                            <?php if($stageActuel): ?>
                                <span class="badge bg-success">En cours</span>
                                <div class="text-muted" style="font-size:.72rem"><?php echo e($stageActuel->entreprise->nom); ?></div>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('admin.etudiants.edit', $etudiant)); ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?php echo e(route('admin.users.destroy', $etudiant->user)); ?>" method="POST"
                                      onsubmit="return confirm('Supprimer cet étudiant ?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-people fs-3 d-block mb-2"></i>Aucun étudiant trouvé
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($etudiants->hasPages()): ?><div class="card-footer"><?php echo e($etudiants->withQueryString()->links()); ?></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/admin/etudiants/index.blade.php ENDPATH**/ ?>