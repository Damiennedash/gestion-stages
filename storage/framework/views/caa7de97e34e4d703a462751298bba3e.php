<?php $__env->startSection('title', 'Déposer un rapport'); ?>
<?php $__env->startSection('page-title', 'Déposer un rapport de stage'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header fw-600">
        <i class="bi bi-file-earmark-arrow-up me-2 text-primary"></i>
        Nouveau rapport — <?php echo e($stage->sujet); ?>

    </div>
    <div class="card-body">
        <div class="alert alert-info mb-4" style="font-size:.82rem; border-radius:8px; border:none; background:#EFF6FF; color:#1E40AF;">
            <i class="bi bi-info-circle me-2"></i>
            Stage chez <strong><?php echo e($stage->entreprise->nom); ?></strong>
            du <?php echo e($stage->date_debut->format('d/m/Y')); ?> au <?php echo e($stage->date_fin->format('d/m/Y')); ?>

        </div>
        <form action="<?php echo e(route('etudiant.rapports.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label fw-600" style="font-size:.82rem">Titre du rapport *</label>
                <input type="text" name="titre" class="form-control" value="<?php echo e(old('titre')); ?>"
                    placeholder="ex: Rapport de stage — Développement Full-Stack" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-600" style="font-size:.82rem">Fichier du rapport (PDF, Word — max 10 Mo)</label>
                <input type="file" name="fichier" class="form-control" accept=".pdf,.doc,.docx">
                <div class="form-text">Formats acceptés : PDF, DOC, DOCX</div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-upload me-2"></i>Soumettre le rapport
                </button>
                <a href="<?php echo e(route('etudiant.rapports')); ?>" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/etudiant/rapports/create.blade.php ENDPATH**/ ?>