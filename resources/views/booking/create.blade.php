@extends('layouts.app')

@section('title', 'Book Appointment - Lady Class Beauty Lounge Dubai')
@section('description', 'Book your beauty appointment online at Lady Class Beauty Lounge. Choose your service, date, and time.')

@section('content')

<!-- Booking Header -->
<section class="relative py-20 gradient-pink text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
    </div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h1 class="text-4xl md:text-5xl font-serif font-bold mb-4">Book Your Appointment</h1>
            <p class="text-xl text-white/90">
                Reserve your spot for a luxurious beauty experience
            </p>
        </div>
    </div>
</section>

<!-- Booking Form -->
<section class="py-20 bg-gradient-to-b from-cream to-white">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-6 mb-8 shadow-lg" role="alert" data-aos="fade-down">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-6 mb-8 shadow-lg" role="alert" data-aos="fade-down">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-red-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="font-medium text-red-800 mb-2">Please fix the following errors:</p>
                        <ul class="list-disc list-inside text-red-700 space-y-1">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            <form action="{{ route('booking.store') }}" method="POST" class="grid lg:grid-cols-3 gap-8">
                @csrf

                <!-- Main Form -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Step 1: Select Service -->
                    <div class="bg-white rounded-3xl shadow-xl p-8 border-2 border-transparent hover:border-soft-pink transition-all duration-300" data-aos="fade-up">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 rounded-full gradient-pink flex items-center justify-center text-white font-bold text-lg mr-4">
                                1
                            </div>
                            <h2 class="text-2xl font-serif font-bold text-gray-800">Select Your Service</h2>
                        </div>
                        
                        <div class="relative">
                            <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-rose-gold pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 3.5a1.5 1.5 0 013 0V4a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-.5a1.5 1.5 0 000 3h.5a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-.5a1.5 1.5 0 00-3 0v.5a1 1 0 01-1 1H6a1 1 0 01-1-1v-3a1 1 0 00-1-1h-.5a1.5 1.5 0 010-3H4a1 1 0 001-1V6a1 1 0 011-1h3a1 1 0 001-1v-.5z"/>
                            </svg>
                            <select name="service_id" id="service_id" required
                                    class="w-full pl-12 pr-4 py-4 bg-gradient-to-r from-soft-pink/5 to-rose-pink/5 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-rose-gold focus:border-rose-gold transition-all duration-300 appearance-none cursor-pointer text-gray-700 font-medium">
                                <option value="">Choose your desired service...</option>
                                @foreach($services as $categoryName => $categoryServices)
                                <optgroup label="✨ {{ $categoryName }}">
                                    @foreach($categoryServices as $service)
                                    <option value="{{ $service->id }}" 
                                            data-price="{{ $service->price }}" 
                                            data-duration="{{ $service->duration }}"
                                            {{ old('service_id', request('service')) == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }} • AED {{ number_format($service->price, 0) }} • {{ $service->duration }} min
                                    </option>
                                    @endforeach
                                </optgroup>
                                @endforeach
                            </select>
                            <svg class="absolute right-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-rose-gold pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                        @error('service_id')
                        <p class="text-red-500 text-sm mt-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror

                        <!-- Optional Staff Selection -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-rose-gold" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                    </svg>
                                    Preferred Staff Member (Optional)
                                </span>
                            </label>
                            <div class="relative">
                                <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                                <select name="staff_id" id="staff_id"
                                        class="w-full pl-12 pr-4 py-4 bg-white border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-rose-gold focus:border-rose-gold transition-all duration-300 appearance-none cursor-pointer">
                                    <option value="">Any available staff member</option>
                                    @foreach($staff as $member)
                                    <option value="{{ $member->id }}" {{ old('staff_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->name }} - {{ $member->position }}
                                    </option>
                                    @endforeach
                                </select>
                                <svg class="absolute right-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Your Information -->
                    <div class="bg-white rounded-3xl shadow-xl p-8 border-2 border-transparent hover:border-soft-pink transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 rounded-full gradient-pink flex items-center justify-center text-white font-bold text-lg mr-4">
                                2
                            </div>
                            <h2 class="text-2xl font-serif font-bold text-gray-800">Your Information</h2>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div class="relative group">
                                <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-rose-gold" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    <input type="text" name="customer_name" id="customer_name" required
                                           value="{{ old('customer_name') }}"
                                           class="w-full pl-12 pr-4 py-4 bg-gradient-to-r from-soft-pink/5 to-rose-pink/5 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-rose-gold focus:border-rose-gold transition-all duration-300"
                                           placeholder="Enter your full name">
                                </div>
                                @error('customer_name')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="relative group">
                                <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Phone Number <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-rose-gold" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                    </svg>
                                    <input type="tel" name="customer_phone" id="customer_phone" required
                                           value="{{ old('customer_phone') }}"
                                           class="w-full pl-12 pr-4 py-4 bg-gradient-to-r from-soft-pink/5 to-rose-pink/5 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-rose-gold focus:border-rose-gold transition-all duration-300"
                                           placeholder="+971 XX XXX XXXX">
                                </div>
                                @error('customer_phone')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mt-6 relative group">
                            <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-rose-gold" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <input type="email" name="customer_email" id="customer_email" required
                                       value="{{ old('customer_email') }}"
                                       class="w-full pl-12 pr-4 py-4 bg-gradient-to-r from-soft-pink/5 to-rose-pink/5 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-rose-gold focus:border-rose-gold transition-all duration-300"
                                       placeholder="your@email.com">
                            </div>
                            @error('customer_email')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Step 3: Date & Time -->
                    <div class="bg-white rounded-3xl shadow-xl p-8 border-2 border-transparent hover:border-soft-pink transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 rounded-full gradient-pink flex items-center justify-center text-white font-bold text-lg mr-4">
                                3
                            </div>
                            <h2 class="text-2xl font-serif font-bold text-gray-800">Select Date & Time</h2>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Date -->
                            <div class="relative group">
                                <label for="booking_date" class="block text-sm font-medium text-gray-700 mb-2">
                                    Preferred Date <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-rose-gold pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                    <input type="date" name="booking_date" id="booking_date" required
                                           value="{{ old('booking_date') }}"
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                           class="w-full pl-12 pr-4 py-4 bg-gradient-to-r from-soft-pink/5 to-rose-pink/5 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-rose-gold focus:border-rose-gold transition-all duration-300">
                                </div>
                                @error('booking_date')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Time -->
                            <div class="relative group">
                                <label for="booking_time" class="block text-sm font-medium text-gray-700 mb-2">
                                    Preferred Time <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-rose-gold pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    <select name="booking_time" id="booking_time" required
                                            class="w-full pl-12 pr-4 py-4 bg-gradient-to-r from-soft-pink/5 to-rose-pink/5 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-rose-gold focus:border-rose-gold transition-all duration-300 appearance-none cursor-pointer">
                                        <option value="">Select time...</option>
                                        <option value="10:00">10:00 AM</option>
                                        <option value="10:30">10:30 AM</option>
                                        <option value="11:00">11:00 AM</option>
                                        <option value="11:30">11:30 AM</option>
                                        <option value="12:00">12:00 PM</option>
                                        <option value="12:30">12:30 PM</option>
                                        <option value="13:00">1:00 PM</option>
                                        <option value="13:30">1:30 PM</option>
                                        <option value="14:00">2:00 PM</option>
                                        <option value="14:30">2:30 PM</option>
                                        <option value="15:00">3:00 PM</option>
                                        <option value="15:30">3:30 PM</option>
                                        <option value="16:00">4:00 PM</option>
                                        <option value="16:30">4:30 PM</option>
                                        <option value="17:00">5:00 PM</option>
                                        <option value="17:30">5:30 PM</option>
                                        <option value="18:00">6:00 PM</option>
                                        <option value="18:30">6:30 PM</option>
                                        <option value="19:00">7:00 PM</option>
                                        <option value="19:30">7:30 PM</option>
                                        <option value="20:00">8:00 PM</option>
                                        <option value="20:30">8:30 PM</option>
                                        <option value="21:00">9:00 PM</option>
                                    </select>
                                    <svg class="absolute right-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-rose-gold pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                @error('booking_time')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mt-6 relative group">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-rose-gold" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                    </svg>
                                    Special Requests or Notes (Optional)
                                </span>
                            </label>
                            <textarea name="notes" id="notes" rows="4"
                                      class="w-full px-4 py-4 bg-gradient-to-r from-soft-pink/5 to-rose-pink/5 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-rose-gold focus:border-rose-gold transition-all duration-300 resize-none"
                                      placeholder="Let us know if you have any special requests...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div data-aos="fade-up" data-aos-delay="300">
                        <button type="submit" class="w-full gradient-pink text-white font-bold text-lg py-5 rounded-2xl shadow-xl hover:shadow-2xl transform hover:scale-[1.02] transition-all duration-300 flex items-center justify-center group relative overflow-hidden">
                            <span class="relative z-10 flex items-center">
                                Confirm Booking
                                <svg class="w-6 h-6 ml-3 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </span>
                            <div class="absolute inset-0 bg-white/10 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></div>
                        </button>
                        <p class="text-center text-sm text-gray-500 mt-4 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            You'll receive confirmation via email & WhatsApp
                        </p>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 space-y-6">
                        <!-- Quick Contact -->
                        <div class="bg-white rounded-3xl shadow-xl p-6 border-2 border-soft-pink/30" data-aos="fade-left">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 rounded-full gradient-pink flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                    </svg>
                                </div>
                                <h3 class="font-serif font-bold text-gray-800">Need Help?</h3>
                            </div>
                            <p class="text-gray-600 text-sm mb-4">Contact us directly for immediate assistance</p>
                            <div class="space-y-3">
                                <a href="tel:+971582151872" class="flex items-center p-3 bg-gradient-to-r from-soft-pink/10 to-rose-pink/10 rounded-xl hover:shadow-md transition-all duration-300 group">
                                    <svg class="w-5 h-5 mr-3 text-rose-gold group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                    </svg>
                                    <span class="text-gray-700 font-medium group-hover:text-rose-gold transition-colors">+971 58 215 1872</span>
                                </a>
                                <a href="https://wa.me/971582151872" target="_blank" class="flex items-center p-3 bg-gradient-to-r from-green-50 to-green-100 rounded-xl hover:shadow-md transition-all duration-300 group">
                                    <svg class="w-5 h-5 mr-3 text-green-600 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                    </svg>
                                    <span class="text-green-700 font-medium group-hover:text-green-800 transition-colors">WhatsApp Us</span>
                                </a>
                            </div>
                        </div>

                        <!-- Opening Hours -->
                        <div class="bg-gradient-to-br from-soft-pink/20 to-rose-pink/20 rounded-3xl p-6" data-aos="fade-left" data-aos-delay="100">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-rose-gold" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <h3 class="font-serif font-bold text-gray-800">Opening Hours</h3>
                            </div>
                            <div class="bg-white rounded-xl p-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600 font-medium">Every Day</span>
                                    <span class="text-rose-gold font-bold">10:00 AM - 10:00 PM</span>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Methods -->
                        <div class="bg-white rounded-3xl shadow-xl p-6" data-aos="fade-left" data-aos-delay="200">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 rounded-full gradient-pink flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                                        <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <h3 class="font-serif font-bold text-gray-800">We Accept</h3>
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center p-3 bg-gradient-to-r from-soft-pink/5 to-rose-pink/5 rounded-xl">
                                    <svg class="w-5 h-5 text-rose-gold mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-gray-700 font-medium">Cash</span>
                                </div>
                                <div class="flex items-center p-3 bg-gradient-to-r from-soft-pink/5 to-rose-pink/5 rounded-xl">
                                    <svg class="w-5 h-5 text-rose-gold mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-gray-700 font-medium">Credit & Debit Cards</span>
                                </div>
                                <div class="flex items-center p-3 bg-gradient-to-r from-soft-pink/5 to-rose-pink/5 rounded-xl">
                                    <svg class="w-5 h-5 text-rose-gold mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-gray-700 font-medium">Tabby (Pay Later)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection