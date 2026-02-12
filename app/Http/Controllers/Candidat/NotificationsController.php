<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
     public function index()
    {
        $user = Auth::user();

        

        $notifications = $user->notifications()->latest()->get();

        return view('candidat.notifications', compact('notifications'));
    }
}
