<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactChannel;
use App\Models\Profile;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contact  = Contact::first();
        $channels = ContactChannel::orderBy('sort_order')->get();

        return view('pages.contact', compact('contact', 'channels'));
    }
}