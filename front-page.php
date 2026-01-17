<?php
/**
 * Front Page Template
 *
 * @package Colorist
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content container">
        <h1>Welcome to Colorist</h1>
        <p>The ultimate app for color enthusiasts, artists, and coloring book lovers. Manage your colored pencils, discover color combinations, create palettes, and match colors from your favorite videos.</p>
        <div class="hero-cta">
            <a href="<?php echo esc_url(home_url('/sign-up/')); ?>" class="btn btn-primary">Get Started Free</a>
            <a href="<?php echo esc_url(home_url('/features/')); ?>" class="btn btn-outline">Learn More</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section section">
    <div class="container">
        <h2 class="section-title">Powerful Features for Color Lovers</h2>
        <p class="section-subtitle">Everything you need to organize, discover, and create with colors</p>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📚</div>
                <h3>Inspiration Library</h3>
                <p>Build your personal library of inspiration videos and images. Import from YouTube and organize your favorite coloring tutorials and reference materials.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">✏️</div>
                <h3>Pencil Inventory</h3>
                <p>Manage all your colored pencil sets in one place. Track different brands and sizes, and easily access your collection whenever you need it.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🎨</div>
                <h3>Color Combos</h3>
                <p>Discover and save beautiful color combinations. Experiment with different pairings and build your own collection of favorite color schemes.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🌈</div>
                <h3>Color Palettes</h3>
                <p>Create custom color palettes for your projects. Organize colors by theme, mood, or project type for easy access during your coloring sessions.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🔄</div>
                <h3>Color Conversion</h3>
                <p>Convert colors between different pencil sets. Find the closest match in your collection when a tutorial uses a different brand than yours.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📺</div>
                <h3>Color Along</h3>
                <p>Match colors from videos and images to your pencil sets. Extract colors from any image and instantly find the closest matches in your collection.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📖</div>
                <h3>Coloring Books</h3>
                <p>Organize your coloring book collection. Track which books you own, favorite pages, and the palettes you've used for each project.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📔</div>
                <h3>Colorist Log</h3>
                <p>Keep a journal of your coloring sessions. Document which colors, palettes, and books you used, along with notes and inspirations.</p>
            </div>
        </div>
    </div>
</section>

<!-- Screenshots Section -->
<section class="screenshots-section section">
    <div class="container">
        <h2 class="section-title">See Colorist in Action</h2>
        <p class="section-subtitle">Beautiful screenshots showing how Colorist helps you organize and create with colors</p>

        <div class="screenshots-grid">
            <div class="screenshot-item">
                <div class="screenshot-placeholder">
                    App Screenshot: Dashboard Overview
                </div>
            </div>
            <div class="screenshot-item">
                <div class="screenshot-placeholder">
                    App Screenshot: Color Conversion Tool
                </div>
            </div>
            <div class="screenshot-item">
                <div class="screenshot-placeholder">
                    App Screenshot: Color Along Feature
                </div>
            </div>
            <div class="screenshot-item">
                <div class="screenshot-placeholder">
                    App Screenshot: Pencil Inventory
                </div>
            </div>
            <div class="screenshot-item">
                <div class="screenshot-placeholder">
                    App Screenshot: Color Palettes
                </div>
            </div>
            <div class="screenshot-item">
                <div class="screenshot-placeholder">
                    App Screenshot: Colorist Log
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Image Showcase -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Inspired by Colors</h2>
        <p class="section-subtitle">Beautiful imagery featuring colored pencils, color wheels, and vibrant palettes</p>

        <div class="image-showcase">
            <div class="showcase-item">
                <div style="text-align: center; color: var(--color-text-light);">Colored Pencils Image</div>
            </div>
            <div class="showcase-item">
                <div style="text-align: center; color: var(--color-text-light);">Color Wheel Image</div>
            </div>
            <div class="showcase-item">
                <div style="text-align: center; color: var(--color-text-light);">Color Palette Image</div>
            </div>
            <div class="showcase-item">
                <div style="text-align: center; color: var(--color-text-light);">Art Supplies Image</div>
            </div>
            <div class="showcase-item">
                <div style="text-align: center; color: var(--color-text-light);">Coloring Book Image</div>
            </div>
            <div class="showcase-item">
                <div style="text-align: center; color: var(--color-text-light);">Color Swatches Image</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Start Your Color Journey?</h2>
        <p>Join thousands of color enthusiasts who are already organizing their collections and creating beautiful art with Colorist.</p>
        <a href="<?php echo esc_url(home_url('/sign-up/')); ?>" class="btn btn-primary">Sign Up Free Today</a>
    </div>
</section>

<?php
get_footer();

