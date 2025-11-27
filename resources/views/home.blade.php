@extends('layouts.app')

@section('title', 'Lady Class Beauty Lounge - Dubai Premier Beauty Salon')
@section('description', 'Experience luxury beauty services in Dubai. Hair, Nails, Skin, Facial treatments, Massage, and Semi-Permanent Makeup at Lady Class Beauty Lounge.')

@section('content')

<!-- Hero Section -->
<section class="relative h-screen flex items-center justify-center overflow-hidden">
    <!-- Background with Overlay -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-soft-pink/90 via-rose-pink/80 to-dusty-rose/90 z-10"></div>
        <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" 
             alt="Beauty Salon" 
             class="w-full h-full object-cover">
    </div>

    <!-- Hero Content -->
    <div class="container mx-auto px-4 relative z-20 text-center">
        <div class="max-w-4xl mx-auto fade-in-up">
            <span class="inline-block px-6 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm tracking-widest mb-6" data-aos="fade-down">
                ✨ DUBAI'S PREMIER BEAUTY DESTINATION
            </span>
            <h1 class="text-5xl md:text-7xl font-serif font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                Unwind & Shine at<br>
                <span class="text-cream">Lady Class</span>
            </h1>
            <p class="text-xl md:text-2xl text-white/95 mb-12 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                Where Elegance Meets Excellence. Experience the art of beauty<br class="hidden md:block"> 
                with our premium salon services in the heart of Dubai.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('booking.create') }}" class="btn-primary text-lg px-10 py-4 inline-flex items-center justify-center group">
                    Book Appointment
                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
                <a href="{{ route('services.index') }}" class="btn-secondary text-lg px-10 py-4 inline-flex items-center justify-center bg-white/90 backdrop-blur-sm hover:bg-white">
                    Explore Services
                </a>
            </div>
        </div>
    </div>

    <!-- Scroll Down Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</section>

<!-- Welcome Section -->
<section class="py-20 bg-cream">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-right">
                <span class="text-rose-gold font-medium tracking-widest text-sm">WELCOME TO LADY CLASS</span>
                <h2 class="section-title mt-4">Your Beauty,<br>Our Passion</h2>
                <div class="w-20 h-1 bg-rose-gold my-6"></div>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    At Lady Class Beauty Lounge, we believe that every woman deserves to feel beautiful, confident, and pampered. Our expert team combines years of experience with the latest techniques to deliver exceptional results.
                </p>
                <p class="text-gray-600 text-lg leading-relaxed mb-8">
                    From luxurious hair treatments to rejuvenating facials, precise nail artistry to relaxing massages, we offer a comprehensive range of services designed to enhance your natural beauty.
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center p-6 bg-white rounded-xl shadow-md">
                        <div class="text-4xl font-bold text-rose-gold mb-2">500+</div>
                        <div class="text-gray-600">Happy Clients</div>
                    </div>
                    <div class="text-center p-6 bg-white rounded-xl shadow-md">
                        <div class="text-4xl font-bold text-rose-gold mb-2">15+</div>
                        <div class="text-gray-600">Expert Staff</div>
                    </div>
                </div>
            </div>
            <div class="relative" data-aos="fade-left">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Beauty Salon Interior" 
                         class="w-full h-[600px] object-cover">
                </div>
                <div class="absolute -bottom-6 -right-6 w-48 h-48 bg-rose-gold rounded-full opacity-20 blur-3xl"></div>
                <div class="absolute -top-6 -left-6 w-48 h-48 bg-soft-pink rounded-full opacity-20 blur-3xl"></div>
            </div>
        </div>
    </div>
</section>

<!-- Services Categories -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-rose-gold font-medium tracking-widest text-sm">OUR SERVICES</span>
            <h2 class="section-title mt-4">Discover Our Services</h2>
            <p class="section-subtitle mt-4">
                Indulge in our wide range of premium beauty treatments designed to make you look and feel your best
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($categories as $category)
            <div class="service-card group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="relative h-64 overflow-hidden">
                    @if($category->getFirstMediaUrl('category_image'))
                        <img src="{{ $category->getFirstMediaUrl('category_image') }}" 
                             alt="{{ $category->name }}" 
                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full gradient-pink flex items-center justify-center">
                            <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 3.5a1.5 1.5 0 013 0V4a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-.5a1.5 1.5 0 000 3h.5a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-.5a1.5 1.5 0 00-3 0v.5a1 1 0 01-1 1H6a1 1 0 01-1-1v-3a1 1 0 00-1-1h-.5a1.5 1.5 0 010-3H4a1 1 0 001-1V6a1 1 0 011-1h3a1 1 0 001-1v-.5z"/>
                            </svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <h3 class="text-2xl font-serif font-bold text-white mb-2">{{ $category->name }}</h3>
                        <div class="flex items-center text-white text-sm">
                            <span>{{ $category->services->count() }} Services</span>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ $category->description }}</p>
                    <a href="{{ route('services.category', $category->slug) }}" 
                       class="inline-flex items-center text-rose-gold hover:text-dusty-rose font-medium transition-colors group">
                        View Services
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
            <a href="{{ route('services.index') }}" class="btn-primary inline-flex items-center">
                View All Services
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Featured Services -->
@if($featuredServices->count() > 0)
<section class="py-20 bg-gradient-to-br from-soft-pink/10 to-rose-pink/10">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-rose-gold font-medium tracking-widest text-sm">POPULAR CHOICES</span>
            <h2 class="section-title mt-4">Featured Services</h2>
            <p class="section-subtitle mt-4">
                Our most loved and requested beauty treatments
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredServices as $service)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="relative h-56 overflow-hidden">
                    @if($service->getFirstMediaUrl('service_images'))
                        <img src="{{ $service->getFirstMediaUrl('service_images') }}" 
                             alt="{{ $service->name }}" 
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full gradient-pink"></div>
                    @endif
                    <div class="absolute top-4 right-4 bg-white px-4 py-2 rounded-full shadow-lg">
                        <span class="text-rose-gold font-bold">AED {{ number_format($service->price, 0) }}</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs text-gray-500 uppercase tracking-wider">{{ $service->category->name }}</span>
                        <span class="text-xs text-gray-500">{{ $service->duration }} min</span>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">{{ $service->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        {{ $service->short_description ?? strip_tags($service->description) }}
                    </p>
                    <div class="flex gap-3">
                        <a href="{{ route('services.show', $service->slug) }}" 
                           class="flex-1 text-center px-4 py-2 border-2 border-rose-gold text-rose-gold hover:bg-rose-gold hover:text-white rounded-full transition-all duration-300 font-medium text-sm">
                            Learn More
                        </a>
                        <a href="{{ route('booking.create') }}?service={{ $service->id }}" 
                           class="flex-1 text-center px-4 py-2 bg-rose-gold text-white hover:bg-dusty-rose rounded-full transition-all duration-300 font-medium text-sm">
                            Book Now
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Why Choose Us -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-rose-gold font-medium tracking-widest text-sm">WHY CHOOSE US</span>
            <h2 class="section-title mt-4">The Lady Class Difference</h2>
            <p class="section-subtitle mt-4">
                Experience unparalleled service and results that speak for themselves
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center p-8 rounded-2xl hover:bg-soft-pink/10 transition-all duration-300" data-aos="fade-up">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center transform hover:scale-110 transition-transform duration-300">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">Expert Professionals</h3>
                <p class="text-gray-600">Highly trained and certified beauty experts with years of experience</p>
            </div>

            <div class="text-center p-8 rounded-2xl hover:bg-soft-pink/10 transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center transform hover:scale-110 transition-transform duration-300">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">Premium Products</h3>
                <p class="text-gray-600">Only the finest international brands and products for your care</p>
            </div>

            <div class="text-center p-8 rounded-2xl hover:bg-soft-pink/10 transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center transform hover:scale-110 transition-transform duration-300">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">Flexible Hours</h3>
                <p class="text-gray-600">Open 7 days a week to accommodate your busy schedule</p>
            </div>

            <div class="text-center p-8 rounded-2xl hover:bg-soft-pink/10 transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full gradient-pink flex items-center justify-center transform hover:scale-110 transition-transform duration-300">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">Relaxing Ambiance</h3>
                <p class="text-gray-600">Luxurious and calming environment designed for your comfort</p>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Preview -->
@if($galleryImages->count() > 0)
<section class="py-20 bg-cream">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-rose-gold font-medium tracking-widest text-sm">OUR WORK</span>
            <h2 class="section-title mt-4">Beauty Transformations</h2>
            <p class="section-subtitle mt-4">
                Witness the artistry and excellence in every service we provide
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($galleryImages->take(8) as $gallery)
                @foreach($gallery->getMedia('gallery_images')->take(1) as $media)
                <div class="relative overflow-hidden rounded-xl aspect-square group" data-aos="fade-up" data-aos-delay="{{ $loop->parent->index * 50 }}">
                    <img src="{{ $media->getUrl() }}" 
                         alt="{{ $gallery->title }}" 
                         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                        <p class="text-white font-medium text-sm">{{ $gallery->title }}</p>
                    </div>
                </div>
                @endforeach
            @endforeach
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
            <a href="{{ route('gallery.index') }}" class="btn-primary inline-flex items-center">
                View Full Gallery
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Testimonials -->
@if($testimonials->count() > 0)
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-rose-gold font-medium tracking-widest text-sm">TESTIMONIALS</span>
            <h2 class="section-title mt-4">What Our Clients Say</h2>
            <p class="section-subtitle mt-4">
                Read the experiences of our valued clients
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($testimonials as $testimonial)
            <div class="bg-gradient-to-br from-soft-pink/10 to-rose-pink/10 rounded-2xl p-8 hover:shadow-xl transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="flex items-center mb-4">
                    @for($i = 0; $i < $testimonial->rating; $i++)
                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>
                <p class="text-gray-700 mb-6 leading-relaxed italic">"{{ $testimonial->content }}"</p>
                <div class="flex items-center">
                    @if($testimonial->getFirstMediaUrl('customer_photo'))
                    <img src="{{ $testimonial->getFirstMediaUrl('customer_photo') }}" 
                         alt="{{ $testimonial->customer_name }}" 
                         class="w-12 h-12 rounded-full object-cover mr-4">
                    @else
                    <div class="w-12 h-12 rounded-full gradient-pink flex items-center justify-center text-white font-bold mr-4">
                        {{ substr($testimonial->customer_name, 0, 1) }}
                    </div>
                    @endif
                    <div>
                        <h4 class="font-semibold text-gray-800">{{ $testimonial->customer_name }}</h4>
                        @if($testimonial->service)
                        <p class="text-sm text-gray-500">{{ $testimonial->service }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-20 gradient-pink relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-3xl mx-auto text-center text-white" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-serif font-bold mb-6">Ready to Experience Luxury?</h2>
            <p class="text-xl mb-8 text-white/95">
                Book your appointment today and let us pamper you with our exceptional beauty services. Your transformation begins here.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('booking.create') }}" class="bg-white text-rose-gold hover:bg-cream px-10 py-4 rounded-full font-medium transition-all duration-300 transform hover:scale-105 shadow-xl inline-flex items-center justify-center">
                    Book Your Appointment
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </a>
                <a href="https://wa.me/971582151872" target="_blank" class="bg-white/10 backdrop-blur-sm text-white hover:bg-white/20 px-10 py-4 rounded-full font-medium transition-all duration-300 border-2 border-white inline-flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                    </svg>
                    WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

@endsection