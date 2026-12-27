<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Forgot password | {{ config('site.name') }} Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center bg-surface px-4 py-12">
    <main class="w-full max-w-md">
        <div class="flex justify-center"><x-ui.logo /></div>

        <div class="card mt-8 p-7 sm:p-9">
            <h1 class="text-2xl">Forgot your password?</h1>
            <p class="mt-1.5 text-[0.9375rem] text-muted">Enter your admin email address and we'll email you a link to choose a new password.</p>

            @if (session('status'))
                <p role="status" class="mt-6 rounded-2xl bg-success-50 px-4 py-3 text-sm font-medium text-success-600">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('admin.password.email') }}" class="mt-6 space-y-5" novalidate x-data="{ sending: false }" @submit="sending = true">
                @csrf
                <div>
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" maxlength="150"
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                           class="form-input @error('email') !border-danger-600 @enderror">
                    @error('email')<p id="email-error" class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                </div>

                <button type="submit" :disabled="sending"
                        class="inline-flex h-12 w-full items-center justify-center rounded-full bg-brand-600 px-7 text-[0.9375rem] font-semibold text-white transition hover:bg-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 disabled:opacity-60">
                    <span x-show="!sending">Email me a reset link</span>
                    <span x-show="sending" x-cloak>Sending...</span>
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-muted">
            <a href="{{ route('admin.login') }}" class="font-medium text-navy-900 hover:text-brand-600">Back to login</a>
        </p>
    </main>
</body>
</html>
