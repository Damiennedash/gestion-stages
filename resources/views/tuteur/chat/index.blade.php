@extends('layouts.app')
@section('title','Messagerie')
@section('page-title','Messagerie — {{ $stage->etudiant->user->name }}')

@section('content')
<div class="mb-3">
    <a href="{{ route('tuteur.etudiants') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Mes étudiants
    </a>
</div>

{{-- Fiche étudiant ─────────────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center gap-4">
            <div style="width:56px;height:56px;border-radius:50%;background:#10B981;color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:700;flex-shrink:0">
                {{ strtoupper(substr($stage->etudiant->user->name,0,1)) }}
            </div>
            <div class="flex-grow-1">
                <div class="fw-700" style="font-size:1rem">{{ $stage->etudiant->user->name }}</div>
                <div class="text-muted" style="font-size:.82rem"><i class="bi bi-envelope me-1"></i>{{ $stage->etudiant->user->email }}</div>
                <div class="d-flex gap-2 mt-1 flex-wrap">
                    <span class="badge bg-primary">{{ $stage->etudiant->filiere }}</span>
                    <span class="badge bg-secondary">{{ $stage->etudiant->niveau }}</span>
                    <span class="badge bg-light text-dark">{{ $stage->etudiant->numero_etudiant }}</span>
                </div>
            </div>
            <div class="text-end d-none d-md-block">
                <div class="text-muted" style="font-size:.75rem">Stage</div>
                <div class="fw-600" style="font-size:.875rem">{{ $stage->entreprise->nom }}</div>
                <div class="mt-1"><span class="badge bg-{{ $stage->getBadgeClass() }}">{{ ucfirst(str_replace('_',' ',$stage->statut)) }}</span></div>
            </div>
        </div>
    </div>
</div>

{{-- Chat ──────────────────────────────────────────────────────────── --}}
<div class="card" style="height:500px; display:flex; flex-direction:column;">
    <div class="card-header d-flex align-items-center gap-3">
        <div style="width:36px;height:36px;border-radius:50%;background:#10B981;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700">
            {{ strtoupper(substr($stage->etudiant->user->name,0,1)) }}
        </div>
        <div>
            <div class="fw-600" style="font-size:.875rem">{{ $stage->etudiant->user->name }}</div>
            <div class="text-muted" style="font-size:.72rem">{{ $stage->entreprise->nom }}</div>
        </div>
    </div>

    <div id="chat-box" style="flex:1;overflow-y:auto;padding:1.25rem;background:#F8FAFC;display:flex;flex-direction:column;gap:.5rem;">
        @forelse($messages as $msg)
        @php $mine = $msg->sender_id === auth()->id(); @endphp
        <div class="d-flex {{ $mine ? 'justify-content-end' : 'justify-content-start' }}" data-id="{{ $msg->id }}">
            <div style="max-width:68%;padding:.6rem 1rem;border-radius:{{ $mine ? '16px 4px 16px 16px' : '4px 16px 16px 16px' }};background:{{ $mine ? '#1B4FD8' : '#fff' }};color:{{ $mine ? '#fff' : '#1E293B' }};box-shadow:0 1px 3px rgba(0,0,0,.07);font-size:.875rem;line-height:1.5">
                {{ $msg->contenu }}
                <div style="font-size:.68rem;opacity:.65;margin-top:.3rem;text-align:right">
                    {{ $msg->created_at->format('H:i') }}
                    @if($mine)<i class="bi bi-check2{{ $msg->lu ? '-all text-info' : '' }} ms-1"></i>@endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center text-muted my-auto" style="font-size:.85rem">
            <i class="bi bi-chat-dots fs-3 d-block mb-2 opacity-50"></i>
            Commencez la conversation
        </div>
        @endforelse
    </div>

    <div style="border-top:1px solid #E2E8F0;padding:.75rem 1rem;background:#fff;">
        <form action="{{ route('tuteur.chat.send', $stage) }}" method="POST" id="chat-form" class="d-flex gap-2 align-items-end">
            @csrf
            <textarea name="contenu" id="chat-input" class="form-control" rows="1"
                      placeholder="Écrire un message..."
                      style="resize:none;border-radius:20px;padding:.5rem 1rem;font-size:.875rem;max-height:120px"
                      onkeydown="submitOnEnter(event)"></textarea>
            <button type="submit" class="btn btn-primary" style="border-radius:50%;width:42px;height:42px;padding:0;flex-shrink:0">
                <i class="bi bi-send-fill"></i>
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chatBox = document.getElementById('chat-box');
function scrollBottom() { chatBox.scrollTop = chatBox.scrollHeight; }
scrollBottom();

const inp = document.getElementById('chat-input');
inp.addEventListener('input', () => { inp.style.height='auto'; inp.style.height=inp.scrollHeight+'px'; });
function submitOnEnter(e) {
    if(e.key==='Enter' && !e.shiftKey) { e.preventDefault(); document.getElementById('chat-form').submit(); }
}

let lastId = {{ $messages->last()?->id ?? 0 }};
setInterval(() => {
    fetch('{{ route("tuteur.chat.poll", $stage) }}?since='+lastId, {headers:{'X-Requested-With':'XMLHttpRequest'}})
    .then(r=>r.json()).then(msgs => {
        msgs.forEach(m => {
            lastId = Math.max(lastId, m.id);
            const div = document.createElement('div');
            div.className = 'd-flex justify-content-start';
            div.setAttribute('data-id', m.id);
            div.innerHTML = `<div style="max-width:68%;padding:.6rem 1rem;border-radius:4px 16px 16px 16px;background:#fff;color:#1E293B;box-shadow:0 1px 3px rgba(0,0,0,.07);font-size:.875rem;line-height:1.5">${m.contenu}<div style="font-size:.68rem;opacity:.65;margin-top:.3rem;text-align:right">${m.created_at}</div></div>`;
            chatBox.appendChild(div);
            scrollBottom();
        });
    }).catch(()=>{});
}, 4000);
</script>
@endpush
