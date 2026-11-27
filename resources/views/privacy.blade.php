@extends('layouts.ghostbook')

@section('title', 'Privacy Policy - GhostBook')

@section('content')
<div class="gb-card p-4 text-center mb-3">
    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
         style="width: 84px; height: 84px; background: linear-gradient(135deg, #C65D55, #71332f); font-size: 30px;">
        <i class="bi bi-shield-lock-fill text-white"></i>
    </div>

    <h1 class="fw-bold fs-5 text-white mb-1">Privacy Policy</h1>
    <p class="mb-2" style="color: #A1A1AA; font-size: 13px;">GhostBook Mobile Reading App</p>
    <span class="badge rounded-pill px-3 py-1" style="background-color: #272730;">
        PRIVACY & DATA
    </span>
</div>

<div class="gb-card overflow-hidden mb-3">
    <div class="p-3 border-bottom border-secondary border-opacity-10">
        <div class="d-flex align-items-center gap-3 mb-1">
            <i class="bi bi-person-vcard-fill" style="color: #C65D55; font-size: 18px;"></i>
            <span class="fw-semibold text-white">1. Information We Collect</span>
        </div>
        <p class="mb-0 ps-4 ms-2" style="color: #A1A1AA; font-size: 13px; line-height: 1.6;">
            GhostBook collects basic account details such as your name, email address, and optional profile avatar when you create or update an account. We also store your saved favourite stories and reading preferences to provide a smooth mobile reading experience.
        </p>
    </div>

    <div class="p-3 border-bottom border-secondary border-opacity-10">
        <div class="d-flex align-items-center gap-3 mb-1">
            <i class="bi bi-book-half" style="color: #C65D55; font-size: 18px;"></i>
            <span class="fw-semibold text-white">2. How We Use Your Data</span>
        </div>
        <p class="mb-0 ps-4 ms-2" style="color: #A1A1AA; font-size: 13px; line-height: 1.6;">
            Your information is used strictly to authenticate your session, manage your account and favourites, deliver horror stories, and display relevant advertisements within the app. We do not sell your personal data to third parties.
        </p>
    </div>

    <div class="p-3 border-bottom border-secondary border-opacity-10">
        <div class="d-flex align-items-center gap-3 mb-1">
            <i class="bi bi-badge-ad-fill" style="color: #C65D55; font-size: 18px;"></i>
            <span class="fw-semibold text-white">3. Advertisements & Third-Party Links</span>
        </div>
        <p class="mb-0 ps-4 ms-2" style="color: #A1A1AA; font-size: 13px; line-height: 1.6;">
            GhostBook may display promotional banners or advertisements managed by administrators. External links or ads opened from the app are governed by their respective third-party privacy policies.
        </p>
    </div>

    <div class="p-3">
        <div class="d-flex align-items-center gap-3 mb-1">
            <i class="bi bi-gear-fill" style="color: #A1A1AA; font-size: 18px;"></i>
            <span class="fw-semibold text-white">4. Account & Data Control</span>
        </div>
        <p class="mb-0 ps-4 ms-2" style="color: #A1A1AA; font-size: 13px; line-height: 1.6;">
            You can update your profile name, email, avatar, or password anytime from the <span class="text-white fw-semibold">Settings</span> screen, or sign out at any time using the <span class="text-white fw-semibold">Logout</span> option.
        </p>
    </div>
</div>

<a href="{{ url()->previous() }}"
   class="btn w-100 py-3 fw-semibold rounded-4 text-decoration-none d-flex align-items-center justify-content-center"
   style="background-color: #261519; color: #e4b59e; border: 1px solid rgba(198,93,85,0.35);">
    <i class="bi bi-arrow-left me-2"></i>Back
</a>
@endsection