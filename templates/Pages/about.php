<?php
/**
 * @var \App\View\AppView $this
 */
$this->setLayout('default');
?>

<div class="page-content">
    <div class="about-container">
        <section class="about-hero">
            <div class="about-hero-content">
                <h1>Beyond Borders Travel</h1>
                <p class="about-hero-tagline">Explore the World, Your Way</p>
                <p class="about-hero-description">
                    Discover incredible flight opportunities across the globe. We're building the platform that makes international 
                    travel seamless, personal, and within reach for everyone.
                </p>
                <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'search']) ?>" class="primary-btn">
                    Start Exploring Flights
                </a>
            </div>
            <div class="about-hero-graphic">
                <svg viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="200" cy="150" r="120" fill="var(--color-navy-light)" opacity="0.5"/>
                    <circle cx="200" cy="150" r="100" fill="var(--color-navy-light)" opacity="0.3"/>
                    <path d="M 150 150 Q 200 100 250 150" stroke="var(--color-navy-mid)" stroke-width="3" fill="none"/>
                    <circle cx="150" cy="150" r="8" fill="var(--color-navy-mid)"/>
                    <circle cx="250" cy="150" r="8" fill="var(--color-navy-mid)"/>
                </svg>
            </div>
        </section>

        <section class="about-section">
            <div class="about-section-content">
                <h2>Who We Are</h2>
                <p>
                    Beyond Borders Travel is a dedicated travel agency committed to creating unforgettable journeys around the world. 
                    We specialize in crafting personalized travel experiences that go beyond the ordinary, helping our clients discover 
                    new cultures, destinations, and perspectives.
                </p>
                <p>
                    Founded on principles of quality service and customer satisfaction, we've built strong relationships with our 
                    returning customers who trust us to bring their travel dreams to life.
                </p>
            </div>
        </section>

        <section class="about-section">
            <div class="about-section-content">
                <h2>Our Mission</h2>
                <p>
                    We exist to automate and streamline customer interactions, making it easier than ever to book travel packages, 
                    explore destinations, and get the information you need—all without having to make a phone call or send an email.
                </p>
                <p>
                    Our goal is to create a comprehensive, one-stop platform where potential travelers can access all critical travel 
                    information and services, empowering them to plan and book their journeys independently.
                </p>
            </div>
        </section>

        <section class="about-section">
            <div class="about-section-content">
                <h2>Global Reach</h2>
                <p>
                    We offer services to countries all around the world. Whether you're looking for a relaxing beach getaway, an 
                    adventurous mountain expedition, or a cultural city tour, Beyond Borders Travel has the expertise and connections 
                    to make it happen.
                </p>
            </div>
        </section>

        <section class="about-section features-section">
            <h2>What We Offer</h2>
            <div class="features-grid">
                <div class="feature-card feature-available">
                    <div class="feature-badge">Available Now</div>
                    <h3>Flight Search & Enquiries</h3>
                    <p>Search millions of flights worldwide and enquire instantly. Compare prices, schedules, and airlines all in one place. Leave it to us to do the rest</p>
                    <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'search']) ?>" class="feature-link">Start Searching</a>
                </div>
                <div class="feature-card feature-available">
                    <div class="feature-badge">Available Now</div>
                    <h3>Easy Inquiry Management</h3>
                    <p>Submit travel inquiries and get responses from our team. Track all your requests in one place.</p>
                </div>
                <div class="feature-card feature-coming">
                    <div class="feature-badge coming">Coming Soon</div>
                    <h3>Customer Portal</h3>
                    <p>Create an account to manage bookings, view itineraries, and track your travel plans all in one place.</p>
                </div>
                <div class="feature-card feature-coming">
                    <div class="feature-badge coming">Coming Soon</div>
                    <h3>Online Booking</h3>
                    <p>Book flights and travel packages directly through our website. Secure payments, instant confirmations, and a seamless booking experience.</p>
                </div>
                <div class="feature-card feature-coming">
                    <div class="feature-badge coming">Coming Soon</div>
                    <h3>Custom Travel Builder</h3>
                    <p>Build your own travel package by selecting flights, accommodation, and activities tailored to your preferences.</p>
                </div>
                <div class="feature-card feature-coming">
                    <div class="feature-badge coming">Coming Soon</div>
                    <h3>Booking Notifications</h3>
                    <p>Receive real-time updates on your bookings, including confirmations, changes, and travel reminders.</p>
                </div>
                <div class="feature-card feature-coming">
                    <div class="feature-badge coming">Coming Soon</div>
                    <h3>Travel Packages</h3>
                    <p>Curated all-inclusive travel packages with flights, accommodation, and activities bundled for the best value.</p>
                </div>
                <div class="feature-card feature-coming">
                    <div class="feature-badge coming">Coming Soon</div>
                    <h3>AI-Powered Recommendations</h3>
                    <p>Personalized travel suggestions powered by intelligent AI. Get destination ideas tailored just for you.</p>
                </div>
            </div>
        </section>

        <section class="about-section cta-section">
            <h2>Ready to Explore?</h2>
            <p>Start your journey with Beyond Borders Travel today.</p>
            <div class="about-cta">
                <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'search']) ?>" class="primary-btn">
                    Search Flights
                </a>
                <a href="<?= $this->Url->build('/contact') ?>" class="secondary-btn">
                    Get in Touch
                </a>
            </div>
        </section>
    </div>
</div>

<style>
.about-container {
    max-width: 900px;
    margin: 0 auto;
}

.about-hero {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    align-items: center;
    margin-bottom: 4rem;
    padding: 3rem 1rem;
    background: linear-gradient(135deg, var(--color-navy-light) 0%, var(--color-surface) 100%);
    border-radius: 16px;
}

.about-hero-content {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.about-hero h1 {
    font-size: 3rem;
    color: var(--color-navy);
    margin: 0;
    font-weight: 700;
    line-height: 1.1;
}

.about-hero-tagline {
    font-size: 1.5rem;
    color: var(--color-navy-mid);
    margin: 0;
    font-weight: 600;
}

.about-hero-description {
    font-size: 1.1rem;
    color: var(--color-text);
    margin: 0;
    line-height: 1.6;
}

.about-hero .primary-btn {
    align-self: flex-start;
    padding: 14px 32px;
    font-size: 1rem;
}

.about-hero-graphic {
    display: flex;
    align-items: center;
    justify-content: center;
}

.about-hero-graphic svg {
    max-width: 100%;
    height: auto;
}

.about-section {
    margin-bottom: 3rem;
    padding: 2rem 1rem;
    background: var(--color-white);
    border-radius: 12px;
    border: 1px solid var(--color-border);
}

.about-section-content {
    line-height: 1.7;
}

.about-section h2 {
    font-size: 1.75rem;
    color: var(--color-navy);
    margin-top: 0;
    margin-bottom: 1.5rem;
    font-weight: 700;
}

.about-section p {
    color: var(--color-text);
    margin-bottom: 1rem;
    font-size: 1rem;
}

.about-section p:last-child {
    margin-bottom: 0;
}

.features-section {
    background: var(--color-surface);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.feature-card {
    background: var(--color-white);
    padding: 2rem 1.5rem;
    border-radius: 10px;
    border-left: 4px solid var(--color-navy-mid);
    box-shadow: var(--shadow-card);
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    opacity: 1;
    transition: transform 0.3s, box-shadow 0.3s;
}

.feature-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-card-lg);
}

.feature-coming {
    opacity: 0.75;
    background: linear-gradient(135deg, var(--color-white) 0%, var(--color-surface) 100%);
}

.feature-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: var(--color-success-bg);
    color: var(--color-green);
    align-self: flex-start;
}

.feature-badge.coming {
    background: var(--color-warning-badge-bg);
    color: var(--color-warning-badge-text);
}

.feature-card h3 {
    color: var(--color-navy);
    margin: 0;
    font-size: 1.2rem;
    font-weight: 700;
}

.feature-card p {
    color: var(--color-muted);
    margin: 0;
    font-size: 0.95rem;
    flex-grow: 1;
}

.feature-link {
    display: inline-block;
    color: var(--color-navy-mid);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    margin-top: 0.5rem;
    transition: color 0.3s;
}

.feature-link:hover {
    color: var(--color-navy);
}

.cta-section {
    text-align: center;
    background: linear-gradient(135deg, var(--color-navy-light) 0%, var(--color-surface) 100%);
}

.cta-section h2 {
    margin-bottom: 0.5rem;
}

.cta-section p {
    font-size: 1.1rem;
    margin-bottom: 2rem;
    color: var(--color-muted);
}

.about-cta {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    justify-content: center;
}

.about-cta a {
    padding: 12px 28px;
    font-size: 1rem;
}

@media (max-width: 768px) {
    .about-hero {
        grid-template-columns: 1fr;
        gap: 2rem;
        padding: 2rem 1rem;
    }

    .about-hero h1 {
        font-size: 2rem;
    }

    .about-hero-tagline {
        font-size: 1.2rem;
    }

    .about-section {
        padding: 1.5rem 1rem;
    }

    .about-section h2 {
        font-size: 1.5rem;
    }

    .features-grid {
        grid-template-columns: 1fr;
    }

    .about-cta {
        flex-direction: column;
    }

    .about-cta a {
        width: 100%;
    }
}
</style>
