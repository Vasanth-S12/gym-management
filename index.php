<?php include 'components/header.php'; ?>

<!-- Hero Section -->
<section class="hero" style="padding-top: 0; background: linear-gradient(to right, rgba(13, 15, 18, 0.95), rgba(13, 15, 18, 0.4)), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070&auto=format&fit=crop') center/cover;">
    <div class="container">
        <div class="hero-content">
            <h1>IGNITE <span class="text-gradient">YOUR</span> POTENTIAL</h1>
            <p>Experience the ultimate fitness journey. World-class facilities, elite trainers, and a community that pushes you further. Welcome to Ignite Fitness.</p>
            <div class="hero-btns">
                <a href="membership.php" class="btn btn-primary">Start Your Free Trial</a>
                <a href="programs.php" class="btn btn-outline">Explore Programs</a>
            </div>
        </div>
    </div>
</section>

<!-- Features Snippet -->
<section style="background: var(--bg-surface-light);">
    <div class="container">
        <h2 style="font-size: 2rem; margin-bottom: 50px;">Why Choose <span class="text-gradient">Us</span>?</h2>
        <div class="grid" style="grid-template-columns: repeat(3, 1fr); gap: 40px; text-align: center;">
            <div style="padding: 20px;">
                <i class="fas fa-dumbbell" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 20px;"></i>
                <h3 style="margin-bottom: 10px;">Premium Equipment</h3>
                <p style="color: var(--text-secondary);">State-of-the-art machines and free weights imported from industry leaders.</p>
            </div>
            <div style="padding: 20px;">
                <i class="fas fa-users" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 20px;"></i>
                <h3 style="margin-bottom: 10px;">Expert Trainers</h3>
                <p style="color: var(--text-secondary);">Certified coaches dedicated to helping you smash your fitness goals.</p>
            </div>
            <div style="padding: 20px;">
                <i class="fas fa-heartbeat" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 20px;"></i>
                <h3 style="margin-bottom: 10px;">Diverse Classes</h3>
                <p style="color: var(--text-secondary);">From high-intensity Crossfit to relaxing Yoga, we have something for everyone.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="background: linear-gradient(135deg, var(--bg-surface) 0%, rgba(0, 255, 136, 0.05) 100%); text-align: center;">
    <div class="container" style="max-width: 800px;">
        <h2>Ready to <span class="text-gradient">Transform</span>?</h2>
        <p style="color: var(--text-secondary); margin-bottom: 30px; font-size: 1.2rem;">Join today and get 20% off your first month. No hidden fees, cancel anytime.</p>
        <a href="membership.php" class="btn btn-primary" style="font-size: 1.2rem; padding: 15px 40px;">Become a Member</a>
    </div>
</section>

<?php include 'components/footer.php'; ?>
