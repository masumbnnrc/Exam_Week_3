<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;

class ContactController extends Controller
{
    // Show the form
    public function create()
    {
        return view('contact.create');
    }

    // Handle POST, validate, flash session message + data, redirect to confirmation
    public function store(ContactRequest $request)
    {
        $validated = $request->validated();

        // If you want to persist to DB or send email, you could do it here.
        // For this demo, we only use Session + redirect to confirmation.

        // Flash a success message
        session()->flash('success', 'Your message was sent successfully!');

        // Flash submitted data for confirmation page
        session()->flash('submitted', $validated);

        return redirect()->route('contact.confirm');
    }

    // Show the confirmation page with submitted data
    public function confirm(Request $request)
    {
        $data = session('submitted');

        if (!$data) {
            // If someone visits the confirm page directly
            return redirect()->route('contact.create')->with('warning', 'Please submit the form first.');
        }

        return view('contact.confirm', ['data' => $data]);
    }
}
