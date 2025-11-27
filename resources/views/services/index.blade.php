@extends('layouts.app')

@section('title', 'Our Services - Lady Class Beauty Lounge Dubai')
@section('description', 'Explore our comprehensive range of beauty services including hair treatments, nails, facials, massage, and semi-permanent makeup in Dubai.')

@section('content')

<!-- Page Header -->
<section class="relative py-20 bg-gradient-to-br from-soft-pink/20 to-rose-pink/20">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-rose-gold font-medium tracking-widest text-sm">OUR SERVICES</span>
            <h1 class="section-title mt-4">Premium Beauty Services</h1>
            <p class="section-subtitle mt-4">
                Discover our complete range of luxury beauty treatments designed to enhance your natural radiance and boost your confidence
            </p>
        </div>
    </div>
</section>

<!-- Services by Category -->
@foreach($categories as $category)
<section class="py-20 {{ $loop->even ? 'bg-cream' : 'bg-white' }}">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-12 items-center mb-12">
            <!-- Category Image -->
            <div class="lg:w-1/3" data-aos="fade-right">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    @if($category->getFirstMediaUrl('category_image'))
                        <img src="{{ $category->getFirstMediaUrl('category_image') }}" 
                             alt="{{ $category->name }}" 
                             class="w-full h-80 object-cover">
                    @else
                        <div class="w-full h-80 gradient-pink flex items-center justify-center">
                            <svg class="w-24 h-24 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 3.5a1.5 1.5 0 013 0V4a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-.5a1.5 1.5 0 000 3h.5a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-.5a1.5 1.5 0 00-3 0v.5a1 1 0 01-1 1H6a1 1 0 01-1-1v-3a1 1 0 00-1-1h-.5a1.5 1.5 0 010-3H4a1 1 0 001-1V6a1 1 0 011-1h3a1 1 0 001-1v-.5z"/>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Category Info -->
            <div class="lg:w-2/3" data-aos="fade-left">
                <h2 class="text-4xl font-serif font-bold text-gray-800 mb-4">{{ $category->name }}</h2>
                <div class="w-20 h-1 bg-rose-gold mb-6"></div>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    {{ $category->description }}
                </p>
                <div class="flex items-center text-rose-gold">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">{{ $category->services->count() }} Services Available</span>
                </div>
            </div>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($category->services as $service)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="relative h-56 overflow-hidden">
                    @if($service->getFirstMediaUrl('service_images'))
                        <img src="{{ $service->getFirstMediaUrl('service_images') }}" 
                             alt="{{ $service->name }}" 
                             class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full gradient-pink"></div>
                    @endif
                    <div class="absolute top-4 right-4 bg-white px-4 py-2 rounded-full shadow-lg">
                        <span class="text-rose-gold font-bold">AED {{ number_format($service->price, 0) }}</span>
                    </div>
                    @if($service->is_featured)
                    <div class="absolute top-4 left-4 bg-rose-gold px-3 py-1 rounded-full shadow-lg">
                        <span class="text-white text-xs font-bold">POPULAR</span>
                    </div>
                    @endif
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs text-gray-500">{{ $service->duration }} minutes</span>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">{{ $service->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        {{ $service->short_description ?? strip_tags($service->description) }}
                    </p>
                    <div class="flex gap-3">
                        <a href="{{ route('services.show', $service->slug) }}" 
                           class="flex-1 text-center px-4 py-2 border-2 border-rose-gold text-rose-gold hover:bg-rose-gold hover:text-white rounded-full transition-all duration-300 font-medium text-sm">
                            Details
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
@endforeach

<!-- CTA Section -->
<section class="py-20 gradient-pink relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-3xl mx-auto text-center text-white" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-serif font-bold mb-6">Can't Find What You're Looking For?</h2>
            <p class="text-xl mb-8 text-white/95">
                Contact us directly and our team will be happy to create a personalized treatment plan just for you.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}" class="bg-white text-rose-gold hover:bg-cream px-10 py-4 rounded-full font-medium transition-all duration-300 transform hover:scale-105 shadow-xl">
                    Contact Us
                </a>
                <a href="https://wa.me/971582151872" target="_blank" class="bg-white/10 backdrop-blur-sm text-white hover:bg-white/20 px-10 py-4 rounded-full font-medium transition-all duration-300 border-2 border-white">
                    WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

@endsection