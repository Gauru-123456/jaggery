# Mithās - Pure Jaggery Co.

Heritage jaggery handcrafted in copper kettles by farmer families across the Deccan plateau. From cane to crystal, slow and honest.

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- MySQL/SQLite

### Installation Steps

1. **Clone the repository**
```bash
git clone <your-repo-url>
cd jaggery
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node dependencies**
```bash
npm install
```

4. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Database Setup**
```bash
# Update .env with your database credentials
php artisan migrate
```

6. **Build Assets**
```bash
npm run build
```

7. **Copy Images to Public**
```bash
# Windows
xcopy /E /I /Y resources\assets public\assets

# Linux/Mac
cp -r resources/assets/* public/assets/
```

8. **Start Development Server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 🛠️ Development

### Run Vite Dev Server
```bash
npm run dev
```

### Build for Production
```bash
npm run build
```

### Watch Mode
```bash
npm run dev
```

## 📁 Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   └── HomeController.php      # Main controller for all pages
│   └── Models/
│       └── Product.php              # Product data model
├── resources/
│   ├── css/
│   │   └── app.css                  # Tailwind CSS
│   ├── js/
│   │   ├── app.js                   # Main JS entry
│   │   └── bootstrap.js             # Axios setup
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php        # Main layout
│   │   ├── components/
│   │   │   ├── header.blade.php     # Site header
│   │   │   └── footer.blade.php     # Site footer
│   │   ├── home.blade.php           # Homepage
│   │   ├── shop.blade.php           # Shop page
│   │   ├── product.blade.php        # Product detail
│   │   ├── story.blade.php          # Our story
│   │   ├── recipes.blade.php        # Recipes
│   │   └── contact.blade.php        # Contact page
│   └── assets/                      # Images
├── routes/
│   └── web.php                      # All routes
└── public/
    └── assets/                      # Public images
```

## 🎨 Features

- ✅ **Fully Responsive Design** - Mobile-first approach
- ✅ **Dark Mode Support** - Automatic dark mode
- ✅ **Tailwind CSS 4.0** - Latest Tailwind with Vite
- ✅ **Laravel 11** - Modern PHP framework
- ✅ **Blade Templates** - Server-side rendering
- ✅ **Product Catalog** - 6 unique jaggery products
- ✅ **SEO Friendly** - Clean URLs and meta tags
- ✅ **Fast Loading** - Optimized assets with Vite

## 📄 Pages

1. **Home** (`/`) - Hero section, featured products, process
2. **Shop** (`/shop`) - All products grid
3. **Product Detail** (`/product/{slug}`) - Individual product page
4. **Our Story** (`/story`) - Brand story and values
5. **Recipes** (`/recipes`) - Recipe ideas with jaggery
6. **Contact** (`/contact`) - Contact form and info

## 🎯 Routes

```php
GET /                    -> Home page
GET /shop                -> Shop page
GET /product/{slug}      -> Product detail
GET /story               -> Our story
GET /recipes             -> Recipes
GET /contact             -> Contact
```

## 🛍️ Products

1. **The Disc** - Classic hand-poured rounds
2. **The Powder** - Stone-ground fine powder
3. **The Cubes** - Single-serve cubes
4. **The Shards** - Cooking pieces
5. **Ginger Jaggery** - Infused with ginger
6. **Date-Palm Reserve** - Limited edition

## 🎨 Design System

### Colors
- Primary: `#f53003` (Red)
- Background Light: `#FDFDFC`
- Background Dark: `#0a0a0a`
- Text Light: `#1b1b18`
- Text Dark: `#EDEDEC`

### Typography
- Font: Instrument Sans
- Display: Large headings
- Body: 16px base

## 📦 Tech Stack

- **Backend**: Laravel 11
- **Frontend**: Blade Templates
- **Styling**: Tailwind CSS 4.0
- **Build Tool**: Vite 7
- **JavaScript**: Vanilla JS (minimal)
- **Package Manager**: npm

## 🔧 Configuration

### Tailwind CSS
Configured in `resources/css/app.css` with custom theme variables.

### Vite
Configured in `vite.config.js` with Laravel plugin and Tailwind.

## 📝 Notes

- All product data is currently in `app/Models/Product.php` as static data
- Images are stored in `public/assets/`
- No database required for products (can be migrated to DB later)
- Mobile menu uses vanilla JavaScript
- Dark mode uses Tailwind's built-in dark mode

## 🚀 Deployment

1. Build assets: `npm run build`
2. Optimize autoloader: `composer install --optimize-autoloader --no-dev`
3. Cache config: `php artisan config:cache`
4. Cache routes: `php artisan route:cache`
5. Cache views: `php artisan view:cache`

## 📄 License

This project is proprietary software.

## 👨‍💻 Author

Mithās Jaggery Co.

---

**Made with ❤️ and jaggery**
