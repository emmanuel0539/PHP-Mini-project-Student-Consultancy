<?php

namespace App\Http\Controllers;

use App\Models\VisitorFeedback;
use Illuminate\Http\Request;

class VisitorFeedbackController extends Controller
{
    public function create()
    {
        return view('web.feedback.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'nullable|string|max:255',
            'university' => 'nullable|string|max:255',
            'course' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'message' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('visitor-feedback', 'public');
        }

        VisitorFeedback::create([
            'name' => $request->name,
            'country' => $request->country,
            'university' => $request->university,
            'course' => $request->course,
            'image' => $imagePath,
            'message' => $request->message,
            'rating' => $request->rating ?? 5,
            'status' => 0,
        ]);

        return redirect()->back()->with('success', 'Thank you! Your feedback has been submitted and is waiting for approval.');
    }
}
