<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page</title>

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Pacifico&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-800">

    <div class="relative overflow-hidden">

        <div class="absolute inset-0 bg-[#E42C2D] -z-10"></div>
        <!-- Pattern kiri -->
        <div class="absolute inset-y-0 left-0 w-60 md:w-[350px]
                    bg-repeat-y bg-contain opacity-70 pointer-events-none -z-10"
             style="background-image: url('/img/pattern-left.png');">
        </div>

        <!-- Pattern kanan -->
        <div class="hidden md:block absolute inset-y-0 right-0 w-60 md:w-[350px]
                    bg-no-repeat bg-contain bg-right pointer-events-none -z-10"
             style="background-image: url('/img/pattern-right.png');">
        </div>

        <div class="relative z-10">
            @include('components.navbar')
            <div class="md:hidden h-14"></div>
            @include('components.hero')
        </div>
    </div>

    @include('components.video')
    @include('components.live')
    @include('components.banner')
    @include('components.news')
    @include('components.supported')
    @include('components.footer')

{{-- untuk navbar --}}
<script>
    document.addEventListener("scroll", function () {
        const nav = document.getElementById("navbar");

        if (window.scrollY > 50) {
            nav.classList.add("bg-[#E42C2D]");
            nav.classList.remove("bg-transparent");
        } else {
            nav.classList.remove("bg-[#E42C2D]");
            nav.classList.add("bg-transparent");
        }
    });
</script>

</body>
</html>
