<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user(); 
        Auth::logout($user);
        $request->session()->invalidate();
        $request->session()->regenerate();

        return redirect('/')->with('success', 'Successfully logged out.');

    }
}
