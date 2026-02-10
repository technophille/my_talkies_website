<section class="py-32 px-6 md:px-12 bg-gradient-to-b from-background via-card/20 to-background relative overflow-hidden" id="about">
    <div class="absolute bottom-1/4 right-0 w-1/2 h-96 bg-primary/5 rounded-full blur-3xl -translate-x-1/4"></div>

    <div class="max-w-6xl mx-auto relative z-10">
        <div class="mb-20 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-1 h-8 bg-gradient-to-b from-primary to-secondary rounded-full"></div>
                <p class="text-accent text-xs font-light tracking-widest uppercase">Our Philosophy</p>
            </div>
            <h2 class="font-serif text-5xl md:text-6xl font-light text-accent text-balance">
                About Us
            </h2>
        </div>

        <!-- Two Column Layout -->
        <div class="grid md:grid-cols-2 gap-16 items-center mb-20">
            <div class="space-y-8 order-2 md:order-1">
                <p class="text-muted-foreground leading-relaxed font-light text-lg">
                    At My Talkies, we believe sound is more than just audio—it’s an experience. With years of expertise in home entertainment systems, professional sound installations, and acoustic treatment, we are committed to creating environments where sound inspires, uplifts, and connects.
                </p>
                <p class="text-muted-foreground leading-relaxed font-light text-lg mt-4">
                    Whether it’s designing a cinema-like theatre at home, enhancing worship with crystal-clear church acoustics, or optimizing the soundproofing of hotels and auditoriums, our mission is simple: to deliver sound that moves you.
                </p>
                <ul class="space-y-4">
                    <?php
                    $points = [
                        "Precision: Every sound is tuned for clarity.",
                        "Innovation: Using the latest global technologies.",
                        "Customization: No two spaces are alike, and neither are our solutions.",
                        "Experience: Helping homes and institutions bring their visions to life.",
                    ];
                    foreach ($points as $point): ?>
                        <li class="flex gap-4 items-start group cursor-pointer">
                            <i data-lucide="check-circle-2" class="w-5 h-5 text-primary flex-shrink-0 mt-0.5 group-hover:text-secondary transition-colors duration-300"></i>
                            <span class="text-muted-foreground font-light group-hover:text-accent transition-colors duration-300">
                                <?= $point ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="relative h-96 md:h-full min-h-96 order-1 md:order-2 overflow-hidden rounded-lg group">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-secondary/20 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <img src="assets/about-us.png" alt="Manufacturing process" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            </div>
        </div>

        <!-- Stats Section -->
        <div class="grid md:grid-cols-4 gap-8 bg-gradient-to-r from-primary/10 via-secondary/10 to-primary/10 rounded-xl p-12 border border-border/30 backdrop-blur-sm animate-on-scroll opacity-0 translate-y-8">
            <?php
            $stats = [
                ['number' => 50, 'label' => 'Experts', 'suffix' => '+'],
                ['number' => 500, 'label' => 'Happy Clients', 'suffix' => '+'],
                ['number' => 15, 'label' => 'Experience', 'suffix' => '+'],
                ['number' => 2000, 'label' => 'Projects', 'suffix' => '+'],
            ];
            foreach ($stats as $stat): ?>
                <div class="text-center space-y-2 group cursor-pointer">
                    <p class="font-serif text-5xl font-light text-primary group-hover:text-secondary transition-colors duration-300">
                        <span data-counter="true" data-target-value="<?= $stat['number'] ?>">0</span>
                        <span class="text-3xl"><?= $stat['suffix'] ?></span>
                    </p>
                    <p class="text-muted-foreground font-light text-sm uppercase tracking-wide"><?= $stat['label'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
