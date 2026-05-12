<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-secondary-fixed": "#001a42",
                        "surface-bright": "#fdf8f8",
                        "secondary-container": "#2170e4",
                        "on-background": "#1c1b1b",
                        "on-tertiary-fixed-variant": "#484644",
                        tertiary: "#000000",
                        "on-error": "#ffffff",
                        "surface-variant": "#e5e2e1",
                        "primary-fixed": "#e5e2e3",
                        surface: "#fdf8f8",
                        background: "#fdf8f8",
                        "on-secondary-container": "#fefcff",
                        "on-tertiary-fixed": "#1c1b19",
                        "tertiary-fixed-dim": "#cac6c2",
                        "secondary-fixed": "#d8e2ff",
                        "surface-dim": "#ddd9d9",
                        "surface-container-highest": "#e5e2e1",
                        "on-error-container": "#93000a",
                        "on-primary-fixed-variant": "#474647",
                        "primary-fixed-dim": "#c8c6c7",
                        "on-primary-container": "#858384",
                        "secondary-fixed-dim": "#adc6ff",
                        "tertiary-container": "#1c1b19",
                        "surface-container-low": "#f7f3f2",
                        "inverse-primary": "#c8c6c7",
                        "on-surface": "#1c1b1b",
                        "on-tertiary-container": "#868380",
                        "on-tertiary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed": "#1b1b1c",
                        "surface-container-high": "#ebe7e7",
                        "error-container": "#ffdad6",
                        outline: "#76777b",
                        "surface-container": "#f1edec",
                        "inverse-surface": "#313030",
                        "on-secondary-fixed-variant": "#004395",
                        error: "#ba1a1a",
                        primary: "#000000",
                        "surface-tint": "#5f5e5f",
                        secondary: "#0058be",
                        "primary-container": "#1b1b1c",
                        "tertiary-fixed": "#e6e2de",
                        "on-secondary": "#ffffff",
                        "on-surface-variant": "#46474a",
                        "on-primary": "#ffffff",
                        "inverse-on-surface": "#f4f0ef",
                        "outline-variant": "#c7c6ca",
                    },
                    borderRadius: {
                        DEFAULT: "0.125rem",
                        lg: "0.25rem",
                        xl: "0.5rem",
                        full: "0.75rem",
                    },
                    spacing: {
                        "stack-md": "1rem",
                        "table-cell-padding": "1rem 1.5rem",
                        "card-gap": "1.5rem",
                        "stack-sm": "0.5rem",
                        "container-padding": "2rem",
                    },
                    fontFamily: {
                        "stat-number": ["Inter"],
                        "display-bold": ["Inter"],
                        "body-md": ["Inter"],
                        "body-md-bold": ["Inter"],
                        "headline-sm": ["Inter"],
                        "label-caps": ["Inter"],
                    },
                    fontSize: {
                        "stat-number": ["28px", {
                            lineHeight: "1",
                            fontWeight: "700"
                        }],
                        "display-bold": ["32px", {
                            lineHeight: "1.2",
                            fontWeight: "700"
                        }],
                        "body-md": ["14px", {
                            lineHeight: "1.5",
                            fontWeight: "400"
                        }],
                        "body-md-bold": ["14px", {
                            lineHeight: "1.5",
                            fontWeight: "600"
                        }],
                        "headline-sm": ["18px", {
                            lineHeight: "1.4",
                            fontWeight: "600"
                        }],
                        "label-caps": ["12px", {
                            lineHeight: "1",
                            letterSpacing: "0.05em",
                            fontWeight: "500"
                        }],
                    },
                },
            },
        };
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
            vertical-align: middle;
        }

        body {
            background-color: #f1edec;
        }

        header {
            backdrop-filter: blur(10px);
        }

        nav a {
            transition: all 0.2s ease;
        }

        nav a:hover {
            transform: translateY(-1px);
        }
    </style>
</head>

<body class="font-body-md text-on-background selection:bg-secondary-fixed">
    <!-- TopNavBar -->
    <header class="bg-primary shadow-lg border-b border-white/10 fixed top-0 w-full h-16 z-50">
        <div class="flex items-center justify-between px-container-padding w-full h-full max-w-[1280px] mx-auto">

            <div class="flex items-center gap-8">

                <!-- Brand -->
                <span class="font-display-bold text-headline-sm text-on-primary tracking-wide">
                    Frozeria Stok
                </span>

                <!-- Nav -->
                <nav class="hidden md:flex items-center gap-2">

                    <a href="/"
                        class="{{ request()->is('/')
                            ? 'text-on-primary font-body-md-bold px-4 py-2 rounded-lg bg-gradient-to-r from-indigo-500/80 to-purple-500/80 shadow-md'
                            : 'text-on-primary/70 font-body-md px-4 py-2 rounded-lg hover:text-on-primary hover:bg-white/5 transition-all duration-300 hover:shadow-sm hover:-translate-y-[1px]' }}">
                        Dashboard
                    </a>

                    <a href="/categories"
                        class="{{ request()->is('categories')
                            ? 'text-on-primary font-body-md-bold px-4 py-2 rounded-lg bg-gradient-to-r from-indigo-500/80 to-purple-500/80 shadow-md'
                            : 'text-on-primary/70 font-body-md px-4 py-2 rounded-lg hover:text-on-primary hover:bg-white/5 transition-all duration-300 hover:shadow-sm hover:-translate-y-[1px]' }}">
                        Kategori
                    </a>

                    <a href="/guide"
                        class="{{ request()->is('guide')
                            ? 'text-on-primary font-body-md-bold px-4 py-2 rounded-lg bg-gradient-to-r from-indigo-500/80 to-purple-500/80 shadow-md'
                            : 'text-on-primary/70 font-body-md px-4 py-2 rounded-lg hover:text-on-primary hover:bg-white/5 transition-all duration-300 hover:shadow-sm hover:-translate-y-[1px]' }}">
                        Bantuan
                    </a>

                </nav>
            </div>

            @yield('action-button')

        </div>
    </header>
    <main class="mt-20 px-container-padding max-w-6xl mx-auto w-full pb-12">
        @yield('content')
    </main>
</body>

</html>
