<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Buddy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
</head>
<body>
    <div class="flex flex-col min-h-screen pb-[80px] lg:grid lg:grid-cols-[240px_1fr] lg:pb-0">
        <x-layouts.sidebar />

        <!-- Main Area -->
        <main class="flex-1 flex flex-col max-w-[100vw] overflow-x-hidden">
            <x-layouts.topbar />

            <!-- Page Content -->
            <div class="px-4 pt-3 pb-8 flex-1 max-w-[100vw] overflow-x-hidden lg:px-8 lg:pt-2 lg:pb-8">
                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- Global UI Elements -->
    <x-ui.toast />
</body>
</html>
