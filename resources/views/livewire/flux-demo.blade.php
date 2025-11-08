<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <h1 class="text-3xl font-bold mb-8">Flux UI Component Library Demo</h1>
                
                <div class="mb-8 p-4 bg-yellow-100 dark:bg-yellow-900 border border-yellow-300 dark:border-yellow-700 rounded-lg">
                    <h2 class="text-lg font-semibold text-yellow-800 dark:text-yellow-200 mb-2">⚠️ Flux Components Setup Required</h2>
                    <p class="text-yellow-700 dark:text-yellow-300">
                        Flux UI components require proper configuration. This demo page has been temporarily converted to use standard HTML components.
                        To use Flux UI components, you'll need to properly configure the Flux service provider.
                    </p>
                </div>
                
                <!-- Demo Content -->
                <div class="mb-12">
                    <h2 class="text-2xl font-semibold mb-4">Laravel + Livewire + Tailwind CSS Demo</h2>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        This page demonstrates a working Laravel application with Livewire and Tailwind CSS.
                        Once Flux UI is properly configured, this page will showcase all Flux components.
                    </p>
                    
                    <!-- Sample Buttons -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Sample Buttons (Tailwind CSS)</h3>
                        <div class="flex flex-wrap gap-4">
                            <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Primary</button>
                            <button class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition">Secondary</button>
                            <button class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">Success</button>
                            <button class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">Danger</button>
                        </div>
                    </div>
                    
                    <!-- Sample Form -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Sample Form</h3>
                        <div class="max-w-md space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                                <input wire:model="name" type="text" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="Enter your name">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                                <input wire:model="email" type="email" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="your@email.com">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Message</label>
                                <textarea wire:model="message" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="Your message"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sample Cards -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Sample Cards</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                                <h4 class="text-lg font-semibold mb-2">Feature 1</h4>
                                <p class="text-gray-600 dark:text-gray-400">This is a sample card built with Tailwind CSS.</p>
                            </div>
                            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                                <h4 class="text-lg font-semibold mb-2">Feature 2</h4>
                                <p class="text-gray-600 dark:text-gray-400">Another sample card demonstrating the layout.</p>
                            </div>
                            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                                <h4 class="text-lg font-semibold mb-2">Feature 3</h4>
                                <p class="text-gray-600 dark:text-gray-400">A third card to complete the grid layout.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Interactive Demo -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Livewire Interactive Demo</h3>
                        <button wire:click="simulateLoading" wire:loading.attr="disabled" class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition disabled:opacity-50">
                            <span wire:loading.remove>Click to Test Livewire</span>
                            <span wire:loading>Loading...</span>
                        </button>
                        @if(session()->has('message'))
                            <div class="mt-4 p-4 bg-green-100 dark:bg-green-900 border border-green-300 dark:border-green-700 rounded-lg">
                                <p class="text-green-800 dark:text-green-200">{{ session('message') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
