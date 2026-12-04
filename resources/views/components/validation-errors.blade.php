@if ($errors->any())
    <div id="validation-alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 shadow-sm dark:border-red-800/50 dark:bg-red-950/50 dark:text-red-300" role="alert">
        <div class="flex items-start justify-between">
            <div class="flex items-start gap-3">
                {{-- Alert Icon --}}
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600 dark:text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                </svg>

                <div>
                    <h3 class="font-semibold text-red-900 dark:text-red-200">
                        {{ __('There were :count errors with your submission:', ['count' => $errors->count()]) }}
                    </h3>
                    <ul class="mt-1.5 list-inside list-disc space-y-1 text-red-700 dark:text-red-300">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Dismiss Button (Optional) --}}
            <button type="button" onclick="document.getElementById('validation-alert').remove()" class="-mr-1 -mt-1 rounded-lg p-1.5 text-red-500 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-400 dark:text-red-400 dark:hover:bg-red-900/50" aria-label="Close">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
@endif
