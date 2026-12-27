<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="no-referrer">
    <title>Choose a new password | {{ config('site.name') }} Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center bg-surface px-4 py-12">
    <main class="w-full max-w-md">
        <div class="flex justify-center"><x-ui.logo /></div>

        <div class="card mt-8 p-7 sm:p-9">
            <h1 class="text-2xl">Choose a new password</h1>
            <p class="mt-1.5 text-[0.9375rem] text-muted">Use at least 10 characters.</p>

            <form method="POST" action="{{ route('admin.password.update') }}" class="mt-6 space-y-5" novalidate x-data="{ sending: false, show: false }" @submit="sending = true">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="username" maxlength="150"
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                           class="form-input @error('email') !border-danger-600 @enderror">
                    @error('email')<p id="email-error" class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="form-label">New password</label>
                    <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" required autofocus autocomplete="new-password" maxlength="255"
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                           class="form-input @error('password') !border-danger-600 @enderror">
                    @error('password')<p id="password-error" class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="form-label">Type it again</label>
                    <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" type="password" required autocomplete="new-password" maxlength="255" class="form-input">
                    <button type="button" @click="show = !show" class="mt-2 text-xs font-semibold text-navy-900 hover:text-brand-600" x-text="show ? 'Hide passwords' : 'Show passwords'">Show passwords</button>
                </div>

                <button type="submit" :disabled="sending"
                        class="inline-flex h-12 w-full items-center justify-center rounded-full bg-brand-600 px-7 text-[0.9375rem] font-semibold text-white transition hover:bg-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 disabled:opacity-60">
                    <span x-show="!sending">Save new password</span>
                    <span x-show="sending" x-cloak>Saving...</span>
                </button>
            </form>
        </div>
    </main>
</body>
</html>
