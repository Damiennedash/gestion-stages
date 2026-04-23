<?php $__env->startSection('title', 'Évaluer le rapport'); ?>
<?php $__env->startSection('page-title', 'Évaluation du rapport'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .rapport-header { background: linear-gradient(135deg,#1B4FD8,#4F46E5); color:#fff; border-radius:12px; padding:1.5rem; margin-bottom:1.25rem; }
    .info-chip { background:rgba(255,255,255,.15); border-radius:6px; padding:.3rem .7rem; font-size:.78rem; display:inline-flex; align-items:center; gap:.4rem; }
    .pdf-viewer { width:100%; height:680px; border:none; border-radius:8px; }
    .no-file { background:#F8FAFF; border:2px dashed #E2E8F0; border-radius:12px; padding:3rem; text-align:center; }
    .eval-card { border:none; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,.06); }
    .eval-card .card-header { border-radius:12px 12px 0 0; font-weight:600; font-size:.875rem; }
    .note-input-wrap { position:relative; }
    .note-input-wrap .note-max { position:absolute; right:.9rem; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:.82rem; font-weight:600; pointer-events:none; }
    .star-row { display:flex; gap:.35rem; margin-bottom:.75rem; }
    .star-btn { background:none; border:2px solid #E2E8F0; border-radius:8px; padding:.4rem .65rem; font-size:.8rem; font-weight:600; cursor:pointer; transition:all .15s; color:#64748B; }
    .star-btn:hover, .star-btn.active { border-color:#1B4FD8; background:#EFF6FF; color:#1B4FD8; }
    .note-badge { display:inline-flex; align-items:center; gap:.5rem; padding:.45rem 1rem; border-radius:50px; font-size:.82rem; font-weight:700; }
    .statut-banner { border-radius:10px; padding:1rem 1.25rem; margin-bottom:1rem; display:flex; align-items:center; gap:.75rem; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3">

    
    <div class="col-lg-8">

        
        <div class="rapport-header">
            <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                <div>
                    <div style="font-size:.75rem; opacity:.75; margin-bottom:.35rem">
                        <i class="bi bi-file-earmark-text me-1"></i>RAPPORT DE STAGE
                    </div>
                    <h5 class="mb-2 fw-700" style="font-size:1.1rem"><?php echo e($rapport->titre); ?></h5>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="info-chip"><i class="bi bi-person"></i><?php echo e($rapport->etudiant->user->name); ?></span>
                        <span class="info-chip"><i class="bi bi-building"></i><?php echo e($rapport->stage->entreprise->nom); ?></span>
                        <span class="info-chip"><i class="bi bi-calendar"></i><?php echo e($rapport->date_soumission->format('d/m/Y à H:i')); ?></span>
                    </div>
                </div>
                <span class="badge bg-light text-dark fs-6 align-self-start" style="font-size:.82rem!important">
                    <?php echo e($rapport->getLibelleStatut()); ?>

                </span>
            </div>
        </div>

        
        <?php if(in_array($rapport->statut, ['valide_tuteur','valide_final','refuse_tuteur','refuse_final'])): ?>
        <div class="statut-banner <?php if(str_contains($rapport->statut,'valide')): ?> bg-success bg-opacity-10 border border-success border-opacity-25 <?php else: ?> bg-danger bg-opacity-10 border border-danger border-opacity-25 <?php endif; ?>">
            <i class="bi <?php if(str_contains($rapport->statut,'valide')): ?> bi-check-circle-fill text-success <?php else: ?> bi-x-circle-fill text-danger <?php endif; ?> fs-5"></i>
            <div>
                <div class="fw-600" style="font-size:.875rem">
                    <?php if(str_contains($rapport->statut,'valide')): ?> Rapport validé <?php else: ?> Rapport refusé / corrections demandées <?php endif; ?>
                </div>
                <?php if($rapport->note !== null): ?>
                    <div style="font-size:.82rem; color:#475569">
                        Note attribuée : <strong><?php echo e(number_format($rapport->note,2)); ?>/20</strong>
                        — <strong><?php echo e($rapport->mention); ?></strong>
                    </div>
                <?php endif; ?>
                <?php if($rapport->commentaire_tuteur): ?>
                    <div style="font-size:.82rem; margin-top:.25rem; color:#475569"><?php echo e($rapport->commentaire_tuteur); ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="card eval-card mb-3">
            <div class="card-header bg-white d-flex align-items-center justify-content-between">
                <span><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Document soumis</span>
                <?php if($rapport->fichier_path): ?>
                <a href="<?php echo e(asset('storage/'.$rapport->fichier_path)); ?>" target="_blank" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-download me-1"></i>Télécharger
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body p-2">
                <?php if($rapport->fichier_path): ?>
                    <?php $ext = strtolower(pathinfo($rapport->fichier_path, PATHINFO_EXTENSION)); ?>
                    <?php if($ext === 'pdf'): ?>
                        <iframe class="pdf-viewer"
                            src="<?php echo e(asset('storage/'.$rapport->fichier_path)); ?>#toolbar=1&navpanes=0"
                            title="Rapport PDF"></iframe>
                    <?php else: ?>
                        <div class="no-file">
                            <i class="bi bi-file-earmark-word text-primary" style="font-size:3rem"></i>
                            <div class="fw-600 mt-2">Fichier <?php echo e(strtoupper($ext)); ?></div>
                            <div class="text-muted small mb-3">La prévisualisation n'est pas disponible pour ce format.</div>
                            <a href="<?php echo e(asset('storage/'.$rapport->fichier_path)); ?>" class="btn btn-primary" download>
                                <i class="bi bi-download me-2"></i>Télécharger pour lire
                            </a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="no-file">
                        <i class="bi bi-file-earmark-x text-muted" style="font-size:3rem"></i>
                        <div class="fw-600 mt-2 text-muted">Aucun fichier joint</div>
                        <div class="text-muted small">L'étudiant n'a pas joint de document à ce rapport.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <?php if(in_array($rapport->statut, ['soumis', 'en_revision'])): ?>

        
        <div class="card eval-card mb-3">
            <div class="card-header bg-success bg-opacity-10" style="color:#166534">
                <i class="bi bi-check-circle me-2"></i>Valider le rapport
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('tuteur.rapports.valider', $rapport)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-sm-5">
                            <label class="form-label fw-600" style="font-size:.82rem">
                                Note <span class="text-muted fw-400">(optionnel, /20)</span>
                            </label>
                            <div class="note-input-wrap">
                                <input type="number" name="note" id="noteInput"
                                       class="form-control pe-5"
                                       min="0" max="20" step="0.5"
                                       placeholder="ex: 14.5"
                                       oninput="updateMention(this.value)">
                                <span class="note-max">/20</span>
                            </div>
                            <div id="mentionPreview" class="mt-1" style="font-size:.78rem; min-height:1.2em"></div>
                        </div>
                        <div class="col-sm-7">
                            <label class="form-label fw-600" style="font-size:.82rem">Raccourcis de note</label>
                            <div class="star-row flex-wrap">
                                <button type="button" class="star-btn" onclick="setNote(20)">20 — Excellent</button>
                                <button type="button" class="star-btn" onclick="setNote(17)">17 — Très bien</button>
                                <button type="button" class="star-btn" onclick="setNote(15)">15 — Bien</button>
                                <button type="button" class="star-btn" onclick="setNote(13)">13 — Assez bien</button>
                                <button type="button" class="star-btn" onclick="setNote(11)">11 — Passable</button>
                                <button type="button" class="star-btn" onclick="setNote(8)">8 — Insuffisant</button>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600" style="font-size:.82rem">Commentaire <span class="text-muted fw-400">(optionnel)</span></label>
                            <textarea name="commentaire" class="form-control" rows="3"
                                      placeholder="Points forts, remarques positives, félicitations..."></textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-circle me-2"></i>Valider le rapport
                        </button>
                    </div>
                </form>
            </div>
        </div>

        
        <div class="card eval-card">
            <div class="card-header bg-danger bg-opacity-10" style="color:#991B1B">
                <i class="bi bi-x-circle me-2"></i>Demander des corrections
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('tuteur.rapports.refuser', $rapport)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label fw-600" style="font-size:.82rem">
                            Motif et corrections requises <span class="text-danger">*</span>
                        </label>
                        <textarea name="commentaire_tuteur" class="form-control" rows="4" required
                                  placeholder="Décrivez précisément les corrections attendues : structure, fond, bibliographie, fautes..."></textarea>
                        <div class="form-text">Ce commentaire sera transmis à l'étudiant dans une notification.</div>
                    </div>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-x-circle me-2"></i>Refuser et demander des corrections
                    </button>
                </form>
            </div>
        </div>

        <?php endif; ?>
    </div>

    
    <div class="col-lg-4">

        
        <div class="card eval-card mb-3">
            <div class="card-header bg-white fw-600" style="font-size:.875rem">
                <i class="bi bi-briefcase me-2 text-primary"></i>Stage concerné
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted" style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em">Sujet</div>
                    <div style="font-size:.875rem; font-weight:500"><?php echo e($rapport->stage->sujet); ?></div>
                </div>
                <div class="mb-3">
                    <div class="text-muted" style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em">Entreprise</div>
                    <div style="font-size:.875rem; font-weight:500"><?php echo e($rapport->stage->entreprise->nom); ?></div>
                </div>
                <div class="mb-3">
                    <div class="text-muted" style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em">Période</div>
                    <div style="font-size:.82rem">
                        <?php echo e($rapport->stage->date_debut->format('d/m/Y')); ?> →
                        <?php echo e($rapport->stage->date_fin->format('d/m/Y')); ?>

                    </div>
                </div>
                <div>
                    <div class="text-muted mb-1" style="font-size:.72rem; text-transform:uppercase; letter-spacing:.05em">Avancement</div>
                    <div class="progress" style="height:8px; border-radius:4px;">
                        <div class="progress-bar bg-primary" style="width:<?php echo e($rapport->stage->getProgressionPercent()); ?>%"></div>
                    </div>
                    <div class="text-end mt-1" style="font-size:.72rem; color:#64748B"><?php echo e($rapport->stage->getProgressionPercent()); ?>%</div>
                </div>
            </div>
        </div>

        
        <div class="card eval-card mb-3">
            <div class="card-header bg-white fw-600" style="font-size:.875rem">
                <i class="bi bi-person me-2 text-primary"></i>Étudiant
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:42px;height:42px;font-size:1.1rem;color:#1B4FD8;">
                        <?php echo e(strtoupper(substr($rapport->etudiant->user->name,0,1))); ?>

                    </div>
                    <div>
                        <div class="fw-600" style="font-size:.875rem"><?php echo e($rapport->etudiant->user->name); ?></div>
                        <div class="text-muted" style="font-size:.78rem"><?php echo e($rapport->etudiant->filiere); ?> — <?php echo e($rapport->etudiant->niveau); ?></div>
                    </div>
                </div>
                <div style="font-size:.78rem; color:#64748B">
                    <i class="bi bi-hash me-1"></i><?php echo e($rapport->etudiant->numero_etudiant); ?>

                </div>
                <?php if($rapport->etudiant->user->email): ?>
                <div style="font-size:.78rem; color:#64748B; margin-top:.25rem">
                    <i class="bi bi-envelope me-1"></i><?php echo e($rapport->etudiant->user->email); ?>

                </div>
                <?php endif; ?>
            </div>
        </div>

        
        <?php if($rapport->note !== null): ?>
        <div class="card eval-card mb-3 border-0" style="background:linear-gradient(135deg,#1B4FD8,#4F46E5);">
            <div class="card-body text-white text-center">
                <div style="font-size:.75rem; opacity:.8; margin-bottom:.5rem">NOTE ATTRIBUÉE</div>
                <div style="font-size:3rem; font-weight:800; line-height:1"><?php echo e(number_format($rapport->note,1)); ?></div>
                <div style="font-size:.9rem; opacity:.9">/20 — <?php echo e($rapport->mention); ?></div>
            </div>
        </div>
        <?php endif; ?>

        <a href="<?php echo e(route('tuteur.rapports')); ?>" class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-left me-2"></i>Retour aux rapports
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const mentions = [
    {min:16, label:'Très bien',  color:'#166534'},
    {min:14, label:'Bien',       color:'#1D4ED8'},
    {min:12, label:'Assez bien', color:'#0369A1'},
    {min:10, label:'Passable',   color:'#B45309'},
    {min:0,  label:'Insuffisant',color:'#991B1B'},
];

function getMention(note) {
    if (note === '' || note === null) return null;
    const n = parseFloat(note);
    if (isNaN(n)) return null;
    for (const m of mentions) {
        if (n >= m.min) return m;
    }
    return mentions[mentions.length - 1];
}

function updateMention(val) {
    const m = getMention(val);
    const el = document.getElementById('mentionPreview');
    if (m) {
        el.innerHTML = `<span style="color:${m.color};font-weight:700">${m.label}</span>`;
    } else {
        el.innerHTML = '';
    }
    document.querySelectorAll('.star-btn').forEach(b => b.classList.remove('active'));
}

function setNote(val) {
    document.getElementById('noteInput').value = val;
    updateMention(val);
    document.querySelectorAll('.star-btn').forEach(b => {
        b.classList.toggle('active', parseFloat(b.textContent) === val);
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/tuteur/rapports/show.blade.php ENDPATH**/ ?>