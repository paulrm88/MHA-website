<?php
/**
 * Template Name: About Page
 * Description: Template for the About Us page
 *
 * @package MHA_Tracker
 */

get_header();
?>

<!-- Page Hero -->
<section class="hero">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p>Understanding Ministry Housing Allowances and Serving Those Who Serve</p>
    </div>
</section>

<!-- Main Content -->
<section class="section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <?php
            while (have_posts()) : the_post();
                the_content();
            endwhile;
            ?>

            <h2>Our Mission</h2>
            <p>
                At MHA Tracker, our mission is to empower ministry workers with the tools, knowledge, and support they need
                to maximize their housing allowance benefits while maintaining complete tax compliance. We understand the
                unique financial challenges faced by those in ministry, and we're dedicated to making housing allowance
                management simple, accurate, and stress-free.
            </p>

            <h2>Why We Exist</h2>
            <p>
                The ministerial housing allowance is one of the most valuable tax benefits available to ordained ministers
                and ministry workers. However, many ministers either underutilize this benefit or struggle with proper
                documentation and compliance. We created MHA Tracker to bridge this gap and ensure that every eligible
                minister can confidently maximize their housing allowance.
            </p>

            <h2>What We Offer</h2>
            <div class="features-grid mt-2">
                <div class="feature-card">
                    <h3>Expertise</h3>
                    <p>Deep understanding of IRS regulations related to ministerial housing allowances and ministry compensation.</p>
                </div>

                <div class="feature-card">
                    <h3>Simplicity</h3>
                    <p>Easy-to-use tools that make tracking and calculating your housing allowance straightforward and efficient.</p>
                </div>

                <div class="feature-card">
                    <h3>Accuracy</h3>
                    <p>Precise calculations based on current tax laws and your specific situation to ensure maximum benefits.</p>
                </div>

                <div class="feature-card">
                    <h3>Support</h3>
                    <p>Personalized assistance from professionals who understand the unique aspects of ministry compensation.</p>
                </div>

                <div class="feature-card">
                    <h3>Education</h3>
                    <p>Comprehensive resources to help you understand and optimize your housing allowance benefits.</p>
                </div>

                <div class="feature-card">
                    <h3>Compliance</h3>
                    <p>Peace of mind knowing that your housing allowance is properly documented and IRS-compliant.</p>
                </div>
            </div>

            <h2 class="mt-3">Understanding Housing Allowances</h2>
            <p>
                A ministerial housing allowance is a portion of a minister's compensation that is designated by their
                employer (church or ministry organization) to cover housing expenses. This allowance can be excluded
                from gross income for federal income tax purposes, though it's still subject to self-employment tax.
            </p>

            <h3>Who Qualifies?</h3>
            <ul>
                <li>Ordained, licensed, or commissioned ministers</li>
                <li>Ministers performing ministerial services</li>
                <li>Ministers employed by religious organizations</li>
                <li>Spouses of ministers (in some circumstances)</li>
            </ul>

            <h3>What Expenses Qualify?</h3>
            <ul>
                <li>Rent or mortgage payments</li>
                <li>Utilities (electricity, gas, water, trash, internet)</li>
                <li>Property taxes and homeowners insurance</li>
                <li>Maintenance and repairs</li>
                <li>Furnishings and appliances</li>
                <li>Homeowners association dues</li>
            </ul>

            <h2 class="mt-3">Our Commitment</h2>
            <p>
                We're committed to staying current with all IRS regulations and tax law changes affecting ministerial
                housing allowances. Our team continuously updates our tools and resources to ensure you always have
                access to the most accurate and up-to-date information.
            </p>

            <p>
                Whether you're a senior pastor of a large congregation, a youth minister just starting out, or a
                chaplain serving in a specialized ministry, we're here to help you navigate the complexities of
                housing allowances with confidence.
            </p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section section-gray">
    <div class="container text-center">
        <h2>Ready to Get Started?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem;">
            Let us help you maximize your housing allowance benefits today.
        </p>
        <div class="hero-buttons">
            <a href="<?php echo esc_url(home_url('/calculator')); ?>" class="btn btn-gradient">Use Our Calculator</a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary">Contact Us</a>
        </div>
    </div>
</section>

<?php
get_footer();
