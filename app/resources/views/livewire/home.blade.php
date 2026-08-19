<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Welcome to your TALL Stack SPA!</h2>
        <p class="text-gray-600 mb-4">
            This page is rendered using Livewire. When you click the <strong>About</strong> link in the navigation bar, 
            notice how the page transitions instantly without a full browser reload.
        </p>
        <p class="text-gray-600">
            This magic is powered by Livewire's <code class="bg-gray-100 text-pink-600 px-1 py-0.5 rounded">wire:navigate</code> feature, giving you a Single Page Application feel with minimal JavaScript.
        </p>

        <div class="mt-6 flex space-x-4">
            <button wire:click="increment" class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700 transition">
                Increment Counter: {{ $count }}
            </button>
        </div>
    </div>
</div>
