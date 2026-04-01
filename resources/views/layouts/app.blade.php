<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'PhonePe Payment')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo / Brand -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2 bg-white px-4 py-2 rounded-full shadow text-sm font-semibold text-gray-600">
                <img src="{{asset('assets/images/phonepe.webp')}}"
                     alt="PhonePe" class="w-6 h-6 rounded" />
                Powered by PhonePe
            </div>
        </div>

        @yield('content')
    </div>

</body>
</html>
