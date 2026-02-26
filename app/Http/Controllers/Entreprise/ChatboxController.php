<?php

namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChatboxController extends Controller
{
    // Page principale
    public function index()
    {
        $entreprise = Auth::user()->entreprise;

        $conversations = Conversation::with([
            'candidat.user',
            'candidature.offre',
            'dernierMessage'
        ])
            ->where('entreprise_id', $entreprise->id)
            ->latest('updated_at')
            ->get();

        return view('entreprise.chatbox', compact('conversations'));
    }

    // Charger les messages d'une conversation
    public function messages($conversationId)
    {
        $entreprise   = Auth::user()->entreprise;
        $conversation = Conversation::where('id', $conversationId)
            ->where('entreprise_id', $entreprise->id)
            ->firstOrFail();

        // Marquer les messages du candidat comme lus
        Message::where('conversation_id', $conversationId)
            ->where('sender_type', 'candidat')
            ->where('lu_entreprise', false)
            ->update(['lu_entreprise' => true]);

        // Mettre à jour last seen
        $conversation->update(['entreprise_last_seen' => now()]);

        $messages = Message::where('conversation_id', $conversationId)
            ->whereNull('typing_at') // exclure les messages typing
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => $this->formatMessage($m));

        // Infos candidat pour la sidebar
        $candidat = $conversation->candidat;

        return response()->json([
            'messages'     => $messages,
            'conversation' => [
                'id'       => $conversation->id,
                'candidat' => [
                    'nom'    => $candidat->user->name,
                    'email'  => $candidat->user->email,
                    'photo'  => $candidat->photo
                        ? asset('storage/' . $candidat->photo)
                        : null,
                    'ville'  => $candidat->ville ?? '—',
                    'domaine' => $candidat->domaine_activite ?? '—',
                ],
                'offre'    => $conversation->candidature->offre->title,
            ]
        ]);
    }

    // Polling — nouveaux messages toutes les 3s
    // public function poll(Request $request, $conversationId)
    // {
    //     $entreprise   = Auth::user()->entreprise;
    //     $conversation = Conversation::where('id', $conversationId)
    //         ->where('entreprise_id', $entreprise->id)
    //         ->firstOrFail();

    //     $lastId   = $request->get('last_id', 0);

    //     $messages = Message::where('conversation_id', $conversationId)
    //         ->where('id', '>', $lastId)
    //         ->whereNull('typing_at')
    //         ->orderBy('created_at')
    //         ->get()
    //         ->map(fn($m) => $this->formatMessage($m));

    //     // Marquer comme lus
    //     Message::where('conversation_id', $conversationId)
    //         ->where('sender_type', 'candidat')
    //         ->where('lu_entreprise', false)
    //         ->update(['lu_entreprise' => true]);

    //     // Vérifier si le candidat est en train d'écrire
    //     $typing = Message::where('conversation_id', $conversationId)
    //         ->where('sender_type', 'candidat')
    //         ->whereNotNull('typing_at')
    //         ->where('typing_at', '>=', now()->subSeconds(4))
    //         ->exists();

    //     // Statut en ligne du candidat
    //     $online = $conversation->candidat_last_seen
    //         && $conversation->candidat_last_seen->greaterThan(now()->subMinutes(2));

    //     return response()->json([
    //         'messages' => $messages,
    //         'typing'   => $typing,
    //         'online'   => $online,
    //     ]);
    // }

    public function poll(Request $request, $conversationId)
    {
        $entreprise   = Auth::user()->entreprise;
        $conversation = Conversation::where('id', $conversationId)
            ->where('entreprise_id', $entreprise->id)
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

            // Vérifier aussi le typing
            $hasTyping = Message::where('conversation_id', $conversationId)
                ->where('sender_type', 'candidat')
                ->whereNotNull('typing_at')
                ->where('typing_at', '>=', now()->subSeconds(4))
                ->exists();

            if ($hasTyping) break;

            usleep(500000); // pause 500ms
            DB::reconnect(); // éviter timeout DB
        }

        // Récupérer les messages finaux
        $messages = Message::where('conversation_id', $conversationId)
            ->where('id', '>', $lastId)
            ->whereNull('typing_at')
            ->orderBy('created_at')
            ->get();

        // Marquer comme lus
        Message::where('conversation_id', $conversationId)
            ->where('sender_type', 'candidat')
            ->where('lu_entreprise', false)
            ->update(['lu_entreprise' => true]);

        $typing = Message::where('conversation_id', $conversationId)
            ->where('sender_type', 'candidat')
            ->whereNotNull('typing_at')
            ->where('typing_at', '>=', now()->subSeconds(4))
            ->exists();

        $online = $conversation->fresh()->candidat_last_seen
            && \Carbon\Carbon::parse($conversation->fresh()->candidat_last_seen)
            ->greaterThan(now()->subMinutes(2));

        return response()->json([
            'messages' => $messages->map(fn($m) => $this->formatMessage($m)),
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

        $entreprise   = Auth::user()->entreprise;
        $conversation = Conversation::where('id', $conversationId)
            ->where('entreprise_id', $entreprise->id)
            ->firstOrFail();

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
            'sender_type'     => 'entreprise',
            'contenu'         => $request->contenu,
            'fichier_path'    => $fichierPath,
            'fichier_nom'     => $fichierNom,
            'fichier_type'    => $fichierType,
            'lu_candidat'     => false,
            'lu_entreprise'   => true,
        ]);

        $conversation->update([
            'initiee_par_entreprise' => true,
            'updated_at'             => now(),
        ]);

        // $conversation->touch();

        return response()->json([
            'message' => $this->formatMessage($message)
        ]);
    }

    // Signal typing
    public function typing($conversationId)
    {
        $entreprise   = Auth::user()->entreprise;
        $conversation = Conversation::where('id', $conversationId)
            ->where('entreprise_id', $entreprise->id)
            ->firstOrFail();

        $conversation->update(['entreprise_last_seen' => now()]);

        Message::where('conversation_id', $conversationId)
            ->where('sender_type', 'entreprise')
            ->whereNotNull('typing_at')
            ->delete();

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'sender_type'     => 'entreprise',
            'contenu'         => null,
            'typing_at'       => now(),
            'lu_candidat'     => true,
            'lu_entreprise'   => true,
        ]);

        return response()->json(['ok' => true]);
    }

    // Formater un message pour le JSON
    private function formatMessage(Message $m): array
    {

        $createdAt = $m->created_at
            ? \Carbon\Carbon::parse($m->created_at)
            : now();
        return [
            'id'          => $m->id,
            'contenu'     => $m->contenu,
            'sender_type' => $m->sender_type,
            'is_mine'     => $m->sender_type === 'entreprise',
            'fichier_path' => $m->fichier_path ? asset('storage/' . $m->fichier_path) : null,
            'fichier_nom' => $m->fichier_nom,
            'fichier_type' => $m->fichier_type,
            'est_image'   => $m->estImage(),
            'lu'          => $m->lu_candidat,
            'heure'       => $m->created_at->format('H:i'),
            'date'        => $m->created_at->isToday()
                ? "Aujourd'hui"
                : $m->created_at->translatedFormat('d M Y'),
        ];
    }

    public function list()
    {
        $entreprise = Auth::user()->entreprise;

        $conversations = Conversation::with(['dernierMessage'])
            ->where('entreprise_id', $entreprise->id)
            ->latest('updated_at')
            ->get()
            ->map(fn($conv) => [
                'id'            => $conv->id,
                'dernier_message' => $conv->dernierMessage?->contenu
                    ? Str::limit($conv->dernierMessage->contenu, 30)
                    : null,
                'heure'         => $conv->dernierMessage?->created_at?->format('H:i'),
                'non_lus'       => $conv->nonLusEntreprise(),
            ]);

        return response()->json(['conversations' => $conversations]);
    }
}
