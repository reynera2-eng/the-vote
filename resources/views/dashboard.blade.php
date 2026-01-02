<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-[95%] mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold">Welcome back, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Here's what's happening in The Vote.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Active Polls Widget -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Active Polls</h3>
                            <a href="{{ route('polls.index') }}"
                                class="text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">View All</a>
                        </div>
                        @if($activePolls->isEmpty())
                            <p class="text-gray-500 dark:text-gray-400">No active polls at the moment.</p>
                        @else
                            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($activePolls as $poll)
                                    <li class="py-3">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <a href="{{ route('polls.show', $poll) }}"
                                                    class="font-medium text-gray-800 dark:text-gray-200 hover:text-indigo-600">
                                                    {{ $poll->title }}
                                                </a>
                                                <p class="text-xs text-gray-500">{{ $poll->end_at->diffForHumans() }}</p>
                                            </div>
                                            <a href="{{ route('polls.show', $poll) }}"
                                                class="px-3 py-1 bg-indigo-50 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-300 text-xs rounded-full">
                                                Vote
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <!-- Recent Activity Widget -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Your Recent Activity</h3>
                            <a href="{{ route('polls.history') }}"
                                class="text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">View
                                History</a>
                        </div>
                        @if($recentVotes->isEmpty())
                            <p class="text-gray-500 dark:text-gray-400">You haven't voted yet.</p>
                        @else
                            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($recentVotes as $vote)
                                    <li class="py-3">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <span class="text-gray-800 dark:text-gray-200">Voted on </span>
                                                <a href="{{ route('polls.results', $vote->poll) }}"
                                                    class="font-medium hover:text-indigo-600 text-gray-900 dark:text-gray-100">
                                                    {{ $vote->poll->title }}
                                                </a>
                                            </div>
                                            <span class="text-xs text-gray-500">{{ $vote->created_at->diffForHumans() }}</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions (Admin Only) -->
            @if(Auth::user()->isAdmin())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Quick Actions</h3>
                        <div class="flex gap-4">
                            <a href="{{ route('polls.create') }}"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Create New Poll
                            </a>
                            <a href="{{ route('admin.users.create') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Add User
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>