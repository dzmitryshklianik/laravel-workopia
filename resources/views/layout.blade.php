<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Workopia | Find a job</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
          integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{asset('workopia/public/css/style.css')}}">
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">
    <x-header/>
    @if(request()->is('/'))
        <x-hero/>
        <x-top-banner/>
    @endif
    <main class="container mx-auto p-4 mt-4">
        @if(session('success'))
            <x-alert type="success" :message="session('success')"/>
        @endif
            @if(session('error'))
                <x-alert type="error" :message="session('error')"/>
            @endif
        {{$slot}}
    </main>
    <script href="workopia/public/js/script.js"></script>
</body>
</html>
