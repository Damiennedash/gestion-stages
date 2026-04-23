<?php $__env->startSection('title','Planning Visites'); ?>
<?php $__env->startSection('page-title','Planning des visites'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-end mb-3">
  <a href="<?php echo e(route('tuteur.visites.create')); ?>" class="btn btn-primary">
    <i class="bi bi-calendar-plus me-2"></i>Planifier une visite
  </a>
</div>
<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th class="ps-3">Étudiant</th><th>Date</th><th>Lieu</th><th>Objectif</th><th>Statut</th><th>Actions</th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $visites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="ps-3">
            <div class="fw-500" style="font-size:.875rem"><?php echo e($v->stage->etudiant->user->name); ?></div>
            <div class="text-muted" style="font-size:.75rem"><?php echo e($v->stage->entreprise->nom); ?></div>
          </td>
          <td style="font-size:.85rem; white-space:nowrap"><?php echo e($v->date_visite->format('d/m/Y H:i')); ?></td>
          <td style="font-size:.85rem"><?php echo e($v->lieu ?? '—'); ?></td>
          <td style="font-size:.82rem; max-width:180px"><div class="text-truncate"><?php echo e($v->objectif ?? '—'); ?></div></td>
          <td><span class="badge bg-<?php echo e($v->getBadgeClass()); ?>"><?php echo e(ucfirst($v->statut)); ?></span></td>
          <td>
            <a href="<?php echo e(route('tuteur.visites.edit', $v)); ?>" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-pencil"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="text-center text-muted py-5">
          <i class="bi bi-calendar3 fs-3 d-block mb-2"></i>Aucune visite planifiée
        </td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php if($visites->hasPages()): ?><div class="card-footer"><?php echo e($visites->links()); ?></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/tuteur/visites/index.blade.php ENDPATH**/ ?>