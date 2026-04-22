@extends('layouts.app')
@section('title','Mon tuteur')
@section('page-title','Mon tuteur & messagerie')

@section('content')
@if(!$stage || !$tuteur)
<div class="card text-center py-5">
    <div class="card-body">
        <i class="bi bi-person-badge fs-2 text-muted d-block mb-2"></i>
        <p class="text-muted">Aucun tuteur ne vous a encore été assigné.<br>Contactez l'administration.</p>
    </div>
</div>
@else

{{-- Fiche tuteur ──────────────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center gap-4">
            <div style="width:72px;height:72px;border-radius:50%;background:#1B4FD8;color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.75rem;font-weight:700;flex-shrink:0">
                {{ strtoupper(substr($tuteur->user->name,0,1)) }}
            </div>
            <div class="flex-grow-1">
                <div class="fw-700" style="font-size:1.1rem">{{ $tuteur->user->name }}</div>
                <div class="text-muted" style="font-size:.85rem"><i class="bi bi-envelope me-1"></i>{{ $tuteur->user->email }}</div>
                @if($tuteur->user->phone)
                <div class="text-muted" style="font-size:.85rem"><i class="bi bi-telephone me-1"></i>{{ $tuteur->user->phone }}</div>
                @endif
                <div class="mt-1 d-flex gap-2 flex-wrap">
                    @if($tuteur->specialite)
                    <span class="badge bg-primary">{{ $tuteur->specialite }}</span>
                    @endif
                    @if($tuteur->departement)
                    <span class="badge bg-secondary">{{ $tuteur->departement }}</span>
                    @endif
                    @if($tuteur->bureau)
                    <span class="badge bg-light text-dark"><i class="bi bi-geo-alt me-1"></i>{{ $tuteur->bureau }}</span>
                    @endif
                </div>
            </div>
            <div class="text-end d-none d-md-block">
                <div class="text-muted" style="font-size:.75rem">Stage en cours</div>
                <div class="fw-600" style="font-size:.875rem">{{ $stage->entreprise->nom }}</div>
                <div class="text-muted" style="font-size:.78rem">{{ $stage->date_debut->format('d/m/Y') }} → {{ $stage->date_fin->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Chat ──────────────────────────────────────────────────────────── --}}
<div class="card" style="height:520px; display:flex; flex-direction:column;">

    {{-- En-tête --}}
    <div class="card-header d-flex align-items-center gap-3">
        <div style="width:36px;height:36px;border-radius:50%;background:#1B4FD8;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700">
            {{ strtoupper(substr($tuteur->user->name,0,1)) }}
        </div>
        <div>
            <div class="fw-600" style="font-size:.875rem">{{ $tuteur->user->name }}</div>
            <div class="text-muted" style="font-size:.72rem" id="status-chat">Messagerie</div>
        </div>
    </div>

    {{-- Messages --}}
    <div id="chat-box" style="flex:1; overflow-y:auto; padding:1.25rem; background:#F8FAFC; display:flex; flex-direction:column; gap:.5rem;">
        @forelse($messages as $msg)
        @php $mine = $msg->sender_id === auth()->id(); @endphp
        <div class="d-flex {{ $mine ? 'justify-content-end' : 'justify-content-start' }}" data-id="{{ $msg->id }}">
            <div style="max-width:68%; padding:.6rem 1rem; border-radius:{{ $mine ? '16px 4px 16px 16px' : '4px 16px 16px 16px' }}; background:{{ $mine ? '#1B4FD8' : '#fff' }}; color:{{ $mine ? '#fff' : '#1E293B' }}; box-shadow:0 1px 3px rgba(0,0,0,.07); font-size:.875rem; line-height:1.5;">
                {{ $msg->contenu }}
                <div style="font-size:.68rem; opacity:.65; margin-top:.3rem; text-align:right;">
                    {{ $msg->created_at->format('H:i') }}
                    @if($mine)<i class="bi bi-check2{{ $msg->lu ? '-all text-info' : '' }} ms-1"></i>@endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center text-muted my-auto" style="font-size:.85rem">
            <i class="bi bi-chat-dots fs-3 d-block mb-2 opacity-50"></i>
            Commencez la conversation avec votre tuteur
        </div>
        @endforelse
    </div>

    {{-- Saisie --}}
    <div style="border-top:1px solid #E2E8F0; padding:.75rem 1rem; background:#fff;">
        <form action="{{ route('etudiant.chat.send') }}" method="POST" id="chat-form" class="d-flex gap-2 align-items-end">
            @csrf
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
@endif
@endsection

@push('scripts')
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
@if($stage && $tuteur)
let lastId = {{ $messages->last()?->id ?? 0 }};
setInterval(() => {
    fetch('{{ route("etudiant.chat.poll") }}?since='+lastId, {headers:{'X-Requested-With':'XMLHttpRequest'}})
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
@endif
</script>
@endpush
