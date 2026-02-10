<?php
$testimonials = [
    [
        'quote' => 'The sound quality transcends expectation. Lumina transformed my entire entertainment experience into something extraordinary.',
        'author' => 'Marcus Johnson',
        'role' => 'Audio Collector & Enthusiast',
        'rating' => 5,
    ],
    [
        'quote' => 'Flawless installation and white-glove support. Every detail was handled with impeccable professionalism.',
        'author' => 'Sarah Chen',
        'role' => 'Interior Designer',
        'rating' => 5,
    ],
    [
        'quote' => 'This is the pinnacle of luxury audio. An investment that delivers pure sonic perfection every single day.',
        'author' => 'David Mitchell',
        'role' => 'Professional Audiophile',
        'rating' => 5,
    ],
];
?>

<section class="py-32 px-6 md:px-12 bg-gradient-to-b from-background to-card/40 relative overflow-hidden" id="gallery">
    <div class="absolute top-1/2 left-0 w-1/3 h-1/3 bg-secondary/5 rounded-full blur-3xl -translate-y-1/2 -translate-x-1/4"></div>

    <div class="max-w-6xl mx-auto relative z-10">
        <div class="mb-20 space-y-4 text-center">
            <div class="flex items-center justify-center gap-3">
                <div class="w-1 h-8 bg-gradient-to-b from-primary to-secondary rounded-full"></div>
                <p class="text-accent text-xs font-light tracking-widest uppercase">Voice of Excellence</p>
                <div class="w-1 h-8 bg-gradient-to-b from-secondary to-primary rounded-full"></div>
            </div>
            <h2 class="font-serif text-5xl md:text-6xl font-light text-accent text-balance">
                Loved by Discerning Audiences
            </h2>
        </div>

        <!-- Testimonials Grid -->
        <div class="grid md:grid-cols-3 gap-8">
            <?php foreach ($testimonials as $index => $testimonial): ?>
                <div class="group transition-all duration-700 opacity-0 translate-y-8 animate-on-scroll" style="transition-delay: <?= $index * 100 ?>ms;">
                    <div class="bg-card/40 backdrop-blur-sm rounded-lg p-8 border border-border/20 hover:border-primary/40 hover:bg-card/60 transition-all duration-300 h-full flex flex-col group-hover:shadow-2xl group-hover:shadow-primary/10">
                        <!-- Star Rating -->
                        <div class="flex gap-2 mb-6">
                            <?php for($i = 0; $i < $testimonial['rating']; $i++): ?>
                                <i data-lucide="star" class="w-4 h-4 fill-primary text-primary group-hover:scale-110 transition-transform duration-300" style="transition-delay: <?= $i * 50 ?>ms"></i>
                            <?php endfor; ?>
                        </div>

                        <!-- Quote -->
                        <p class="text-muted-foreground leading-relaxed mb-8 italic font-light flex-1">
                            "<?= $testimonial['quote'] ?>"
                        </p>

                        <!-- Author -->
                        <div class="border-t border-border/20 pt-6">
                            <p class="font-light text-accent group-hover:text-primary transition-colors duration-300">
                                <?= $testimonial['author'] ?>
                            </p>
                            <p class="text-sm text-muted-foreground font-light"><?= $testimonial['role'] ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
