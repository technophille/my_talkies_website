<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Talkies | Premium Home Theatre & Audio Systems</title>
    <meta name="description" content="Experience luxury audio and home theatre systems. Premium speakers, amplifiers, and receivers engineered for perfection.">
    <link rel="icon" href="/assets/icon.svg" type="image/svg+xml">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        background: 'oklch(0.08 0.002 0)',
                        foreground: 'oklch(0.98 0.001 0)',
                        card: 'oklch(0.12 0.002 0)',
                        'card-foreground': 'oklch(0.98 0.001 0)',
                        popover: 'oklch(0.12 0.002 0)',
                        'popover-foreground': 'oklch(0.98 0.001 0)',
                        primary: 'oklch(0.55 0.33 17)',
                        'primary-foreground': 'oklch(0.98 0.001 0)',
                        secondary: 'oklch(0.38 0.25 260)',
                        'secondary-foreground': 'oklch(0.98 0.001 0)',
                        accent: 'oklch(0.95 0.01 0)',
                        'accent-foreground': 'oklch(0.08 0.002 0)',
                        muted: 'oklch(0.35 0.002 0)',
                        'muted-foreground': 'oklch(0.75 0.01 0)',
                        destructive: 'oklch(0.577 0.245 27.325)',
                        'destructive-foreground': 'oklch(0.98 0.001 0)',
                        border: 'oklch(0.2 0.002 0)',
                        input: 'oklch(0.15 0.001 0)',
                        ring: 'oklch(0.55 0.33 17)',
                    },
                    fontFamily: {
                        sans: ['Geist', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-background text-foreground antialiased font-sans">

    <!-- Navbar -->
    <nav class="fixed w-full top-0 z-50 transition-all duration-300 bg-transparent py-6" id="navbar">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between">
                <a href="/" class="flex items-center group">
                    <img src="assets/logo.png" alt="My Talkies - Home Theatre Acoustics & AV Systems" width="180" height="60" class="h-12 w-auto group-hover:opacity-90 transition-opacity duration-300">
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <?php
                    $links = [
                        ['label' => 'Products', 'href' => '#products'],
                        ['label' => 'Services', 'href' => '#services'],
                        ['label' => 'About', 'href' => '#about'],
                        ['label' => 'Testimonials', 'href' => '#testimonials'],
                    ];
                    foreach ($links as $link): ?>
                        <a href="<?= $link['href'] ?>" class="text-sm font-light text-muted-foreground hover:text-accent transition-colors duration-300 relative group">
                            <?= $link['label'] ?>
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-primary to-secondary group-hover:w-full transition-all duration-300"></span>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="flex items-center gap-4">
                    <button class="relative p-2 text-muted-foreground hover:text-accent transition-colors duration-300 group">
                         <!-- Placeholder for cart or other icon if needed -->
                    </button>
                    <a href="tel:+917736090699" class="hidden md:block px-6 py-2.5 bg-gradient-to-r from-primary to-secondary text-accent rounded text-sm font-light tracking-wide hover:shadow-lg hover:shadow-primary/40 hover:scale-105 transition-all duration-300">
                        Consult
                    </a>
                    <button id="mobile-menu-btn" class="md:hidden p-2 text-accent hover:bg-primary/20 rounded transition-colors duration-300">
                        <i data-lucide="menu" id="menu-icon"></i>
                        <i data-lucide="x" id="close-icon" class="hidden"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pt-6 border-t border-border/20 mt-6 space-y-4 animate-slideInLeft">
                <?php foreach ($links as $link): ?>
                    <a href="<?= $link['href'] ?>" class="block text-sm font-light text-muted-foreground hover:text-accent transition-colors duration-300 py-2">
                        <?= $link['label'] ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </nav>
    <main>
