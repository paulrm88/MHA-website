<?php
/**
 * Template Name: Services Page
 * Description: Template for the Services page
 *
 * @package MHA_Tracker
 */

get_header();
?>

<!-- Page Hero -->
<section class="hero">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p>Comprehensive Housing Allowance Solutions for Ministry Workers</p>
    </div>
</section>

<!-- Services Overview -->
<section class="section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto; text-align: center;">
            <?php
            while (have_posts()) : the_post();
                the_content();
            endwhile;
            ?>
            <p style="font-size: 1.1rem;">
                We provide specialized services designed specifically for ministry workers and their spouses to help you
                maximize your housing allowance benefits while ensuring complete IRS compliance.
            </p>
        </div>
    </div>
</section>

<!-- Main Services -->
<section class="section section-gray">
    <div class="container">
        <h2 class="text-center mb-3">Our Services</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🧮</div>
                <h3>Housing Allowance Calculator</h3>
                <p>
                    Use our specialized calculator to determine your estimated housing allowance based on your actual
                    housing expenses. Our calculator considers:
                </p>
                <ul style="text-align: left; margin-top: 1rem;">
                    <li>Monthly rent or mortgage payments</li>
                    <li>Utilities and services</li>
                    <li>Insurance and property taxes</li>
                    <li>Maintenance and repairs</li>
                    <li>Furnishings and appliances</li>
                </ul>
                <a href="<?php echo esc_url(home_url('/calculator')); ?>" class="btn btn-gradient mt-2">Try Calculator</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Expense Tracking</h3>
                <p>
                    Keep detailed records of all housing-related expenses throughout the year. Our tracking system helps you:
                </p>
                <ul style="text-align: left; margin-top: 1rem;">
                    <li>Document every eligible expense</li>
                    <li>Categorize expenses properly</li>
                    <li>Generate reports for tax purposes</li>
                    <li>Stay organized year-round</li>
                    <li>Maintain IRS-compliant records</li>
                </ul>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-gradient mt-2">Get Started</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">💡</div>
                <h3>Expert Consultation</h3>
                <p>
                    Schedule a one-on-one consultation with our housing allowance specialists to:
                </p>
                <ul style="text-align: left; margin-top: 1rem;">
                    <li>Review your specific situation</li>
                    <li>Optimize your housing allowance</li>
                    <li>Answer your questions</li>
                    <li>Provide personalized guidance</li>
                    <li>Ensure compliance with tax laws</li>
                </ul>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-gradient mt-2">Schedule Consultation</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Annual Planning</h3>
                <p>
                    Work with us to plan your housing allowance for the year ahead:
                </p>
                <ul style="text-align: left; margin-top: 1rem;">
                    <li>Estimate future housing expenses</li>
                    <li>Determine optimal allowance amount</li>
                    <li>Coordinate with your employer</li>
                    <li>Set up proper documentation</li>
                    <li>Plan for tax efficiency</li>
                </ul>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-gradient mt-2">Start Planning</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">✅</div>
                <h3>Compliance Review</h3>
                <p>
                    Ensure your housing allowance setup meets all IRS requirements:
                </p>
                <ul style="text-align: left; margin-top: 1rem;">
                    <li>Review allowance designation</li>
                    <li>Verify documentation</li>
                    <li>Check expense eligibility</li>
                    <li>Assess compliance status</li>
                    <li>Provide recommendations</li>
                </ul>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-gradient mt-2">Request Review</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🎓</div>
                <h3>Training & Education</h3>
                <p>
                    Access our comprehensive educational resources:
                </p>
                <ul style="text-align: left; margin-top: 1rem;">
                    <li>Video tutorials and guides</li>
                    <li>Written documentation</li>
                    <li>Webinars and workshops</li>
                    <li>FAQs and case studies</li>
                    <li>Updates on tax law changes</li>
                </ul>
                <a href="<?php echo esc_url(home_url('/resources')); ?>" class="btn btn-gradient mt-2">View Resources</a>
            </div>
        </div>
    </div>
</section>

<!-- Church Services -->
<section class="section">
    <div class="container">
        <h2 class="text-center mb-3">Services for Churches & Organizations</h2>
        <p class="text-center" style="max-width: 800px; margin: 0 auto 2rem;">
            We also provide services to churches and ministry organizations to help them properly manage housing
            allowances for their ministry staff.
        </p>

        <div class="features-grid">
            <div class="feature-card">
                <h3>Housing Allowance Setup</h3>
                <p>Help churches establish compliant housing allowance policies and procedures for ministry staff.</p>
            </div>

            <div class="feature-card">
                <h3>Documentation Templates</h3>
                <p>Provide churches with proper documentation templates for housing allowance designation.</p>
            </div>

            <div class="feature-card">
                <h3>Staff Training</h3>
                <p>Train church administrators on housing allowance regulations and best practices.</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Information -->
<section class="section section-gray">
    <div class="container">
        <h2 class="text-center mb-3">Simple, Transparent Pricing</h2>
        <p class="text-center" style="max-width: 800px; margin: 0 auto 2rem;">
            Our pricing is designed to be affordable for ministry workers while providing exceptional value.
        </p>

        <div class="features-grid">
            <div class="feature-card">
                <h3>Free Tools</h3>
                <p style="font-size: 2rem; font-weight: bold; color: var(--color-blue-medium);">$0</p>
                <ul style="text-align: left; margin-top: 1rem;">
                    <li>Housing allowance calculator</li>
                    <li>Educational resources</li>
                    <li>Blog articles and guides</li>
                    <li>Basic FAQs</li>
                </ul>
                <a href="<?php echo esc_url(home_url('/calculator')); ?>" class="btn btn-gradient mt-2">Get Started</a>
            </div>

            <div class="feature-card" style="border: 3px solid var(--color-blue-medium);">
                <h3>Consultation</h3>
                <p style="font-size: 2rem; font-weight: bold; color: var(--color-blue-medium);">Custom</p>
                <ul style="text-align: left; margin-top: 1rem;">
                    <li>One-on-one expert consultation</li>
                    <li>Personalized guidance</li>
                    <li>Compliance review</li>
                    <li>Annual planning assistance</li>
                    <li>Ongoing support options</li>
                </ul>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-gradient mt-2">Contact Us</a>
            </div>

            <div class="feature-card">
                <h3>Church Services</h3>
                <p style="font-size: 2rem; font-weight: bold; color: var(--color-blue-medium);">Custom</p>
                <ul style="text-align: left; margin-top: 1rem;">
                    <li>Setup and implementation</li>
                    <li>Staff training</li>
                    <li>Documentation templates</li>
                    <li>Ongoing consulting</li>
                    <li>Multi-staff support</li>
                </ul>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-gradient mt-2">Request Quote</a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section">
    <div class="container text-center">
        <h2>Ready to Optimize Your Housing Allowance?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem;">
            Let's discuss which service is right for your situation.
        </p>
        <div class="hero-buttons">
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-gradient">Contact Us Today</a>
            <a href="<?php echo esc_url(home_url('/calculator')); ?>" class="btn btn-primary">Try Free Calculator</a>
        </div>
    </div>
</section>

<?php
get_footer();
