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
    <div class="app-container">
        <x-layouts.sidebar />

        <!-- Main Area -->
        <main class="app-content-wrapper">
            <x-layouts.topbar />

            <!-- Page Content -->
            <div class="app-content">
                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- Global UI Elements -->
    <x-ui.toast />
</body>
</html>
