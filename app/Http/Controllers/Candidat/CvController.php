<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CvController extends Controller
{
    public function showModal()
    {
        // Optionnel : on peut vérifier si le profil est assez complet
        $candidat = Auth::user()->candidat;

        return view('candidat.cv.modal-choose-template', compact('candidat'));
    }

    public function preview($template)
    {
        $candidat = Auth::user()->candidat;
        $photoPath = $candidat->photo ? storage_path('app/public/' . $candidat->photo) : null;
        $photoBase64 = null;

        if ($photoPath && file_exists($photoPath)) {
            $photoBase64 = 'data:image/' . pathinfo($photoPath, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($photoPath));
        }

        $view = "candidat.cv.template{$template}";

        if (!view()->exists($view)) {
            abort(404, "Modèle de CV {$template} introuvable");
        }

        $pdf = Pdf::loadView($view, compact('candidat', 'photoBase64'))
            ->setPaper('a4', 'portrait')
            ->setWarnings(false);

        // Stream = preview dans navigateur
        return $pdf->stream("cv-{$candidat->user->name}-modele-{$template}.pdf");
    }

    public function download($template)
    {
        $candidat = Auth::user()->candidat;
        $photoPath = $candidat->photo ? storage_path('app/public/' . $candidat->photo) : null;
        $photoBase64 = null;

        if ($photoPath && file_exists($photoPath)) {
            $photoBase64 = 'data:image/' . pathinfo($photoPath, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($photoPath));
        }

        $view = "candidat.cv.template{$template}";

        if (!view()->exists($view)) {
            abort(404, "Modèle de CV {$template} introuvable");
        }

        $pdf = Pdf::loadView($view, compact('candidat', 'photoBase64'))
            ->setPaper('a4', 'portrait')
            ->setWarnings(false);

        return $pdf->download("cv-{$candidat->user->name}-modele-{$template}.pdf");
    }
}
