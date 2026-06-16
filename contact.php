<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - CelestialGems</title>
  <meta name="description" content="Get in touch with CelestialGems. Visit our store, call us, or chat with our AI astrologer for gem recommendations.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
   <?php include 'includes/navbar.php'; ?>
  <!-- PAGE HEADER -->
  <div class="page-header">
    <div class="star-field" style="position:absolute;inset:0;opacity:0.2;"></div>
    <div style="position:relative;z-index:2;">
      <span class="section-label">Get In Touch</span>
      <h1 class="section-title mt-2">Contact <span class="text-gradient-gold">CelestialGems</span></h1>
      <p class="section-desc">Visit our store, send us a message, or get instant guidance from our AI Astrologer chatbot below.</p>
    </div>
  </div>
  <!-- CONTACT INFO + FORM -->
  <section class="py-5">
    <div class="container py-5">
      <div class="row g-5">
        <!-- Info -->
        <div class="col-lg-6 scroll-animate">
          <h2 style="font-size:1.75rem; font-weight:700; color:var(--fg); margin-bottom:2rem;">Visit <span class="text-gradient-gold">Our Store</span></h2>
          <div class="d-flex gap-3 mb-4">
            <div class="contact-icon-box"><i class="bi bi-geo-alt"></i></div>
            <div>
              <h5 style="color:var(--fg); font-size:1rem;">Address</h5>
              <p class="text-muted" style="font-size:0.875rem;">123, Gem Street, Jewellers Market<br>Mumbai, Maharashtra 400001</p>
            </div>
          </div>
          <div class="d-flex gap-3 mb-4">
            <div class="contact-icon-box"><i class="bi bi-telephone"></i></div>
            <div>
              <h5 style="color:var(--fg); font-size:1rem;">Phone</h5>
              <p class="text-muted" style="font-size:0.875rem;">+91 98765 43210<br>+91 98765 43211</p>
            </div>
          </div>
          <div class="d-flex gap-3 mb-4">
            <div class="contact-icon-box"><i class="bi bi-envelope"></i></div>
            <div>
              <h5 style="color:var(--fg); font-size:1rem;">Email</h5>
              <p class="text-muted" style="font-size:0.875rem;">info@celestialgems.com<br>support@celestialgems.com</p>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div class="contact-icon-box"><i class="bi bi-clock"></i></div>
            <div>
              <h5 style="color:var(--fg); font-size:1rem;">Hours</h5>
              <p class="text-muted" style="font-size:0.875rem;">Mon - Sat: 10:00 AM - 8:00 PM<br>Sunday: 11:00 AM - 6:00 PM</p>
            </div>
          </div>
        </div>
        <!-- Form -->
        <div class="col-lg-6 scroll-animate">
          <div class="card" style="padding:2rem;">
            <form onsubmit="handleContactForm(event)">
              <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-input" placeholder="Your name" required>
              </div>
              <div class="row g-3 mb-3">
                <div class="col-sm-6">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-input" placeholder="your@email.com" required>
                </div>
                <div class="col-sm-6">
                  <label class="form-label">Phone</label>
                  <input type="tel" class="form-input" placeholder="+91 98765 43210">
                </div>
              </div>
              <div class="mb-4">
                <label class="form-label">Message</label>
                <textarea class="form-input" rows="4" placeholder="Tell us about your gemstone needs..." required style="resize:none;"></textarea>
              </div>
              <button type="submit" class="btn-gold w-100">
                <i class="bi bi-send"></i> Send Message
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- CHATBOT -->
  <section id="chatbot" class="py-5 bg-gradient-hero" style="position:relative; overflow:hidden;">
    <div class="star-field" style="position:absolute;inset:0;opacity:0.2;"></div>
    <div class="container py-4" style="position:relative; z-index:2;">
      <div class="text-center mb-5 scroll-animate">
        <span class="section-label">AI Astrologer</span>
        <h2 class="section-title">Ask the <span class="text-gradient-gold">Cosmic Guide</span></h2>
        <p class="section-desc">Get instant guidance on which gemstone aligns with your destiny. Our AI astrologer is here 24/7.</p>
      </div>
      <div class="chatbot-window scroll-animate">
        <div class="card" style="border-radius:0.75rem;">
          <!-- Header -->
          <div class="chat-header">
            <img src="images/astrologer-avatar.png" alt="Astrologer">
            <div>
              <h5 style="font-size:0.875rem; font-weight:600; color:var(--fg); margin:0;">Celestial Guide</h5>
              <div class="d-flex align-items-center gap-2">
                <span class="online-dot"></span>
                <small class="text-muted" style="font-size:0.7rem;">Online</small>
              </div>
            </div>
            <i class="bi bi-stars text-primary ms-auto"></i>
          </div>
          <!-- Messages -->
          <div class="chat-messages" id="chatMessages">
            <div class="chat-message">
              <div class="chat-avatar bot"><i class="bi bi-robot"></i></div>
              <div class="chat-bubble bot-bubble">🔮 Namaste! I am your celestial gemstone guide. Ask me about which gemstone is right for you, gemstone properties, zodiac compatibility, or how to care for your precious stones.</div>
            </div>
          </div>
          <!-- Quick Questions -->
          <div class="quick-questions">
            <button class="quick-btn">Which gem suits my zodiac?</button>
            <button class="quick-btn">Best gem for career growth?</button>
            <button class="quick-btn">How to cleanse my gemstone?</button>
            <button class="quick-btn">Which gem for love life?</button>
          </div>
          <!-- Input -->
          <form class="chat-input-area" id="chatForm">
            <input type="text" class="form-input" id="chatInput" placeholder="Ask about your gemstone destiny..." style="flex:1;">
            <button type="submit" class="chat-send-btn"><i class="bi bi-send"></i></button>
          </form>
        </div>
      </div>
    </div>
  </section>
  <!-- MAP placeholder -->
  <section class="py-5">
    <div class="container py-4">
      <div class="text-center mb-4 scroll-animate">
        <span class="section-label">Find Us</span>
        <h2 class="section-title">Our <span class="text-gradient-gold">Location</span></h2>
      </div>
      <div class="scroll-animate" style="border-radius:0.75rem; overflow:hidden; border:1px solid var(--border);">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3773.857697347104!2d72.8319!3d18.9489!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTjCsDU2JzU2LjAiTiA3MsKwNDknNTQuOCJF!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" width="100%" height="400" style="border:0; filter:invert(90%) hue-rotate(180deg);" allowfullscreen="" loading="lazy"></iframe>
      </div>
    </div>
  </section>
  <?php include 'includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/js/main.js"></script>
</body>
</html>
