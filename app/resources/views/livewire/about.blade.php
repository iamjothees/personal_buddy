<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">About Us</h2>
        <p class="text-gray-600 mb-4">
            This is the about page. Notice how fast it loaded?
        </p>

        <!-- Alpine.js Demonstration -->
        <div class="mt-8 p-4 border border-blue-200 rounded-lg bg-blue-50" x-data="{ open: false }">
            <h3 class="text-lg font-semibold text-blue-800 mb-2">Alpine.js in action!</h3>
            <p class="text-sm text-blue-700 mb-4">Alpine is automatically injected by Livewire.</p>
            
            <button @click="open = !open" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition">
                Toggle Message
            </button>
            
            <div x-show="open" x-transition class="mt-4 p-4 bg-white rounded shadow text-gray-800">
                🎉 Surprise! Alpine.js is working perfectly alongside Livewire.
            </div>
        </div>
    </div>
</div>
