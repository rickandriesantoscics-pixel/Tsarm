<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,700;1,400&amp;family=Manrope:wght@300;400;500;700&amp;display=swap" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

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
                        "tertiary-fixed-variant": "#623c40",
                        "tertiary": "#7c5357",
                        "background": "#faf9f6",
                        "on-primary-fixed": "#261900",
                        "on-tertiary-fixed-variant": "#623c40",
                    },
                    fontFamily: {
                        "headline": ["Noto Serif"],
                        "body": ["Manrope"],
                        "label": ["Manrope"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .tonal-shift { background-color: #efeeeb; }
        .glass-effect {
            backdrop-filter: blur(20px);
            background-color: rgba(250, 249, 246, 0.8);
        }
        .cta-gradient {
            background: linear-gradient(135deg, #775a19, #d4ad65);
        }
        .floating-toy-shadow {
            box-shadow: 0px 20px 40px rgba(77, 70, 53, 0.06);
        }
    </style>
</head>

<body class="bg-background text-on-surface font-body selection:bg-primary-container selection:text-on-primary-container">
    
    <header class="fixed top-0 w-full z-50 glass-effect">
        <div class="flex justify-between items-center px-8 py-6 max-w-7xl mx-auto">
            <a class="text-2xl font-headline italic text-primary tracking-tight" href="/">TSARM</a>
            <div class="hidden md:flex items-center gap-8">
                <a class="text-on-surface-variant font-medium hover:text-primary transition-colors text-sm" href="#" onclick="redirectFunc(2)">Return to Gallery</a>
            </div>
        </div>
    </header>

    <main class="min-h-screen pt-24 pb-12 flex items-center justify-center px-4">
        <div class="w-full max-w-5xl grid md:grid-cols-2 bg-surface-container-lowest rounded-xl overflow-hidden floating-toy-shadow">
            
            <div class="hidden md:block relative bg-surface-container overflow-hidden">
                <div class="absolute inset-0 flex items-center justify-center p-12">
                    <div class="absolute -top-20 -left-20 w-64 h-64 bg-primary-fixed-dim/20 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-tertiary-fixed-dim/20 rounded-full blur-3xl"></div>
                    
                    <div class="relative z-10 text-center space-y-8">
                        <div class="space-y-4">
                            <span class="inline-block px-4 py-1 rounded-full bg-tertiary/10 text-tertiary text-xs font-bold tracking-widest uppercase">
                                The Collector's Inner Circle
                            </span>
                            <h2 class="text-4xl font-headline text-on-surface leading-tight tracking-tight">
                                Where artistry <br/><span class="italic text-primary">meets play.</span>
                            </h2>
                            <p class="text-on-surface-variant max-w-xs mx-auto text-sm leading-relaxed font-light">
                                Join a curated community of enthusiasts who celebrate the tactile joy of designer toys and the timeless designs of anik-anik collections.
                            </p>
                        </div>
                        
                        <div class="relative w-64 h-64 mx-auto mt-12">
                            <div class="absolute inset-0 bg-primary-container/10 rounded-full transform rotate-12"></div>
                            <img alt="Designer toy display" 
                                 class="w-full h-full object-cover rounded-xl shadow-lg relative z-10 transform -rotate-3 hover:rotate-0 transition-transform duration-700" 
                                 src="../img/RegistrationPhoto.png">
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8 md:p-16 flex flex-col justify-center bg-surface-container-lowest">
                <div class="max-w-sm mx-auto w-full">
                    <div class="mb-12">
                        <h1 class="text-3xl font-headline text-on-surface mb-2 tracking-tight">Create your account</h1>
                        <p class="text-on-surface-variant font-light text-sm">Welcome to our atelier. We're delighted to have you.</p>
                    </div>

                    <form class="space-y-10">
                        <form class="space-y-6">
    <div class="grid grid-cols-12 gap-4">
        <div class="relative group col-span-5">
            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1">First Name</label>
            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-2 px-0 focus:ring-0 focus:border-primary text-on-surface placeholder:text-outline-variant" id="txtFirstName" maxlength="49" placeholder="Juan" type="text"/>
            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Required</p>
        </div>
        <div class="relative group col-span-5">
            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1">Last Name</label>
            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-2 px-0 focus:ring-0 focus:border-primary text-on-surface placeholder:text-outline-variant" id="txtLastName" maxlength="49" placeholder="Dela Cruz" type="text"/>
            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Required</p>
        </div>
        <div class="relative group col-span-2">
            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1">Suffix</label>
            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-2 px-0 focus:ring-0 focus:border-primary text-on-surface placeholder:text-outline-variant" id="txtSuffix" maxlength="4" placeholder="Jr." type="text"/>
            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Optional</p>
        </div>
    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="relative group">
                            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1">Email</label>
                            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-2 px-0 focus:ring-0 focus:border-primary text-on-surface placeholder:text-outline-variant" id="txtEmail" maxlength="99" placeholder="email@example.com" type="email"/>
                            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Required</p>
                        </div>
                        <div class="relative group">
                            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1">Phone Number</label>
                            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-2 px-0 focus:ring-0 focus:border-primary text-on-surface placeholder:text-outline-variant" id="txtPhone" inputmode="numeric" maxlength="11" placeholder="09123456789" type="tel"/>
                            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Required</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="relative group">
                            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1">House No. / Street</label>
                            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-2 px-0 focus:ring-0 focus:border-primary text-on-surface placeholder:text-outline-variant" id="txtStreet" maxlength="254" placeholder="123 Rizal St." type="text"/>
                            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Required</p>
                        </div>
                        <div class="relative group">
                            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1">Birthdate</label>
                            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-2 px-0 focus:ring-0 focus:border-primary text-on-surface text-sm" id="txtBirthday" placeholder="YYYY-MM-DD" autocomplete="off" type="text"/>
                            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Optional</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="relative group">
                            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1">Barangay</label>
                            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-2 px-0 focus:ring-0 focus:border-primary text-on-surface placeholder:text-outline-variant" id="txtBarangay" maxlength="99" placeholder="Brgy. Sampaloc" type="text"/>
                            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Required</p>
                        </div>
                        <div class="relative group">
                            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1">City / Municipality</label>
                            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-2 px-0 focus:ring-0 focus:border-primary text-on-surface placeholder:text-outline-variant" id="txtCity" maxlength="99" placeholder="Manila City" type="text"/>
                            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Required</p>
                        </div>
                    </div>

                        <div class="relative group">
                            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1" for="pass">Password</label>
                            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-3 px-0 focus:ring-0 focus:border-primary text-on-surface placeholder:text-outline-variant transition-colors" id="txtPassword" maxlength="254" name="pass" placeholder="••••••••••••" type="password"/>
                            <button class="absolute right-0 bottom-3 text-on-surface-variant hover:text-primary transition-colors" type="button" onclick="togglePasswordVisibility('txtPassword', 'iconPassword')" aria-label="Show password">
                                <span class="material-symbols-outlined text-sm" id="iconPassword">visibility_off</span>
                            </button>
                            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Required. Min 9 chars, 1 uppercase, 1 special char.</p>
                        </div>

                        <div class="relative group">
                            <label class="block text-xs font-label text-on-surface-variant font-semibold tracking-wider uppercase mb-1" for="confirmPass">Confirm Password</label>
                            <input class="w-full bg-transparent border-0 border-b border-outline-variant/40 py-3 px-0 focus:ring-0 focus:border-primary text-on-surface placeholder:text-outline-variant transition-colors" id="txtConfirmPassword" maxlength="254" name="confirmPass" placeholder="••••••••••••" type="password"/>
                            <button class="absolute right-0 bottom-3 text-on-surface-variant hover:text-primary transition-colors" type="button" onclick="togglePasswordVisibility('txtConfirmPassword', 'iconConfirmPassword')" aria-label="Show confirm password">
                                <span class="material-symbols-outlined text-sm" id="iconConfirmPassword">visibility_off</span>
                            </button>
                            <p class="mt-1 text-[10px] text-on-surface-variant opacity-70">* Required</p>
                        </div>

                        <div class="pt-6">
                            <button class="w-full cta-gradient text-on-primary py-4 rounded-full font-label font-bold text-sm tracking-widest uppercase shadow-md hover:opacity-90 active:scale-95 transition-all duration-300" type="button" onclick="addFunc()">
                                Create Account
                            </button>
                        </div>
                    </form>

                    <div class="mt-12 text-center">
                        <p class="text-sm text-on-surface-variant font-light">
                            Already part of the atelier? 
                            <a class="ml-1 text-primary font-bold hover:text-tertiary transition-colors" href="#">Sign in here</a>
                        </p>
                    </div>

                    <div class="mt-12 flex justify-center opacity-20">
                        <span class="material-symbols-outlined text-tertiary" data-weight="fill">favorite</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="w-full py-12 px-8 bg-surface-container mt-auto">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="space-y-4">
                <span class="font-headline text-lg text-primary">TSARM</span>
                <p class="text-on-surface-variant text-sm font-light">Curating joy through the intersection of play and expression.</p>
            </div>
            <div class="flex gap-6 md:justify-center items-center">
                <a class="text-on-surface-variant hover:text-tertiary transition-colors text-xs font-medium uppercase tracking-widest" href="#">Support</a>
                <a class="text-on-surface-variant hover:text-tertiary transition-colors text-xs font-medium uppercase tracking-widest" href="#">Shipping</a>
                <a class="text-on-surface-variant hover:text-tertiary transition-colors text-xs font-medium uppercase tracking-widest" href="#">Returns</a>
            </div>
            <div class="md:text-right flex flex-col justify-center">
                <p class="text-on-surface-variant text-xs leading-relaxed">
                    © 2026 TSARM. <br/>
                    Curated for the Joy of Collecting.
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../Script/Service.js"></script>

</body>
</html>