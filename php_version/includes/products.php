<?php
$services = [
    [
        'title' => 'Home Theatres',
        'category' => 'Residential',
        'description' => 'Bring the big screen to your living room. Our custom-designed home theatres deliver cinema-quality visuals, immersive surround sound, and elegant interiors.',
        'image' => 'assets/service-home-theatre.png',
        'badge' => 'CUSTOM',
    ],
    [
        'title' => 'Studio Sound Proofing',
        'category' => 'Professional',
        'description' => 'Control noise. Enhance clarity. With state-of-the-art soundproofing and acoustic treatments, we transform your space into the perfect environment for recording and mixing.',
        'image' => 'assets/service-studio.png',
        'badge' => 'ACOUSTICS',
    ],
    [
        'title' => 'Church & Auditorium',
        'category' => 'Large Venue',
        'description' => 'We design professional audio systems that ensure clarity, balance, and powerful sound across every corner. Every voice, every note, every word—heard perfectly.',
        'image' => 'assets/service-auditorium.png',
        'badge' => 'PRO AUDIO',
    ],
    [
        'title' => 'Hotels & Bar Audio',
        'category' => 'Commercial',
        'description' => 'Sound shapes guest experiences. Our premium audio solutions create the perfect ambiance—whether its soothing background music or immersive event sound systems.',
        'image' => 'assets/service-hospitality.png',
        'badge' => 'HOSPITALITY',
    ],
];
?>

<section class="py-32 px-6 md:px-12 min-h-screen bg-background relative overflow-hidden" id="services-gallery">
    <div class="max-w-7xl mx-auto">
        <div class="mb-20 space-y-4 text-center">
            <div class="flex items-center justify-center gap-3">
                <div class="w-1 h-8 bg-gradient-to-b from-primary to-secondary rounded-full"></div>
                <p class="text-accent text-xs font-light tracking-widest uppercase">Our Expertise</p>
                <div class="w-1 h-8 bg-gradient-to-b from-secondary to-primary rounded-full"></div>
            </div>
            <h2 class="font-serif text-5xl md:text-6xl font-light text-accent text-balance">Uncompromising Performance</h2>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <?php foreach ($services as $index => $service): ?>
                <div class="group relative overflow-hidden rounded-lg bg-card/40 border border-border/20 hover:border-primary/40 transition-all duration-500 opacity-0 translate-y-8 animate-on-scroll" style="transition-delay: <?= $index * 150 ?>ms;">
                    <!-- Badge -->
                    <div class="absolute top-4 right-4 z-20">
                        <span class="px-3 py-1 bg-background/80 backdrop-blur-md border border-primary/20 text-[10px] tracking-widest font-light text-primary rounded uppercase">
                            <?= $service['badge'] ?>
                        </span>
                    </div>

                    <!-- Image -->
                    <div class="h-[400px] overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-background via-transparent to-transparent z-10 opacity-60"></div>
                        <img src="<?= $service['image'] ?>" alt="<?= $service['title'] ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 grayscale group-hover:grayscale-0">
                    </div>

                    <!-- Content -->
                    <div class="absolute bottom-0 left-0 right-0 p-8 z-20 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <p class="text-primary text-xs tracking-widest uppercase mb-2"><?= $service['category'] ?></p>
                        <h3 class="font-serif text-2xl text-accent mb-2 group-hover:text-primary transition-colors duration-300">
                            <?= $service['title'] ?>
                        </h3>
                        <p class="text-muted-foreground font-light text-sm mb-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 line-clamp-2">
                            <?= $service['description'] ?>
                        </p>
                        
                        <div class="pt-4 border-t border-white/5 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-200">
                            <button class="text-sm text-accent hover:text-primary transition-colors duration-300 flex items-center gap-2">
                                Learn More <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
