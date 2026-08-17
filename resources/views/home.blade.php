<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Reviews - Bienvenido</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center">

    <div class="container mx-auto px-4 text-center py-16">
        <!-- Badge indicativo -->
        <span class="inline-block bg-blue-900/60 text-blue-300 text-xs font-semibold px-3 py-1 rounded-full mb-6 border border-blue-500/30">
            Powered by Groq & Prism AI 🧠
        </span>

        <!-- Título Principal -->
        <h1 class="text-5xl md:text-6xl font-extrabold mb-6 tracking-tight">
            Descubre opiniones honestas <br class="hidden sm:inline"> impulsadas por <span class="text-blue-500">Inteligencia Artificial</span>
        </h1>

        <!-- Subtítulo -->
        <p class="text-lg text-gray-400 max-w-2xl mx-auto mb-10">
            Analizamos precios, stock y características en tiempo real para brindarte reseñas automatizadas de nuestro catálogo de productos.
        </p>

        <!-- Botón con funcionalidad para ir a /products -->
        <div class="flex justify-center gap-4">
            <a href="{{ route('products') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-blue-500/25 transition duration-200 text-lg flex items-center gap-2">
                <span>Explorar Productos</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </div>

</body>
</html>