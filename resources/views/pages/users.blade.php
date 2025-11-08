<x-dashboard-layout>
    @section('title', 'Users')

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Users</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage your users and permissions.</p>
            </div>
            <button onclick="$dispatch('toast', { type: 'success', message: 'New user created successfully!' })" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                Add User
            </button>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Users table placeholder -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">User Management</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Your user list and management tools would appear here.</p>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
