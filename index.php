<?php
session_start();
$db = new SQLite3('./assets/db/database.sqlite');

if (!$db) {
  die("Database connection failed: " . $db->lastErrorMsg());
}

$services = $db->query('SELECT * FROM services');
$vehicles = $db->query('SELECT * FROM vehicles');
$text = $db->query('SELECT * FROM settings');
$socials = $db->query('SELECT name, link FROM social_links');
$textRow = $text->fetchArray(SQLITE3_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['firstName'] . " " . $_POST['lastName'];
  $msg = $_POST['message'];
  $timestamp = date("Y-m-d H:i:s");

  if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $sql = "INSERT INTO contact_queries (name, content, email, created_at) VALUES (:name, :msg, :email, :time);";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
  } else {
    $sql = "INSERT INTO contact_queries (name, content, created_at) VALUES (:name, :msg, :time);";
    $stmt = $db->prepare($sql);
  }

  $stmt->bindValue(':name', $name, SQLITE3_TEXT);
  $stmt->bindValue(':msg', $msg, SQLITE3_TEXT);
  $stmt->bindValue(':time', $timestamp, SQLITE3_TEXT);

  $stmt->execute();
  echo $sql;
  exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>S&S Shuttle</title>
  <link rel="stylesheet" href="styles.css">
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
    rel="stylesheet" />
</head>

<body>
  <!-- Logo -->
  <div class="logo-container reveal">
    <img src="assets/shuttlelogo.png" alt="Logo" id="siteLogo" />
  </div>

  <!-- Navigation -->
  <div class="nav-container">
    <nav id="navBar" class="nav-expanded">
      <!-- Hamburger for Mobile -->

      <button id="hamburger" class="hamburger">
        <span></span>
        <span></span>
        <span></span>
      </button>
      <!-- Mobile Slide-out Menu -->
      <div id="mobileNav" class="mobile-nav">
        <a href="#home" class="nav-link">Home</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#services" class="nav-link">Services</a>
        <a href="#fleet" class="nav-link">Fleet</a>
        <a href="#contact" class="nav-link">Contact</a>
        <div class="mobile-footer">
          <div class="social-icons">
            <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
            <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
          </div>
          <p class="copyright">
          <p>&copy; <span id="year"></span> S&S Shuttle. All rights reserved.</p>
          </p>
        </div>
      </div>
      <!-- Collapsed view -->
      <button id="menuButton" class="menu-btn">
        <span>Menu</span>
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="chevron"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 5l7 7-7 7" />
        </svg>
      </button>

      <!-- Expanded menu -->
      <div id="expandedMenu" class="expanded-menu">
        <button id="backButton" class="back-btn">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="arrow-left"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 19l-7-7 7-7" />
          </svg>
        </button>
        <div class="menu-items">
          <button data-section="home" class="active">Home</button>
          <button data-section="about">About</button>
          <button data-section="services">Services</button>
          <button data-section="fleet">Fleet</button>
          <button data-section="contact">Contact</button>
        </div>
      </div>
    </nav>
  </div>

  <!-- Hero Section -->
  <section id="home" class="hero reveal">
    <video
      class="bg-video"
      src="assets/background.mp4"
      autoplay
      loop
      muted
      playsinline
      preload="auto"
      onloadeddata="this.play()"></video>
    <style>
      .bg-video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 1;
      }
    </style>
    <div class="hero-background">
      <div class="hero-overlay"></div>
    </div>
    <div class="hero-content">
      <h1 class="hero-title">S&S SHUTTLE</h1>
      <p class="hero-subtitle">
        <?php echo htmlspecialchars($textRow['main_text']); ?>
      </p>
      <div class="hero-buttons">
        <a href="#services" class="btn btn-primary" onclick="scrollToSection('services')">
          Our Services
        </a>
        <a
          href="#fleet"
          class="btn btn-secondary"
          onclick="scrollToSection('contact')">
          Our Fleet
        </a>
      </div>
    </div>
    <div class="scroll-indicator" onclick="scrollToSection('fleet')">
      <i class="fas fa-chevron-down"></i>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="about-section reveal">
    <div class="about-container">
      <div class="about-text" data-aos="fade-right" data-aos-duration="800">
        <h2 class="section-title">Premium Transfers Across Germany</h2>
        <p>
          Book us for a quick airport run across town, or a full-day transfer
          to any city in Germany. Your itinerary, luggage needs, and personal
          preferences are our blueprint.
        </p>
        <p>
          Our chauffeurs handle the rest with professionalism and genuine
          hospitality, ensuring every journey is comfortable, safe, and
          memorable.
        </p>

        <div class="about-features">
          <div class="feature-item" data-aos="fade-up" data-aos-delay="100">
            <i class="fas fa-map-marker-alt"></i>
            <div>
              <h4> LOCATION  Based</h4>
              <p>Local expertise with nationwide reach</p>
            </div>
          </div>
          <div class="feature-item" data-aos="fade-up" data-aos-delay="200">
            <i class="fas fa-clock"></i>
            <div>
              <h4>24/7 Service</h4>
              <p>Around the clock availability</p>
            </div>
          </div>
          <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
            <i class="fas fa-language"></i>
            <div>
              <h4>Multilingual Team</h4>
              <p>Professional chauffeurs who speak your language</p>
            </div>
          </div>
          <div class="feature-item" data-aos="fade-up" data-aos-delay="400">
            <i class="fas fa-shield-alt"></i>
            <div>
              <h4>Safety First</h4>
              <p>Well-maintained fleet and insured journeys</p>
            </div>
          </div>
        </div>
      </div>

      <div class="about-image" data-aos="fade-left" data-aos-duration="800">
        <img
          src="./assets/berlin.jpg"
          width="600px"
          height="400px"
          alt="Berlin City" />
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="services-section reveal" id="services">
    <h2 class="section-title">Our Services</h2>
    <p class="section-subtitle">
      Providing premium shuttle and transfer services tailored to your needs
    </p>

    <div id="service_anchor" class="services-grid">
      <?php while ($service = $services->fetchArray(SQLITE3_ASSOC)): ?>
        <div class="service-card">
          <h3><?php echo htmlspecialchars($service['name']); ?></h3>
          <p class="service-details">
            <?php echo htmlspecialchars($service['content']); ?>
          </p>
        </div>
      <?php endwhile; ?>
    </div>
  </section>

  <!-- Fleet Section -->
  <section id="fleet" class="fleet reveal">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Our Fleet</h2>
        <div class="title-underline"></div>
        <p class="section-subtitle">
          Modern, comfortable, and well-maintained vehicles for every occasion
        </p>
      </div>
      <div class="fleet-grid">
        <?php while ($vehicle = $vehicles->fetchArray(SQLITE3_ASSOC)): ?>
          <div class="fleet-card">
            <div class="fleet-image">
              <img src="<?php echo htmlspecialchars($vehicle['image']); ?>" alt="<?php echo htmlspecialchars($vehicle['name']); ?> img" />
              <div class="fleet-badge"><?php echo htmlspecialchars($vehicle['vehicle_count']); ?></div>
            </div>
            <div class="fleet-info">
              <h3><?php echo htmlspecialchars($vehicle['name']); ?></h3>
              <p class="fleet-category"><?php echo htmlspecialchars($vehicle['class_name']); ?> Class</p>
              <div class="fleet-specs">
                <span><i class="fas fa-users"></i> <?php echo htmlspecialchars($vehicle['passenger_count']); ?> Passengers</span>
              </div>
              <p>
                <?php echo htmlspecialchars($vehicle['description']); ?>
              </p>
            </div>
          </div>
        <?php endwhile; ?>

      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="contact reveal" style="transition-delay: 0.2s">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Get in Touch</h2>
        <div class="title-underline"></div>
        <p class="section-subtitle">Choose an option below to contact us</p>
      </div>

      <!-- Tabs -->
      <div class="contact-tabs">
        <button class="tab-btn active" data-tab="enquiryForm">
          Send an Enquiry
        </button>
        <button class="tab-btn" data-tab="feedbackForm">Send Feedback</button>
      </div>

      <div class="contact-content">
        <!-- Contact Info -->
        <div class="contact-info">
          <div class="contact-item">
            <i class="fas fa-map-marker-alt"></i>
            <div>
              <h4>Our Location</h4>
              <p>Your City, Country<br />Serving all major cities</p>
            </div>
          </div>
          <div class="contact-item">
            <i class="fas fa-phone"></i>
            <div>
              <h4>Call Us</h4>
              <p>+XX (X) XX XXXX XXXX<br />24/7 Customer Support</p>
            </div>
          </div>
          <div class="contact-item">
            <i class="fas fa-envelope"></i>
            <div>
              <h4>Email Us</h4>
              <p>info@yourshuttle.com<br />bookings@yourshuttle.com</p>
            </div>
          </div>
          <div class="contact-item">
            <i class="fas fa-clock"></i>
            <div>
              <h4>Operating Hours</h4>
              <p>24/7 Service Available<br />Office: Mon-Fri 8AM-6PM</p>
            </div>
          </div>
        </div>

        <!-- Forms -->
        <div class="contact-forms">
          <!-- Enquiry Form -->
          <form id="enquiryForm" class="contact-form active">
            <div class="form-row">
              <div class="form-group">
                <label for="firstName">First Name</label>
                <input type="text" id="firstName" name="firstName" required />
              </div>
              <div class="form-group">
                <label for="lastName">Last Name</label>
                <input type="text" id="lastName" name="lastName" required />
              </div>
            </div>
            <div class="form-group">
              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" required />
            </div>

            <div class="form-group">
              <label for="message">Message</label>
              <textarea
                id="message"
                name="message"
                rows="4"
                placeholder="Please provide nesseccery details..."></textarea>
            </div>
            <button type="submit" name="enquiry" class="btn btn-primary btn-full">
              Send enquiry
            </button>
          </form>

          <!-- Feedback Form -->
          <form id="feedbackForm" class="contact-form" style="display: none">
            <div class="form-row">
              <div class="form-group">
                <label for="fbFirstName">First Name</label>
                <input type="text" id="fbFirstName" name="firstName" required />
              </div>
              <div class="form-group">
                <label for="fbLastName">Last Name</label>
                <input type="text" id="fbLastName" name="lastName" required />
              </div>
            </div>

            <div class="form-group">
              <label for="fbMessage">Message</label>
              <textarea
                id="fbMessage"
                name="message"
                rows="4"
                placeholder="Your feedback helps us improve our service..."
                required></textarea>
            </div>

            <button type="submit" name="feedback" class="btn btn-primary btn-full">
              Send Feedback
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer reveal" style="transition-delay: 0.2s">
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <div class="footer-logo">
            <span class="logo-s">S&S</span>
            <span class="logo-shuttle">SHUTTLE</span>
          </div>
          <style></style>
          <p>
            Premium transport services across Germany. Your comfort and safety
            are our top priorities.
          </p>
          <div class="social-links">
            <?php while ($social = $socials->fetchArray(SQLITE3_ASSOC)): ?>
              <a href="<?php echo htmlspecialchars($social['link']); ?>"
                target="_blank"
                aria-label="<?php echo htmlspecialchars($social['name']); ?>">
                <i class="fab fa-<?php echo strtolower($social['name']); ?>"></i>
              </a>
            <?php endwhile; ?>
          </div>
        </div>
        <div class="footer-section">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#fleet">Our Fleet</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
        </div>
        <div class="footer-section">
          <h4>Services</h4>
          <ul>
            <?php while ($service = $services->fetchArray(SQLITE3_ASSOC)): ?>
              <li><a href="#service_anchor"><?php echo htmlspecialchars($service['name']); ?></a></li>
            <?php endwhile; ?>
          </ul>
        </div>
        <div class="footer-section">
          <h4>Contact Info</h4>
          <div class="contact-info-footer">
            <p><i class="fas fa-map-marker-alt"></i> Your City, Country</p>
            <p><i class="fas fa-phone"></i> +XX (X) XX XXXX XXXX</p>
            <p><i class="fas fa-envelope"></i> info@yourshuttle.com</p>
            <p><i class="fas fa-clock"></i> 24/7 Available</p>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>
          &copy; <?php echo date("Y"); ?> S&S Shuttle. All rights reserved. | Privacy Policy | Terms of Service
        </p>
      </div>
    </div>
  </footer>

  <!-- Success Modal -->
  <div id="successModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <div class="modal-icon">
        <i class="fas fa-check-circle"></i>
      </div>
      <h3>Message Sent Successfully!</h3>
      <p>
        Thank you for your enquiry.
        We'll look into it.
      </p>
      <button class="btn btn-primary" onclick="closeModal()">Close</button>
    </div>
  </div>

  <script>
    const successModal = document.getElementById("successModal");
    document.addEventListener('DOMContentLoaded', function() {
      function handleFormAjax(formId) {
        const form = document.getElementById(formId);
        if (form) {
          form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(form);
            fetch('', {
                method: 'POST',
                body: formData
              })
              .then(res => res.text())
              .then(data => {
                showSuccessModal();
                form.reset();
              });
          });
        }
      }

      handleFormAjax('enquiryForm');
      handleFormAjax('feedbackForm');
    });


    // Show success modal
    function showSuccessModal() {
      successModal.style.display = "block";
      document.body.style.overflow = "hidden";

      // Add entrance animation
      const modalContent = successModal.querySelector(".modal-content");
      modalContent.style.transform = "scale(0.8)";
      modalContent.style.opacity = "0";

      setTimeout(() => {
        modalContent.style.transform = "scale(1)";
        modalContent.style.opacity = "1";
        modalContent.style.transition = "all 0.3s ease";
      }, 10);
    }

    // Close modal
    function closeModal() {
      const modalContent = successModal.querySelector(".modal-content");
      modalContent.style.transform = "scale(0.8)";
      modalContent.style.opacity = "0";

      setTimeout(() => {
        successModal.style.display = "none";
        document.body.style.overflow = "auto";
      }, 300);
    }

    // Close modal when clicking outside
    window.addEventListener("click", (e) => {
      if (e.target === successModal) {
        closeModal();
      }
    });
    // Keyboard navigation
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && successModal.style.display === "block") {
        closeModal();
      }
    });
  </script>
  <script>
    // DOM Elements

    const navMenu = document.getElementById("nav-menu");

    // Mobile Navigation Toggle
    hamburger.addEventListener("click", () => {
      navMenu.classList.toggle("active");
      hamburger.classList.toggle("active");

      // Animate hamburger lines
      const spans = hamburger.querySelectorAll("span");
      if (hamburger.classList.contains("active")) {
        spans[0].style.transform = "rotate(45deg) translate(5px, 5px)";
        spans[1].style.opacity = "0";
        spans[2].style.transform = "rotate(-45deg) translate(7px, -6px)";
      } else {
        spans[0].style.transform = "none";
        spans[1].style.opacity = "1";
        spans[2].style.transform = "none";
      }
    });

    // Close mobile menu when clicking on a link
    document.querySelectorAll(".nav-link").forEach((link) => {
      link.addEventListener("click", () => {
        navMenu.classList.remove("active");
        hamburger.classList.remove("active");

        // Reset hamburger animation
        const spans = hamburger.querySelectorAll("span");
        spans[0].style.transform = "none";
        spans[1].style.opacity = "1";
        spans[2].style.transform = "none";
      });
    });

    // Smooth scrolling function
    function scrollToSection(sectionId) {
      const element = document.getElementById(sectionId);
      if (element) {
        const navHeight = document.querySelector(".navbar").offsetHeight;
        const elementPosition = element.getBoundingClientRect().top;
        const offsetPosition =
          elementPosition + window.pageYOffset - navHeight;

        window.scrollTo({
          top: offsetPosition,
          behavior: "smooth",
        });
      }
    }

    // Update active navigation link based on scroll position
    function updateActiveNavLink() {
      const sections = ["home", "about", "services", "fleet", "contact"];
      const navLinks = document.querySelectorAll(".nav-link");
      const scrollPosition = window.scrollY + 100;

      sections.forEach((sectionId, index) => {
        const section = document.getElementById(sectionId);
        if (section) {
          const sectionTop = section.offsetTop;
          const sectionHeight = section.offsetHeight;

          if (
            scrollPosition >= sectionTop &&
            scrollPosition < sectionTop + sectionHeight
          ) {
            navLinks.forEach((link) => link.classList.remove("active"));
            const activeLink = document.querySelector(
              `.nav-link[href="#${sectionId}"]`
            );
            if (activeLink) {
              activeLink.classList.add("active");
            }
          }
        }
      });
    }

    // Navbar background on scroll
    function updateNavbarBackground() {
      const navbar = document.querySelector(".navbar");
      if (!navbar) {
        console.warn("Navbar element not found.");
        return;
      }

      if (window.scrollY > 50) {
        navbar.style.background = "rgba(15, 20, 25, 0.98)";
        navbar.style.backdropFilter = "blur(15px)";
      } else {
        navbar.style.background = "rgba(15, 20, 25, 0.95)";
        navbar.style.backdropFilter = "blur(10px)";
      }
    }




    // Add error styling for form validation
    const errorStyles = document.createElement("style");
    errorStyles.textContent = `
    .form-group input.error,
    .form-group select.error,
    .form-group textarea.error {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }
`;
    document.head.appendChild(errorStyles);

    // Intersection Observer for animations
    function createIntersectionObserver() {
      const observerOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px",
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("animate-in");
          }
        });
      }, observerOptions);

      // Observe elements for animation
      const animateElements = document.querySelectorAll(
        ".service-card, .fleet-card, .contact-item, .about-text, .about-image"
      );

      animateElements.forEach((el) => {
        observer.observe(el);
      });
    }

    // Add animation styles
    const animationStyles = document.createElement("style");
    animationStyles.textContent = `
    .service-card,
    .fleet-card,
    .contact-item,
    .about-text,
    .about-image {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }
    
    .service-card.animate-in,
    .fleet-card.animate-in,
    .contact-item.animate-in,
    .about-text.animate-in,
    .about-image.animate-in {
        opacity: 1;
        transform: translateY(0);
    }
    
    .service-card.animate-in {
        transition-delay: 0.1s;
    }
    
    .fleet-card.animate-in {
        transition-delay: 0.2s;
    }
    
    .contact-item.animate-in {
        transition-delay: 0.1s;
    }
`;
    document.head.appendChild(animationStyles);

    // Parallax effect for hero section
    function updateParallax() {
      const scrolled = window.pageYOffset;
      const heroBackground = document.querySelector(".hero-background");
      if (heroBackground) {
        const speed = scrolled * 0.5;
        heroBackground.style.transform = `translateY(${speed}px)`;
      }
    }

    // Throttle function for performance
    function throttle(func, wait) {
      let timeout;
      return function executedFunction(...args) {
        const later = () => {
          clearTimeout(timeout);
          func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
      };
    }

    // Event listeners
    window.addEventListener(
      "scroll",
      throttle(() => {
        updateActiveNavLink();
        updateNavbarBackground();
        updateParallax();
      }, 16)
    );



    // Initialize when DOM is loaded
    document.addEventListener("DOMContentLoaded", () => {
      // Create intersection observer for animations
      createIntersectionObserver();

      // Set initial navbar state
      // updateNavbarBackground();
      updateActiveNavLink();
      setInitialNavState();
      // Add loading animation to images
      const images = document.querySelectorAll("img");
      images.forEach((img) => {
        img.addEventListener("load", () => {
          img.style.opacity = "1";
        });
        img.style.transition = "opacity 0.3s ease";
      });

      // Initialize tooltips for fleet specs
      const fleetSpecs = document.querySelectorAll(".fleet-specs span");
      fleetSpecs.forEach((spec) => {
        spec.title = spec.textContent;
      });
    });


    // Export functions for global access
    window.scrollToSection = scrollToSection;
  </script>
  <script>
    // Tab switching
    document.querySelectorAll(".tab-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        document
          .querySelectorAll(".tab-btn")
          .forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");

        let target = btn.getAttribute("data-tab");
        document
          .querySelectorAll(".contact-form")
          .forEach((f) => (f.style.display = "none"));
        document.getElementById(target).style.display = "block";
      });
    });
  </script>

  <script>
    const hamburger = document.getElementById("hamburger");
    const mobileNav = document.getElementById("mobileNav");

    hamburger.addEventListener("click", () => {
      mobileNav.classList.toggle("active");
      hamburger.classList.toggle("active");

      const spans = hamburger.querySelectorAll("span");
      if (hamburger.classList.contains("active")) {
        spans[0].style.transform = "rotate(45deg) translate(5px, 5px)";
        spans[1].style.opacity = "0";
        spans[2].style.transform = "rotate(-45deg) translate(7px, -6px)";
      } else {
        spans[0].style.transform = "none";
        spans[1].style.opacity = "1";
        spans[2].style.transform = "none";
      }
    });

    document.querySelectorAll("#mobileNav .nav-link").forEach((link) => {
      link.addEventListener("click", () => {
        mobileNav.classList.remove("active");
        hamburger.classList.remove("active");
        const spans = hamburger.querySelectorAll("span");
        spans[0].style.transform = "none";
        spans[1].style.opacity = "1";
        spans[2].style.transform = "none";
      });
    });
    // Close when clicking outside
    document.addEventListener("click", (event) => {
      const isClickInsideMenu = mobileNav.contains(event.target);
      const isClickOnHamburger = hamburger.contains(event.target);

      if (!isClickInsideMenu && !isClickOnHamburger) {
        mobileNav.classList.remove("active");
        hamburger.classList.remove("active");
      }
    });
    const navBar = document.getElementById("navBar");
    const menuButton = document.getElementById("menuButton");
    const expandedMenu = document.getElementById("expandedMenu");
    const backButton = document.getElementById("backButton");
    const navButtons = document.querySelectorAll(".menu-items button");

    let activeSection = "home";

    // Expand on hover
    navBar.addEventListener("mouseenter", () => {
      navBar.classList.remove("nav-collapsed");
      navBar.classList.add("nav-expanded");
      menuButton.style.display = "none";
      expandedMenu.style.display = "flex";
    });

    // Collapse on leave
    navBar.addEventListener("mouseleave", () => {
      navBar.classList.remove("nav-expanded");
      navBar.classList.add("nav-collapsed");
      menuButton.style.display = "flex";
      expandedMenu.style.display = "none";
    });

    // Back button click
    backButton.addEventListener("click", () => {
      navBar.classList.remove("nav-expanded");
      navBar.classList.add("nav-collapsed");
      menuButton.style.display = "flex";
      expandedMenu.style.display = "none";
    });

    // Handle nav clicks
    navButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        activeSection = btn.dataset.section;
        navButtons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");

        const sectionEl = document.getElementById(activeSection);
        if (sectionEl) {
          sectionEl.scrollIntoView({
            behavior: "smooth"
          });
        }
      });
    });

    // Set initial state based on class
    function setInitialNavState() {
      if (navBar.classList.contains("nav-expanded")) {
        menuButton.style.display = "none";
        expandedMenu.style.display = "flex";
      } else {
        menuButton.style.display = "flex";
        expandedMenu.style.display = "none";
      }
    }
  </script>
  <script>
    document.getElementById("siteLogo").addEventListener("click", () => {
      const homeSection = document.getElementById("home");
      if (homeSection) {
        homeSection.scrollIntoView({
          behavior: "smooth"
        });
      }
    });
  </script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const els = document.querySelectorAll(".reveal");
      const io = new IntersectionObserver(
        (e) => {
          e.forEach((x) => {
            if (x.isIntersecting) {
              x.target.classList.add("show");
              io.unobserve(x.target);
            }
          });
        }, {
          threshold: 0.1
        }
      );
      els.forEach((el) => io.observe(el));
    });

    function scrollToSection(sectionId) {
      const section = document.getElementById(sectionId);
      if (section) {
        section.scrollIntoView({
          behavior: "smooth"
        });
      } else {
        console.warn(`Section with id "${sectionId}" not found.`);
      }
    }

    // Ensure background video loops properly
    document.addEventListener("DOMContentLoaded", () => {
      const bgVideo = document.querySelector('.bg-video');
      if (bgVideo) {
        // Set loop attribute explicitly
        bgVideo.loop = true;
        
        // Add ended event listener as backup
        bgVideo.addEventListener('ended', () => {
          bgVideo.currentTime = 0;
          bgVideo.play();
        });
        
        // Ensure video plays on load
        bgVideo.addEventListener('loadeddata', () => {
          bgVideo.play().catch(e => console.log('Video autoplay failed:', e));
        });
      }
    });
  </script>
</body>

</html>