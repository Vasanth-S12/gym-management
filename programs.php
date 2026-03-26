<?php include 'components/header.php'; ?>

<!-- Page Header -->
<section style="background: url('https://images.unsplash.com/photo-1540496905036-5937c1064743?q=80&w=2070&auto=format&fit=crop') center/cover; padding: 120px 0 60px; text-align: center; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(13, 15, 18, 0.85);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <h1>Our <span class="text-gradient">Programs</span></h1>
        <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto;">Discover tailored workouts designed to challenge and change you. Find your perfect fit below.</p>
    </div>
</section>

<!-- Programs Grid -->
<section style="background: var(--bg-color);">
    <div class="container">
        <div class="grid">
            <!-- Program 1 -->
            <div class="card">
                <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=2070&auto=format&fit=crop" alt="Crossfit" class="card-img">
                <div class="card-content">
                    <h3 class="card-title">Crossfit</h3>
                    <p class="card-text">High-intensity functional training that improves cardiovascular fitness, strength, and stamina.</p>
                    <a href="schedule.php" class="btn btn-outline" style="width: 100%; text-align: center;">View Schedule</a>
                </div>
            </div>
            <!-- Program 2 -->
            <div class="card">
                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070&auto=format&fit=crop" alt="Weightlifting" class="card-img">
                <div class="card-content">
                    <h3 class="card-title">Powerlifting</h3>
                    <p class="card-text">Focus on the big three: squat, bench, and deadlift. Build raw strength and explosive power.</p>
                    <a href="schedule.php" class="btn btn-outline" style="width: 100%; text-align: center;">View Schedule</a>
                </div>
            </div>
            <!-- Program 3 -->
            <div class="card">
                <img src="https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=2070&auto=format&fit=crop" alt="Yoga" class="card-img">
                <div class="card-content">
                    <h3 class="card-title">Ashtanga Yoga</h3>
                    <p class="card-text">Enhance flexibility, core strength, and mental clarity with guided flow and deep stretching.</p>
                    <a href="schedule.php" class="btn btn-outline" style="width: 100%; text-align: center;">View Schedule</a>
                </div>
            </div>
            <!-- Program 4 -->
            <div class="card">
                <img src="https://images.unsplash.com/photo-1599058945522-28d584b6f4ff?q=80&w=2069&auto=format&fit=crop" alt="Boxing" class="card-img">
                <div class="card-content">
                    <h3 class="card-title">Cardio Boxing</h3>
                    <p class="card-text">Burn calories and relieve stress with heavy bag work, pad drills, and conditioning.</p>
                    <a href="schedule.php" class="btn btn-outline" style="width: 100%; text-align: center;">View Schedule</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>
