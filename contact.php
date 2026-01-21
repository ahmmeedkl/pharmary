<?php
include 'php/header.php';
?>

<div style="padding: 4rem 5%;">
    <div style="text-align: center; max-width: 800px; margin: 0 auto 4rem;">
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Get in Touch</h1>
        <p style="color: var(--text-muted);">Have questions about our medicines or your order? Our team of professional pharmacists is here to help you 24/7.</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 4rem;">
        <div style="background: white; padding: 2.5rem; border-radius: 20px; box-shadow: var(--shadow);">
            <div style="margin-bottom: 2rem;">
                <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div style="width: 50px; height: 50px; background: rgba(16, 185, 129, 0.1); color: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 4px;">Call Us</h4>
                        <p style="color: var(--text-muted);">+1 (234) 567-890</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div style="width: 50px; height: 50px; background: rgba(59, 130, 246, 0.1); color: var(--secondary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 4px;">Email Us</h4>
                        <p style="color: var(--text-muted);">support@pharmacare.com</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <div style="width: 50px; height: 50px; background: rgba(244, 63, 94, 0.1); color: var(--accent-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 4px;">Visit Us</h4>
                        <p style="color: var(--text-muted);">123 Health Ave, Wellness City</p>
                    </div>
                </div>
            </div>

            <div style="border-top: 1px solid var(--border-color); padding-top: 2rem;">
                <h4 style="margin-bottom: 1rem;">Working Hours</h4>
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span>Mon - Fri</span>
                    <span style="color: var(--primary-color);">08:00 AM - 10:00 PM</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Sat - Sun</span>
                    <span style="color: var(--primary-color);">09:00 AM - 08:00 PM</span>
                </div>
            </div>
        </div>

        <div style="background: white; padding: 2.5rem; border-radius: 20px; box-shadow: var(--shadow);">
            <form action="php/contact-process.php" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="name" required placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label>Your Email</label>
                        <input type="email" name="email" required placeholder="john@example.com">
                    </div>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" required placeholder="How can we help?">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="5" style="width: 100%; padding: 0.8rem; border: 1px solid var(--border-color); border-radius: 8px; font-family: inherit;" required placeholder="Enter your message here..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Send Message</button>
            </form>
        </div>
    </div>

    <div style="margin-top: 4rem; height: 400px; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow);">
        <!-- Placeholder for Google Map -->
         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3451.642938173663!2d31.2357!3d30.0444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145840d24c08502d%3A0xe54950e3032d88e!2sCairo%20Opera%20House!5e0!3m2!1sen!2seg!4v1642191924000!5m2!1sen!2seg" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</div>

<?php include 'php/footer.php'; ?>
