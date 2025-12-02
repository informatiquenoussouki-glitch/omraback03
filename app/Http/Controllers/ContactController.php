<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{public function send(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'phone' => 'required',
        'subject' => 'required|string',
        'message' => 'required|string',
    ]);

    $to = 'informatique.noussouki@gmail.com';

    // ✅ Pas d’erreur ici, car $data existe bien
    $data['body'] = $data['message'];
    unset($data['message']);

    Mail::send('emails.contact', $data, function ($message) use ($data, $to) {
        $message->to($to)
                ->subject('📩 Nouveau message : ' . $data['subject'])
                ->from($data['email'], $data['name']);
    });

    return response()->json(['success' => true, 'message' => 'Message envoyé avec succès.']);
}

}
