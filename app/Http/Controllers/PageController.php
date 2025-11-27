<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function about()
    {
        $staff = Staff::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();
        
        return view('pages.about', compact('staff'));
    }
    
    public function contact()
    {
        return view('pages.contact');
    }
    
    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        
        // Here you can send email or save to database
        // For now, we'll just redirect with success message
        
        // Optional: Send email notification
        // Mail::to('info@ladyclass.ae')->send(new ContactFormMail($validated));
        
        return back()->with('success', 'Thank you for contacting us! We\'ll get back to you shortly.');
    }
}