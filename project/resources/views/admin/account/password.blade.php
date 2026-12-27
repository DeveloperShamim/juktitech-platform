<x-layouts.admin title="My account">
    <div class="mx-auto max-w-xl">
        <h1 class="text-2xl font-bold text-navy-900">My account</h1>
        <p class="mt-1 text-[0.9375rem] text-muted">Change the email and password you use to log in.</p>

        <form method="POST" action="{{ route('admin.account.email.update') }}" class="card mt-6 space-y-5 p-6">
            @csrf
            @method('PUT')
            <h2 class="text-base font-bold text-navy-900">Login email</h2>

            <div>
                <label for="email" class="block text-sm font-medium text-navy-900">Email address</label>
                <input id="email" name="email" type="email" required autocomplete="email" maxlength="150" value="{{ old('email', auth()->user()->email) }}"
                       class="form-input mt-1.5 w-full @error('email', 'email') !border-danger-600 @enderror">
                @error('email', 'email')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email_current_password" class="block text-sm font-medium text-navy-900">Current password</label>
                <input id="email_current_password" name="email_current_password" type="password" required autocomplete="current-password" maxlength="255"
                       class="form-input mt-1.5 w-full @error('email_current_password', 'email') !border-danger-600 @enderror">
                @error('email_current_password', 'email')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-full bg-brand-600 px-6 text-sm font-semibold text-white hover:bg-brand-700">Save email</button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.password.update') }}" class="card mt-6 space-y-5 p-6" x-data="{ show: false }">
            @csrf
            @method('PUT')
            <h2 class="text-base font-bold text-navy-900">Password</h2>
            <p class="-mt-3 text-sm text-muted">Use at least 10 characters. Other browsers signed in to your account will be logged out.</p>

            <input type="email" name="username" value="{{ auth()->user()->email }}" autocomplete="username" class="hidden" readonly aria-hidden="true" tabindex="-1">

            <div>
                <label for="current_password" class="block text-sm font-medium text-navy-900">Current password</label>
                <input id="current_password" name="current_password" :type="show ? 'text' : 'password'" type="password" required autocomplete="current-password" maxlength="255"
                       class="form-input mt-1.5 w-full @error('current_password') !border-danger-600 @enderror">
                @error('current_password')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-navy-900">New password</label>
                <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" required autocomplete="new-password" maxlength="255"
                       class="form-input mt-1.5 w-full @error('password') !border-danger-600 @enderror">
                @error('password')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-navy-900">Type the new password again</label>
                <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" type="password" required autocomplete="new-password" maxlength="255" class="form-input mt-1.5 w-full">
            </div>

            <div class="flex items-center justify-between gap-4">
                <button type="button" @click="show = !show" class="text-sm font-medium text-navy-900 hover:text-brand-600" x-text="show ? 'Hide passwords' : 'Show passwords'">Show passwords</button>
                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-full bg-brand-600 px-6 text-sm font-semibold text-white hover:bg-brand-700">Save new password</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
