<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        $destination = $request->user()->isAdmin()
            ? route('admin.dashboard', absolute: false)
            : route('account.index', absolute: false);

        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($destination);
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
