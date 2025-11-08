# Quick Start Guide

## 🎉 Your Laravel + Livewire + Flux UI Starter Kit is Ready!

The application is currently running at: **http://127.0.0.1:8000**

## 📋 What You Have

### ✅ Installed Components
- **Laravel 11.x** - Latest version
- **Laravel Breeze** - Full authentication system
- **Livewire 3.x** - Reactive components
- **Livewire Volt** - Functional components
- **Flux UI 2.x** - Beautiful UI component library
- **Tailwind CSS** - Utility-first styling
- **Dark Mode** - Built-in support

### 🎨 Available Pages
1. **Home** (`/`) - Welcome page
2. **Login** (`/login`) - User authentication
3. **Register** (`/register`) - New user registration
4. **Dashboard** (`/dashboard`) - Main dashboard with:
   - Interactive Volt counter component
   - Stats cards using Flux UI
   - Quick navigation buttons
5. **Flux Demo** (`/flux-demo`) - Comprehensive showcase of all Flux UI components
6. **Profile** (`/profile`) - User profile management

## 🚀 Getting Started

### 1. Register a New User
1. Visit http://127.0.0.1:8000/register
2. Fill in your details
3. Click "Register"

### 2. Explore the Dashboard
After logging in, you'll see:
- Welcome message
- Interactive counter (Volt component)
- Quick stats cards
- Navigation to Flux Demo

### 3. View Flux UI Components
Click "View Flux UI Demo" or navigate to `/flux-demo` to see:
- Buttons (7 variants)
- Input fields (text, email, password, textarea)
- Select dropdowns
- Checkboxes & radio buttons
- Badges (5 colors)
- Cards
- Modals
- Alerts (4 types)
- Separators
- Loading states

## 🛠️ Development Commands

```bash
# Start the server (if not running)
php artisan serve

# Watch for file changes (in a new terminal)
npm run dev

# Build for production
npm run build

# Run tests
php artisan test

# Create new Livewire component
php artisan make:livewire ComponentName

# Create new Volt component
php artisan make:volt component-name

# Publish Flux component for customization
php artisan flux:publish
```

## 📁 Key Files

### Routes
- `routes/web.php` - All web routes

### Livewire Components
- `app/Livewire/FluxDemo.php` - Demo component class
- `resources/views/livewire/flux-demo.blade.php` - Demo view
- `resources/views/livewire/counter.blade.php` - Volt counter component

### Views
- `resources/views/dashboard.blade.php` - Dashboard page
- `resources/views/layouts/app.blade.php` - Main layout
- `resources/views/livewire/layout/navigation.blade.php` - Navigation menu

### Configuration
- `tailwind.config.js` - Tailwind CSS configuration
- `vite.config.js` - Build tool configuration
- `.env` - Environment variables

## 🎨 Customization Tips

### Change Colors
Edit `tailwind.config.js`:
```javascript
theme: {
    extend: {
        colors: {
            primary: '#your-color',
        }
    }
}
```

### Customize Flux Components
```bash
php artisan flux:publish
```
Select a component to publish it to `resources/views/flux/` for customization.

### Add New Pages
1. Create a Livewire component:
   ```bash
   php artisan make:livewire MyPage
   ```

2. Add a route in `routes/web.php`:
   ```php
   Route::get('my-page', App\Livewire\MyPage::class)
       ->middleware(['auth'])
       ->name('my-page');
   ```

3. Add navigation link in `resources/views/livewire/layout/navigation.blade.php`

## 📚 Using Flux UI Components

### Basic Examples

**Button:**
```blade
<flux:button variant="primary">Click Me</flux:button>
```

**Input:**
```blade
<flux:input wire:model="name" label="Name" />
```

**Card:**
```blade
<flux:card>
    <flux:heading>Title</flux:heading>
    <flux:text>Content here</flux:text>
</flux:card>
```

**Modal:**
```blade
<flux:button wire:click="$set('showModal', true)">Open</flux:button>

<flux:modal wire:model="showModal" name="my-modal">
    <flux:heading>Modal Title</flux:heading>
    <flux:text>Modal content</flux:text>
</flux:modal>
```

## 🔐 Authentication Features

All authentication features are pre-configured:
- ✅ Registration with validation
- ✅ Login with "Remember Me"
- ✅ Password reset via email
- ✅ Email verification
- ✅ Profile editing
- ✅ Password change
- ✅ Account deletion

## 🌙 Dark Mode

Dark mode is enabled by default and follows system preferences. All Flux UI components support dark mode out of the box.

## 📖 Documentation

- **Full Guide**: See `FLUX_STARTER_KIT.md` for detailed documentation
- **Laravel**: https://laravel.com/docs
- **Livewire**: https://livewire.laravel.com/docs
- **Flux UI**: https://fluxui.dev/
- **Tailwind CSS**: https://tailwindcss.com/docs

## 🎯 Next Steps

1. ✅ Explore the Flux Demo page
2. ✅ Try the interactive counter
3. ✅ Customize the dashboard
4. ✅ Create your first Livewire component
5. ✅ Build your application features

## 💡 Pro Tips

- Use `wire:model` for two-way data binding
- Use `wire:click` for event handling
- Use `wire:loading` for loading states
- Combine Flux UI components with Tailwind classes
- Use Volt for simple, functional components
- Use class-based Livewire for complex logic

## 🐛 Troubleshooting

**Assets not loading?**
```bash
npm run build
php artisan config:clear
```

**Database errors?**
```bash
php artisan migrate:fresh
```

**Cache issues?**
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```

---

**Happy Coding! 🚀**

For questions or issues, refer to the official documentation or the detailed `FLUX_STARTER_KIT.md` guide.
