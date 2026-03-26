<?php include 'components/header.php'; ?>

<!-- Page Header -->
<section style="background: url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=2070&auto=format&fit=crop') center/cover; padding: 120px 0 60px; text-align: center; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(13, 15, 18, 0.85);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <h1><span class="text-gradient">Contact</span> Us</h1>
        <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto;">Have questions? Ready to start? Calculate your BMI below and get in touch.</p>
    </div>
</section>

<!-- Contact Content -->
<section style="background: var(--bg-surface-light);">
    <div class="container">
        <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 60px;">
            
            <!-- Contact Info -->
            <div>
                <h2 style="text-align: left; margin-bottom: 30px;">Get In <span class="text-gradient">Touch</span></h2>
                <div style="margin-bottom: 20px;">
                    <h3 style="color: var(--accent-color); margin-bottom: 5px; font-size: 1.2rem;"><i class="fas fa-map-marker-alt"></i> Location</h3>
                    <p style="color: var(--text-secondary);">123 Neon Ave, Cyber City, CA 90210</p>
                </div>
                <div style="margin-bottom: 20px;">
                    <h3 style="color: var(--accent-color); margin-bottom: 5px; font-size: 1.2rem;"><i class="fas fa-phone"></i> Phone</h3>
                    <p style="color: var(--text-secondary);">+1 (555) 123-4567</p>
                </div>
                <div style="margin-bottom: 40px;">
                    <h3 style="color: var(--accent-color); margin-bottom: 5px; font-size: 1.2rem;"><i class="fas fa-envelope"></i> Email</h3>
                    <p style="color: var(--text-secondary);">hello@ignitefitness.com</p>
                </div>
                
                <h3 style="margin-bottom: 20px; font-size: 1.5rem;">Send a Message</h3>
                <form>
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" placeholder="Your Name">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" placeholder="Your Email">
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea class="form-control" rows="4" placeholder="How can we help?"></textarea>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="alert('Message Sent (Demo)')">Send Message</button>
                </form>
            </div>

            <!-- BMI Calculator -->
            <div>
                <div class="calculator-box">
                    <h2 style="text-align: left; margin-bottom: 10px;">BMI <span class="text-gradient">Calculator</span></h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">Calculate your Body Mass Index to figure out your weight category.</p>
                    
                    <form id="bmi-form">
                        <div class="form-group">
                            <label for="height">Height (in cm)</label>
                            <input type="number" id="height" class="form-control" placeholder="e.g. 175" required>
                        </div>
                        <div class="form-group">
                            <label for="weight">Weight (in kg)</label>
                            <input type="number" id="weight" class="form-control" placeholder="e.g. 70" required>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Calculate BMI</button>
                    </form>

                    <div id="bmi-result">
                        <!-- Result injected via JS -->
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>
