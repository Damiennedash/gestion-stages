<?php $__env->startSection('title','Rapports à évaluer'); ?>
<?php $__env->startSection('page-title','Rapports de stage'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th class="ps-3">Rapport</th><th>Étudiant</th><th>Entreprise</th>
          <th>Soumis le</th><th>Statut</th><th>Actions</th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $rapports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="ps-3">
            <div class="fw-500" style="font-size:.875rem"><?php echo e($r->titre); ?></div>
            <?php if($r->fichier_path): ?>
            <a href="<?php echo e(asset('storage/'.$r->fichier_path)); ?>" target="_blank" style="font-size:.75rem">
              <i class="bi bi-download me-1"></i>Télécharger
            </a>
            <?php endif; ?>
          </td>
          <td style="font-size:.85rem"><?php echo e($r->etudiant->user->name); ?></td>
          <td style="font-size:.85rem"><?php echo e($r->stage->entreprise->nom); ?></td>
          <td style="font-size:.82rem"><?php echo e($r->date_soumission->format('d/m/Y')); ?></td>
          <td><span class="badge bg-<?php echo e($r->getBadgeClass()); ?>"><?php echo e($r->getLibelleStatut()); ?></span></td>
          <td>
            <a href="<?php echo e(route('tuteur.rapports.show', $r)); ?>" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-eye me-1"></i>Évaluer
            </a>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="text-center text-muted py-5">
          <i class="bi bi-file-earmark-check fs-3 d-block mb-2"></i>Aucun rapport
        </td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php if($rapports->hasPages()): ?><div class="card-footer"><?php echo e($rapports->links()); ?></div><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/tuteur/rapports/index.blade.php ENDPATH**/ ?>