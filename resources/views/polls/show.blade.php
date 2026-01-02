<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Vote: ') . $poll->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-[95%] mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6 flex justify-between items-start">
                        <div>
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $poll->status === 'active' ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-800' }}">
                                {{ ucfirst($poll->status) }}
                            </span>
                            <h3 class="text-2xl font-bold mt-2">{{ $poll->title }}</h3>
                            <p class="text-gray-600 dark:text-gray-400 mt-2">{{ $poll->description }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                Ends: {{ $poll->end_at ? $poll->end_at->format('M d, Y H:i') : 'No Limit' }}
                            </p>
                        </div>
                        @can('update', $poll)
                            <a href="{{ route('polls.edit', $poll) }}"
                                class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-bold py-2 px-4 rounded inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                                Edit Poll
                            </a>
                        @endcan
                    </div>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    @if ($hasVoted)
                        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-4">
                            You have already voted in this poll.
                        </div>
                        <a href="{{ route('polls.results', $poll) }}"
                            class="text-indigo-600 hover:text-indigo-900 font-semibold">View Results</a>
                    @elseif ($poll->status !== 'active')
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4">
                            Voting is closed.
                        </div>
                        <a href="{{ route('polls.results', $poll) }}"
                            class="text-indigo-600 hover:text-indigo-900 font-semibold">View Results</a>
                    @else
                        <form method="POST" action="{{ route('polls.vote', $poll) }}">
                            @csrf
                            <div class="space-y-4">
                                @foreach ($poll->options as $option)
                                    <div class="flex items-center">
                                        <input id="option_{{ $option->id }}" type="radio" name="poll_option_id"
                                            value="{{ $option->id }}"
                                            class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                            required>
                                        <label for="option_{{ $option->id }}"
                                            class="ml-2 text-lg text-gray-900 dark:text-gray-300 cursor-pointer">
                                            {{ $option->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-end mt-6">
                                <x-primary-button>
                                    {{ __('Submit Vote') }}
                                </x-primary-button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>