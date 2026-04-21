<?php $__env->startSection('title', 'Offres de stage'); ?>
<?php $__env->startSection('page-title', 'Offres de stage disponibles'); ?>

<?php $__env->startSection('content'); ?>

<div class="card mb-4">
    <div class="card-body py-2">
        <form class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher par titre, compétences..." value="<?php echo e(request('search')); ?>">
            <button class="btn btn-sm btn-primary px-4">Rechercher</button>
            <?php if(request('search')): ?><a href="<?php echo e(route('etudiant.offres')); ?>" class="btn btn-sm btn-outline-secondary">Reset</a><?php endif; ?>
        </form>
    </div>
</div>

<?php if($offres->isEmpty()): ?>
<div class="text-center py-5">
    <i class="bi bi-briefcase text-muted" style="font-size:3rem"></i>
    <p class="mt-3 text-muted">Aucune offre disponible pour le moment.</p>
</div>
<?php else: ?>
<div class="row g-3">
    <?php $__currentLoopData = $offres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-6 col-xl-4">
        <div class="card h-100" style="transition: transform .15s, box-shadow .15s;">
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="fw-600" style="font-size:.95rem; line-height:1.3"><?php echo e($offre->titre); ?></div>
                    <?php if(in_array($offre->id, $candidaturesIds)): ?>
                        <span class="badge bg-success ms-2 flex-shrink-0">Postulé</span>
                    <?php endif; ?>
                </div>
                <div class="text-muted mb-2" style="font-size:.82rem">
                    <i class="bi bi-building me-1"></i><strong><?php echo e($offre->entreprise->nom); ?></strong>
                </div>
                <p class="text-muted mb-3" style="font-size:.82rem; flex-grow:1">
                    <?php echo e(Str::limit($offre->description, 100)); ?>

                </p>
                <div class="d-flex flex-wrap gap-1 mb-3">
                    <?php $__currentLoopData = array_slice(explode(',', $offre->competences ?? ''), 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(trim($comp)): ?>
                        <span class="badge" style="background:#EFF6FF; color:#1B4FD8; font-weight:500"><?php echo e(trim($comp)); ?></span>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="d-flex justify-content-between align-items-center" style="font-size:.78rem; color:#64748B">
                    <span><i class="bi bi-clock me-1"></i><?php echo e($offre->duree); ?></span>
                    <span><i class="bi bi-calendar-x me-1"></i><?php echo e($offre->date_limite->format('d/m/Y')); ?></span>
                </div>
                <?php if($offre->lieu): ?>
                <div class="mt-1" style="font-size:.78rem; color:#64748B"><i class="bi bi-geo-alt me-1"></i><?php echo e($offre->lieu); ?></div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-transparent border-top d-flex justify-content-between align-items-center">
                <a href="<?php echo e(route('etudiant.offres.show', $offre)); ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye me-1"></i>Voir détails
                </a>
                <?php if(!in_array($offre->id, $candidaturesIds)): ?>
                <a href="<?php echo e(route('etudiant.offres.show', $offre)); ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-send me-1"></i>Postuler
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="mt-4"><?php echo e($offres->withQueryString()->links()); ?></div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.card:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(0,0,0,.1); }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/etudiant/offres/index.blade.php ENDPATH**/ ?>