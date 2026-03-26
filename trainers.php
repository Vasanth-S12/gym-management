<?php include 'components/header.php'; ?>

<!-- Page Header -->
<section style="background: url('https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=2070&auto=format&fit=crop') center/cover; padding: 120px 0 60px; text-align: center; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(13, 15, 18, 0.85);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <h1>Meet Our <span class="text-gradient">Trainers</span></h1>
        <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto;">Elite professionals dedicated to guiding your fitness journey.</p>
    </div>
</section>

<!-- Trainers Grid -->
<section style="background: var(--bg-surface-light);">
    <div class="container">
        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
            <!-- Trainer 1 -->
            <div class="card" style="text-align: center; background: var(--bg-surface);">
                <img src="https://images.unsplash.com/photo-1567013127596-1ea5e28a50ed?q=80&w=2070&auto=format&fit=crop" alt="John Doe" class="card-img" style="height: 300px; object-position: top;">
                <div class="card-content">
                    <h3 class="card-title">Marcus Thorne</h3>
                    <p style="color: var(--accent-color); font-weight: 600; margin-bottom: 15px;">Head Coach / Crossfit</p>
                    <p class="card-text">"Push past the barriers your mind builds. Your body can handle it."</p>
                    <div style="display: flex; justify-content: center; gap: 15px;">
                        <a href="#" style="color: var(--text-secondary);"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: var(--text-secondary);"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Trainer 2 -->
            <div class="card" style="text-align: center; background: var(--bg-surface);">
                <img src="https://images.unsplash.com/photo-1620804595232-a1f7cc0e4d26?q=80&w=1964&auto=format&fit=crop" alt="Jane Smith" class="card-img" style="height: 300px; object-position: top;">
                <div class="card-content">
                    <h3 class="card-title">Elena Rodriguez</h3>
                    <p style="color: var(--accent-color); font-weight: 600; margin-bottom: 15px;">Yoga & Mobility</p>
                    <p class="card-text">"Flexibility is not just about the body; it's about a flexible mind."</p>
                    <div style="display: flex; justify-content: center; gap: 15px;">
                        <a href="#" style="color: var(--text-secondary);"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: var(--text-secondary);"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>

            <!-- Trainer 3 -->
            <div class="card" style="text-align: center; background: var(--bg-surface);">
                <img src="https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?q=80&w=2070&auto=format&fit=crop" alt="Mike Johnson" class="card-img" style="height: 300px; object-position: top;">
                <div class="card-content">
                    <h3 class="card-title">David Vance</h3>
                    <p style="color: var(--accent-color); font-weight: 600; margin-bottom: 15px;">Strength & Conditioning</p>
                    <p class="card-text">"Lifting heavy weights changes the way you perceive the world."</p>
                    <div style="display: flex; justify-content: center; gap: 15px;">
                        <a href="#" style="color: var(--text-secondary);"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: var(--text-secondary);"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>
