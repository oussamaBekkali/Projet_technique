<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>the calc</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <style></style>

    @endif
</head>

<body class="bg-gray-100 flex items-center justify-center ">
    <div class="bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-center"> calculator </h2>
        <p class="text-lg text-gray-700">x est {{$x}}</p>
        <p class="text-lg text-gray-700">y est {{$y}}</p>
        <p class=" text-xl font-bold text-blue-600"> la somme est {{$result}}</p>
    </div>

</body>

</html>