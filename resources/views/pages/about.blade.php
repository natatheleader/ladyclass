@extends('layouts.app')

@section('title', 'About Us - Lady Class Beauty Lounge Dubai')
@section('description', 'Learn about Lady Class Beauty Lounge, Dubai\'s premier beauty destination. Meet our team and discover our story.')

@section('content')

<!-- About Header -->
<section class="relative py-20 gradient-pink text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
    </div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-serif font-bold mb-4">About Lady Class</h1>
            <p class="text-xl text-white/90">
                Where elegance meets excellence in the heart of Dubai
            </p>
        </div>
    </div>
</section>

<!-- Our Story -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <span class="text-rose-gold font-medium tracking-widest text-sm">OUR STORY</span>
                    <h2 class="text-4xl font-serif font-bold text-gray-800 mt-4 mb-6">Redefining Beauty Standards in Dubai</h2>
                    <div class="w-20 h-1 bg-rose-gold mb-6"></div>
                    <div class="space-y-4 text-gray-600 leading-relaxed">
                        <p>
                            Lady Class Beauty Lounge was founded with a vision to create a sanctuary where beauty, relaxation, and self-care come together seamlessly. Located in the vibrant city of Dubai, we have established ourselves as a premier destination for those seeking exceptional beauty services.
                        </p>
                        <p>
                            Our journey began with a simple belief: every woman deserves to feel beautiful, confident, and pampered. This philosophy drives everything we do, from the services we offer to the atmosphere we create.
                        </p>
                        <p>
                            Today, Lady Class Beauty Lounge stands as a testament to quality, professionalism, and dedication. We continuously evolve with the latest beauty trends and techniques while maintaining the timeless elegance that defines us.
                        </p>
                    </div>
                </div>
                <div data-aos="fade-left">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Lady Class Beauty Lounge" 
                             class="rounded-2xl shadow-2xl w-full">
                        <div class="absolute -bottom-6 -right-6 w-48 h-48 gradient-pink rounded-full opacity-20 blur-3xl"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="py-20 bg-gradient-to-br from-soft-pink/20 to-rose-pink/20">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center" data-aos="fade-up">
                    <div class="text-5xl font-bold text-rose-gold mb-2">500+</div>
                    <div class="text-gray-600">Happy Clients</div>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-5xl font-bold text-rose-gold mb-2">15+</div>
                    <div class="text-gray-600">Expert Staff</div>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-5xl font-bold text-rose-gold mb-2">50+</div>
                    <div class="text-gray-600">Services</div>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-5xl font-bold text-rose-gold mb-2">100%</div>
                    <div class="text-gray-600">Satisfaction</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-rose-gold font-medium tracking-widest text-sm">OUR VALUES</span>
                <h2 class="text-4xl font-serif font-bold text-gray-800 mt-4 mb-6">What We Stand For</h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-soft-pink/10 to-rose-pink/10 rounded-2xl p-8 text-center hover:shadow-xl transition-all duration-300" data-aos="fade-up">
                    <div class="w-16 h-16 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">Excellence</h3>
                    <p class="text-gray-600">We strive for perfection in every service, using only the finest products and latest techniques.</p>
                </div>

                <div class="bg-gradient-to-br from-soft-pink/10 to-rose-pink/10 rounded-2xl p-8 text-center hover:shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">Care</h3>
                    <p class="text-gray-600">Your comfort and satisfaction are our top priorities. We treat every client like family.</p>
                </div>

                <div class="bg-gradient-to-br from-soft-pink/10 to-rose-pink/10 rounded-2xl p-8 text-center hover:shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">Trust</h3>
                    <p class="text-gray-600">We build lasting relationships through honesty, transparency, and reliable service.</p>
                </div>

                <div class="bg-gradient-to-br from-soft-pink/10 to-rose-pink/10 rounded-2xl p-8 text-center hover:shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">Innovation</h3>
                    <p class="text-gray-600">We stay ahead of beauty trends, continuously updating our skills and services.</p>
                </div>

                <div class="bg-gradient-to-br from-soft-pink/10 to-rose-pink/10 rounded-2xl p-8 text-center hover:shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">Luxury</h3>
                    <p class="text-gray-600">Every visit is an experience, from our ambiance to our personalized service.</p>
                </div>

                <div class="bg-gradient-to-br from-soft-pink/10 to-rose-pink/10 rounded-2xl p-8 text-center hover:shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="500">
                    <div class="w-16 h-16 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">Community</h3>
                    <p class="text-gray-600">We're more than a salon – we're a family that celebrates beauty together.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Team -->
@if($staff->count() > 0)
<section class="py-20 bg-cream">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-rose-gold font-medium tracking-widest text-sm">OUR TEAM</span>
                <h2 class="text-4xl font-serif font-bold text-gray-800 mt-4 mb-6">Meet Our Experts</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Our talented team of beauty professionals is dedicated to making you look and feel your best
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($staff as $member)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    @if($member->getFirstMediaUrl('staff_photo'))
                    <img src="{{ $member->getFirstMediaUrl('staff_photo') }}" 
                         alt="{{ $member->name }}" 
                         class="w-full h-80 object-cover">
                    @else
                    <div class="w-full h-80 gradient-pink flex items-center justify-center">
                        <span class="text-6xl text-white font-serif font-bold">{{ substr($member->name, 0, 1) }}</span>
                    </div>
                    @endif
                    <div class="p-6">
                        <h3 class="text-xl font-serif font-bold text-gray-800 mb-1">{{ $member->name }}</h3>
                        <p class="text-rose-gold font-medium mb-3">{{ $member->position }}</p>
                        @if($member->specialty)
                        <p class="text-gray-600 text-sm mb-4">{{ $member->specialty }}</p>
                        @endif
                        @if($member->bio)
                        <p class="text-gray-600 text-sm line-clamp-3">{{ $member->bio }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

<!-- CTA -->
<section class="py-20 gradient-pink relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-3xl mx-auto text-center text-white" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-serif font-bold mb-6">Visit Us Today</h2>
            <p class="text-xl mb-8 text-white/95">
                Experience the Lady Class difference. Book your appointment and join our beauty family.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('booking.create') }}" class="bg-white text-rose-gold hover:bg-cream px-10 py-4 rounded-full font-medium transition-all duration-300 transform hover:scale-105 shadow-xl">
                    Book Appointment
                </a>
                <a href="{{ route('contact') }}" class="bg-white/10 backdrop-blur-sm text-white hover:bg-white/20 px-10 py-4 rounded-full font-medium transition-all duration-300 border-2 border-white">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

@endsection