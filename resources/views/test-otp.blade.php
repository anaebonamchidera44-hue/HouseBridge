<!DOCTYPE html>
<html>
<head>
    <title>OTP Test</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="p-8">
    <h1 class="text-2xl font-bold mb-4">Test Phone Verification</h1>
    <livewire:phone-verification />
    @livewireScripts
</body>
</html>