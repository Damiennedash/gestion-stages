<?php $__env->startSection('title', 'Entreprises'); ?>
<?php $__env->startSection('page-title', 'Gestion des entreprises'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-end mb-3">
    <a href="<?php echo e(route('admin.entreprises', ['non_verifiees'=>1])); ?>"
       class="btn btn-sm btn-outline-warning me-2">
        <i class="bi bi-hourglass-split me-1"></i>En attente
    </a>
    <a href="<?php echo e(route('admin.entreprises')); ?>" class="btn btn-sm btn-outline-secondary">Toutes</a>
</div>
<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th class="ps-3">Entreprise</th><th>Secteur</th><th>Ville</th>
          <th>Offres</th><th>Statut</th><th>Actions</th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $entreprises; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="ps-3">
            <div class="fw-500" style="font-size:.875rem"><?php echo e($ent->nom); ?></div>
            <div class="text-muted" style="font-size:.75rem"><?php echo e($ent->user->email); ?></div>
          </td>
          <td style="font-size:.85rem"><?php echo e($ent->secteur ?? '—'); ?></td>
          <td style="font-size:.85rem"><?php echo e($ent->ville ?? '—'); ?></td>
          <td><span class="badge bg-primary rounded-pill"><?php echo e($ent->offres()->count()); ?></span></td>
          <td>
            <?php if($ent->verified): ?>
              <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Validée</span>
            <?php else: ?>
              <span class="badge bg-warning text-dark"><i class="bi bi-hourglass me-1"></i>En attente</span>
            <?php endif; ?>
          </td>
          <td>
            <div class="d-flex gap-1">
              <?php if(!$ent->verified): ?>
              <form action="<?php echo e(route('admin.entreprises.valider', $ent)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button class="btn btn-sm btn-success"><i class="bi bi-check-lg me-1"></i>Valider</button>
              </form>
              <?php endif; ?>
              <form action="<?php echo e(route('admin.users.destroy', $ent->user)); ?>" method="POST"
                    onsubmit="return confirm('Supprimer ?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="text-center text-muted py-5">Aucune entreprise</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php if($entreprises->hasPages()): ?><div class="card-footer"><?php echo e($entreprises->withQueryString()->links()); ?></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/admin/entreprises/index.blade.php ENDPATH**/ ?>