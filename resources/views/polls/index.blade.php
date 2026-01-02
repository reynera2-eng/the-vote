<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Polls') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-[95%] mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between mb-4">
                        <h3 class="text-lg font-bold">Available Polls</h3>
                        <a href="{{ route('polls.create') }}"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Create Poll
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($polls as $poll)
                            <div
                                class="border rounded-lg p-4 bg-gray-50 dark:bg-gray-700 shadow flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-start">
                                        <h4 class="text-xl font-bold mb-2">{{ $poll->title }}</h4>
                                        <span
                                            class="px-2 py-1 text-xs rounded-full {{ $poll->status === 'active' ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-800' }}">
                                            {{ ucfirst($poll->status) }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">{{ $poll->category }} • By
                                        {{ $poll->user->name }}
                                    </p>
                                    <p class="text-gray-700 dark:text-gray-300 mb-4 line-clamp-3">{{ $poll->description }}
                                    </p>
                                </div>
                                <div class="mt-4 flex justify-between items-center">
                                    <div class="space-x-2">
                                        @if ($poll->status === 'active')
                                            <a href="{{ route('polls.show', $poll) }}"
                                                class="text-blue-600 hover:text-blue-800 font-semibold">Vote</a>
                                        @endif
                                        <a href="{{ route('polls.results', $poll) }}"
                                            class="text-gray-600 hover:text-gray-800">Results</a>
                                    </div>
                                    @can('update', $poll)
                                        <div class="text-sm text-gray-500">
                                            <a href="{{ route('polls.edit', $poll) }}" class="hover:underline">Edit</a>
                                            <!-- Delete form could go here or in edit -->
                                        </div>
                                    @endcan
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $polls->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>