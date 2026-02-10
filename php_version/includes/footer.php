    </main>
    <footer class="bg-card/60 border-t border-border/20 backdrop-blur-xl py-16 px-6 md:px-12">
        <div class="max-w-6xl mx-auto">
            <!-- Footer Content -->
            <div class="flex flex-col md:flex-row justify-between gap-12 mb-12">
                <!-- Brand -->
                <div class="space-y-4 max-w-sm">
                    <img src="assets/logo.png" alt="My Talkies - Home Theatre Acoustics & AV Systems" width="160" height="54" class="h-11 w-auto">
                    <p class="text-muted-foreground text-sm leading-relaxed font-light">
                        One-stop destination for theatre audio systems, luxury home theatres, professional sound installations, and soundproofing solutions.
                    </p>
                </div>

                <!-- Company -->
                <div class="text-left md:text-right">
                    <h3 class="font-serif text-sm font-light tracking-widest uppercase text-accent mb-6">Company</h3>
                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="#about" class="text-muted-foreground hover:text-accent transition-colors duration-300 font-light">
                                About
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-border/20 py-8 mb-8"></div>

            <!-- Bottom Section -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <p class="text-sm text-muted-foreground font-light">
                    © 2025 My Talkies. All rights reserved. Crafted for perfection.
                </p>
                <div class="flex gap-6">
                    <?php
                    $socials = [
                        ['icon' => 'facebook', 'label' => 'Facebook'],
                        ['icon' => 'instagram', 'label' => 'Instagram'],
                        ['icon' => 'twitter', 'label' => 'Twitter'],
                        ['icon' => 'linkedin', 'label' => 'LinkedIn'],
                    ];
                    foreach ($socials as $social): ?>
                        <button class="p-2 text-muted-foreground hover:text-primary hover:bg-primary/10 rounded transition-all duration-300 hover:scale-110" aria-label="<?= $social['label'] ?>">
                            <i data-lucide="<?= $social['icon'] ?>" style="width: 20px; height: 20px;"></i>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        lucide.createIcons();
    </script>
    <script src="js/main.js"></script>
</body>
</html>
