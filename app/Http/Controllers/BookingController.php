<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;
use App\Services\WhatsAppService;

class BookingController extends Controller
{
    protected $whatsapp;

    public function __construct(WhatsAppService $whatsapp)
    {
        $this->whatsapp = $whatsapp;
    }

    public function create()
    {
        // Get all active services grouped by category
        $services = Service::with('category')
            ->where('is_active', true)
            ->orderBy('service_category_id')
            ->orderBy('order')
            ->get()
            ->groupBy('category.name');
        
        // Get all active staff
        $staff = Staff::where('is_active', true)
            ->orderBy('order')
            ->get();
        
        return view('booking.create', compact('services', 'staff'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'staff_id' => 'nullable|exists:staff,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'booking_date' => 'required|date|after:today',
            'booking_time' => 'required',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Generate unique confirmation code
        $validated['confirmation_code'] = strtoupper(Str::random(8));
        $validated['status'] = 'pending';

        // Create booking
        $booking = Booking::create($validated);

        // Send email notification
        try {
            Mail::to($booking->customer_email)->send(new BookingConfirmation($booking));
        } catch (\Exception $e) {
            \Log::error('Booking email failed: ' . $e->getMessage());
        }

        // Send WhatsApp notification
        try {
            $this->whatsapp->sendBookingConfirmation($booking);
        } catch (\Exception $e) {
            \Log::error('WhatsApp notification failed: ' . $e->getMessage());
        }

        return redirect()->route('booking.success', $booking->confirmation_code);
    }

    public function success($confirmationCode)
    {
        $booking = Booking::where('confirmation_code', $confirmationCode)
            ->with(['service', 'staff'])
            ->firstOrFail();
        
        return view('booking.success', compact('booking'));
    }
}