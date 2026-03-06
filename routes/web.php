<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\CandidateRegistrationController;
use App\Http\Controllers\Auth\EntrepriseRegistrationController;
use App\Http\Controllers\Entreprise\DashboardController as EntrepriseDashboard;
use App\Http\Controllers\Entreprise\ProfilController as EntrepriseProfil;
use App\Http\Controllers\Entreprise\OffresController as EntrepriseOffres;
use App\Http\Controllers\Entreprise\CandidaturesController as EntrepriseCandidatures;
use App\Http\Controllers\Entreprise\ChatboxController as EntrepriseChatbox;
use App\Http\Controllers\Entreprise\NotificationsController as EntrepriseNotifications;
use App\Http\Controllers\Entreprise\RappelController;
use App\Http\Controllers\Entreprise\SearchController;

use App\Http\Controllers\Candidat\DashboardController as CandidatDashboard;
use App\Http\Controllers\Candidat\CandidatOffreController;
use App\Http\Controllers\Candidat\ProfilController as CandidatProfil;
use App\Http\Controllers\Candidat\ChatboxController as CandidatChatbox;
use App\Http\Controllers\Candidat\CandidaturesController as CandidatCandidatures;
use App\Http\Controllers\Candidat\NotificationsController as CandidatNotifications;
use App\Http\Controllers\Candidat\SearchController as CandidatSearch;


use App\Http\Controllers\OffreController;

use App\Http\Controllers\ForgotPasswordController;

use App\Http\Controllers\DashboardController;

use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

use App\Http\Controllers\Candidat\ProfilController;

use App\Http\Controllers\Candidat\CvController;








use App\Notifications\TestBrevoNotification;
use Illuminate\Support\Facades\Notification;



// Route::get('/test-mail', function () {
//     \Illuminate\Support\Facades\Mail::raw('Bonjour, ceci est un test de KamerLink !', function ($message) {
//         $message->to('tsafackcephora13@icloud.com')
//             ->subject('Test KamerLink');
//     });
//     return 'Email envoyé, vérifie ta boite Gmail !';
// });




Route::get('/test-otp-mail', function () {
    $otp = rand(100000, 999999); // générer un code de test

    Mail::to('founkengbavel@gmail.com')->send(new OtpMail($otp));

    return "Email OTP envoyé à founkengbavel@gmail.com. Vérifie ta boîte mail !";
});




// Formulaire email
Route::get('/forgot-password', [ForgotPasswordController::class, 'showEmailForm'])->name('password.request');

// Envoi OTP
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])->name('password.sendOtp');

// Formulaire OTP
Route::get('/verify-otp/{email}', [ForgotPasswordController::class, 'showOtpForm'])->name('password.verifyOtpForm');

// Vérification OTP
Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('password.verifyOtp');

// Formulaire reset password
// Avant (si tu as) : Route::get('/reset-password/{email}', ...)
Route::get('/reset-password/{email?}', [ForgotPasswordController::class, 'showResetForm'])
    ->name('password.resetForm');

// Enregistrement du nouveau mot de passe
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset');

// Route::get('/', function () {
//     return view('home');
// })->name('home');

// Route::get('/a-propos', function () {
//     return view('a-propos');
// })->name('a-propos');


Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/offres-accueil', function () {
    return view('offres-accueil');
})->name('offres-accueil');

Route::get('/a-propos', function () {
    return view('a-propos');
})->name('a-propos');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');



Route::middleware(['auth'])->group(function () {
    Route::post('/offres', [OffreController::class, 'store'])->name('offres.store');
});

Route::get('/decision', function () {
    return view('auth.decision');
})->middleware('guest')->name('decision');


Route::middleware(['auth', 'verified'])->get('/dashboard', DashboardController::class)->name('dashboard');

// Route::middleware([
//     'auth:sanctum',
//     config('jetstream.auth_session'),
//     'verified',
// ])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');
// });

Route::middleware('guest')->group(function () {
    // Candidat
    Route::get('/register/candidat', [CandidateRegistrationController::class, 'create'])
        ->name('register.candidat.create');
    Route::post('/register/candidat', [CandidateRegistrationController::class, 'store'])
        ->name('register.candidat.store');

    // Entreprise
    Route::get('/register/entreprise', [EntrepriseRegistrationController::class, 'create'])
        ->name('register.entreprise.create');
    Route::post('/register/entreprise', [EntrepriseRegistrationController::class, 'store'])
        ->name('register.entreprise.store');
});

/*
 | Routes Entreprise (sans auth pour test ; ajoute middleware('auth') plus tard)
 */

 Route::middleware(['auth'])   // ← ajouter ceci
    ->prefix('entreprise')
    ->name('entreprise.')
    ->group(function () {
    Route::get('/dashboard', [EntrepriseDashboard::class, 'index'])->name('dashboard');
    Route::get('/rappels', [RappelController::class, 'index'])->name('rappels.index');
    Route::post('/rappels', [RappelController::class, 'store'])->name('rappels.store');
    Route::patch('/rappels/{id}/toggle', [RappelController::class, 'toggle'])->name('rappels.toggle');
    Route::delete('/rappels/{id}', [RappelController::class, 'destroy'])->name('rappels.destroy');
    Route::post('/notifications/mark-all-read', [EntrepriseNotifications::class, 'markAllRead'])
        ->name('notifications.markAllRead');
    Route::get('/search', [SearchController::class, 'search'])->name('search');
    Route::get('/offres',    [EntrepriseOffres::class, 'index'])->name('offres');
    Route::get('/candidatures',    [EntrepriseCandidatures::class, 'index'])->name('candidatures');
    Route::patch('/candidatures/{id}/statut', [EntrepriseCandidatures::class, 'updateStatut'])->name('candidatures.updateStatut');
    Route::get('/candidatures/{id}', [EntrepriseCandidatures::class, 'show'])->name('candidatures.show');
    Route::get('/candidatures',    [EntrepriseCandidatures::class, 'index'])->name('candidatures');
    Route::get('/chatbox',    [EntrepriseChatbox::class, 'index'])->name('chatbox');
    Route::get('/chatbox/{id}/messages', [EntrepriseChatbox::class, 'messages'])->name('chatbox.messages');
    Route::get('/chatbox/{id}/poll', [EntrepriseChatbox::class, 'poll'])->name('chatbox.poll');
    Route::post('/chatbox/{id}/send', [EntrepriseChatbox::class, 'send'])->name('chatbox.send');
    Route::post('/chatbox/{id}/typing', [EntrepriseChatbox::class, 'typing'])->name('chatbox.typing');
    Route::get('/chatbox/list', [EntrepriseChatbox::class, 'list'])->name('chatbox.list');
    Route::get('/notifications', [EntrepriseNotifications::class, 'index'])
        ->name('notifications');

    Route::post('/notifications/read',          [EntrepriseNotifications::class, 'markRead'])
        ->name('notifications.read');

    Route::post('/notifications/unread',        [EntrepriseNotifications::class, 'markUnread'])
        ->name('notifications.unread');

    Route::post('/notifications/mark-all-read', [EntrepriseNotifications::class, 'markAllRead'])
        ->name('notifications.markAllRead');

    Route::delete('/notifications/{id}',        [EntrepriseNotifications::class, 'destroy'])
        ->name('notifications.destroy');
    // Route::get('/profil',    [EntrepriseProfil::class, 'index'])->name('profil');

    Route::get('/profil', [EntrepriseProfil::class, 'index'])
    ->name('profil');

    Route::patch('/profil', [EntrepriseProfil::class, 'update'])
    ->name('profil.update');

    Route::patch('/profil/settings', [EntrepriseProfil::class, 'updateSettings'])
    ->name('profil.settings.update');
});


// Route::prefix('entreprise')->name('entreprise.')->group(function () {
//     Route::get('/dashboard', [EntrepriseDashboard::class, 'index'])->name('dashboard');
//     Route::get('/rappels', [RappelController::class, 'index'])->name('rappels.index');
//     Route::post('/rappels', [RappelController::class, 'store'])->name('rappels.store');
//     Route::patch('/rappels/{id}/toggle', [RappelController::class, 'toggle'])->name('rappels.toggle');
//     Route::delete('/rappels/{id}', [RappelController::class, 'destroy'])->name('rappels.destroy');
//     Route::post('/notifications/mark-all-read', [EntrepriseNotifications::class, 'markAllRead'])
//         ->name('notifications.markAllRead');
//     Route::get('/search', [SearchController::class, 'search'])->name('search');
//     Route::get('/offres',    [EntrepriseOffres::class, 'index'])->name('offres');
//     Route::get('/candidatures',    [EntrepriseCandidatures::class, 'index'])->name('candidatures');
//     Route::patch('/candidatures/{id}/statut', [EntrepriseCandidatures::class, 'updateStatut'])->name('candidatures.updateStatut');
//     Route::get('/candidatures/{id}', [EntrepriseCandidatures::class, 'show'])->name('candidatures.show');
//     Route::get('/candidatures',    [EntrepriseCandidatures::class, 'index'])->name('candidatures');
//     Route::get('/chatbox',    [EntrepriseChatbox::class, 'index'])->name('chatbox');
//     Route::get('/chatbox/{id}/messages', [EntrepriseChatbox::class, 'messages'])->name('chatbox.messages');
//     Route::get('/chatbox/{id}/poll', [EntrepriseChatbox::class, 'poll'])->name('chatbox.poll');
//     Route::post('/chatbox/{id}/send', [EntrepriseChatbox::class, 'send'])->name('chatbox.send');
//     Route::post('/chatbox/{id}/typing', [EntrepriseChatbox::class, 'typing'])->name('chatbox.typing');
//     Route::get('/chatbox/list', [EntrepriseChatbox::class, 'list'])->name('chatbox.list');
//     Route::get('/notifications', [EntrepriseNotifications::class, 'index'])
//         ->name('notifications');

//     Route::post('/notifications/read',          [EntrepriseNotifications::class, 'markRead'])
//         ->name('notifications.read');

//     Route::post('/notifications/unread',        [EntrepriseNotifications::class, 'markUnread'])
//         ->name('notifications.unread');

//     Route::post('/notifications/mark-all-read', [EntrepriseNotifications::class, 'markAllRead'])
//         ->name('notifications.markAllRead');

//     Route::delete('/notifications/{id}',        [EntrepriseNotifications::class, 'destroy'])
//         ->name('notifications.destroy');
//     // Route::get('/profil',    [EntrepriseProfil::class, 'index'])->name('profil');

//     Route::get('/profil', [EntrepriseProfil::class, 'index'])
//     ->name('profil');

//     Route::patch('/profil', [EntrepriseProfil::class, 'update'])
//     ->name('profil.update');

//     Route::patch('/profil/settings', [EntrepriseProfil::class, 'updateSettings'])
//     ->name('profil.settings.update');
// });
    

/*
 | Routes Candidat
 */
Route::middleware(['auth'])
    ->prefix('candidat')
    ->name('candidat.')
    ->group(function () {

    Route::get('/dashboard',    [CandidatDashboard::class, 'index'])->name('dashboard');
    Route::get('/offres', [CandidatOffreController::class, 'index'])->name('offres');
    Route::get('/candidatures', [CandidatCandidatures::class, 'index'])->name('candidatures');
    Route::get('/candidatures/{id}', [CandidatCandidatures::class, 'showDetails'])->name('candidat.candidatures.details');
    Route::get('/candidatures/{id}', [CandidatCandidatures::class, 'show'])->name('candidatures.show');
    Route::post('/candidatures', [CandidatCandidatures::class, 'store'])->name('candidatures.store');
    Route::delete('/candidatures/{id}', [CandidatCandidatures::class, 'destroy'])->name('candidatures.destroy');
    Route::get('/candidatures', [CandidatCandidatures::class, 'index'])->name('candidatures');
    Route::get('/chatbox', [CandidatChatbox::class, 'index'])->name('chatbox');
    Route::get('/chatbox/{id}/messages', [CandidatChatbox::class, 'messages'])->name('chatbox.messages');
    Route::get('/chatbox/{id}/poll', [CandidatChatbox::class, 'poll'])->name('chatbox.poll');
    Route::post('/chatbox/{id}/send', [CandidatChatbox::class, 'send'])->name('chatbox.send');
    Route::post('/chatbox/{id}/typing', [CandidatChatbox::class, 'typing'])->name('chatbox.typing');
    Route::get('/notifications', [CandidatNotifications::class, 'index'])->name('notifications');
    Route::get('/profil',       [CandidatProfil::class, 'index'])->name('profil');
    Route::patch('/profil', [CandidatProfil::class, 'update'])->name('profil.update');
    Route::get('/cv/generate', [CvController::class, 'generate'])
        ->name('cv.generate');
    Route::get('/cv/modal',    [CvController::class, 'showModal'])->name('cv.modal');
    Route::get('/cv/preview/{template}', [CvController::class, 'preview'])->name('cv.preview');
    Route::get('/cv/download/{template}', [CvController::class, 'download'])->name('cv.download');


    Route::patch('/profil/settings', [ProfilController::class, 'updateSettings'])
        ->name('profil.settings.update');

    Route::get('/notifications',                [CandidatNotifications::class, 'index'])
    ->name('notifications');

    Route::post('/notifications/read',          [CandidatNotifications::class, 'markRead'])
        ->name('notifications.read');

    Route::post('/notifications/unread',        [CandidatNotifications::class, 'markUnread'])
        ->name('notifications.unread');

    Route::post('/notifications/mark-all-read', [CandidatNotifications::class, 'markAllRead'])
        ->name('notifications.markAllRead');

    Route::delete('/notifications/{id}',        [CandidatNotifications::class, 'destroy'])
        ->name('notifications.destroy');

    Route::get('/search', [CandidatSearch::class, 'search'])->name('search');
});

Route::middleware('auth')->group(function () {
    Route::get('/offres', [App\Http\Controllers\OffreController::class, 'index'])->name('offres.index');
    Route::post('/offres', [App\Http\Controllers\OffreController::class, 'store'])->name('offres.store');
    Route::get('/offres/{id}', [App\Http\Controllers\OffreController::class, 'show'])->name('offres.show');
    Route::put('/offres/{id}', [App\Http\Controllers\OffreController::class, 'update'])->name('offres.update');
    Route::delete('/offres/{id}', [App\Http\Controllers\OffreController::class, 'destroy'])->name('offres.destroy');
});



Route::get('/debug-me', function () {
    if (!Auth::check()) {
        return "→ Pas connecté";
    }

    $user = Auth::user();
    $candidat = $user->candidat;

    return response()->json([
        'auth_check'     => Auth::check(),
        'user_id'        => Auth::id(),
        'user_exists'    => $user !== null,
        'candidat_exists' => $candidat !== null,
        'candidat_id'    => $candidat?->id,
        'has_cv'         => $candidat?->cv_path !== null,
    ]);
})->middleware('auth');
