{{-- Shared by create and edit. Expects $groups, $selected, optional $role and $locked. --}}
@php($locked = $locked ?? false)
@php($chosen = old('permissions', $selected))
<div>
    <label for="name" class="block text-sm font-medium text-navy-900">Role name *</label>
    <input id="name" type="text" name="name" value="{{ old('name', $role?->name) }}" required maxlength="50" @disabled($locked) placeholder="e.g. Support" class="form-input mt-1.5 w-full sm:w-80">
</div>

<div class="border-t border-line pt-6">
    <h2 class="font-semibold text-navy-900">What this role can do</h2>
    <p class="mt-1 text-sm text-muted">
        @if ($locked)
            Super Admins always have full access, including employees and roles. This cannot be changed.
        @else
            Tick what employees with this role may do. Everyone can open the dashboard. Only Super Admins can change roles.
        @endif
    </p>

    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        @foreach ($groups as $area => $permissions)
            <fieldset class="rounded-2xl p-4 ring-1 ring-line">
                <legend class="px-1 text-sm font-semibold text-navy-900">{{ $area }}</legend>
                <div class="mt-1 space-y-2">
                    @foreach ($permissions as $name => $description)
                        @php($required = $name === 'dashboard.view')
                        <label class="flex items-start gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="permissions[]" value="{{ $name }}"
                                   @checked($required || in_array($name, $chosen, true))
                                   @disabled($locked || $required)
                                   class="mt-0.5 rounded border-slate-300 text-brand-600">
                            <span>{{ $description }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach
    </div>
</div>
