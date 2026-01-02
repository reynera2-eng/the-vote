<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create New Poll') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-[95%] mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('polls.store') }}"
                        x-data="{ options: ['Pilihan A', 'Pilihan B'] }">
                        @csrf

                        <!-- General Info -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="title" :value="__('Title')" />
                                <x-text-input id="title" class="block mt-1 w-full" type="text" name="title"
                                    :value="old('title')" required autofocus />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="category" :value="__('Category')" />
                                <select id="category" name="category"
                                    class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="Survey">Survey</option>
                                    <option value="Election">Election</option>
                                    <option value="Evaluation">Evaluation</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                rows="3">{{ old('description') }}</textarea>
                        </div>

                        <!-- Timing -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="start_at" :value="__('Start Date & Time')" />
                                <x-text-input id="start_at" class="block mt-1 w-full" type="datetime-local"
                                    name="start_at" :value="old('start_at')" required />
                                <x-input-error :messages="$errors->get('start_at')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="end_at" :value="__('End Date & Time')" />
                                <x-text-input id="end_at" class="block mt-1 w-full" type="datetime-local" name="end_at"
                                    :value="old('end_at')" required />
                                <x-input-error :messages="$errors->get('end_at')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Max Votes (Optional) -->
                        <div class="mb-4">
                            <x-input-label for="max_votes" :value="__('Max Votes (Optional)')" />
                            <x-text-input id="max_votes" class="block mt-1 w-full" type="number" name="max_votes"
                                :value="old('max_votes')" min="1" placeholder="Leave empty for unlimited" />
                            <x-input-error :messages="$errors->get('max_votes')" class="mt-2" />
                            <p class="text-xs text-gray-500 mt-1">Poll will automatically close when this number of
                                votes is reached.</p>
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="draft">Draft</option>
                                <option value="active" selected>Active</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>

                        <!-- Options -->
                        <div class="mb-6 border-t pt-4 dark:border-gray-700">
                            <h3 class="text-lg font-bold mb-4">Polling Options</h3>
                            <template x-for="(option, index) in options" :key="index">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-gray-500" x-text="index + 1 + '.'"></span>
                                    <x-text-input class="block w-full" type="text" name="options[]"
                                        x-model="options[index]" placeholder="Enter option..." required />
                                    <button type="button" class="text-red-500 hover:text-red-700"
                                        @click="if(options.length > 2) options.splice(index, 1)"
                                        x-show="options.length > 2">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </template>
                            <button type="button" @click="options.push('')"
                                class="mt-2 text-sm text-indigo-600 hover:text-indigo-900 font-semibold flex items-center">
                                + Add Option
                            </button>
                            <x-input-error :messages="$errors->get('options')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('polls.index') }}"
                                class="text-gray-600 hover:text-gray-900 mr-4">Cancel</a>
                            <x-primary-button>
                                {{ __('Create Poll') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>