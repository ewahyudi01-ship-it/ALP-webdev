<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaos Polos Reglan Surabaya</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
</head>
<body class="bg-white text-neutral-900 font-sans antialiased">

    @yield('content')

    <script>
        gsap.registerPlugin(ScrollTrigger);
        gsap.from('.hero-text', { y: 30, opacity: 0, duration: 0.9, ease: 'power3.out' });
        gsap.utils.toArray('.fade-section').forEach((sec) => {
            gsap.from(sec, {
                y: 25, opacity: 0, duration: 0.7,
                scrollTrigger: { trigger: sec, start: 'top 85%' }
            });
        });
    </script>
</body>
</html>