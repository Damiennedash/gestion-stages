<?php $__env->startSection('title','Mon Profil'); ?>
<?php $__env->startSection('page-title','Mon profil'); ?>
<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
  <div class="card-header fw-600"><i class="bi bi-person-circle me-2 text-primary"></i>Modifier mon profil</div>
  <div class="card-body">
    <form action="<?php echo e(route('etudiant.profil.update')); ?>" method="POST" enctype="multipart/form-data">
      <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
      <div class="row g-3">
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Nom complet *</label>
          <input type="text" name="name" class="form-control" value="<?php echo e(old('name',$user->name)); ?>" required>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Téléphone</label>
          <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone',$user->phone)); ?>">
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Filière</label>
          <input type="text" class="form-control" value="<?php echo e($etudiant->filiere); ?>" disabled>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Niveau</label>
          <input type="text" class="form-control" value="<?php echo e($etudiant->niveau); ?>" disabled>
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Adresse</label>
          <input type="text" name="adresse" class="form-control" value="<?php echo e(old('adresse',$etudiant->adresse)); ?>" placeholder="Votre adresse">
        </div>
        <div class="col-12">
          <label class="form-label fw-600" style="font-size:.82rem">Bio / Présentation</label>
          <textarea name="bio" class="form-control" rows="4"
            placeholder="Parlez de vous, vos compétences, vos projets..."><?php echo e(old('bio',$etudiant->bio)); ?></textarea>
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">CV (PDF/Word)</label>
          <?php if($etudiant->cv_path): ?>
          <div class="mb-2">
            <a href="<?php echo e(asset('storage/'.$etudiant->cv_path)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-download me-1"></i>CV actuel
            </a>
          </div>
          <?php endif; ?>
          <input type="file" name="cv" class="form-control form-control-sm" accept=".pdf,.doc,.docx">
        </div>
        <div class="col-sm-6">
          <label class="form-label fw-600" style="font-size:.82rem">Lettre de motivation</label>
          <?php if($etudiant->lettre_path): ?>
          <div class="mb-2">
            <a href="<?php echo e(asset('storage/'.$etudiant->lettre_path)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-download me-1"></i>Lettre actuelle
            </a>
          </div>
          <?php endif; ?>
          <input type="file" name="lettre" class="form-control form-control-sm" accept=".pdf,.doc,.docx">
        </div>
      </div>
      <button type="submit" class="btn btn-primary mt-4">
        <i class="bi bi-save me-2"></i>Enregistrer les modifications
      </button>
    </form>
  </div>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/etudiant/profil/edit.blade.php ENDPATH**/ ?>