<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $query = Feedback::with(['patient', 'visit'])->latest();
        if ($request->filled('rating')) $query->where('rating', $request->rating);
        $feedbacks = $query->paginate(15)->withQueryString();
        return view('feedbacks.index', compact('feedbacks'));
    }

    public function show(Feedback $feedback)
    {
        $feedback->load(['patient', 'visit']);
        return view('feedbacks.show', compact('feedback'));
    }
}
