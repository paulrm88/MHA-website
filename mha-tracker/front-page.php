<?php
/**
 * Front Page Template (Home Page)
 *
 * @package MHA_Tracker
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Maximize Your Ministerial Housing Allowance</h1>
        <p>Helping ministry workers and their spouses track, calculate, and optimize their housing allowance benefits with confidence and compliance.</p>
        <div class="hero-buttons">
            <a href="<?php echo esc_url(home_url('/calculator')); ?>" class="btn btn-primary">Calculate Your Allowance</a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-secondary">Get Expert Help</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <h2 class="text-center">Why Choose MHA Tracker?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🏠</div>
                <h3>Smart Tracking</h3>
                <p>Track all your housing-related expenses throughout the year with our easy-to-use system. Never miss a deductible expense again.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Accurate Calculations</h3>
                <p>Calculate your housing allowance with precision using our specialized calculator built specifically for ministry workers.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">✅</div>
                <h3>Tax Compliance</h3>
                <p>Stay compliant with IRS regulations and maximize your legal tax benefits with expert guidance and resources.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">💼</div>
                <h3>Expert Support</h3>
                <p>Get personalized assistance from professionals who understand ministry compensation and housing allowances.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📚</div>
                <h3>Educational Resources</h3>
                <p>Access comprehensive guides, FAQs, and articles about housing allowances and ministry tax benefits.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Secure & Private</h3>
                <p>Your financial information is protected with enterprise-level security and complete privacy.</p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="section section-gray">
    <div class="container">
        <h2 class="text-center">How It Works</h2>
        <div class="features-grid">
            <div class="feature-card">
                <h3>1. Track Your Expenses</h3>
                <p>Document all housing-related expenses including rent/mortgage, utilities, insurance, maintenance, and furnishings.</p>
            </div>

            <div class="feature-card">
                <h3>2. Calculate Your Allowance</h3>
                <p>Use our calculator to determine your eligible housing allowance based on actual expenses and fair rental value.</p>
            </div>

            <div class="feature-card">
                <h3>3. Stay Compliant</h3>
                <p>Ensure your housing allowance is properly designated and documented for tax purposes.</p>
            </div>
        </div>
    </div>
</section>

<!-- Who We Serve Section -->
<section class="section">
    <div class="container">
        <h2 class="text-center">Who We Serve</h2>
        <p class="text-center" style="max-width: 800px; margin: 0 auto 2rem;">
            We specialize in helping ordained ministers, licensed ministers, commissioned ministers, and their spouses
            who receive a housing allowance as part of their compensation package.
        </p>
        <div class="features-grid">
            <div class="feature-card">
                <h3>Pastors & Ministers</h3>
                <p>Full-time and part-time ministers serving in churches and religious organizations.</p>
            </div>

            <div class="feature-card">
                <h3>Ministry Spouses</h3>
                <p>Spouses of ministers who may be eligible for housing allowance benefits.</p>
            </div>

            <div class="feature-card">
                <h3>Church Administrators</h3>
                <p>Church leaders and administrators managing compensation packages for ministry staff.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section section-gray">
    <div class="container text-center">
        <h2>Ready to Optimize Your Housing Allowance?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem;">
            Start tracking your expenses and maximizing your benefits today.
        </p>
        <div class="hero-buttons">
            <a href="<?php echo esc_url(home_url('/calculator')); ?>" class="btn btn-gradient">Try Our Calculator</a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary">Schedule a Consultation</a>
        </div>
    </div>
</section>

<?php
get_footer();
