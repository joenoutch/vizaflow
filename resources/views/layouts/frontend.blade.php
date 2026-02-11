<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'VizaFlow – Portail de gestion des visas')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind via CDN : pas de Vite, pas de manifest --}}
    <script src="https://cdn.tailwindcss.com"></script>
	<style>
		.cms-content h2 {
			font-size: 1.5rem;
			line-height: 1.3;
			margin-top: 1.75rem;
			margin-bottom: 0.75rem;
			font-weight: 600;
			color: #e5e7eb; /* text-slate-200 */
		}

		.cms-content h3 {
			font-size: 1.25rem;
			line-height: 1.3;
			margin-top: 1.5rem;
			margin-bottom: 0.5rem;
			font-weight: 600;
			color: #a5b4fc; /* text-indigo-300 style */
		}

		.cms-content p {
			margin-bottom: 0.75rem;
			color: #cbd5f5; /* text-slate-300 */
		}

		.cms-content ul {
			margin-left: 1.25rem;
			margin-bottom: 1rem;
			list-style-type: disc;
		}

		.cms-content li {
			margin-bottom: 0.25rem;
		}

		.cms-content strong {
			font-weight: 600;
			color: #e5e7eb;
		}
	</style>

    @stack('head')
</head>
<body class="bg-slate-950 text-slate-100 antialiased">
    <div class="min-h-screen flex flex-col">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
