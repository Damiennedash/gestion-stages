<?php $__env->startSection('title','Mon tuteur'); ?>
<?php $__env->startSection('page-title','Mon tuteur & messagerie'); ?>

<?php $__env->startSection('content'); ?>
<?php if(!$stage || !$tuteur): ?>
<div class="card text-center py-5">
    <div class="card-body">
        <i class="bi bi-person-badge fs-2 text-muted d-block mb-2"></i>
        <p class="text-muted">Aucun tuteur ne vous a encore été assigné.<br>Contactez l'administration.</p>
    </div>
</div>
<?php else: ?>


<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center gap-4">
            <div style="width:72px;height:72px;border-radius:50%;background:#1B4FD8;color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.75rem;font-weight:700;flex-shrink:0">
                <?php echo e(strtoupper(substr($tuteur->user->name,0,1))); ?>

            </div>
            <div class="flex-grow-1">
                <div class="fw-700" style="font-size:1.1rem"><?php echo e($tuteur->user->name); ?></div>
                <div class="text-muted" style="font-size:.85rem"><i class="bi bi-envelope me-1"></i><?php echo e($tuteur->user->email); ?></div>
                <?php if($tuteur->user->phone): ?>
                <div class="text-muted" style="font-size:.85rem"><i class="bi bi-telephone me-1"></i><?php echo e($tuteur->user->phone); ?></div>
                <?php endif; ?>
                <div class="mt-1 d-flex gap-2 flex-wrap">
                    <?php if($tuteur->specialite): ?>
                    <span class="badge bg-primary"><?php echo e($tuteur->specialite); ?></span>
                    <?php endif; ?>
                    <?php if($tuteur->departement): ?>
                    <span class="badge bg-secondary"><?php echo e($tuteur->departement); ?></span>
                    <?php endif; ?>
                    <?php if($tuteur->bureau): ?>
                    <span class="badge bg-light text-dark"><i class="bi bi-geo-alt me-1"></i><?php echo e($tuteur->bureau); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="text-end d-none d-md-block">
                <div class="text-muted" style="font-size:.75rem">Stage en cours</div>
                <div class="fw-600" style="font-size:.875rem"><?php echo e($stage->entreprise->nom); ?></div>
                <div class="text-muted" style="font-size:.78rem"><?php echo e($stage->date_debut->format('d/m/Y')); ?> → <?php echo e($stage->date_fin->format('d/m/Y')); ?></div>
            </div>
        </div>
    </div>
</div>


<div class="card" style="height:520px; display:flex; flex-direction:column;">

    
    <div class="card-header d-flex align-items-center gap-3">
        <div style="width:36px;height:36px;border-radius:50%;background:#1B4FD8;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700">
            <?php echo e(strtoupper(substr($tuteur->user->name,0,1))); ?>

        </div>
        <div>
            <div class="fw-600" style="font-size:.875rem"><?php echo e($tuteur->user->name); ?></div>
            <div class="text-muted" style="font-size:.72rem" id="status-chat">Messagerie</div>
        </div>
    </div>

    
    <div id="chat-box" style="flex:1; overflow-y:auto; padding:1.25rem; background:#F8FAFC; display:flex; flex-direction:column; gap:.5rem;">
        <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $mine = $msg->sender_id === auth()->id(); ?>
        <div class="d-flex <?php echo e($mine ? 'justify-content-end' : 'justify-content-start'); ?>" data-id="<?php echo e($msg->id); ?>">
            <div style="max-width:68%; padding:.6rem 1rem; border-radius:<?php echo e($mine ? '16px 4px 16px 16px' : '4px 16px 16px 16px'); ?>; background:<?php echo e($mine ? '#1B4FD8' : '#fff'); ?>; color:<?php echo e($mine ? '#fff' : '#1E293B'); ?>; box-shadow:0 1px 3px rgba(0,0,0,.07); font-size:.875rem; line-height:1.5;">
                <?php echo e($msg->contenu); ?>

                <div style="font-size:.68rem; opacity:.65; margin-top:.3rem; text-align:right;">
                    <?php echo e($msg->created_at->format('H:i')); ?>

                    <?php if($mine): ?><i class="bi bi-check2<?php echo e($msg->lu ? '-all text-info' : ''); ?> ms-1"></i><?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center text-muted my-auto" style="font-size:.85rem">
            <i class="bi bi-chat-dots fs-3 d-block mb-2 opacity-50"></i>
            Commencez la conversation avec votre tuteur
        </div>
        <?php endif; ?>
    </div>

    
    <div style="border-top:1px solid #E2E8F0; padding:.75rem 1rem; background:#fff;">
        <form action="<?php echo e(route('etudiant.chat.send')); ?>" method="POST" id="chat-form" class="d-flex gap-2 align-items-end">
            <?php echo csrf_field(); ?>
            <textarea name="contenu" id="chat-input" class="form-control" rows="1"
                      placeholder="Écrire un message..."
                      style="resize:none; border-radius:20px; padding:.5rem 1rem; font-size:.875rem; max-height:120px;"
                      onkeydown="submitOnEnter(event)"></textarea>
            <button type="submit" class="btn btn-primary" style="border-radius:50%; width:42px; height:42px; padding:0; flex-shrink:0;">
                <i class="bi bi-send-fill"></i>
            </button>
        </form>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const chatBox = document.getElementById('chat-box');
function scrollBottom() { chatBox.scrollTop = chatBox.scrollHeight; }
scrollBottom();

// Auto-resize textarea
const inp = document.getElementById('chat-input');
if(inp) {
    inp.addEventListener('input', () => { inp.style.height='auto'; inp.style.height=inp.scrollHeight+'px'; });
}

function submitOnEnter(e) {
    if(e.key==='Enter' && !e.shiftKey) { e.preventDefault(); document.getElementById('chat-form').submit(); }
}

// Polling toutes les 4 secondes
<?php if($stage && $tuteur): ?>
let lastId = <?php echo e($messages->last()?->id ?? 0); ?>;
setInterval(() => {
    fetch('<?php echo e(route("etudiant.chat.poll")); ?>?since='+lastId, {headers:{'X-Requested-With':'XMLHttpRequest'}})
    .then(r=>r.json()).then(msgs => {
        msgs.forEach(m => {
            lastId = Math.max(lastId, m.id);
            const div = document.createElement('div');
            div.className = 'data-id d-flex justify-content-start';
            div.setAttribute('data-id', m.id);
            div.innerHTML = `<div style="max-width:68%;padding:.6rem 1rem;border-radius:4px 16px 16px 16px;background:#fff;color:#1E293B;box-shadow:0 1px 3px rgba(0,0,0,.07);font-size:.875rem;line-height:1.5">${m.contenu}<div style="font-size:.68rem;opacity:.65;margin-top:.3rem;text-align:right">${m.created_at}</div></div>`;
            chatBox.appendChild(div);
            scrollBottom();
        });
    }).catch(()=>{});
}, 4000);
<?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\gestion-stages\resources\views/etudiant/chat/index.blade.php ENDPATH**/ ?>