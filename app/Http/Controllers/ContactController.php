<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact'); // your Blade file
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        // Send email
        Mail::raw(
            "Name: {$data['name']}\nEmail: {$data['email']}\n\nMessage:\n{$data['message']}",
            function ($message) use ($data) {
                $message->to('info@atsoukkas.com')
                        ->subject('New Contact Form Message')
                        ->replyTo($data['email'], $data['name']);
            }
        );

        return redirect()->back()->with('success', 'Your message has been sent!');
    }
}
