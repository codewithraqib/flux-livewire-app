<x-dashboard-layout>
    @section('title', 'Projects')

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Projects</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage your projects and workflows.</p>
            </div>
            <button onclick="$dispatch('toast', { type: 'success', message: 'New project created!' })" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                New Project
            </button>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">Project Management</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Your projects and collaboration tools would appear here.</p>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
