<?php $__env->startSection('title','Modifier la visite'); ?>
<?php $__env->startSection('page-title','Modifier la visite'); ?>
<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
  <div class="card-header fw-600"><i class="bi bi-pencil me-2 text-warning"></i>Modifier la visite</div>
  <div class="card-body">
    <form action="<?php echo e(route('tuteur.visites.update', $visite)); ?>" method="POST">
      <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Stage</label>
          <select name="stage_id" class="form-select form-select-sm" required>
            <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s->id); ?>" <?php echo e($visite->stage_id==$s->id?'selected':''); ?>>
              <?php echo e($s->etudiant->user->name); ?> — <?php echo e($s->entreprise->nom); ?>

            </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Date et heure *</label>
          <input type="datetime-local" name="date_visite" class="form-control"
                 value="<?php echo e($visite->date_visite->format('Y-m-d\TH:i')); ?>" required>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Statut</label>
          <select name="statut" class="form-select form-select-sm" required>
            <?php $__currentLoopData = ['planifiee'=>'Planifiée','effectuee'=>'Effectuée','annulee'=>'Annulée']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($v); ?>" <?php echo e($visite->statut==$v?'selected':''); ?>><?php echo e($l); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Lieu</label>
          <input type="text" name="lieu" class="form-control" value="<?php echo e(old('lieu',$visite->lieu)); ?>">
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Objectif</label>
          <textarea name="objectif" class="form-control" rows="2"><?php echo e(old('objectif',$visite->objectif)); ?></textarea>
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Commentaire (après visite)</label>
          <textarea name="commentaire" class="form-control" rows="3"
            placeholder="Vos observations après la visite..."><?php echo e(old('commentaire',$visite->commentaire)); ?></textarea>
        </div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-warning"><i class="bi bi-save me-2"></i>Enregistrer</button>
        <a href="<?php echo e(route('tuteur.visites')); ?>" class="btn btn-outline-secondary">Annuler</a>
      </div>
    </form>
  </div>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/tuteur/visites/edit.blade.php ENDPATH**/ ?>