<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CvController extends Controller
{
    public function generate()
    {
        $user = Auth::user();
        $candidat = $user->candidat;

        // Photo en base64 pour DomPDF
        $photoBase64 = null;
        if ($candidat->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($candidat->photo)) {
            $path = storage_path('app/public/' . $candidat->photo);
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $photoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        $pdf = Pdf::loadView('candidat.cv.template1', compact('candidat', 'photoBase64'));

        return $pdf->download('cv-' . str_replace(' ', '_', $user->name) . '.pdf');
    }
}
