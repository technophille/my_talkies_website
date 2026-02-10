<?php
$features = [
    [
        'icon' => 'volume-2',
        'title' => 'Custom-Designed',
        'description' => 'Bring the big screen to your living room. Our custom-designed home theatres deliver cinema-quality visuals, immersive surround sound, and elegant interiors—crafted for the ultimate family entertainment experience.',
    ],
    [
        'icon' => 'zap',
        'title' => 'Professional Audio Systems',
        'description' => 'From auditoriums to churches and hotels, we design professional audio systems that ensure clarity, balance, and powerful sound across every corner of your venue. Every voice, every note, every word—heard perfectly.',
    ],
    [
        'icon' => 'palette',
        'title' => 'Soundproofing And Acoustic',
        'description' => 'Control noise. Enhance clarity. With state-of-the-art soundproofing and acoustic treatments, we transform your space into the perfect environment for movies, music, worship, or business gatherings.',
    ],
    [
        'icon' => 'smartphone',
        'title' => 'Touch Control',
        'description' => 'Control your entire audio-visual setup with a single touch. We integrate your system with smart home technology, giving you seamless access to sound, lighting, and visuals—all from your phone or tablet.',
    ],
    [
        'icon' => 'audio-waveform',
        'title' => 'Custom Installations',
        'description' => 'Every space is unique, and so are our solutions. From hidden speakers to automated theatre controls, our tailor-made installations combine performance with aesthetics—designed to match your lifestyle and interiors.',
    ],
    [
        'icon' => 'shield',
        'title' => 'Hospitality Solutions',
        'description' => 'For hotels, resorts, and restaurants, sound shapes guest experiences. Our premium audio and acoustic solutions create the perfect ambiance—whether its soothing background music or immersive event sound systems.',
    ],
];
?>

<section class="py-32 px-6 md:px-12 bg-gradient-to-b from-background via-card/30 to-background relative overflow-hidden" id="services">
    <div class="absolute top-1/2 right-0 w-1/3 h-1/3 bg-secondary/5 rounded-full blur-3xl -translate-y-1/2 -translate-x-1/4"></div>

    <div class="max-w-6xl mx-auto relative z-10">
        <div class="mb-20 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-1 h-8 bg-gradient-to-b from-primary to-secondary rounded-full"></div>
                <p class="text-accent text-xs font-light tracking-widest uppercase">Why Choose My talkies</p>
            </div>
            <h2 class="font-serif text-5xl md:text-6xl font-light text-accent text-balance">Engineered Excellence</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <?php foreach ($features as $index => $feature): ?>
                <div class="group p-8 rounded-lg border border-border/20 bg-card/40 backdrop-blur-sm hover:bg-card/60 hover:border-primary/30 transition-all duration-500 cursor-pointer opacity-0 translate-y-8 animate-on-scroll" style="transition-delay: <?= $index * 100 ?>ms;">
                    <div class="mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-primary/20 to-secondary/20 rounded-lg flex items-center justify-center group-hover:from-primary/40 group-hover:to-secondary/40 transition-all duration-300">
                            <i data-lucide="<?= $feature['icon'] ?>" class="w-7 h-7 text-primary group-hover:scale-110 transition-transform duration-300"></i>
                        </div>
                    </div>
                    <h3 class="font-serif text-xl font-light text-accent mb-3 group-hover:text-primary transition-colors duration-300">
                        <?= $feature['title'] ?>
                    </h3>
                    <p class="text-muted-foreground font-light leading-relaxed text-sm text-left">
                        <?= $feature['description'] ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
