<?php

namespace App\Services;

use App\Models\Booking;

class WhatsAppService
{
    public function sendBookingConfirmation(Booking $booking)
    {
        // This doesn't actually send the message automatically
        // It prepares the message that can be sent via WhatsApp Web
        // You'll need to manually click the link or use Twilio for automation
        
        $message = $this->formatBookingMessage($booking);
        $phone = $this->formatPhoneNumber($booking->customer_phone);
        
        // Log the WhatsApp link for manual sending
        \Log::info('WhatsApp booking confirmation prepared for: ' . $phone);
        \Log::info('Message: ' . $message);
        
        return [
            'phone' => $phone,
            'message' => $message,
            'link' => "https://wa.me/{$phone}?text=" . urlencode($message)
        ];
    }

    protected function formatBookingMessage(Booking $booking)
    {
        $message = "🌸 Lady Class Beauty Lounge 🌸\n\n";
        $message .= "✅ Booking Confirmed!\n\n";
        $message .= "Name: {$booking->customer_name}\n";
        $message .= "Service: {$booking->service->name}\n";
        
        if ($booking->staff) {
            $message .= "Staff: {$booking->staff->name}\n";
        }
        
        $message .= "Date: " . $booking->booking_date->format('d/m/Y') . "\n";
        $message .= "Time: " . date('h:i A', strtotime($booking->booking_time)) . "\n";
        $message .= "Duration: {$booking->service->duration} min\n";
        $message .= "Price: AED " . number_format($booking->service->price, 2) . "\n\n";
        $message .= "Confirmation Code: {$booking->confirmation_code}\n\n";
        $message .= "📍 Dubai, UAE\n";
        $message .= "📞 +971 58 215 1872\n\n";
        $message .= "Please arrive 10 minutes early.";

        return $message;
    }

    protected function formatPhoneNumber($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (substr($phone, 0, 3) === '971') {
            return $phone;
        }
        
        if (substr($phone, 0, 1) === '0') {
            return '971' . substr($phone, 1);
        }
        
        return '971' . $phone;
    }
}