@extends('layouts.app')

@section('title', 'Gallery - Lady Class Beauty Lounge Dubai')
@section('description', 'Browse our gallery showcasing beautiful transformations and our luxury salon ambiance.')

@section('content')

<!-- Gallery Header -->
<section class="relative py-20 gradient-pink text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
    </div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-serif font-bold mb-4">Our Gallery</h1>
            <p class="text-xl text-white/90">
                Witness our artistry and the beautiful transformations we create every day
            </p>
        </div>
    </div>
</section>

<!-- Category Filter -->
<section class="py-8 bg-white border-b sticky top-[120px] z-40">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('gallery.index') }}" 
               class="px-6 py-2 rounded-full {{ !request('category') ? 'bg-rose-gold text-white' : 'bg-gray-100 text-gray-700 hover:bg-soft-pink hover:text-white' }} transition-all duration-300 font-medium">
                All
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('gallery.index', ['category' => $cat]) }}" 
               class="px-6 py-2 rounded-full {{ request('category') == $cat ? 'bg-rose-gold text-white' : 'bg-gray-100 text-gray-700 hover:bg-soft-pink hover:text-white' }} transition-all duration-300 font-medium">
                {{ $cat }}
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-20 bg-gradient-to-b from-cream to-white">
    <div class="container mx-auto px-4">
        @if($gallery->count() > 0)
        <div class="columns-1 md:columns-2 lg:columns-3 xl:columns-4 gap-4 space-y-4">
            @foreach($gallery as $item)
                @foreach($item->getMedia('gallery_images') as $media)
                <div class="break-inside-avoid relative group cursor-pointer" data-aos="fade-up" data-aos-delay="{{ $loop->parent->index * 50 }}">
                    <div class="relative overflow-hidden rounded-2xl shadow-lg">
                        <img src="{{ $media->getUrl() }}" 
                             alt="{{ $item->title }}" 
                             class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                            <h3 class="text-white font-serif font-bold text-lg mb-2">{{ $item->title }}</h3>
                            @if($item->category)
                            <span class="inline-block px-3 py-1 bg-rose-gold rounded-full text-white text-xs font-medium w-fit">
                                {{ $item->category }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $gallery->links() }}
        </div>
        @else
        <div class="text-center py-20">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-2xl font-serif font-bold text-gray-800 mb-2">No Images Yet</h3>
            <p class="text-gray-600">We're working on adding beautiful gallery images. Check back soon!</p>
        </div>
        @endif
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto bg-gradient-to-br from-soft-pink/20 to-rose-pink/20 rounded-3xl p-12 text-center" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-gray-800 mb-4">Ready to Be Part of Our Gallery?</h2>
            <p class="text-gray-600 text-lg mb-8">Book your appointment and experience the transformation yourself</p>
            <a href="{{ route('booking.create') }}" class="btn-primary inline-flex items-center text-lg">
                Book Now
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

@endsection