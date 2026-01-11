<?php
/**
 * Template Name: Resources & FAQ
 * Description: Template for the Resources and FAQ page
 *
 * @package MHA_Tracker
 */

get_header();
?>

<!-- Page Hero -->
<section class="hero">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p>Everything You Need to Know About Ministerial Housing Allowances</p>
    </div>
</section>

<!-- Main Content -->
<section class="section">
    <div class="container">
        <?php
        while (have_posts()) : the_post();
            the_content();
        endwhile;
        ?>
    </div>
</section>

<!-- FAQ Section -->
<section class="section section-gray">
    <div class="container">
        <h2 class="text-center mb-3">Frequently Asked Questions</h2>

        <div style="max-width: 900px; margin: 0 auto;">
            <div class="feature-card mb-2">
                <h3>What is a ministerial housing allowance?</h3>
                <p>
                    A ministerial housing allowance is a portion of a minister's compensation that is designated by their
                    employer to cover housing expenses. This amount can be excluded from gross income for federal income
                    tax purposes, though it remains subject to self-employment tax. The housing allowance must be
                    officially designated in advance by the church or employing organization.
                </p>
            </div>

            <div class="feature-card mb-2">
                <h3>Who qualifies for a housing allowance?</h3>
                <p>
                    To qualify, you must be:
                </p>
                <ul>
                    <li>Ordained, licensed, or commissioned as a minister</li>
                    <li>Performing ministerial services (such as conducting worship, administering sacraments, or managing church operations)</li>
                    <li>Employed by a church, convention, or association of churches</li>
                </ul>
                <p>
                    In some cases, a minister's spouse may also qualify for a housing allowance if they are also employed by the church in a ministerial capacity.
                </p>
            </div>

            <div class="feature-card mb-2">
                <h3>What expenses can be included in a housing allowance?</h3>
                <p>
                    Qualifying housing expenses include:
                </p>
                <ul>
                    <li>Rent or mortgage payments (including principal and interest)</li>
                    <li>Property taxes and homeowners insurance</li>
                    <li>Utilities (electricity, gas, water, sewer, trash, internet, cable)</li>
                    <li>Home repairs and maintenance</li>
                    <li>Furnishings and appliances</li>
                    <li>Homeowners association dues</li>
                    <li>Home improvements (within reason)</li>
                    <li>Lawn care and snow removal</li>
                </ul>
            </div>

            <div class="feature-card mb-2">
                <h3>How is the housing allowance calculated?</h3>
                <p>
                    Your excludable housing allowance is limited to the smallest of these three amounts:
                </p>
                <ol>
                    <li>The amount officially designated as housing allowance by your employer</li>
                    <li>The amount actually spent on eligible housing expenses</li>
                    <li>The fair rental value of your home (including furnishings and utilities)</li>
                </ol>
                <p>
                    This is why it's important to track all your housing expenses carefully throughout the year.
                </p>
            </div>

            <div class="feature-card mb-2">
                <h3>Does the housing allowance need to be designated in advance?</h3>
                <p>
                    Yes! The housing allowance must be officially designated by your employing church or organization
                    before the money is paid to you. It cannot be designated retroactively. Typically, this is done
                    annually, often in December for the following year. The designation should be recorded in official
                    church minutes or employment documents.
                </p>
            </div>

            <div class="feature-card mb-2">
                <h3>Is the housing allowance subject to taxes?</h3>
                <p>
                    The housing allowance is excluded from federal income tax (and usually state income tax), but it is
                    subject to self-employment tax (Social Security and Medicare). This means you'll need to report it
                    on Schedule SE when filing your taxes. Many ministers find this confusing, so it's important to
                    understand both the benefits and the tax obligations.
                </p>
            </div>

            <div class="feature-card mb-2">
                <h3>Can I have a housing allowance if I own my home?</h3>
                <p>
                    Yes! The housing allowance applies whether you rent or own your home. If you own your home, eligible
                    expenses include your mortgage payments (both principal and interest), property taxes, insurance,
                    utilities, repairs, maintenance, and furnishings.
                </p>
            </div>

            <div class="feature-card mb-2">
                <h3>What documentation do I need to keep?</h3>
                <p>
                    You should maintain thorough records including:
                </p>
                <ul>
                    <li>Official designation letter from your employer</li>
                    <li>Receipts for all housing-related expenses</li>
                    <li>Bank statements and canceled checks</li>
                    <li>Mortgage statements and property tax bills</li>
                    <li>Utility bills throughout the year</li>
                    <li>Records of home improvements and repairs</li>
                </ul>
                <p>
                    Keep these records for at least 3-7 years in case of an IRS audit.
                </p>
            </div>

            <div class="feature-card mb-2">
                <h3>Can a bi-vocational minister receive a housing allowance?</h3>
                <p>
                    Yes, bi-vocational ministers (those who work both in ministry and in secular employment) can receive
                    a housing allowance for the ministerial portion of their income. However, the allowance can only
                    come from your ministerial compensation, not from your secular job.
                </p>
            </div>

            <div class="feature-card mb-2">
                <h3>What if I live in church-provided housing?</h3>
                <p>
                    If you live in a parsonage or other church-provided housing, you may still be able to exclude the
                    fair rental value of that housing from your income. You can also receive a cash allowance for
                    utilities and furnishings that aren't provided by the church.
                </p>
            </div>

            <div class="feature-card mb-2">
                <h3>Can retired ministers claim a housing allowance?</h3>
                <p>
                    Yes! Retired ministers can exclude housing allowance distributions from their pension or retirement
                    account from federal income tax, as long as the distributions are properly designated and used for
                    eligible housing expenses.
                </p>
            </div>

            <div class="feature-card mb-2">
                <h3>What happens if I don't use my full housing allowance?</h3>
                <p>
                    You can only exclude from income the amount you actually spend on housing expenses, up to the
                    designated allowance amount. If you're designated $30,000 but only spend $25,000 on housing
                    expenses, you can only exclude $25,000. The remaining $5,000 would be taxable income.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Resources Section -->
<section class="section">
    <div class="container">
        <h2 class="text-center mb-3">Helpful Resources</h2>

        <div class="features-grid">
            <div class="feature-card">
                <h3>IRS Publication 517</h3>
                <p>
                    The official IRS guide for social security and other information for members of the clergy and
                    religious workers. This is the primary IRS resource on ministerial tax matters.
                </p>
                <a href="https://www.irs.gov/publications/p517" target="_blank" class="btn btn-gradient mt-2">View Publication</a>
            </div>

            <div class="feature-card">
                <h3>Housing Allowance Calculator</h3>
                <p>
                    Use our free calculator to estimate your housing allowance based on your actual expenses and help
                    plan for the year ahead.
                </p>
                <a href="<?php echo esc_url(home_url('/calculator')); ?>" class="btn btn-gradient mt-2">Calculate Now</a>
            </div>

            <div class="feature-card">
                <h3>Sample Designation Letter</h3>
                <p>
                    Download a sample housing allowance designation letter that your church can use to officially
                    designate your housing allowance.
                </p>
                <a href="#" class="btn btn-gradient mt-2">Download Sample</a>
            </div>

            <div class="feature-card">
                <h3>Expense Tracking Worksheet</h3>
                <p>
                    Use our worksheet to track your housing expenses throughout the year and ensure you're capturing
                    all eligible expenses.
                </p>
                <a href="#" class="btn btn-gradient mt-2">Download Worksheet</a>
            </div>

            <div class="feature-card">
                <h3>Blog & Articles</h3>
                <p>
                    Read our latest articles on housing allowances, tax tips for ministers, and updates on relevant
                    tax law changes.
                </p>
                <a href="<?php echo esc_url(home_url('/blog')); ?>" class="btn btn-gradient mt-2">Read Blog</a>
            </div>

            <div class="feature-card">
                <h3>Expert Consultation</h3>
                <p>
                    Still have questions? Schedule a consultation with one of our housing allowance specialists for
                    personalized guidance.
                </p>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-gradient mt-2">Schedule Now</a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section section-gray">
    <div class="container text-center">
        <h2>Need More Help?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem;">
            Our team is here to answer your questions and help you optimize your housing allowance.
        </p>
        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-gradient">Contact Us Today</a>
    </div>
</section>

<?php
get_footer();
