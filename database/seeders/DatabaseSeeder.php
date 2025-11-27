<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Staff;
use App\Models\Testimonial;
use App\Models\Gallery;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Service Categories
        $categories = [
            [
                'name' => 'Hair Services',
                'slug' => 'hair-services',
                'description' => 'Professional hair coloring, cutting, styling, and treatments',
                'icon' => 'scissors',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Nail Services',
                'slug' => 'nail-services',
                'description' => 'Manicures, pedicures, nail art, and gel polish',
                'icon' => 'hand',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Facial Treatments',
                'slug' => 'facial-treatments',
                'description' => 'Hydra facials, deep cleansing, and skin rejuvenation',
                'icon' => 'sparkles',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Massage Therapy',
                'slug' => 'massage-therapy',
                'description' => 'Relaxing and therapeutic massage services',
                'icon' => 'heart',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Semi-Permanent Makeup',
                'slug' => 'semi-permanent-makeup',
                'description' => 'Microblading, lip blushing, and permanent makeup',
                'icon' => 'eye',
                'order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            ServiceCategory::create($categoryData);
        }

        // Create Services
        $services = [
            // Hair Services
            [
                'service_category_id' => 1,
                'name' => 'Hair Color & Highlights',
                'slug' => 'hair-color-highlights',
                'description' => 'Transform your look with our professional hair coloring services. We use premium products for vibrant, long-lasting color.',
                'short_description' => 'Professional hair coloring and highlighting',
                'price' => 350.00,
                'duration' => 120,
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'service_category_id' => 1,
                'name' => 'Keratin Treatment',
                'slug' => 'keratin-treatment',
                'description' => 'Smooth, frizz-free hair with our keratin treatment. Perfect for all hair types.',
                'short_description' => 'Smoothing keratin treatment',
                'price' => 450.00,
                'duration' => 180,
                'is_featured' => true,
                'is_active' => true,
                'order' => 2,
            ],
            // Nail Services
            [
                'service_category_id' => 2,
                'name' => 'Gel Manicure',
                'slug' => 'gel-manicure',
                'description' => 'Long-lasting gel manicure with a wide selection of colors.',
                'short_description' => 'Professional gel manicure',
                'price' => 120.00,
                'duration' => 60,
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'service_category_id' => 2,
                'name' => 'Spa Pedicure',
                'slug' => 'spa-pedicure',
                'description' => 'Relaxing spa pedicure with exfoliation and massage.',
                'short_description' => 'Luxurious spa pedicure',
                'price' => 150.00,
                'duration' => 75,
                'is_featured' => false,
                'is_active' => true,
                'order' => 2,
            ],
            // Facial Treatments
            [
                'service_category_id' => 3,
                'name' => 'Hydra Facial',
                'slug' => 'hydra-facial',
                'description' => 'Deep cleansing and hydrating facial treatment for glowing skin.',
                'short_description' => 'Hydrating facial treatment',
                'price' => 300.00,
                'duration' => 90,
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
            ],
            // Massage
            [
                'service_category_id' => 4,
                'name' => 'Swedish Massage',
                'slug' => 'swedish-massage',
                'description' => 'Relaxing full-body massage to relieve tension and stress.',
                'short_description' => 'Full body relaxation massage',
                'price' => 250.00,
                'duration' => 60,
                'is_featured' => false,
                'is_active' => true,
                'order' => 1,
            ],
        ];

        foreach ($services as $serviceData) {
            Service::create($serviceData);
        }

        // Create Staff Members
        $staff = [
            [
                'name' => 'Sarah Ahmed',
                'position' => 'Senior Hair Stylist',
                'specialty' => 'Hair Coloring & Styling',
                'bio' => 'With over 10 years of experience, Sarah specializes in creative hair coloring and modern styling.',
                'phone' => '+971 50 123 4567',
                'email' => 'sarah@ladyclass.ae',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Maria Silva',
                'position' => 'Nail Technician',
                'specialty' => 'Nail Art & Design',
                'bio' => 'Maria is a certified nail technician with expertise in gel nails and intricate nail art designs.',
                'phone' => '+971 50 234 5678',
                'email' => 'maria@ladyclass.ae',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Layla Hassan',
                'position' => 'Facial Specialist',
                'specialty' => 'Skincare & Facials',
                'bio' => 'Layla is passionate about skincare and specializes in hydra facials and anti-aging treatments.',
                'phone' => '+971 50 345 6789',
                'email' => 'layla@ladyclass.ae',
                'is_active' => true,
                'order' => 3,
            ],
        ];

        foreach ($staff as $staffData) {
            Staff::create($staffData);
        }

        // Create Testimonials
        $testimonials = [
            [
                'customer_name' => 'Amira Al Mansouri',
                'content' => 'Absolutely love the service at Lady Class! The staff is professional and the results are always amazing. My go-to salon in Dubai.',
                'rating' => 5,
                'service' => 'Hair Color & Highlights',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'customer_name' => 'Fatima Khan',
                'content' => 'Best facial treatment I\'ve ever had! My skin is glowing and feels so refreshed. Highly recommend the hydra facial.',
                'rating' => 5,
                'service' => 'Hydra Facial',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'customer_name' => 'Noura Abdullah',
                'content' => 'The gel manicure lasted for 3 weeks without chipping! Amazing quality and beautiful salon ambiance.',
                'rating' => 5,
                'service' => 'Gel Manicure',
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonialData) {
            Testimonial::create($testimonialData);
        }

        // Create Gallery Items
        $galleryItems = [
            [
                'title' => 'Hair Transformation',
                'description' => 'Beautiful balayage transformation',
                'category' => 'Hair',
                'is_featured' => true,
                'order' => 1,
            ],
            [
                'title' => 'Nail Art Design',
                'description' => 'Elegant nail art',
                'category' => 'Nails',
                'is_featured' => true,
                'order' => 2,
            ],
            [
                'title' => 'Facial Treatment',
                'description' => 'Glowing skin after hydra facial',
                'category' => 'Facial',
                'is_featured' => true,
                'order' => 3,
            ],
        ];

        foreach ($galleryItems as $galleryData) {
            Gallery::create($galleryData);
        }

        $this->command->info('Sample data created successfully!');
    }
}