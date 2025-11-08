<x-dashboard-layout>
    @section('title', 'Analytics')

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Analytics</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Track your performance and insights.</p>
            </div>
            <button onclick="$dispatch('toast', { type: 'info', message: 'Analytics data refreshed!' })" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                Refresh Data
            </button>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Analytics content placeholder -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">Analytics Dashboard</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Your analytics charts and reports would appear here.</p>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
