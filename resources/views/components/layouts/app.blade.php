<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Pharma Metric Labs' }}</title>
    <meta name="description" content="{{ $description ?? 'Pharma Metric Labs provides CRO services for bioequivalence studies, clinical trials, contract analysis, and regulatory consultation.' }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-black antialiased">
    {{ $slot }}
    <x-proposal-modal />
</body>
</html>
