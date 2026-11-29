<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\admin\AdminController;
use App\Models\VisitorFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VisitorFeedbackAdminController extends AdminController
{
    public function index()
    {
        $this->data['feedbacks'] = VisitorFeedback::latest()->get();

        return view('admin.visitor-feedback.index', $this->data);
    }

    public function approve($id)
    {
        $feedback = VisitorFeedback::findOrFail($id);
        $feedback->status = 1;
        $feedback->save();

        return redirect()->back()->with('success', 'Feedback approved successfully.');
    }

    public function reject($id)
    {
        $feedback = VisitorFeedback::findOrFail($id);
        $feedback->status = 0;
        $feedback->save();

        return redirect()->back()->with('success', 'Feedback moved to pending.');
    }

    public function destroy($id)
    {
        $feedback = VisitorFeedback::findOrFail($id);

        if ($feedback->image) {
            Storage::disk('public')->delete($feedback->image);
        }

        $feedback->delete();

        return redirect()->back()->with('success', 'Feedback deleted successfully.');
    }
}
