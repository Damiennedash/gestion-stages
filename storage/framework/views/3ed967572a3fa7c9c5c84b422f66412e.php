<?php $__env->startSection('title', 'Gestion des Stages'); ?>
<?php $__env->startSection('page-title', 'Gestion des Stages'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="<?php echo e(route('admin.stages.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Nouveau stage
    </a>
</div>


<div class="card mb-3">
    <div class="card-body py-2">
        <form class="row g-2 align-items-end">
            <div class="col-sm-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher étudiant, sujet..." value="<?php echo e(request('search')); ?>">
            </div>
            <div class="col-sm-3">
                <select name="statut" class="form-control form-control-sm">
                    <option value="">Tous les statuts</option>
                    <?php $__currentLoopData = ['en_cours','termine','valide','refuse']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s); ?>" <?php echo e(request('statut')==$s?'selected':''); ?>><?php echo e(ucfirst(str_replace('_',' ',$s))); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-outline-primary">Filtrer</button>
                <a href="<?php echo e(route('admin.stages')); ?>" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th class="ps-3">Étudiant</th>
                    <th>Entreprise</th>
                    <th>Sujet</th>
                    <th>Tuteur</th>
                    <th>Période</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3">
                            <div class="fw-500" style="font-size:.85rem"><?php echo e($stage->etudiant->user->name); ?></div>
                            <div class="text-muted" style="font-size:.75rem"><?php echo e($stage->etudiant->numero_etudiant); ?></div>
                        </td>
                        <td style="font-size:.85rem"><?php echo e($stage->entreprise->nom); ?></td>
                        <td style="font-size:.85rem; max-width:200px;">
                            <div class="text-truncate"><?php echo e($stage->sujet); ?></div>
                        </td>
                        <td style="font-size:.85rem"><?php echo e($stage->tuteur?->user->name ?? '<span class="text-muted">Non assigné</span>'); ?></td>
                        <td style="font-size:.78rem; white-space:nowrap">
                            <?php echo e($stage->date_debut->format('d/m/Y')); ?> → <?php echo e($stage->date_fin->format('d/m/Y')); ?>

                        </td>
                        <td>
                            <span class="badge bg-<?php echo e($stage->getBadgeClass()); ?>"><?php echo e(ucfirst(str_replace('_',' ',$stage->statut))); ?></span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('admin.stages.edit', $stage)); ?>" class="btn btn-sm btn-outline-primary" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if($stage->statut !== 'valide'): ?>
                                <form action="<?php echo e(route('admin.stages.valider', $stage)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <button class="btn btn-sm btn-outline-success" title="Valider"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <?php endif; ?>
                                
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" title="PDF">
                                        <i class="bi bi-filetype-pdf"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <?php $__currentLoopData = ['attestation'=>'Attestation','validation'=>'Validation','fiche_suivi'=>'Fiche suivi','rapport_final'=>'Rapport final']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <a class="dropdown-item" href="<?php echo e(route('admin.stages.pdf', [$stage, $type])); ?>" target="_blank">
                                                <i class="bi bi-file-pdf me-2"></i><?php echo e($label); ?>

                                            </a>
                                        </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                                <form action="<?php echo e(route('admin.stages.destroy', $stage)); ?>" method="POST" onsubmit="return confirm('Supprimer ce stage ?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>Aucun stage trouvé
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($stages->hasPages()): ?>
    <div class="card-footer"><?php echo e($stages->withQueryString()->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/admin/stages/index.blade.php ENDPATH**/ ?>