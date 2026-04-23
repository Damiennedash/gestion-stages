<?php $__env->startSection('title', 'Planifier une visite'); ?>
<?php $__env->startSection('page-title', 'Planifier une visite'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header fw-600"><i class="bi bi-calendar-plus me-2 text-info"></i>Nouvelle visite</div>
    <div class="card-body">
        <form action="<?php echo e(route('tuteur.visites.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-600" style="font-size:.82rem">Étudiant / Stage *</label>
                    <select name="stage_id" class="form-select" required>
                        <option value="">-- Sélectionner un étudiant --</option>
                        <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($stage->id); ?>" <?php echo e(old('stage_id') == $stage->id ? 'selected' : ''); ?>>
                            <?php echo e($stage->etudiant->user->name); ?> — <?php echo e($stage->entreprise->nom); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Date et heure *</label>
                    <input type="datetime-local" name="date_visite" class="form-control"
                           value="<?php echo e(old('date_visite')); ?>" min="<?php echo e(now()->format('Y-m-d\TH:i')); ?>" required>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-600" style="font-size:.82rem">Lieu</label>
                    <input type="text" name="lieu" class="form-control" value="<?php echo e(old('lieu')); ?>"
                           placeholder="ex: Entreprise, Locaux ACE Corporate">
                </div>
                <div class="col-12">
                    <label class="form-label fw-600" style="font-size:.82rem">Objectif de la visite</label>
                    <textarea name="objectif" class="form-control" rows="3"
                              placeholder="Vérification de l'avancement, entretien de suivi..."><?php echo e(old('objectif')); ?></textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-calendar-check me-2"></i>Planifier la visite
                </button>
                <a href="<?php echo e(route('tuteur.visites')); ?>" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/tuteur/visites/create.blade.php ENDPATH**/ ?>