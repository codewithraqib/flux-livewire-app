<x-dashboard-layout>
    @section('title', 'Reports')

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Reports</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Generate and view detailed reports.</p>
            </div>
            <button onclick="$dispatch('toast', { type: 'warning', message: 'Report generation started!' })" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                Generate Report
            </button>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">Reports & Analytics</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Your reports and data exports would appear here.</p>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
