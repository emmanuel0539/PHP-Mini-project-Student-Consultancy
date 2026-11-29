<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriber;

class SubscribeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:150',
        ]);

        Subscriber::firstOrCreate(
            ['email' => $request->email],
            ['is_active' => 1]
        );

        return back()->with('success', 'Thank you for subscribing! You will now receive scholarship updates.');
    }
}
