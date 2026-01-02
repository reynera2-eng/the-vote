<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoteController extends Controller
{
    public function store(Request $request, Poll $poll)
    {
        $request->validate([
            'poll_option_id' => [
                'required',
                Rule::exists('poll_options', 'id')->where(function ($query) use ($poll) {
                    return $query->where('poll_id', $poll->id);
                }),
            ],
        ]);

        if ($poll->votes()->where('user_id', auth()->id())->exists()) {
            return back()->with('error', 'You have already voted in this poll.');
        }

        if ($poll->status !== 'active') {
            return back()->with('error', 'This poll is not active.');
        }

        // Check date logic if needed
        if ($poll->end_at && now()->greaterThan($poll->end_at)) {
            return back()->with('error', 'This poll has ended.');
        }

        // Check max votes logic BEFORE voting
        if ($poll->max_votes && $poll->votes()->count() >= $poll->max_votes) {
            $poll->update(['status' => 'closed']);
            return back()->with('error', 'This poll has reached the maximum number of votes.');
        }

        $poll->votes()->create([
            'user_id' => auth()->id(),
            'poll_option_id' => $request->poll_option_id,
        ]);

        // Check if limit reached AFTER vote to close it immediately
        $poll->refresh();
        if ($poll->max_votes && $poll->votes()->count() >= $poll->max_votes) {
            $poll->update(['status' => 'closed']);
        }

        return redirect()->route('polls.show', $poll)->with('success', 'Vote cast successfully!');
    }
}
