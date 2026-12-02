<?php

namespace App\Http\Controllers;
use App\Mail\ContactAdminMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

           //Specifies the email address that should receive the email.
           //Creates a new instance of your Mailable class.
        Mail::to('isaumar27@gmail.com')->send(
        new ContactAdminMail(
            $validated['subject'],
            $validated['message']
        )
    );

        return back()->with('success', 'Email sent successfully!');
    }
}
