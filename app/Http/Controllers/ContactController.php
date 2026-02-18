<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:40',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:3000',
        ]);

        Mail::to('yassine@myedu.school')->send(new ContactMessageMail($data));

        session()->flash('success', 'Merci, votre message a bien été envoyé. Nous vous répondrons rapidement.');

        return back();
    }
}
