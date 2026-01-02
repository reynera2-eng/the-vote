<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PollController extends Controller
{
    public function index()
    {
        $polls = Poll::latest()->paginate(10);
        return view('polls.index', compact('polls'));
    }

    public function create()
    {
        return view('polls.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['required', 'string'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'status' => ['required', 'in:draft,active,closed,archived'],
            'max_votes' => ['nullable', 'integer', 'min:1'],
            'is_public' => ['boolean'],
            'options' => ['required', 'array', 'min:2'],
            'options.*' => ['required', 'string', 'distinct', 'max:255'],
        ]);

        $poll = $request->user()->polls()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'status' => $validated['status'],
        ]);

        foreach ($validated['options'] as $optionName) {
            $poll->options()->create(['name' => $optionName]);
        }

        return redirect()->route('polls.index')->with('success', 'Poll created successfully.');
    }

    public function show(Poll $poll)
    {
        $hasVoted = $poll->votes()->where('user_id', auth()->id())->exists();
        return view('polls.show', compact('poll', 'hasVoted'));
    }

    public function edit(Poll $poll)
    {
        Gate::authorize('update', $poll);
        return view('polls.edit', compact('poll'));
    }

    public function update(Request $request, Poll $poll)
    {
        Gate::authorize('update', $poll);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['required', 'string'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'status' => ['required', 'in:draft,active,closed,archived'],
            'max_votes' => ['nullable', 'integer', 'min:1'],
            'options' => ['array'], // Key is ID, value is name
            'options.*' => ['required', 'string', 'max:255'],
        ]);

        $poll->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'status' => $validated['status'],
            'max_votes' => $validated['max_votes'] ?? null,
        ]);

        // Update options
        if ($request->has('options')) {
            foreach ($request->options as $id => $name) {
                $option = $poll->options()->find($id);
                if ($option) {
                    $option->update(['name' => $name]);
                }
            }
        }

        return redirect()->route('polls.index')->with('success', 'Poll updated successfully.');
    }

    public function destroy(Poll $poll)
    {
        Gate::authorize('delete', $poll);
        $poll->delete();
        return redirect()->route('polls.index')->with('success', 'Poll deleted successfully.');
    }

    public function results(Poll $poll)
    {
        // Visibility check logic
        if ($poll->result_visibility === 'after_close' && $poll->status === 'active' && auth()->user()->role !== 'admin' && $poll->user_id !== auth()->id()) {
            abort(403, 'Results are only available after voting is closed.');
        }

        if ($poll->result_visibility === 'after_vote') {
            $hasVoted = $poll->votes()->where('user_id', auth()->id())->exists();
            if (!$hasVoted && $poll->status === 'active' && auth()->user()->role !== 'admin' && $poll->user_id !== auth()->id()) {
                abort(403, 'You must vote to see the results.');
            }
        }

        $poll->load([
            'options' => function ($query) {
                $query->withCount('votes');
            }
        ]);

        return view('polls.results', compact('poll'));
    }

    public function history()
    {
        $votes = auth()->user()->votes()->with('poll')->latest()->get();
        $polls = auth()->user()->polls()->latest()->get();
        return view('polls.history', compact('votes', 'polls'));
    }
}
