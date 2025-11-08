# Laravel Livewire + Flux UI Starter Kit

This is a complete Laravel starter kit featuring **Laravel Livewire** and the **Flux UI** component library, built according to official Laravel documentation.

## 🚀 What's Included

### Core Stack
- **Laravel 11.x** - Latest Laravel framework
- **Laravel Breeze** - Authentication scaffolding
- **Livewire 3.x** - Dynamic, reactive frontend using PHP
- **Flux UI 2.x** - Beautiful, modern UI component library
- **Tailwind CSS** - Utility-first CSS framework
- **Alpine.js** - Lightweight JavaScript framework
- **Vite** - Modern build tool

### Features Included

#### Authentication System
- ✅ User Registration
- ✅ User Login
- ✅ Password Reset
- ✅ Email Verification
- ✅ Profile Management
- ✅ Dark Mode Support

#### Flux UI Components Demo
A comprehensive demo page (`/flux-demo`) showcasing all major Flux UI components:

1. **Buttons** - Multiple variants (primary, danger, ghost) and sizes
2. **Input Fields** - Text inputs, email, password, textarea
3. **Select Dropdowns** - Country selector with options
4. **Checkboxes & Radio Buttons** - Form controls
5. **Badges** - Color-coded status indicators
6. **Cards** - Content containers with headings and text
7. **Modals** - Dialog boxes with Livewire integration
8. **Alerts** - Success, error, warning, and info messages
9. **Separators** - Visual dividers
10. **Loading States** - Wire:loading integration

## 📦 Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- SQLite (default) or MySQL/PostgreSQL

### Setup Steps

1. **Navigate to the project directory:**
   ```bash
   cd flux-livewire-app
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install Node dependencies:**
   ```bash
   npm install
   ```

4. **Configure environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Set up database:**
   The project uses SQLite by default. The database file is already created at `database/database.sqlite`.
   
   If you want to use MySQL/PostgreSQL, update your `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations:**
   ```bash
   php artisan migrate
   ```

7. **Build assets:**
   ```bash
   npm run build
   ```
   
   Or for development with hot reload:
   ```bash
   npm run dev
   ```

8. **Start the development server:**
   ```bash
   php artisan serve
   ```

9. **Access the application:**
   Open your browser and visit: `http://localhost:8000`

## 🎨 Using Flux UI Components

Flux UI components are used with the `flux:` prefix in Blade templates:

```blade
<!-- Button -->
<flux:button variant="primary">Click Me</flux:button>

<!-- Input -->
<flux:input wire:model="name" label="Name" placeholder="Enter your name" />

<!-- Card -->
<flux:card>
    <flux:heading>Card Title</flux:heading>
    <flux:text>Card content goes here</flux:text>
</flux:card>

<!-- Modal -->
<flux:modal wire:model="showModal" name="my-modal">
    <flux:heading>Modal Title</flux:heading>
    <flux:text>Modal content</flux:text>
</flux:modal>
```

## 🔧 Project Structure

```
flux-livewire-app/
├── app/
│   ├── Livewire/          # Livewire components
│   │   ├── FluxDemo.php   # Demo component
│   │   ├── Actions/       # Livewire actions
│   │   └── Forms/         # Form components
│   └── ...
├── resources/
│   ├── views/
│   │   ├── livewire/      # Livewire views
│   │   ├── flux/          # Published Flux components
│   │   ├── layouts/       # Layout templates
│   │   └── components/    # Blade components
│   ├── css/
│   │   └── app.css        # Tailwind CSS
│   └── js/
│       └── app.js         # Alpine.js & Livewire
├── routes/
│   └── web.php            # Web routes
└── ...
```

## 🌐 Available Routes

- `/` - Welcome page
- `/register` - User registration
- `/login` - User login
- `/dashboard` - User dashboard (requires auth)
- `/profile` - User profile (requires auth)
- `/flux-demo` - Flux UI components demo (requires auth)

## 📚 Documentation Links

- [Laravel Documentation](https://laravel.com/docs)
- [Livewire Documentation](https://livewire.laravel.com/docs)
- [Flux UI Documentation](https://fluxui.dev/)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Laravel Breeze Documentation](https://laravel.com/docs/starter-kits#breeze)

## 🎯 Next Steps

1. **Customize the theme** - Modify `tailwind.config.js` to match your brand
2. **Add more components** - Create new Livewire components with `php artisan make:livewire ComponentName`
3. **Publish Flux components** - Customize Flux components with `php artisan flux:publish`
4. **Build your features** - Use the authentication system and Flux UI to build your application

## 🔐 Default User

After running migrations, you can register a new user through the `/register` page.

## 🛠️ Development Commands

```bash
# Start development server
php artisan serve

# Watch and compile assets
npm run dev

# Build for production
npm run build

# Run tests
php artisan test

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Create new Livewire component
php artisan make:livewire ComponentName

# Publish Flux component for customization
php artisan flux:publish
```

## 🎨 Customization

### Tailwind Configuration
Edit `tailwind.config.js` to customize colors, fonts, and other design tokens.

### Flux Components
Publish and customize Flux components:
```bash
php artisan flux:publish
```

This will prompt you to select which component to publish to `resources/views/flux/`.

### Dark Mode
Dark mode is enabled by default. Toggle it using the system preference or add a manual toggle.

## 📝 License

This starter kit is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

Feel free to submit issues and enhancement requests!

## 📧 Support

For questions about:
- **Laravel**: Check [Laravel Documentation](https://laravel.com/docs)
- **Livewire**: Check [Livewire Documentation](https://livewire.laravel.com/docs)
- **Flux UI**: Check [Flux UI Documentation](https://fluxui.dev/)

---

**Built with ❤️ using Laravel, Livewire, and Flux UI**
