<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apex Furniture</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%231f1f1f'/%3E%3Ctext x='16' y='23' font-size='20' font-family='Arial' font-weight='700' text-anchor='middle' fill='%23b08d57'%3EA%3C/text%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background:#f5f0e8;font-family:Inter,sans-serif">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div class="text-center mb-6">
            <div style="letter-spacing:.35em;font-weight:600;font-size:1.8rem;color:#1f1f1f">APEX<span style="color:#b08d57">.</span></div>
            <div style="letter-spacing:.2em;font-size:.68rem;color:#8f7040">CUSTOM FURNITURE &amp; COMMERCIAL INTERIORS</div>
        </div>
        <div class="w-full sm:max-w-md px-6 py-6 bg-white shadow-md overflow-hidden sm:rounded-2xl" style="border-top:3px solid #b08d57">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
