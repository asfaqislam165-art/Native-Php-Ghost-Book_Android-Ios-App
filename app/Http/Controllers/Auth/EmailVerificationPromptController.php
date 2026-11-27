<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        $destination = $request->user()->isAdmin()
            ? route('admin.dashboard', absolute: false)
            : route('account.index', absolute: false);

        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended($destination)
                    : view('auth.verify-email');
    }
}
