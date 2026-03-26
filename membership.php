<?php include 'components/header.php'; ?>

<!-- Page Header -->
<section style="background: url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?q=80&w=2070&auto=format&fit=crop') center/cover; padding: 120px 0 60px; text-align: center; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(13, 15, 18, 0.85);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <h1><span class="text-gradient">Join</span> The Club</h1>
        <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto;">Select your plan below and start your fitness journey today. No hidden fees, ever.</p>
    </div>
</section>

<!-- Membership Flow -->
<section style="background: var(--bg-color);">
    <div class="container">
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert alert-success">
                🎉 Registration Successful! Welcome to Ignite Fitness. Our team will contact you shortly.
            </div>
        <?php elseif (isset($_GET['status']) && $_GET['status'] == 'error'): ?>
            <div class="alert alert-error">
                ❌ Registration Failed! An error occurred or the email is already registered.
            </div>
        <?php endif; ?>

        <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 60px; align-items: start;">
            
            <!-- Pricing Cards (Left) -->
            <div>
                <h2 style="text-align: left; margin-bottom: 30px;">Choose Your <span class="text-gradient">Plan</span></h2>
                
                <div class="pricing-card" style="margin-bottom: 30px;">
                    <h3 style="font-size: 1.5rem;">Basic Pass</h3>
                    <div class="price">$49<span>/mo</span></div>
                    <ul class="features-list">
                        <li>Access to all gym equipment</li>
                        <li>Locker room access</li>
                        <li>Open 24/7</li>
                    </ul>
                </div>

                <div class="pricing-card popular" style="margin-bottom: 30px; background: var(--bg-surface-light);">
                    <div class="badge">Most Popular</div>
                    <h3 style="font-size: 1.5rem;">Elite Membership</h3>
                    <div class="price">$89<span>/mo</span></div>
                    <ul class="features-list">
                        <li>All Basic Pass features</li>
                        <li>Access to ALL Group Classes</li>
                        <li>Monthly BMI / Body Composition test</li>
                    </ul>
                </div>

            </div>

            <!-- Registration Form (Right) -->
            <div>
                <div class="calculator-box">
                    <h2 style="text-align: left; margin-bottom: 10px;">Membership Registration</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">Fill out the form below. Payment is collected on your first visit.</p>
                    
                    <form action="process_membership.php" method="POST">
                        <div class="form-group">
                            <label for="full_name">Full Name</label>
                            <input type="text" name="full_name" id="full_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" name="phone" id="phone" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="plan_type">Select Plan</label>
                            <select name="plan_type" id="plan_type" class="form-control" required>
                                <option value="" disabled selected>-- Choose a Plan --</option>
                                <option value="Basic">Basic Pass - $49/mo</option>
                                <option value="Elite">Elite Membership - $89/mo</option>
                                <option value="Personal Training">1-on-1 DB Package - $199/mo</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Complete Registration</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>
