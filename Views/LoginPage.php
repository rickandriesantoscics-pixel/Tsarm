<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,700;1,400&amp;family=Manrope:wght@300;400;500;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "inverse-primary": "#e9c176",
                        "secondary-fixed-dim": "#cec6ad",
                        "surface-tint": "#775a19",
                        "outline": "#7f7663",
                        "secondary": "#645e49",
                        "primary": "#775a19",
                        "surface-bright": "#faf9f6",
                        "on-tertiary-fixed": "#301216",
                        "outline-variant": "#d0c5af",
                        "inverse-on-surface": "#f2f1ee",
                        "on-secondary-fixed-variant": "#4c4733",
                        "on-primary-fixed-variant": "#5d4201",
                        "secondary-fixed": "#ebe2c8",
                        "on-surface-variant": "#4d4635",
                        "on-surface": "#1a1c1a",
                        "surface-variant": "#e3e2e0",
                        "primary-fixed-dim": "#e9c176",
                        "surface-dim": "#dbdad7",
                        "on-secondary": "#ffffff",
                        "primary-fixed": "#ffdea5",
                        "surface-container-lowest": "#ffffff",
                        "primary-container": "#d4ad65",
                        "tertiary-fixed": "#ffdadc",
                        "on-secondary-fixed": "#1f1c0b",
                        "tertiary-fixed-dim": "#eeb9bd",
                        "on-secondary-container": "#68634d",
                        "surface-container": "#efeeeb",
                        "surface-container-highest": "#e3e2e0",
                        "on-error": "#ffffff",
                        "surface": "#faf9f6",
                        "on-tertiary-container": "#603b3e",
                        "surface-container-low": "#f4f3f1",
                        "inverse-surface": "#2f312f",
                        "error-container": "#ffdad6",
                        "on-primary": "#ffffff",
                        "on-primary-container": "#5b4000",
                        "surface-container-high": "#e9e8e5",
                        "on-error-container": "#93000a",
                        "error": "#ba1a1a",
                        "on-tertiary": "#ffffff",
                        "on-background": "#1a1c1a",
                        "secondary-container": "#e8dfc5",
                        "tertiary-container": "#d9a6aa",
                        "background": "#faf9f6",
                        "on-primary-fixed": "#261900",
                        "on-tertiary-fixed-variant": "#623c40",
                        "tertiary": "#7c5357"
                    },
                    fontFamily: {
                        "headline": ["Noto Serif"],
                        "body": ["Manrope"],
                        "label": ["Manrope"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .tonal-carving {
            border-top: 1px solid rgba(208, 197, 175, 0.2);
        }
        .frosted-glass {
            background-color: rgba(250, 249, 246, 0.8);
            backdrop-filter: blur(20px);
        }
        .toy-bounce:active {
            transform: scale(0.95);
            transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .gradient-cta {
            background: linear-gradient(135deg, #775a19 0%, #d4ad65 100%);
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body selection:bg-primary-container selection:text-on-primary-container">
    <main class="min-h-screen flex flex-col md:flex-row">
        <!-- Brand & Aesthetic Side -->
        <section class="hidden md:flex md:w-1/2 lg:w-3/5 bg-surface-container-low relative overflow-hidden items-center justify-center p-12">
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <div class="absolute top-[-10%] left-[-10%] w-96 h-96 rounded-full bg-surface-variant blur-3xl"></div>
                <div class="absolute bottom-[-5%] right-[-5%] w-[30rem] h-[30rem] rounded-full bg-tertiary-container/30 blur-3xl"></div>
            </div>
            <div class="relative z-10 text-center space-y-8 max-w-lg">
                <div class="inline-block px-4 py-1 rounded-full border border-outline-variant/30 text-xs font-label uppercase tracking-widest text-on-surface-variant">
                    Est. 2024
                </div>
                <h1 class="text-6xl lg:text-7xl font-headline italic tracking-tighter text-primary">
                    The Whimsical Atelier
                </h1>
                <p class="text-on-surface-variant font-body text-lg leading-relaxed italic">
                    "Where the discipline of the craftsman meets the curiosity of the collector."
                </p>
                <div class="pt-12 grid grid-cols-2 gap-4">
                    <div class="aspect-[4/5] rounded-xl overflow-hidden bg-surface-container shadow-sm group">
                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="Close up of a luxury designer toy head" src="../img/regcharm.png"/>
                    </div>
                    <div class="aspect-[4/5] rounded-xl overflow-hidden bg-surface-container shadow-sm translate-y-8 group">
                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="Sophisticated gold jewelry on marble surface" src="../img/RegBlindboxes.png"/>
                    </div>
                </div>
            </div>
        </section>

        <!-- Login Form Side -->
        <section class="w-full md:w-1/2 lg:w-2/5 flex flex-col justify-between bg-surface-container-lowest p-8 md:p-16 lg:p-24 min-h-screen">
            <!-- Mobile Header Only -->
            <div class="md:hidden flex justify-center mb-12">
                <span class="font-headline italic text-2xl text-primary">The Whimsical Atelier</span>
            </div>
            
            <div class="max-w-md w-full mx-auto space-y-12 my-auto">
                <header class="space-y-4">
                    <h2 class="text-4xl font-headline tracking-tight text-on-surface">Welcome Back</h2>
                    <p class="text-on-surface-variant font-body">Sign in to access your curated collection and member exclusives.</p>
                </header>
                
                <form class="space-y-8">
                    <div class="space-y-6">
                        <div class="relative group">
                            <label class="block text-xs font-label uppercase tracking-wider text-on-surface-variant mb-1 group-focus-within:text-primary transition-colors" for="email">Email Address</label>
                            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 focus:ring-0 focus:border-primary px-0 py-3 text-on-surface transition-all placeholder:text-outline-variant/60" id="txtEmail" maxlength="99" name="email" placeholder="collector@atelier.com" type="email"/>
                        </div>
                        <div class="relative group">
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-xs font-label uppercase tracking-wider text-on-surface-variant group-focus-within:text-primary transition-colors" for="password">Password</label>
                                <a class="text-xs font-label text-tertiary hover:opacity-80 transition-opacity" href="#">Forgot?</a>
                            </div>
                            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 focus:ring-0 focus:border-primary px-0 py-3 text-on-surface transition-all placeholder:text-outline-variant/60" id="txtPassword" maxlength="254" name="password" placeholder="••••••••" type="password"/>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <input class="w-4 h-4 rounded border-outline-variant/40 text-primary focus:ring-primary/20" id="remember" type="checkbox"/>
                        <label class="text-sm font-body text-on-surface-variant" for="remember">Stay signed in for 30 days</label>
                    </div>
                    
                    <div class="space-y-4 pt-4">
                        <button class="gradient-cta w-full py-4 rounded-full text-on-primary font-label text-sm uppercase tracking-widest toy-bounce shadow-md" type="button" onclick="loginFunc()">
                            Enter the Atelier
                        </button>
                        <button class="w-full py-4 rounded-full border border-outline-variant/20 hover:bg-primary-fixed-dim/10 transition-colors text-on-surface-variant font-label text-sm uppercase tracking-widest toy-bounce flex items-center justify-center gap-3" type="button">
                            <span class="material-symbols-outlined text-lg">google</span>
                            Continue with Google
                        </button>
                    </div>
                </form>
                
                <footer class="text-center pt-8">
                    <p class="text-on-surface-variant font-body text-sm">
                        New to the collection? 
                        <a class="cursor-pointer text-primary font-bold ml-1 hover:underline underline-offset-4 decoration-primary/30" onclick="redirectFunc(3)">Create an Account</a>
                    </p>
                </footer>
            </div>
            
            <!-- Minimal Footer -->
            <div class="pt-16 flex flex-wrap justify-center gap-6 text-[10px] font-label uppercase tracking-[0.2em] text-outline/60">
                <a class="hover:text-primary transition-colors" href="#">Privacy</a>
                <a class="hover:text-primary transition-colors" href="#">Terms</a>
                <a class="hover:text-primary transition-colors" href="#">Support</a>
                <span>© 2024 The Whimsical Atelier</span>
            </div>
        </section>
    </main>

    <!-- FAB for quick contact -->
    <div class="fixed bottom-8 right-8 md:hidden">
        <button class="w-14 h-14 rounded-full gradient-cta text-on-primary shadow-xl flex items-center justify-center toy-bounce">
            <span class="material-symbols-outlined">help</span>
        </button>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../Script/Service.js"></script>
</body>
</html>