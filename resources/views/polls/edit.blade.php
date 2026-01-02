<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Poll') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-[95%] mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('polls.update', $poll) }}"
                        x-data="{ options: {{ json_encode($poll->options->pluck('name')) }} }">
                        @csrf
                        @method('PUT')

                        <!-- General Info -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="title" :value="__('Title')" />
                                <x-text-input id="title" class="block mt-1 w-full" type="text" name="title"
                                    :value="old('title', $poll->title)" required autofocus />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="category" :value="__('Category')" />
                                <select id="category" name="category"
                                    class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="Survey" {{ old('category', $poll->category) == 'Survey' ? 'selected' : '' }}>Survey</option>
                                    <option value="Election" {{ old('category', $poll->category) == 'Election' ? 'selected' : '' }}>Election</option>
                                    <option value="Evaluation" {{ old('category', $poll->category) == 'Evaluation' ? 'selected' : '' }}>Evaluation</option>
                                    <option value="Other" {{ old('category', $poll->category) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                rows="3">{{ old('description', $poll->description) }}</textarea>
                        </div>

                        <!-- Timing -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="start_at" :value="__('Start Date & Time')" />
                                <x-text-input id="start_at" class="block mt-1 w-full" type="datetime-local"
                                    name="start_at" :value="old('start_at', $poll->start_at ? $poll->start_at->format('Y-m-d\TH:i') : '')" required />
                                <x-input-error :messages="$errors->get('start_at')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="end_at" :value="__('End Date & Time')" />
                                <x-text-input id="end_at" class="block mt-1 w-full" type="datetime-local" name="end_at"
                                    :value="old('end_at', $poll->end_at ? $poll->end_at->format('Y-m-d\TH:i') : '')"
                                    required />
                                <x-input-error :messages="$errors->get('end_at')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Max Votes (Optional) -->
                        <div class="mb-4">
                            <x-input-label for="max_votes" :value="__('Max Votes (Optional)')" />
                            <x-text-input id="max_votes" class="block mt-1 w-full" type="number" name="max_votes"
                                :value="old('max_votes', $poll->max_votes)" min="1"
                                placeholder="Leave empty for unlimited" />
                            <x-input-error :messages="$errors->get('max_votes')" class="mt-2" />
                            <p class="text-xs text-gray-500 mt-1">Poll will automatically close when this number of
                                votes is reached.</p>
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="draft" {{ old('status', $poll->status) == 'draft' ? 'selected' : '' }}>
                                    Draft</option>
                                <option value="active" {{ old('status', $poll->status) == 'active' ? 'selected' : '' }}>
                                    Active</option>
                                <option value="closed" {{ old('status', $poll->status) == 'closed' ? 'selected' : '' }}>
                                    Closed</option>
                            </select>
                        </div>

                        <!-- Options Warning -->
                        @if($poll->votes()->exists())
                            <div class="mb-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4" role="alert">
                                <p class="font-bold">Warning</p>
                                <p>Votes have already been cast. Modifying options might affect existing votes.</p>
                            </div>
                        @endif

                        <!-- Options -->
                        <div class="mb-6 border-t pt-4 dark:border-gray-700">
                            <h3 class="text-lg font-bold mb-4">Polling Options</h3>
                            <!-- Note: Implementing full dynamic edit for options is complex with existing IDs.
                                 For simplicity here, we allow editing texts. Adding/Removing might desync IDs.
                                 A robust solution would map IDs. Here we will just recreate them or update by index if possible.
                                 Actually, recreating wipes IDs and CASCADE deletes votes.
                                 WE MUST PRESERVE IDs.
                                 Simpler approach for this MVP: Do not allow adding/removing options in Edit if votes exist, or just show text inputs for existing options.
                            -->
                            <div class="space-y-2">
                                @foreach($poll->options as $option)
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-500">Option:</span>
                                        <x-text-input class="block w-full" type="text" name="options[{{ $option->id }}]"
                                            value="{{ $option->name }}" required />
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-sm text-gray-500 mt-2">To add or remove options, please create a new poll
                                (Editing structure is restricted to preserve vote integrity).</p>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('polls.index') }}"
                                class="text-gray-600 hover:text-gray-900 mr-4">Cancel</a>
                            <x-primary-button>
                                {{ __('Update Poll') }}
                            </x-primary-button>
                        </div>
                    </form>

                    <div class="mt-8 border-t pt-6 border-gray-200 dark:border-gray-700">
                        <form action="{{ route('polls.destroy', $poll) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this poll? All votes will be lost.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Delete Poll
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>