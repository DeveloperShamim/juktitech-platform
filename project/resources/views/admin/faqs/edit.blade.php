<x-layouts.admin title="Edit FAQ">
    <div class="mx-auto max-w-2xl">
        <div>
            <a href="{{ route('admin.faqs.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to FAQs</a>
            <h1 class="mt-1 text-2xl font-bold text-navy-900">Edit FAQ</h1>
        </div>

        <form method="POST" action="{{ route('admin.faqs.update', $faq) }}" class="card mt-6 p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div>
                    <label for="question_en" class="block text-sm font-medium text-navy-900">Question (English) *</label>
                    <input id="question_en" type="text" name="question_en" value="{{ old('question_en', $faq->getTranslation('question', 'en', false)) }}" required class="form-input mt-1.5 w-full">
                    @error('question_en') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="question_bn" class="block text-sm font-medium text-navy-900">Question (Bangla)</label>
                    <input id="question_bn" type="text" name="question_bn" value="{{ old('question_bn', $faq->getTranslation('question', 'bn', false)) }}" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="answer_en" class="block text-sm font-medium text-navy-900">Answer (English) *</label>
                    <textarea id="answer_en" name="answer_en" rows="3" required class="form-input mt-1.5 w-full">{{ old('answer_en', $faq->getTranslation('answer', 'en', false)) }}</textarea>
                    @error('answer_en') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="answer_bn" class="block text-sm font-medium text-navy-900">Answer (Bangla)</label>
                    <textarea id="answer_bn" name="answer_bn" rows="3" class="form-input mt-1.5 w-full">{{ old('answer_bn', $faq->getTranslation('answer', 'bn', false)) }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="group" class="block text-sm font-medium text-navy-900">Group</label>
                        <input id="group" type="text" name="group" value="{{ old('group', $faq->group) }}" class="form-input mt-1.5 w-full">
                    </div>
                    <div class="flex items-center pt-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->is_active)) class="rounded border-slate-300 text-brand-600">
                            <span class="text-sm font-medium text-navy-900">Active</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.faqs.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Save Changes</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
