<?php get_header(); ?>

<!-- Hero Section -->
<section id="hero" class="hero" style="background: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/hero-bg.jpg') center/cover no-repeat;">
    <div class="overlay" style="background: rgba(0,0,0,0.5); position:absolute; inset:0;"></div>
    <div class="hero-content" style="position:relative; text-align:center; color:#fff; padding:100px 20px;">
        <h1>Welcome to LogiPrompt Techno Solutions</h1>
        <p>Modern Websites | Web Design | Development | SEO</p>
        <a href="#contact" class="btn" style="background:#ff7a18;color:#fff;padding:15px 30px;border-radius:30px;text-decoration:none;">Get Started</a>
    </div>
</section>

<!-- About Us Section -->
<section id="about" class="about" style="padding:80px 20px; text-align:center; background:#f4f6f8;">
    <div class="container">
        <h2>About Us</h2>
        <p>LogiPrompt Techno Solutions is a professional web development company dedicated to creating modern, responsive, and user-friendly websites. We help businesses establish a strong digital presence through clean design, reliable performance, and innovative technology.</p>
        <p>We specialize in website design, web development, and SEO optimization, ensuring that every website we build is visually appealing, fast, and optimized for search engines. Our solutions are designed to work seamlessly across all devices, providing an excellent user experience.</p>
        <p>At LogiPrompt Techno Solutions, we follow a transparent and client-focused approach. We work closely with our clients to understand their business goals and transform ideas into effective digital solutions. From planning and design to development and launch, we maintain high standards of quality at every stage.</p>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="services" style="padding:80px 20px; text-align:center; background:#fff;">
    <div class="container">
        <h2>Our Services</h2>
        <p>Our services include Web Design, Development, and SEO solutions tailored to grow your business.</p>
        <div class="services-grid" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:30px; margin-top:40px;">
            <div class="service-box" style="padding:20px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1);">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/web-design.jpg" alt="Web Design" style="width:100%; height:200px; object-fit:cover; border-radius:10px;">
                <h3>Web Design</h3>
                <p>We create modern, user-friendly designs that leave a lasting impression.</p>
            </div>
            <div class="service-box" style="padding:20px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1);">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/development.jpg" alt="Development" style="width:100%; height:200px; object-fit:cover; border-radius:10px;">
                <h3>Development</h3>
                <p>We build fast, responsive, and scalable websites using modern technologies.</p>
            </div>
            <div class="service-box" style="padding:20px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1);">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/seo.jpg" alt="SEO" style="width:100%; height:200px; object-fit:cover; border-radius:10px;">
                <h3>SEO Optimization</h3>
                <p>We help improve your website ranking and visibility on search engines.</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact" style="padding:80px 20px; background: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/contact-bg.jpg') center/cover no-repeat; position:relative; color:#fff;">
    <div class="overlay" style="position:absolute; inset:0; background: rgba(0,0,0,0.6);"></div>
    <div class="container" style="position:relative; z-index:1; max-width:500px; margin:auto; text-align:center;">
        <h2>Contact Us</h2>
        <form>
            <input type="text" placeholder="Name" required style="width:100%; padding:12px; margin:10px 0; border-radius:8px; border:none;">
            <input type="email" placeholder="Email" required style="width:100%; padding:12px; margin:10px 0; border-radius:8px; border:none;">
            <textarea placeholder="Message" required style="width:100%; padding:12px; margin:10px 0; border-radius:8px; border:none;"></textarea>
            <button type="submit" style="background:#ff7a18; border:none; padding:12px 25px; border-radius:25px; color:#fff; cursor:pointer;">Send</button>
        </form>
    </div>
</section>

<?php get_footer(); ?>
