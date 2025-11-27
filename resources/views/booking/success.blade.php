@extends('layouts.app')

@section('title', 'Booking Confirmed - Lady Class Beauty Lounge')

@section('content')

<section class="py-20 bg-gradient-to-br from-soft-pink/20 to-rose-pink/20 min-h-screen flex items-center">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-12 text-center" data-aos="zoom-in">
                <!-- Success Icon -->
                <div class="w-24 h-24 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <h1 class="text-3xl md:text-4xl font-serif font-bold text-gray-800 mb-4">
                    Booking Confirmed! 🎉
                </h1>
                <p class="text-gray-600 mb-8">
                    Thank you for choosing Lady Class Beauty Lounge. Your appointment has been successfully booked.
                </p>

                <!-- Booking Details -->
                <div class="bg-gradient-to-br from-soft-pink/10 to-rose-pink/10 rounded-xl p-6 mb-8 text-left">
                    <h2 class="text-xl font-serif font-bold text-gray-800 mb-4">Booking Details</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Confirmation Code:</span>
                            <span class="font-bold text-rose-gold">{{ $booking->confirmation_code }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Service:</span>
                            <span class="font-medium text-gray-800">{{ $booking->service->name }}</span>
                        </div>
                        @if($booking->staff)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Staff:</span>
                            <span class="font-medium text-gray-800">{{ $booking->staff->name }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-600">Date:</span>
                            <span class="font-medium text-gray-800">{{ $booking->booking_date->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Time:</span>
                            <span class="font-medium text-gray-800">{{ date('h:i A', strtotime($booking->booking_time)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Duration:</span>
                            <span class="font-medium text-gray-800">{{ $booking->service->duration }} minutes</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t">
                            <span class="text-gray-600">Price:</span>
                            <span class="font-bold text-rose-gold text-lg">AED {{ number_format($booking->service->price, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="bg-gray-50 rounded-xl p-6 mb-8 text-left">
                    <h3 class="font-serif font-bold text-gray-800 mb-3">Your Information</h3>
                    <div class="space-y-2 text-sm">
                        <p class="text-gray-600">Name: <span class="text-gray-800 font-medium">{{ $booking->customer_name }}</span></p>
                        <p class="text-gray-600">Email: <span class="text-gray-800 font-medium">{{ $booking->customer_email }}</span></p>
                        <p class="text-gray-600">Phone: <span class="text-gray-800 font-medium">{{ $booking->customer_phone }}</span></p>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-8 text-left">
                    <h3 class="font-semibold text-blue-800 mb-2">What's Next?</h3>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>✓ A confirmation email has been sent to {{ $booking->customer_email }}</li>
                        <li>✓ We'll send you a reminder 24 hours before your appointment</li>
                        <li>✓ Please arrive 10 minutes early</li>
                        <li>✓ Save your confirmation code: <strong>{{ $booking->confirmation_code }}</strong></li>
                    </ul>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('home') }}" class="btn-secondary flex-1 py-3 text-center">
                        Back to Home
                    </a>
                    <a href="https://wa.me/971582151872?text=Hi, I have a booking with confirmation code {{ $booking->confirmation_code }}" 
                       target="_blank"
                       class="btn-primary flex-1 py-3 text-center">
                        Contact on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection