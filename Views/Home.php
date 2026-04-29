<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>TSARM | Designer Toys & Curated Collectibles</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,700;1,400&family=Manrope:wght@400;500;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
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
                        "tertiary-fixed": "#ffdadc",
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
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .tonal-shift { transition: background-color 0.3s ease; }
        .glass-nav { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .text-shadow-subtle { text-shadow: 0 2px 4px rgba(77, 70, 53, 0.1); }
        .toy-bounce:active { transform: scale(0.95); transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .ghost-border { border: 1px solid rgba(208, 197, 175, 0.2); }
    </style>
</head>

<body class="bg-background text-on-background font-body selection:bg-primary-container selection:text-on-primary-container">
    <nav class="fixed top-0 w-full z-50 bg-[#faf9f6]/80 dark:bg-neutral-900/80 backdrop-blur-md">
        <div class="flex justify-between items-center px-8 py-4 max-w-7xl mx-auto font-['Noto_Serif'] antialiased tracking-tight">
            <div class="text-2xl font-serif italic text-[#775a19] dark:text-[#d4ad65]">TSARM</div>
            <div class="hidden md:flex items-center space-x-12">
                <a class="text-[#775a19] dark:text-[#d4ad65] border-b-2 border-[#775a19] pb-1" href="#">Home</a>
                <a class="text-[#4d4635] dark:text-neutral-400 font-medium hover:text-[#775a19] transition-colors" href="#">Shop</a>
                <a class="text-[#4d4635] dark:text-neutral-400 font-medium hover:text-[#775a19] transition-colors" href="#">Collections</a>
                <a class="text-[#4d4635] dark:text-neutral-400 font-medium hover:text-[#775a19] transition-colors" href="#">About</a>
            </div>
            <div class="flex items-center space-x-6 text-[#775a19] dark:text-[#d4ad65]">
                <button class="hover:opacity-80 transition-opacity duration-300">
                    <span class="material-symbols-outlined" data-icon="shopping_bag">shopping_bag</span>
                </button>
                <button class="hover:opacity-80 transition-opacity duration-300" onclick="redirectFunc(1)">
                    <span class="material-symbols-outlined" data-icon="person">person</span>
                </button>
            </div>
        </div>
    </nav>

    <main class="pt-24">
        <section class="relative px-8 py-12 md:py-24 max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 z-10">
                    <h1 class="font-headline text-5xl md:text-7xl font-bold leading-tight tracking-tight text-on-surface mb-6">
                        Small Wonders, <br /> <span class="italic font-normal text-primary">Infinite Joy.</span>
                    </h1>
                    <p class="text-on-surface-variant text-lg leading-relaxed mb-10 max-w-md">
                        Discover a curated collection of designer toys and sophisticated accessories where whimsical artistry meets high-end craftsmanship.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <button class="bg-gradient-to-br from-primary to-primary-container text-on-primary px-8 py-4 rounded-full font-label text-sm font-bold tracking-widest uppercase toy-bounce shadow-lg shadow-primary/10">
                            Explore Collection
                        </button>
                        <button class="ghost-border text-on-surface px-8 py-4 rounded-full font-label text-sm font-bold tracking-widest uppercase hover:bg-primary-fixed-dim/10 transition-colors duration-200">
                            View Lookbook
                        </button>
                    </div>
                </div>
                <div class="lg:col-span-7 relative">
                    <div class="aspect-[4/5] rounded-xl overflow-hidden bg-surface-container-low relative">
                        <img alt="Premium Art Toy" class="w-full h-full object-cover mix-blend-multiply opacity-100" src="../img/HomeMainImg.png" />
                        <div class="absolute inset-0 bg-gradient-to-t from-surface-container-low/40 to-transparent"></div>
                    </div>
                    <div class="absolute -bottom-5 -left-8 md:-left-16 bg-surface-container-lowest p-6 rounded-xl shadow-xl max-w-[240px] hidden md:block border border-outline-variant/10">
                        <p class="font-headline italic text-primary text-xl mb-2">New Arrival</p>
                        <p class="text-sm text-on-surface-variant leading-relaxed">The "Ephemeral Dream" Blind Box series is now available for pre-order.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="px-8 py-20 bg-surface-container-low">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                    <div>
                        <span class="text-tertiary font-label text-xs font-bold tracking-[0.2em] uppercase mb-3 block">Categories</span>
                        <h2 class="font-headline text-4xl font-bold text-on-surface">Curated Essentials</h2>
                    </div>
                    <a class="text-primary font-label font-bold text-sm tracking-widest uppercase border-b border-primary/30 pb-1 hover:border-primary transition-all" href="#">Browse All</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="md:col-span-2 md:row-span-2 group relative overflow-hidden rounded-xl bg-surface-container-lowest aspect-square md:aspect-auto">
                        <img alt="Charms" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="../img/KeychainCharms.png" />
                        <div class="absolute inset-0 bg-on-surface/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-8 left-8">
                            <h3 class="font-headline text-2xl text-on-surface font-bold mb-2">Keychain & Charms</h3>
                            <p class="text-on-surface-variant font-body">Give life and character to your belongings.</p>
                        </div>
                    </div>
                    <div class="md:col-span-2 group relative overflow-hidden rounded-xl bg-surface-container-lowest h-80">
                        <img alt="Tote Bags" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="../img/Sigtote.png" />
                        <div class="absolute inset-0 bg-on-surface/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-8 left-8">
                            <h3 class="font-headline text-2xl text-on-surface font-bold mb-2">Signature Totes</h3>
                            <p class="text-on-surface-variant font-body">Wearable canvas pieces.</p>
                        </div>
                    </div>
                    <div class="md:col-span-2 group relative overflow-hidden rounded-xl bg-surface-container-lowest h-80">
                        <img alt="Accessories" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="../img/Blindbox.png" />
                        <div class="absolute inset-0 bg-on-surface/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-8 left-8">
                            <h3 class="font-headline text-2xl text-on-surface font-bold mb-2">Blindbox Luck</h3>
                            <p class="text-on-surface-variant font-body">Test that luck.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 px-8 bg-surface">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-16">
                <div class="w-full md:w-1/2 order-2 md:order-1">
                    <div class="relative">
                        <div class="aspect-[3/4] rounded-xl overflow-hidden shadow-2xl">
                            <img alt="Collecting Joy" class="w-full h-full object-cover" src="../img/AnikAnikModel.png" />
                        </div>
                        <div class="absolute -top-12 -right-12 w-48 h-48 bg-tertiary-fixed rounded-full flex items-center justify-center p-8 text-center hidden lg:flex">
                            <p class="font-headline italic text-tertiary text-lg leading-tight">Handcrafted with Whimsy</p>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-1/2 order-1 md:order-2">
                    <span class="text-tertiary font-label text-xs font-bold tracking-[0.2em] uppercase mb-4 block">The Philosophy</span>
                    <h2 class="font-headline text-4xl md:text-5xl font-bold text-on-surface mb-8 leading-tight">The Joy of <span class="italic font-normal">Slow Collecting</span></h2>
                    <div class="space-y-6 text-on-surface-variant text-lg leading-relaxed">
                        <p>In a world of mass production, we celebrate the unique, the limited, and the beautifully strange. Each piece in our atelier is chosen for its ability to spark a moment of wonder.</p>
                        <p>We believe your space should be a reflection of your imagination. Our collections are designed to be heirloom-quality companions for your journey through the whimsical side of life.</p>
                    </div>
                    <div class="mt-12 pt-8 border-t border-outline-variant/30">
                        <div class="flex items-center gap-8">
                            <div>
                                <p class="text-3xl font-headline font-bold text-on-surface">500+</p>
                                <p class="text-sm font-label uppercase tracking-widest text-on-surface-variant">Limited Designs</p>
                            </div>
                            <div class="h-10 w-[1px] bg-outline-variant/30"></div>
                            <div>
                                <p class="text-3xl font-headline font-bold text-on-surface">12</p>
                                <p class="text-sm font-label uppercase tracking-widest text-on-surface-variant">Annual Series</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="px-8 py-20 bg-surface-container">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="font-headline text-4xl font-bold text-on-surface mb-4">The Atelier Favorites</h2>
                    <p class="text-on-surface-variant max-w-2xl mx-auto">Selected by our curators as the most evocative pieces of the season.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="group cursor-pointer">
                        <div class="aspect-[4/5] bg-surface-container-lowest rounded-xl mb-6 overflow-hidden relative shadow-sm hover:shadow-xl transition-all duration-500">
                            <img alt="Nebula Guardian" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="../img/Labubu.png" />
                            <div class="absolute top-4 right-4 bg-tertiary text-on-tertiary text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full">Rare</div>
                            <button class="absolute bottom-4 right-4 bg-white/90 p-3 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-all transform translate-y-4 group-hover:translate-y-0">
                                <span class="material-symbols-outlined text-primary" data-icon="add_shopping_cart">add_shopping_cart</span>
                            </button>
                        </div>
                        <h4 class="font-headline text-lg font-bold text-on-surface mb-1">Pop Mart Labubu</h4>
                        <p class="text-on-surface-variant text-sm mb-2 italic">Exciting Macaron Series</p>
                        <p class="font-body font-bold text-primary">Php 699.00</p>
                    </div>
                    <div class="group cursor-pointer">
                        <div class="aspect-[4/5] bg-surface-container-lowest rounded-xl mb-6 overflow-hidden relative shadow-sm hover:shadow-xl transition-all duration-500">
                            <img alt="Mellow Yellow" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="../img/Tote.png" />
                            <button class="absolute bottom-4 right-4 bg-white/90 p-3 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-all transform translate-y-4 group-hover:translate-y-0">
                                <span class="material-symbols-outlined text-primary" data-icon="add_shopping_cart">add_shopping_cart</span>
                            </button>
                        </div>
                        <h4 class="font-headline text-lg font-bold text-on-surface mb-1">Fascinating Jellyfish</h4>
                        <p class="text-on-surface-variant text-sm mb-2 italic">Signature Totebag</p>
                        <p class="font-body font-bold text-primary">Php 499.00</p>
                    </div>
                    <div class="group cursor-pointer">
                        <div class="aspect-[4/5] bg-surface-container-lowest rounded-xl mb-6 overflow-hidden relative shadow-sm hover:shadow-xl transition-all duration-500">
                            <img alt="Midnight Wanderer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="../img/Mofusand.png" />
                            <div class="absolute top-4 right-4 bg-primary text-on-primary text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full">New</div>
                            <button class="absolute bottom-4 right-4 bg-white/90 p-3 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-all transform translate-y-4 group-hover:translate-y-0">
                                <span class="material-symbols-outlined text-primary" data-icon="add_shopping_cart">add_shopping_cart</span>
                            </button>
                        </div>
                        <h4 class="font-headline text-lg font-bold text-on-surface mb-1">Mofusand Cat Shark Plush Keychain (13cm)</h4>
                        <p class="text-on-surface-variant text-sm mb-2 italic">Onesie Series</p>
                        <p class="font-body font-bold text-primary">Php 399.00</p>
                    </div>
                    <div class="group cursor-pointer">
                        <div class="aspect-[4/5] bg-surface-container-lowest rounded-xl mb-6 overflow-hidden relative shadow-sm hover:shadow-xl transition-all duration-500">
                            <img alt="Blush Pixie" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="../img/YesPoy.png" />
                            <button class="absolute bottom-4 right-4 bg-white/90 p-3 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-all transform translate-y-4 group-hover:translate-y-0">
                                <span class="material-symbols-outlined text-primary" data-icon="add_shopping_cart">add_shopping_cart</span>
                            </button>
                        </div>
                        <h4 class="font-headline text-lg font-bold text-on-surface mb-1">Poysian Charm (Pink)</h4>
                        <p class="text-on-surface-variant text-sm mb-2 italic">Handcrafted</p>
                        <p class="font-body font-bold text-primary">Php 99.00</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="w-full py-12 px-8 bg-surface dark:bg-neutral-900 border-t border-[#d0c5af]/20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 max-w-7xl mx-auto font-['Manrope'] text-sm leading-relaxed">
            <div class="space-y-6">
                <div class="font-serif text-lg text-[#775a19] italic">The Whimsical Atelier</div>
                <p class="text-[#4d4635] dark:text-neutral-400 max-w-xs">
                    Curating joy through the lens of sophisticated whimsy. Each piece is a story waiting to be told.
                </p>
                <div class="flex space-x-4">
                    <a class="text-[#4d4635] hover:text-[#7c5357] transition-colors" href="#"><span class="material-symbols-outlined">public</span></a>
                    <a class="text-[#4d4635] hover:text-[#7c5357] transition-colors" href="#"><span class="material-symbols-outlined">share</span></a>
                    <a class="text-[#4d4635] hover:text-[#7c5357] transition-colors" href="#"><span class="material-symbols-outlined">mail</span></a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <h5 class="font-bold text-[#775a19] mb-4 uppercase tracking-widest text-[10px]">Concierge</h5>
                    <ul class="space-y-3">
                        <li><a class="text-[#4d4635] dark:text-neutral-400 hover:text-[#7c5357] transition-colors" href="#">Support</a></li>
                        <li><a class="text-[#4d4635] dark:text-neutral-400 hover:text-[#7c5357] transition-colors" href="#">Shipping</a></li>
                        <li><a class="text-[#4d4635] dark:text-neutral-400 hover:text-[#7c5357] transition-colors" href="#">Returns</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold text-[#775a19] mb-4 uppercase tracking-widest text-[10px]">Legal</h5>
                    <ul class="space-y-3">
                        <li><a class="text-[#4d4635] dark:text-neutral-400 hover:text-[#7c5357] transition-colors" href="#">Privacy</a></li>
                        <li><a class="text-[#4d4635] dark:text-neutral-400 hover:text-[#7c5357] transition-colors" href="#">Terms</a></li>
                    </ul>
                </div>
            </div>
            <div class="md:text-right flex flex-col justify-between">
                <div>
                    <h5 class="font-bold text-[#775a19] mb-4 uppercase tracking-widest text-[10px]">Atelier Hours</h5>
                    <p class="text-[#4d4635] dark:text-neutral-400">Mon — Fri, 10am — 6pm</p>
                    <p class="text-[#4d4635] dark:text-neutral-400">Weekend Gallery, 12pm — 5pm</p>
                </div>
                <div class="mt-8 md:mt-0">
                    <p class="text-[#4d4635] dark:text-neutral-400">© 2024 The Whimsical Atelier. Curated for the Joy of Collecting.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src = "../Script/Service.js"></script>
</body>
</html>