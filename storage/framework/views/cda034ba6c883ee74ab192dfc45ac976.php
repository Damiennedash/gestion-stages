<?php $__env->startSection('title','Modifier l offre'); ?>
<?php $__env->startSection('page-title','Modifier l offre'); ?>
<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
  <div class="card-header fw-600"><i class="bi bi-pencil me-2 text-warning"></i>Modifier : <?php echo e($offre->titre); ?></div>
  <div class="card-body">
    <form action="<?php echo e(route('entreprise.offres.update', $offre)); ?>" method="POST">
      <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Titre *</label>
          <input type="text" name="titre" class="form-control" value="<?php echo e(old('titre',$offre->titre)); ?>" required>
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Description *</label>
          <textarea name="description" class="form-control" rows="5" required><?php echo e(old('description',$offre->description)); ?></textarea>
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Compétences</label>
          <input type="text" name="competences" class="form-control" value="<?php echo e(old('competences',$offre->competences)); ?>">
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Durée *</label>
          <input type="text" name="duree" class="form-control" value="<?php echo e(old('duree',$offre->duree)); ?>" required>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Lieu</label>
          <input type="text" name="lieu" class="form-control" value="<?php echo e(old('lieu',$offre->lieu)); ?>">
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Date limite *</label>
          <input type="date" name="date_limite" class="form-control" value="<?php echo e(old('date_limite',$offre->date_limite->format('Y-m-d'))); ?>" required>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Statut</label>
          <select name="statut" class="form-select">
            <?php $__currentLoopData = ['ouverte'=>'Ouverte','fermee'=>'Fermée','pourvue'=>'Pourvue']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($v); ?>" <?php echo e($offre->statut==$v?'selected':''); ?>><?php echo e($l); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-warning"><i class="bi bi-save me-2"></i>Mettre à jour</button>
        <a href="<?php echo e(route('entreprise.offres')); ?>" class="btn btn-outline-secondary">Annuler</a>
      </div>
    </form>
  </div>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/entreprise/offres/edit.blade.php ENDPATH**/ ?>