<section class="py-32 px-6 md:px-12 bg-background relative overflow-hidden" id="gallery">
    <div class="max-w-7xl mx-auto">
        <div class="mb-20 space-y-4 text-center">
            <div class="flex items-center justify-center gap-3">
                <div class="w-1 h-8 bg-gradient-to-b from-primary to-secondary rounded-full"></div>
                <p class="text-accent text-xs font-light tracking-widest uppercase">Our Work</p>
                <div class="w-1 h-8 bg-gradient-to-b from-secondary to-primary rounded-full"></div>
            </div>
            <h2 class="font-serif text-5xl md:text-6xl font-light text-accent text-balance">Gallery</h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            $gallery_images = [
                'assets/service-home-theatre.png', // Reusing generated images for now
                'assets/service-studio.png',
                'assets/service-auditorium.png',
                'assets/service-hospitality.png',
                'assets/hero-bg.png',
                'assets/about-us.png'
            ];
            
            foreach ($gallery_images as $index => $image): ?>
                <div class="group relative aspect-square overflow-hidden rounded-lg cursor-pointer animate-on-scroll opacity-0 translate-y-8" style="transition-delay: <?= $index * 100 ?>ms;">
                    <div class="absolute inset-0 bg-gradient-to-t from-background/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                    <img src="<?= $image ?>" alt="Project Gallery Image" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute bottom-6 left-6 z-20 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                        <div class="p-3 bg-primary/20 backdrop-blur-md rounded-full text-primary">
                            <i data-lucide="zoom-in" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
