<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
        ]);

        session()->flash('success', 'Pesan Anda berhasil dikirim!');

        return redirect()->back()->with('success', 'Terima kasih! Pesan Anda telah diterima.');
    }
}