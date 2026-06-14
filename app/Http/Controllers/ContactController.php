<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contacts');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string|min:10|max:2000',
        ]);

        return back()->with('success', 'Ваше сообщение отправлено! Мы свяжемся с вами в течение 24 часов.');
    }
}
