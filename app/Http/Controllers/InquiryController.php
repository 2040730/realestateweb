<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'need' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Inquiry::create($validated);

        // return redirect()
        //     ->route('front.home')
        //     ->with('success', 'Your inquiry has been submitted successfully.');
        return redirect()
    ->route('front.home')
    ->with(
        'success',
        'Your inquiry has been submitted successfully.'
    )
    ->withFragment('contact');
    }
}