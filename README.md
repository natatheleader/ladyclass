# Lady Class Beauty Lounge - Website

A complete Laravel-based beauty salon website with admin panel, booking system, and WhatsApp integration.

## 🌟 Features

- ✅ Beautiful responsive design with Tailwind CSS v4
- ✅ Admin panel with Filament 4.2.3
- ✅ Complete booking system with email notifications
- ✅ WhatsApp integration for customer communication
- ✅ Service management with categories
- ✅ Staff management
- ✅ Gallery with image uploads
- ✅ Customer testimonials
- ✅ SEO optimized with meta tags
- ✅ Mobile-friendly design

## 🛠️ Tech Stack

- **Backend**: Laravel 11
- **Admin Panel**: Filament 4.2.3
- **Frontend**: Blade Templates, Tailwind CSS v4
- **Database**: MySQL
- **Media Library**: Spatie Media Library
- **Email**: Laravel Mail
- **Animations**: AOS (Animate On Scroll)

## 📋 Requirements

- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL

## 🚀 Installation

1. Clone the repository:
```bash
git clone https://github.com/YOUR_USERNAME/lady-class-beauty-lounge.git
cd lady-class-beauty-lounge
```

2. Install dependencies:
```bash
composer install
npm install
```

3. Create environment file:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Configure database in `.env`:
```env
DB_DATABASE=lady_class
DB_USERNAME=root
DB_PASSWORD=
```

6. Run migrations and seed data:
```bash
php artisan migrate --seed
```

7. Link storage:
```bash
php artisan storage:link
```

8. Build assets:
```bash
npm run build
```

9. Start development server:
```bash
php artisan serve
```

10. Access admin panel:
```
URL: http://localhost:8000/admin
Email: admin@ladyclass.ae
Password: password
```

## 📧 Email Configuration

Update `.env` with your email settings:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@ladyclass.ae
MAIL_FROM_NAME="Lady Class Beauty Lounge"
```

## 📱 WhatsApp Integration

WhatsApp integration uses simple web links. Update phone number in:
- `.env` (if needed)
- `app/Services/WhatsAppService.php`

## 📦 Database Seeder

The seeder creates:
- 5 Service Categories
- 6 Sample Services
- 3 Staff Members
- 3 Testimonials
- 3 Gallery Items

## 🎨 Customization

### Colors
Edit `tailwind.config.js` to change color scheme:
```js
colors: {
    'soft-pink': '#FFB6C1',
    'rose-pink': '#FFC0CB',
    'dusty-rose': '#C08B96',
    'rose-gold': '#B76E79',
    'cream': '#FAF0E6',
}
```

### Contact Information
Update in:
- `resources/views/layouts/header.blade.php`
- `resources/views/layouts/footer.blade.php`
- `.env`

## 📝 License

This project is proprietary and confidential.

## 👨‍💻 Developer

Developed by **Redemption Studio**
- Website: https://redemptionstudio.com
- Location: Dubai, UAE

## 📞 Support

For support, contact: info@redemptionstudio.com