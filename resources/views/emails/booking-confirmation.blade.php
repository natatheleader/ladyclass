<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #FAF0E6;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #FFB6C1, #FFC0CB, #C08B96);
            padding: 40px 20px;
            text-align: center;
        }
        .logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: bold;
            color: #B76E79;
        }
        .header h1 {
            color: white;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            color: rgba(255,255,255,0.9);
            margin: 10px 0 0;
            font-size: 16px;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }
        .confirmation-code {
            background: linear-gradient(135deg, #FFB6C1, #FFC0CB);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin: 30px 0;
        }
        .confirmation-code .label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        .confirmation-code .code {
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .details-box {
            background: #FAF0E6;
            border-radius: 12px;
            padding: 25px;
            margin: 25px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(183, 110, 121, 0.2);
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #666;
            font-weight: 500;
        }
        .detail-value {
            color: #333;
            font-weight: 600;
            text-align: right;
        }
        .price-row {
            background: white;
            margin-top: 15px;
            padding: 15px;
            border-radius: 8px;
            border: 2px solid #B76E79;
        }
        .price-row .detail-value {
            color: #B76E79;
            font-size: 20px;
        }
        .info-box {
            background: #E3F2FD;
            border-left: 4px solid #2196F3;
            padding: 15px 20px;
            margin: 25px 0;
            border-radius: 8px;
        }
        .info-box h3 {
            color: #1976D2;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .info-box ul {
            margin: 0;
            padding-left: 20px;
            color: #1976D2;
        }
        .info-box li {
            margin: 5px 0;
        }
        .buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 15px 40px;
            margin: 10px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-primary {
            background: linear-gradient(135deg, #B76E79, #C08B96);
            color: white;
        }
        .btn-secondary {
            background: white;
            color: #B76E79;
            border: 2px solid #B76E79;
        }
        .footer {
            background: #2C2C2C;
            color: #D1D1D1;
            padding: 30px;
            text-align: center;
        }
        .footer .contact-info {
            margin: 20px 0;
        }
        .footer .contact-info a {
            color: #FFB6C1;
            text-decoration: none;
        }
        .footer .social-links {
            margin: 20px 0;
        }
        .footer .social-links a {
            color: #D1D1D1;
            margin: 0 10px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">LC</div>
            <h1>Booking Confirmed!</h1>
            <p>Lady Class Beauty Lounge</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p class="greeting">Dear {{ $booking->customer_name }},</p>
            
            <p>Thank you for choosing Lady Class Beauty Lounge! Your appointment has been successfully confirmed.</p>

            <!-- Confirmation Code -->
            <div class="confirmation-code">
                <div class="label">Your Confirmation Code</div>
                <div class="code">{{ $booking->confirmation_code }}</div>
            </div>

            <!-- Booking Details -->
            <div class="details-box">
                <h3 style="margin-top: 0; color: #B76E79;">Appointment Details</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Service:</span>
                    <span class="detail-value">{{ $booking->service->name }}</span>
                </div>

                @if($booking->staff)
                <div class="detail-row">
                    <span class="detail-label">Staff Member:</span>
                    <span class="detail-value">{{ $booking->staff->name }}</span>
                </div>
                @endif

                <div class="detail-row">
                    <span class="detail-label">Date:</span>
                    <span class="detail-value">{{ $booking->booking_date->format('l, F d, Y') }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Time:</span>
                    <span class="detail-value">{{ date('h:i A', strtotime($booking->booking_time)) }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Duration:</span>
                    <span class="detail-value">{{ $booking->service->duration }} minutes</span>
                </div>

                <div class="detail-row price-row">
                    <span class="detail-label">Total Price:</span>
                    <span class="detail-value">AED {{ number_format($booking->service->price, 2) }}</span>
                </div>
            </div>

            <!-- Important Information -->
            <div class="info-box">
                <h3>📋 Important Information</h3>
                <ul>
                    <li>Please arrive 10 minutes before your appointment time</li>
                    <li>Bring your confirmation code: <strong>{{ $booking->confirmation_code }}</strong></li>
                    <li>We'll send you a reminder 24 hours before your appointment</li>
                    <li>Need to reschedule? Contact us at least 24 hours in advance</li>
                </ul>
            </div>

            @if($booking->notes)
            <div class="details-box">
                <h3 style="margin-top: 0; color: #B76E79;">Your Special Requests</h3>
                <p style="margin: 0; color: #666;">{{ $booking->notes }}</p>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="buttons">
                <a href="https://wa.me/971582151872?text=Hi, I have a booking with confirmation code {{ $booking->confirmation_code }}" class="btn btn-primary">
                    💬 Contact on WhatsApp
                </a>
                <a href="tel:+971582151872" class="btn btn-secondary">
                    📞 Call Us
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <h3 style="color: #FFB6C1; margin-top: 0;">Lady Class Beauty Lounge</h3>
            <p>Where Elegance Meets Excellence</p>
            
            <div class="contact-info">
                <p>📍 Dubai, United Arab Emirates</p>
                <p>📞 <a href="tel:+971582151872">+971 58 215 1872</a></p>
                <p>✉️ <a href="mailto:info@ladyclass.ae">info@ladyclass.ae</a></p>
            </div>

            <div class="social-links">
                <a href="https://www.facebook.com/ladyclassbeautylounge" target="_blank">Facebook</a> |
                <a href="https://www.instagram.com/ladyclassbeautylounge" target="_blank">Instagram</a> |
                <a href="https://wa.me/971582151872" target="_blank">WhatsApp</a>
            </div>

            <p style="margin-top: 20px; font-size: 12px; color: #999;">
                © {{ date('Y') }} Lady Class Beauty Lounge. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>