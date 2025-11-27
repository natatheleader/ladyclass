<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Gallery;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\JsonLd;

class HomeController extends Controller
{
    public function index()
    {
        // SEO Configuration
        SEOMeta::setTitle('Lady Class Beauty Lounge - Dubai Premier Beauty Salon');
        SEOMeta::setDescription('Experience luxury beauty services in Dubai. Hair, Nails, Skin, Facial treatments, Massage, and Semi-Permanent Makeup at Lady Class Beauty Lounge.');
        SEOMeta::setKeywords(['beauty salon dubai', 'hair salon dubai', 'nail salon dubai', 'facial dubai', 'massage dubai', 'beauty lounge dubai', 'semi permanent makeup dubai']);
        SEOMeta::setCanonical(url('/'));
        SEOMeta::addMeta('robots', 'index,follow');
        
        OpenGraph::setTitle('Lady Class Beauty Lounge - Dubai Premier Beauty Salon');
        OpenGraph::setDescription('Experience luxury beauty services in Dubai. Professional hair, nails, facials, massage, and semi-permanent makeup services.');
        OpenGraph::setUrl(url('/'));
        OpenGraph::setType('website');
        OpenGraph::setSiteName('Lady Class Beauty Lounge');
        
        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle('Lady Class Beauty Lounge - Dubai Premier Beauty Salon');
        TwitterCard::setDescription('Experience luxury beauty services in Dubai.');
        
        // JSON-LD Schema
        JsonLd::setTitle('Lady Class Beauty Lounge');
        JsonLd::setDescription('Dubai\'s premier beauty destination offering hair, nails, facial treatments, massage, and semi-permanent makeup services.');
        JsonLd::setType('BeautySalon');
        JsonLd::addValue('priceRange', '$$');
        JsonLd::addValue('telephone', '+971582151872');
        JsonLd::addValue('email', 'info@ladyclass.ae');
        JsonLd::addValue('address', [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Dubai',
            'addressCountry' => 'AE'
        ]);
        
        // Data
        $categories = ServiceCategory::where('is_active', true)
            ->withCount('services')
            ->orderBy('order', 'asc')
            ->get();
        
        $featuredServices = Service::where('is_featured', true)
            ->where('is_active', true)
            ->with('category')
            ->orderBy('order', 'asc')
            ->limit(6)
            ->get();
        
        $testimonials = Testimonial::where('is_featured', true)
            ->where('is_active', true)
            ->limit(6)
            ->get();
        
        $galleryImages = Gallery::where('is_featured', true)
            ->orderBy('order', 'asc')
            ->limit(8)
            ->get();
        
        return view('home', compact('categories', 'featuredServices', 'testimonials', 'galleryImages'));
    }
}