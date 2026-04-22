<?php
namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $etudiant = Auth::user()->etudiant;
        $stage    = $etudiant->stageEnCours()->with('tuteur.user')->first();

        if (!$stage || !$stage->tuteur) {
            return view('etudiant.chat.index', ['stage' => null, 'tuteur' => null, 'messages' => collect()]);
        }

        $tuteurUser = $stage->tuteur->user;

        // Marquer les messages du tuteur comme lus
        Message::where('sender_id', $tuteurUser->id)
               ->where('receiver_id', Auth::id())
               ->where('stage_id', $stage->id)
               ->update(['lu' => true]);

        $messages = Message::where('stage_id', $stage->id)
            ->where(fn($q) =>
                $q->where(fn($q2) => $q2->where('sender_id', Auth::id())->where('receiver_id', $tuteurUser->id))
                  ->orWhere(fn($q2) => $q2->where('sender_id', $tuteurUser->id)->where('receiver_id', Auth::id()))
            )
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        return view('etudiant.chat.index', compact('stage', 'messages'), ['tuteur' => $stage->tuteur]);
    }

    public function send(Request $request)
    {
        $request->validate(['contenu' => 'required|string|max:2000']);

        $etudiant = Auth::user()->etudiant;
        $stage    = $etudiant->stageEnCours()->first();

        abort_if(!$stage || !$stage->tuteur, 403);

        Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $stage->tuteur->user_id,
            'stage_id'    => $stage->id,
            'contenu'     => $request->contenu,
        ]);

        return back();
    }

    public function poll(Request $request)
    {
        $etudiant   = Auth::user()->etudiant;
        $stage      = $etudiant->stageEnCours()->first();

        if (!$stage || !$stage->tuteur) {
            return response()->json([]);
        }

        $since    = $request->since ?? 0;
        $messages = Message::where('stage_id', $stage->id)
            ->where('id', '>', $since)
            ->where('sender_id', $stage->tuteur->user_id)
            ->where('receiver_id', Auth::id())
            ->with('sender')
            ->get()
            ->map(fn($m) => [
                'id'         => $m->id,
                'contenu'    => $m->contenu,
                'created_at' => $m->created_at->format('H:i'),
                'mine'       => false,
            ]);

        Message::where('sender_id', $stage->tuteur->user_id)
               ->where('receiver_id', Auth::id())
               ->where('stage_id', $stage->id)
               ->update(['lu' => true]);

        return response()->json($messages);
    }
}
