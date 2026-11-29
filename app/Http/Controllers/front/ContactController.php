<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{

    public function contact_submit(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:50',
            'interest' => 'nullable|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        $to = 'globalinkscholars@gmail.com';

        $subject = 'New Contact Message from GlobalPath Website';

        $body = "
            <h2>New Contact Message</h2>

            <p><strong>Name:</strong> {$request->name}</p>

            <p><strong>Email:</strong> {$request->email}</p>

            <p><strong>Phone:</strong> {$request->phone}</p>

            <p><strong>Interested In:</strong> {$request->interest}</p>

            <p><strong>Message:</strong></p>

            <p>{$request->message}</p>
        ";

        try {

            Mail::send([], [], function ($message) use ($to, $subject, $body, $request) {

                $message->to($to)
                    ->replyTo($request->email, $request->name)
                    ->subject($subject)
                    ->setBody($body, 'text/html');

            });

            return back()->with('success', 'Thank you! Your message has been sent successfully.');

        } catch (\Exception $e) {

            return back()->with('error', 'Message could not be sent. Please try again.');

        }

    }

}
