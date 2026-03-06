<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        // ── Validation ────────────────────────────────────────────────────────
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|max:255',
            'phone'     => 'nullable|string|max:30',
            'subject'   => 'required|string|in:emploi,stage,freelance,formation,technique,partenariat,autre',
            'user_type' => 'required|string|in:candidat,employeur,organisme',
            'message'   => 'required|string|min:10|max:5000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'privacy'   => 'accepted',
        ], [
            'name.required'      => 'Le nom complet est obligatoire.',
            'email.required'     => 'L\'adresse email est obligatoire.',
            'email.email'        => 'L\'adresse email n\'est pas valide.',
            'subject.required'   => 'Veuillez choisir un sujet.',
            'subject.in'         => 'Le sujet choisi n\'est pas valide.',
            'user_type.required' => 'Veuillez indiquer votre profil.',
            'message.required'   => 'Le message est obligatoire.',
            'message.min'        => 'Le message doit contenir au moins 10 caractères.',
            'attachment.mimes'   => 'Le fichier doit être de type JPG, PNG ou PDF.',
            'attachment.max'     => 'Le fichier ne doit pas dépasser 5 Mo.',
            'privacy.accepted'   => 'Vous devez accepter la politique de confidentialité.',
        ]);

        // ── Libellés lisibles pour l'email ───────────────────────────────────
        $subjectLabels = [
            'emploi'      => 'Question sur les offres d\'emploi',
            'stage'       => 'Question sur les stages',
            'freelance'   => 'Question sur le freelance',
            'formation'   => 'Question sur les formations',
            'technique'   => 'Problème technique',
            'partenariat' => 'Partenariat',
            'autre'       => 'Autre',
        ];
        $userTypeLabels = [
            'candidat'   => 'Candidat',
            'employeur'  => 'Employeur',
            'organisme'  => 'Organisme de formation',
        ];

        $subjectLabel   = $subjectLabels[$validated['subject']]   ?? $validated['subject'];
        $userTypeLabel  = $userTypeLabels[$validated['user_type']] ?? $validated['user_type'];

        // ── Gestion de la pièce jointe ────────────────────────────────────────
        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->getRealPath();
            $attachmentName = $file->getClientOriginalName();
        }

        // ── Envoi de l'email à l'équipe KamerLink ────────────────────────────
        try {
            Mail::send([], [], function ($mail) use ($validated, $subjectLabel, $userTypeLabel, $attachmentPath, $attachmentName) {
                $mail->to(config('mail.contact_address', 'contact@fkbfkamerlink.cm'))
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject("[KamerLink Contact] {$subjectLabel} — {$validated['name']}")
                    ->html("
                        <div style='font-family: sans-serif; max-width: 600px; margin: auto;'>
                            <div style='background: #3B82F6; color: white; padding: 24px; border-radius: 8px 8px 0 0;'>
                                <h2 style='margin:0;'>Nouveau message de contact</h2>
                                <p style='margin:4px 0 0; opacity:.8;'>FKBF KamerLink</p>
                            </div>
                            <div style='background: #f9fafb; padding: 24px; border: 1px solid #e5e7eb; border-top:none;'>
                                <table style='width:100%; border-collapse:collapse;'>
                                    <tr><td style='padding:8px 0; color:#6b7280; width:140px;'>Nom</td><td style='padding:8px 0; font-weight:600;'>" . e($validated['name']) . "</td></tr>
                                    <tr><td style='padding:8px 0; color:#6b7280;'>Email</td><td style='padding:8px 0;'><a href='mailto:{$validated['email']}' style='color:#3B82F6;'>{$validated['email']}</a></td></tr>
                                    <tr><td style='padding:8px 0; color:#6b7280;'>Téléphone</td><td style='padding:8px 0;'>" . (e($validated['phone'] ?? 'Non renseigné')) . "</td></tr>
                                    <tr><td style='padding:8px 0; color:#6b7280;'>Profil</td><td style='padding:8px 0;'>" . e($userTypeLabel) . "</td></tr>
                                    <tr><td style='padding:8px 0; color:#6b7280;'>Sujet</td><td style='padding:8px 0;'>" . e($subjectLabel) . "</td></tr>
                                </table>
                                <hr style='border:none; border-top:1px solid #e5e7eb; margin:16px 0;'>
                                <h3 style='color:#1f2937; margin:0 0 8px;'>Message :</h3>
                                <p style='color:#374151; line-height:1.7; white-space:pre-line;'>" . e($validated['message']) . "</p>
                            </div>
                            <div style='background:#e5e7eb; padding:12px 24px; border-radius:0 0 8px 8px; font-size:12px; color:#6b7280;'>
                                Ce message a été envoyé depuis le formulaire de contact de FKBF KamerLink.
                            </div>
                        </div>
                    ");

                if ($attachmentPath && $attachmentName) {
                    $mail->attach($attachmentPath, ['as' => $attachmentName]);
                }
            });

            // ── Email de confirmation à l'expéditeur ─────────────────────────
            Mail::send([], [], function ($mail) use ($validated) {
                $mail->to($validated['email'], $validated['name'])
                    ->subject("Nous avons bien reçu votre message — FKBF KamerLink")
                    ->html("
                        <div style='font-family: sans-serif; max-width: 600px; margin: auto;'>
                            <div style='background: #3B82F6; color: white; padding: 24px; border-radius: 8px 8px 0 0;'>
                                <h2 style='margin:0;'>Merci pour votre message !</h2>
                                <p style='margin:4px 0 0; opacity:.8;'>FKBF KamerLink</p>
                            </div>
                            <div style='background: #f9fafb; padding: 24px; border: 1px solid #e5e7eb; border-top:none;'>
                                <p style='color:#374151;'>Bonjour <strong>" . e($validated['name']) . "</strong>,</p>
                                <p style='color:#374151; line-height:1.7;'>
                                    Nous avons bien reçu votre message et nous vous répondrons dans les <strong>24 à 48 heures ouvrées</strong>.
                                </p>
                                <p style='color:#374151; line-height:1.7;'>
                                    En attendant, n'hésitez pas à consulter nos offres d'emploi disponibles sur la plateforme.
                                </p>
                                <a href='" . route('offres-accueil') . "' style='display:inline-block; background:#3B82F6; color:white; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:bold; margin-top:16px;'>
                                    Voir les offres
                                </a>
                            </div>
                            <div style='background:#e5e7eb; padding:12px 24px; border-radius:0 0 8px 8px; font-size:12px; color:#6b7280;'>
                                © FKBF KamerLink — Douala, Cameroun
                            </div>
                        </div>
                    ");
            });
        } catch (\Exception $e) {
            Log::error('Erreur envoi email contact : ' . $e->getMessage());

            // Réponse AJAX ou redirect avec erreur
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de l\'envoi. Veuillez réessayer.',
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de l\'envoi. Veuillez réessayer.');
        }

        // ── Réponse succès ────────────────────────────────────────────────────
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Message envoyé avec succès ! Nous vous répondrons sous 24-48h.',
            ]);
        }

        return back()->with('success', 'Message envoyé avec succès ! Nous vous répondrons sous 24-48h.');
    }
}
