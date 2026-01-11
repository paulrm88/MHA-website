<?php
/**
 * Template Name: Housing Allowance Calculator
 * Description: Template for the housing allowance calculator page
 *
 * @package MHA_Tracker
 */

get_header();
?>

<!-- Page Hero -->
<section class="hero">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p>Calculate Your Estimated Housing Allowance in Minutes</p>
    </div>
</section>

<!-- Calculator Instructions -->
<section class="section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <?php
            while (have_posts()) : the_post();
                the_content();
            endwhile;
            ?>

            <div style="background: var(--color-blue-lighter); padding: 1.5rem; border-radius: 10px; margin: 2rem 0;">
                <h3 style="margin-top: 0;">How to Use This Calculator</h3>
                <ol>
                    <li>Enter your housing-related expenses in each category below</li>
                    <li>For annual expenses, enter the yearly amount (not monthly)</li>
                    <li>For monthly expenses, enter the monthly amount</li>
                    <li>Click "Calculate" to see your estimated annual housing allowance</li>
                    <li>Use this estimate when discussing your housing allowance designation with your employer</li>
                </ol>
                <p style="margin-bottom: 0;"><strong>Note:</strong> This is an estimate only. Consult with a tax professional for your specific situation.</p>
            </div>
        </div>
    </div>
</section>

<!-- Calculator -->
<section class="section section-gray">
    <div class="container">
        <?php echo do_shortcode('[mha_calculator]'); ?>
    </div>
</section>

<!-- Information Section -->
<section class="section">
    <div class="container">
        <h2 class="text-center mb-3">Understanding Your Results</h2>

        <div style="max-width: 900px; margin: 0 auto;">
            <div class="feature-card">
                <h3>What This Number Means</h3>
                <p>
                    The calculator provides an estimate of your annual housing expenses. This is the amount you should
                    consider when requesting your housing allowance designation from your employer. Remember that your
                    actual excludable housing allowance is limited to the smallest of three amounts:
                </p>
                <ol>
                    <li>The amount officially designated by your employer</li>
                    <li>The amount actually spent on housing expenses</li>
                    <li>The fair rental value of your home (including furnishings and utilities)</li>
                </ol>
            </div>

            <div class="feature-card">
                <h3>Important Considerations</h3>
                <ul>
                    <li><strong>Designation Must Be In Advance:</strong> Your employer must officially designate your housing allowance before paying it to you</li>
                    <li><strong>Keep Good Records:</strong> Save all receipts and documentation for your housing expenses</li>
                    <li><strong>Annual Review:</strong> Review and update your housing allowance annually based on actual and projected expenses</li>
                    <li><strong>Fair Rental Value:</strong> Consider getting a professional estimate of your home's fair rental value</li>
                    <li><strong>Tax Impact:</strong> While excluded from income tax, housing allowance is subject to self-employment tax</li>
                </ul>
            </div>

            <div class="feature-card">
                <h3>Next Steps</h3>
                <ol>
                    <li><strong>Review Your Results:</strong> Make sure you've included all eligible expenses</li>
                    <li><strong>Track Expenses:</strong> Keep detailed records throughout the year</li>
                    <li><strong>Get Official Designation:</strong> Request your church to officially designate your housing allowance</li>
                    <li><strong>Consult a Professional:</strong> Consider consulting with a tax professional for personalized guidance</li>
                    <li><strong>Update Annually:</strong> Recalculate each year before your church sets the next year's designation</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Expense Categories Explanation -->
<section class="section section-gray">
    <div class="container">
        <h2 class="text-center mb-3">Eligible Expense Categories</h2>

        <div class="features-grid">
            <div class="feature-card">
                <h3>🏠 Rent/Mortgage</h3>
                <p>Monthly rent payments or mortgage payments (including both principal and interest). This is typically your largest housing expense.</p>
            </div>

            <div class="feature-card">
                <h3>💡 Utilities</h3>
                <p>Electricity, gas, water, sewer, trash collection, internet, and cable TV. Add up your average monthly cost for all utilities.</p>
            </div>

            <div class="feature-card">
                <h3>🛡️ Insurance</h3>
                <p>Annual homeowners or renters insurance premiums. Enter the total annual amount you pay for insurance.</p>
            </div>

            <div class="feature-card">
                <h3>📋 Property Taxes</h3>
                <p>Annual property taxes if you own your home. Enter the total annual amount (often paid through mortgage escrow).</p>
            </div>

            <div class="feature-card">
                <h3>🔧 Maintenance</h3>
                <p>Monthly costs for repairs, maintenance, lawn care, snow removal, and other upkeep. Estimate your average monthly cost.</p>
            </div>

            <div class="feature-card">
                <h3>🛋️ Furnishings</h3>
                <p>Annual expenses for furniture, appliances, decorations, and household items. Enter your estimated annual spending.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section">
    <div class="container text-center">
        <h2>Need Help Optimizing Your Housing Allowance?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem;">
            Our experts can review your situation and provide personalized guidance.
        </p>
        <div class="hero-buttons">
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-gradient">Schedule a Consultation</a>
            <a href="<?php echo esc_url(home_url('/resources')); ?>" class="btn btn-primary">View Resources</a>
        </div>
    </div>
</section>

<?php
get_footer();
