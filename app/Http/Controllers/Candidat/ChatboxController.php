<?php
namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ChatboxController extends Controller
{
    // Page principale du chatbox
    public function index()
    {
        $candidat = Auth::user()->candidat;

        $conversations = Conversation::with([
            'entreprise',
            'candidature.offre',
            'dernierMessage'
        ])
            ->where('candidat_id', $candidat->id)
            ->latest('updated_at')
            ->get();

        return view('candidat.chatbox', compact('conversations'));
    }

    // Charger les messages d'une conversation
    public function messages($conversationId)
    {
        $candidat      = Auth::user()->candidat;
        $conversation  = Conversation::where('id', $conversationId)
            ->where('candidat_id', $candidat->id)
            ->firstOrFail();

        // Marquer les messages de l'entreprise comme lus
        Message::where('conversation_id', $conversationId)
            ->where('sender_type', 'entreprise')
            ->where('lu_candidat', false)
            ->update(['lu_candidat' => true]);

        // Mettre à jour last seen
        $conversation->update(['candidat_last_seen' => now()]);

        $messages = Message::where('conversation_id', $conversationId)
            ->with('sender')
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => $this->formatMessage($m, 'candidat'));

        return response()->json([
            'messages'     => $messages,
            'conversation' => [
                'id'            => $conversation->id,
                'initiee'  => $conversation->initiee_par_entreprise,
                'entreprise'    => $conversation->entreprise->nom_entreprise,
                'offre'         => $conversation->candidature->offre->title,
            ]
        ]);
    }

    // Polling — récupérer uniquement les nouveaux messages
    // public function poll(Request $request, $conversationId)
    // {
    //     $candidat     = Auth::user()->candidat;
    //     $conversation = Conversation::where('id', $conversationId)
    //         ->where('candidat_id', $candidat->id)
    //         ->firstOrFail();

    //     $lastId   = $request->get('last_id', 0);

    //     $messages = Message::where('conversation_id', $conversationId)
    //         ->where('id', '>', $lastId)
    //         ->whereNull('typing_at')
    //         ->orderBy('created_at')
    //         ->get()
    //         ->map(fn($m) => $this->formatMessage($m, 'candidat'));

    //     // Marquer comme lus les nouveaux messages de l'entreprise
    //     Message::where('conversation_id', $conversationId)
    //         ->where('sender_type', 'entreprise')
    //         ->where('lu_candidat', false)
    //         ->update(['lu_candidat' => true]);

    //     // Vérifier si l'entreprise est en train d'écrire
    //     $typing = Message::where('conversation_id', $conversationId)
    //         ->where('sender_type', 'entreprise')
    //         ->whereNotNull('typing_at')
    //         ->where('typing_at', '>=', now()->subSeconds(4))
    //         ->exists();

    //     // Statut en ligne de l'entreprise (last seen < 2 minutes)
    //     $online = $conversation->entreprise_last_seen
    //         && $conversation->entreprise_last_seen->greaterThan(now()->subMinutes(2));

    //     return response()->json([
    //         'messages' => $messages,
    //         'typing'   => $typing,
    //         'online'   => $online,
    //     ]);
    // }

    public function poll(Request $request, $conversationId)
    {
        $candidat     = Auth::user()->candidat;
        $conversation = Conversation::where('id', $conversationId)
            ->where('candidat_id', $candidat->id)
            ->firstOrFail();

        $lastId  = $request->get('last_id', 0);
        $timeout = 25;
        $start   = time();

        // ✅ Boucle d'attente — jusqu'à 25 secondes
        while (time() - $start < $timeout) {

            $messages = Message::where('conversation_id', $conversationId)
                ->where('id', '>', $lastId)
                ->whereNull('typing_at')
                ->orderBy('created_at')
                ->get();

            if ($messages->isNotEmpty()) break;

            $hasTyping = Message::where('conversation_id', $conversationId)
                ->where('sender_type', 'entreprise')
                ->whereNotNull('typing_at')
                ->where('typing_at', '>=', now()->subSeconds(4))
                ->exists();

            if ($hasTyping) break;

            usleep(500000);
            DB::reconnect();
        }

        $messages = Message::where('conversation_id', $conversationId)
            ->where('id', '>', $lastId)
            ->whereNull('typing_at')
            ->orderBy('created_at')
            ->get();

        // Marquer comme lus
        Message::where('conversation_id', $conversationId)
            ->where('sender_type', 'entreprise')
            ->where('lu_candidat', false)
            ->update(['lu_candidat' => true]);

        $typing = Message::where('conversation_id', $conversationId)
            ->where('sender_type', 'entreprise')
            ->whereNotNull('typing_at')
            ->where('typing_at', '>=', now()->subSeconds(4))
            ->exists();

        $online = $conversation->fresh()->entreprise_last_seen
            && \Carbon\Carbon::parse($conversation->fresh()->entreprise_last_seen)
            ->greaterThan(now()->subMinutes(2));

        return response()->json([
            'messages' => $messages->map(fn($m) => $this->formatMessage($m, 'candidat')),
            'typing'   => $typing,
            'online'   => $online,
        ]);
    }

    // Envoyer un message
    public function send(Request $request, $conversationId)
    {
        $request->validate([
            'contenu' => 'nullable|string|max:5000',
            'fichier' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx',
        ]);

        $candidat     = Auth::user()->candidat;
        $conversation = Conversation::where('id', $conversationId)
            ->where('candidat_id', $candidat->id)
            ->firstOrFail();


        if (!$conversation->initiee_par_entreprise) {
            return response()->json([
                'error'   => true,
                'message' => "En attente du premier message de l'entreprise."
            ], 403);
        }

        if (empty($request->contenu) && !$request->hasFile('fichier')) {
            return response()->json(['error' => 'Message vide'], 422);
        }

        $fichierPath = null;
        $fichierNom  = null;
        $fichierType = null;

        if ($request->hasFile('fichier')) {
            $fichier     = $request->file('fichier');
            $fichierPath = $fichier->store('chatbox', 'public');
            $fichierNom  = $fichier->getClientOriginalName();
            $fichierType = $fichier->getMimeType();
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'sender_type'     => 'candidat',
            'contenu'         => $request->contenu,
            'fichier_path'    => $fichierPath,
            'fichier_nom'     => $fichierNom,
            'fichier_type'    => $fichierType,
            'lu_candidat'     => true,
            'lu_entreprise'   => false,
        ]);

        $conversation->touch(); // Met à jour updated_at pour trier les convs

        return response()->json([
            'message' => $this->formatMessage($message, 'candidat')
        ]);
    }

    // Signaler que le candidat est en train d'écrire
    public function typing($conversationId)
    {
        $candidat     = Auth::user()->candidat;
        $conversation = Conversation::where('id', $conversationId)
            ->where('candidat_id', $candidat->id)
            ->firstOrFail();

        // On crée un message "fantôme" typing ou on met à jour last seen
        $conversation->update(['candidat_last_seen' => now()]);

        // Stocker le typing dans un message temporaire
        Message::where('conversation_id', $conversationId)
            ->where('sender_type', 'candidat')
            ->whereNotNull('typing_at')
            ->delete();

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'sender_type'     => 'candidat',
            'contenu'         => null,
            'typing_at'       => now(),
            'lu_candidat'     => true,
            'lu_entreprise'   => true,
        ]);

        return response()->json(['ok' => true]);
    }

    // Formater un message pour le JSON
    private function formatMessage(Message $m, string $viewerType): array
    {
        return [
            'id'           => $m->id,
            'contenu'      => $m->contenu,
            'sender_type'  => $m->sender_type,
            'is_mine'      => $m->sender_type === $viewerType,
            'fichier_path' => $m->fichier_path ? asset('storage/' . $m->fichier_path) : null,
            'fichier_nom'  => $m->fichier_nom,
            'fichier_type' => $m->fichier_type,
            'est_image'    => $m->estImage(),
            'lu'           => $viewerType === 'candidat' ? $m->lu_entreprise : $m->lu_candidat,
            'heure'        => $m->created_at->format('H:i'),
            'date'         => $m->created_at->isToday()
                ? 'Aujourd\'hui'
                : $m->created_at->translatedFormat('d M Y'),
            'typing'       => !is_null($m->typing_at),
        ];
    }
}
