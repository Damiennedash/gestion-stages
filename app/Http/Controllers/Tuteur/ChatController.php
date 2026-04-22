<?php
namespace App\Http\Controllers\Tuteur;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Stage $stage)
    {
        $tuteur = Auth::user()->tuteur;
        abort_if($stage->tuteur_id !== $tuteur->id, 403);

        $stage->load('etudiant.user');
        $etudiantUser = $stage->etudiant->user;

        Message::where('sender_id', $etudiantUser->id)
               ->where('receiver_id', Auth::id())
               ->where('stage_id', $stage->id)
               ->update(['lu' => true]);

        $messages = Message::where('stage_id', $stage->id)
            ->where(fn($q) =>
                $q->where(fn($q2) => $q2->where('sender_id', Auth::id())->where('receiver_id', $etudiantUser->id))
                  ->orWhere(fn($q2) => $q2->where('sender_id', $etudiantUser->id)->where('receiver_id', Auth::id()))
            )
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        return view('tuteur.chat.index', compact('stage', 'messages'));
    }

    public function send(Request $request, Stage $stage)
    {
        $request->validate(['contenu' => 'required|string|max:2000']);
        $tuteur = Auth::user()->tuteur;
        abort_if($stage->tuteur_id !== $tuteur->id, 403);

        Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $stage->etudiant->user_id,
            'stage_id'    => $stage->id,
            'contenu'     => $request->contenu,
        ]);

        return back();
    }

    public function poll(Request $request, Stage $stage)
    {
        $tuteur = Auth::user()->tuteur;
        abort_if($stage->tuteur_id !== $tuteur->id, 403);

        $since    = $request->since ?? 0;
        $messages = Message::where('stage_id', $stage->id)
            ->where('id', '>', $since)
            ->where('sender_id', $stage->etudiant->user_id)
            ->where('receiver_id', Auth::id())
            ->get()
            ->map(fn($m) => [
                'id'      => $m->id,
                'contenu' => $m->contenu,
                'created_at' => $m->created_at->format('H:i'),
                'mine'    => false,
            ]);

        Message::where('sender_id', $stage->etudiant->user_id)
               ->where('receiver_id', Auth::id())
               ->where('stage_id', $stage->id)
               ->update(['lu' => true]);

        return response()->json($messages);
    }
}
