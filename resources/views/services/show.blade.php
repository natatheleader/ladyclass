@extends('layouts.app')

@section('title', $service->name . ' - Lady Class Beauty Lounge Dubai')
@section('description', strip_tags($service->description))

@section('content')

<!-- Service Header -->
<section class="relative pt-32 pb-12 bg-gradient-to-br from-soft-pink/20 to-rose-pink/20">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <nav class="flex mb-6 text-sm" data-aos="fade-down">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-rose-gold transition">Home</a>
                <span class="mx-2 text-gray-400">/</span>
                <a href="{{ route('services.index') }}" class="text-gray-500 hover:text-rose-gold transition">Services</a>
                <span class="mx-2 text-gray-400">/</span>
                <a href="{{ route('services.category', $service->category->slug) }}" class="text-gray-500 hover:text-rose-gold transition">{{ $service->category->name }}</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-rose-gold">{{ $service->name }}</span>
            </nav>
            <div class="text-center" data-aos="fade-up">
                <span class="inline-block px-4 py-1 bg-rose-gold/10 text-rose-gold rounded-full text-sm font-medium mb-4">
                    {{ $service->category->name }}
                </span>
                <h1 class="text-4xl md:text-5xl font-serif font-bold text-gray-800 mb-4">{{ $service->name }}</h1>
                <div class="flex items-center justify-center gap-6 text-gray-600">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-rose-gold mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        {{ $service->duration }} minutes
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-rose-gold mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                        </svg>
                        AED {{ number_format($service->price, 2) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Service Content -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Images -->
                    @if($service->getMedia('service_images')->count() > 0)
                    <div class="mb-12" data-aos="fade-up">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($service->getMedia('service_images')->take(4) as $media)
                            <div class="relative rounded-xl overflow-hidden {{ $loop->first ? 'md:col-span-2' : '' }} {{ $loop->first ? 'h-96' : 'h-64' }}">
                                <img src="{{ $media->getUrl() }}" 
                                     alt="{{ $service->name }}" 
                                     class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Description -->
                    <div class="prose prose-lg max-w-none mb-12" data-aos="fade-up">
                        <h2 class="text-3xl font-serif font-bold text-gray-800 mb-6">About This Service</h2>
                        <div class="text-gray-600 leading-relaxed">
                            {!! $service->description !!}
                        </div>
                    </div>

                    <!-- Benefits -->
                    <div class="bg-gradient-to-br from-soft-pink/10 to-rose-pink/10 rounded-2xl p-8 mb-12" data-aos="fade-up">
                        <h3 class="text-2xl font-serif font-bold text-gray-800 mb-6">Service Benefits</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-rose-gold mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-700">Professional and experienced beauty experts</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-rose-gold mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-700">Premium quality products and equipment</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-rose-gold mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-700">Personalized treatment tailored to your needs</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-rose-gold mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-700">Relaxing and luxurious environment</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-rose-gold mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-700">Long-lasting and visible results</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24">
                        <!-- Booking Card -->
                        <div class="bg-white rounded-2xl shadow-xl p-8 mb-6" data-aos="fade-left">
                            <div class="text-center mb-6">
                                <div class="text-4xl font-bold text-rose-gold mb-2">AED {{ number_format($service->price, 0) }}</div>
                                <div class="text-gray-500 text-sm">{{ $service->duration }} minutes</div>
                            </div>
                            <a href="{{ route('booking.create') }}?service={{ $service->id }}" 
                               class="btn-primary w-full text-center block mb-4">
                                Book This Service
                            </a>
                            <a href="https://wa.me/971582151872?text=Hi, I'm interested in {{ $service->name }}" 
                               target="_blank"
                               class="btn-secondary w-full text-center block">
                                WhatsApp Inquiry
                            </a>
                        </div>

                        <!-- Quick Info -->
                        <div class="bg-gradient-to-br from-soft-pink/10 to-rose-pink/10 rounded-2xl p-6" data-aos="fade-left" data-aos-delay="100">
                            <h4 class="font-serif font-bold text-gray-800 mb-4">Quick Information</h4>
                            <ul class="space-y-3 text-sm">
                                <li class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 text-rose-gold mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    Duration: {{ $service->duration }} min
                                </li>
                                <li class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 text-rose-gold mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                    Available 7 days a week
                                </li>
                                <li class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 text-rose-gold mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Expert Professionals
                                </li>
                                <li class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 text-rose-gold mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Premium Products
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Services -->
@if($relatedServices->count() > 0)
<section class="py-20 bg-cream">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-gray-800 mb-4">You Might Also Like</h2>
            <p class="text-gray-600">Explore more services from {{ $service->category->name }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            @foreach($relatedServices as $related)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="relative h-48 overflow-hidden">
                    @if($related->getFirstMediaUrl('service_images'))
                        <img src="{{ $related->getFirstMediaUrl('service_images') }}" 
                             alt="{{ $related->name }}" 
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full gradient-pink"></div>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-serif font-bold text-gray-800 mb-2">{{ $related->name }}</h3>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-rose-gold font-bold">AED {{ number_format($related->price, 0) }}</span>
                        <span class="text-gray-500 text-sm">{{ $related->duration }} min</span>
                    </div>
                    <a href="{{ route('services.show', $related->slug) }}" 
                       class="btn-primary w-full text-center block text-sm">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection