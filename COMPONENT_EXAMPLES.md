# Flux UI Component Examples

This guide provides copy-paste examples for all Flux UI components included in this starter kit.

## 🎨 Buttons

### Basic Buttons
```blade
<flux:button>Default Button</flux:button>
<flux:button variant="primary">Primary Button</flux:button>
<flux:button variant="danger">Danger Button</flux:button>
<flux:button variant="ghost">Ghost Button</flux:button>
```

### Button Sizes
```blade
<flux:button size="sm">Small</flux:button>
<flux:button size="md">Medium</flux:button>
<flux:button size="lg">Large</flux:button>
```

### Button States
```blade
<flux:button disabled>Disabled</flux:button>
<flux:button wire:loading.attr="disabled">
    <span wire:loading.remove>Submit</span>
    <span wire:loading>Loading...</span>
</flux:button>
```

### Button with Link
```blade
<flux:button href="/dashboard">Go to Dashboard</flux:button>
<flux:button href="{{ route('profile') }}">Profile</flux:button>
```

## 📝 Input Fields

### Text Input
```blade
<flux:input 
    wire:model="name" 
    label="Full Name" 
    placeholder="Enter your name"
    hint="This will be displayed publicly"
/>
```

### Email Input
```blade
<flux:input 
    wire:model="email" 
    type="email"
    label="Email Address" 
    placeholder="you@example.com"
    required
/>
```

### Password Input
```blade
<flux:input 
    wire:model="password" 
    type="password"
    label="Password" 
    placeholder="Enter password"
/>
```

### Textarea
```blade
<flux:textarea 
    wire:model="description" 
    label="Description" 
    placeholder="Enter description"
    rows="4"
/>
```

### Input with Error
```blade
<flux:input 
    wire:model="email" 
    label="Email" 
    error="{{ $errors->first('email') }}"
/>
```

## 🎯 Select & Dropdowns

### Basic Select
```blade
<flux:select wire:model="country" label="Country" placeholder="Select a country">
    <option value="us">United States</option>
    <option value="uk">United Kingdom</option>
    <option value="ca">Canada</option>
    <option value="au">Australia</option>
</flux:select>
```

### Select with Groups
```blade
<flux:select wire:model="timezone" label="Timezone">
    <optgroup label="North America">
        <option value="est">Eastern Time</option>
        <option value="cst">Central Time</option>
        <option value="pst">Pacific Time</option>
    </optgroup>
    <optgroup label="Europe">
        <option value="gmt">GMT</option>
        <option value="cet">Central European Time</option>
    </optgroup>
</flux:select>
```

## ☑️ Checkboxes & Radio Buttons

### Checkboxes
```blade
<flux:checkbox 
    wire:model="terms" 
    label="I agree to the terms and conditions"
/>

<flux:checkbox 
    wire:model="newsletter" 
    label="Subscribe to newsletter"
    hint="Get weekly updates"
/>
```

### Radio Buttons
```blade
<div class="space-y-2">
    <flux:radio wire:model="plan" label="Free Plan" value="free" />
    <flux:radio wire:model="plan" label="Pro Plan" value="pro" />
    <flux:radio wire:model="plan" label="Enterprise Plan" value="enterprise" />
</div>
```

## 🏷️ Badges

### Basic Badges
```blade
<flux:badge>Default</flux:badge>
<flux:badge color="green">Success</flux:badge>
<flux:badge color="red">Error</flux:badge>
<flux:badge color="yellow">Warning</flux:badge>
<flux:badge color="blue">Info</flux:badge>
<flux:badge color="gray">Neutral</flux:badge>
```

### Dynamic Badges
```blade
<flux:badge :color="$status === 'active' ? 'green' : 'red'">
    {{ ucfirst($status) }}
</flux:badge>
```

## 🎴 Cards

### Basic Card
```blade
<flux:card>
    <flux:heading size="lg">Card Title</flux:heading>
    <flux:subheading>Card subtitle</flux:subheading>
    <flux:text>Card content goes here.</flux:text>
</flux:card>
```

### Card with Actions
```blade
<flux:card>
    <flux:heading>User Profile</flux:heading>
    <flux:text>Manage your account settings</flux:text>
    
    <div class="mt-4 flex gap-2">
        <flux:button variant="primary">Edit</flux:button>
        <flux:button variant="ghost">Cancel</flux:button>
    </div>
</flux:card>
```

### Card Grid
```blade
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <flux:card>
        <flux:heading>Card 1</flux:heading>
        <flux:text>Content 1</flux:text>
    </flux:card>
    
    <flux:card>
        <flux:heading>Card 2</flux:heading>
        <flux:text>Content 2</flux:text>
    </flux:card>
    
    <flux:card>
        <flux:heading>Card 3</flux:heading>
        <flux:text>Content 3</flux:text>
    </flux:card>
</div>
```

## 🪟 Modals

### Basic Modal
```blade
<!-- Trigger Button -->
<flux:button wire:click="$set('showModal', true)">
    Open Modal
</flux:button>

<!-- Modal -->
<flux:modal wire:model="showModal" name="example-modal">
    <flux:heading size="lg">Modal Title</flux:heading>
    <flux:text>This is the modal content.</flux:text>
    
    <div class="mt-6 flex justify-end gap-4">
        <flux:button variant="ghost" wire:click="$set('showModal', false)">
            Cancel
        </flux:button>
        <flux:button variant="primary" wire:click="confirmAction">
            Confirm
        </flux:button>
    </div>
</flux:modal>
```

### Modal with Form
```blade
<flux:modal wire:model="showFormModal" name="form-modal">
    <flux:heading>Create New Item</flux:heading>
    
    <div class="mt-4 space-y-4">
        <flux:input wire:model="name" label="Name" />
        <flux:textarea wire:model="description" label="Description" />
        <flux:select wire:model="category" label="Category">
            <option value="1">Category 1</option>
            <option value="2">Category 2</option>
        </flux:select>
    </div>
    
    <div class="mt-6 flex justify-end gap-4">
        <flux:button variant="ghost" wire:click="$set('showFormModal', false)">
            Cancel
        </flux:button>
        <flux:button variant="primary" wire:click="save">
            Save
        </flux:button>
    </div>
</flux:modal>
```

## 🚨 Alerts

### Basic Alerts
```blade
<flux:alert>
    <flux:text>This is a default alert message.</flux:text>
</flux:alert>

<flux:alert variant="success">
    <flux:text>Success! Your changes have been saved.</flux:text>
</flux:alert>

<flux:alert variant="danger">
    <flux:text>Error! Something went wrong.</flux:text>
</flux:alert>

<flux:alert variant="warning">
    <flux:text>Warning! Please review this information.</flux:text>
</flux:alert>

<flux:alert variant="info">
    <flux:text>Info: New features are available.</flux:text>
</flux:alert>
```

### Alert with Title
```blade
<flux:alert variant="success">
    <flux:heading size="sm">Success!</flux:heading>
    <flux:text>Your account has been created successfully.</flux:text>
</flux:alert>
```

### Dismissible Alert
```blade
<flux:alert variant="info" dismissible>
    <flux:text>This alert can be dismissed.</flux:text>
</flux:alert>
```

## 📊 Typography

### Headings
```blade
<flux:heading size="xl">Extra Large Heading</flux:heading>
<flux:heading size="lg">Large Heading</flux:heading>
<flux:heading size="md">Medium Heading</flux:heading>
<flux:heading size="sm">Small Heading</flux:heading>
```

### Subheadings
```blade
<flux:subheading>This is a subheading</flux:subheading>
```

### Text
```blade
<flux:text>Regular text content</flux:text>
<flux:text class="text-gray-600">Muted text</flux:text>
```

## 🔀 Separator

### Basic Separator
```blade
<flux:separator />
```

### Separator with Text
```blade
<div class="relative">
    <flux:separator />
    <div class="absolute inset-0 flex items-center justify-center">
        <span class="bg-white dark:bg-gray-800 px-2 text-sm text-gray-500">
            OR
        </span>
    </div>
</div>
```

## ⏳ Loading States

### Button Loading
```blade
<flux:button wire:click="submit" wire:loading.attr="disabled">
    <span wire:loading.remove wire:target="submit">Submit</span>
    <span wire:loading wire:target="submit">Submitting...</span>
</flux:button>
```

### Spinner
```blade
<div wire:loading wire:target="loadData">
    <svg class="animate-spin h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
</div>
```

### Content Loading
```blade
<div wire:loading.remove wire:target="loadData">
    <!-- Your content -->
</div>

<div wire:loading wire:target="loadData">
    <flux:text>Loading...</flux:text>
</div>
```

## 🎨 Complete Form Example

```blade
<div class="max-w-2xl mx-auto">
    <flux:card>
        <flux:heading size="lg">Contact Form</flux:heading>
        <flux:subheading>Fill out the form below</flux:subheading>
        
        <form wire:submit.prevent="submit" class="mt-6 space-y-4">
            <flux:input 
                wire:model="name" 
                label="Full Name" 
                placeholder="John Doe"
                required
            />
            
            <flux:input 
                wire:model="email" 
                type="email"
                label="Email Address" 
                placeholder="john@example.com"
                required
            />
            
            <flux:select wire:model="subject" label="Subject" required>
                <option value="">Select a subject</option>
                <option value="general">General Inquiry</option>
                <option value="support">Support</option>
                <option value="feedback">Feedback</option>
            </flux:select>
            
            <flux:textarea 
                wire:model="message" 
                label="Message" 
                placeholder="Your message here..."
                rows="5"
                required
            />
            
            <flux:checkbox 
                wire:model="newsletter" 
                label="Subscribe to newsletter"
            />
            
            <div class="flex gap-4">
                <flux:button type="submit" variant="primary">
                    <span wire:loading.remove>Send Message</span>
                    <span wire:loading>Sending...</span>
                </flux:button>
                <flux:button type="button" variant="ghost" wire:click="reset">
                    Reset
                </flux:button>
            </div>
        </form>
        
        @if (session()->has('message'))
            <flux:alert variant="success" class="mt-4">
                <flux:text>{{ session('message') }}</flux:text>
            </flux:alert>
        @endif
    </flux:card>
</div>
```

## 🎯 Dashboard Widget Example

```blade
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Stat Card 1 -->
    <flux:card>
        <div class="flex items-center justify-between">
            <div>
                <flux:subheading>Total Sales</flux:subheading>
                <div class="text-3xl font-bold text-green-600 mt-2">
                    ${{ number_format($totalSales, 2) }}
                </div>
                <flux:badge color="green" class="mt-2">
                    +12% from last month
                </flux:badge>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </flux:card>
    
    <!-- Stat Card 2 -->
    <flux:card>
        <div class="flex items-center justify-between">
            <div>
                <flux:subheading>New Users</flux:subheading>
                <div class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $newUsers }}
                </div>
                <flux:badge color="blue" class="mt-2">
                    +5% from last week
                </flux:badge>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>
    </flux:card>
</div>
```

## 💡 Tips

1. **Combine with Tailwind**: Flux components accept Tailwind classes
   ```blade
   <flux:button class="w-full">Full Width Button</flux:button>
   ```

2. **Use wire:model for forms**: Two-way data binding
   ```blade
   <flux:input wire:model.live="search" />
   ```

3. **Loading states**: Show feedback to users
   ```blade
   <flux:button wire:loading.attr="disabled">
       <span wire:loading.remove>Click</span>
       <span wire:loading>Loading...</span>
   </flux:button>
   ```

4. **Validation errors**: Display inline errors
   ```blade
   <flux:input 
       wire:model="email" 
       error="{{ $errors->first('email') }}"
   />
   ```

---

For more examples, visit the `/flux-demo` page in your application or check the [Flux UI Documentation](https://fluxui.dev/).
