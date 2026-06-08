<?php
/**
 * Contact Page Template
 * Auto-loaded by WordPress for page with slug "contact-us" (ID 61).
 * Overrides Elementor via template_include filter in functions.php (priority 25).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

/* ── Find CF7 form (first available form) ─────────────────── */
$cf7_form_id  = 0;
$cf7_shortcode = '';
if ( function_exists( 'do_shortcode' ) ) {
    $cf7_forms = get_posts( [
        'post_type'      => 'wpcf7_contact_form',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
    ] );
    if ( ! empty( $cf7_forms ) ) {
        $cf7_form_id  = $cf7_forms[0]->ID;
        $cf7_shortcode = '[contact-form-7 id="' . $cf7_form_id . '" title="' . esc_attr( $cf7_forms[0]->post_title ) . '"]';
    }
}
?>

<!-- ═══════════════════════════════════════════════════════
     HERO — compact, Barlow Condensed, no label above h1
══════════════════════════════════════════════════════════ -->
<section class="cntct-hero" aria-labelledby="cntctHeroTitle">
    <div class="container">
        <div class="cntct-hero__inner">
            <h1 class="cntct-hero__heading" id="cntctHeroTitle">
                Get in <em>touch</em>
            </h1>
            <p class="cntct-hero__sub">
                Have a question about CS2 skins? Our team responds within 24 hours.
            </p>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════
     CONTACT BODY — 2-column: info left, form right
══════════════════════════════════════════════════════════ -->
<section class="cntct-body">
    <div class="container">
        <div class="cntct-grid">

            <!-- ── LEFT: Contact information ── -->
            <div class="cntct-info" aria-label="Contact information">

                <h2 class="cntct-info__title">Contact Information</h2>
                <p class="cntct-info__sub">Reach us through the channels below — we're here to help.</p>

                <ul class="cntct-info__list">

                    <li class="cntct-info__item">
                        <div class="cntct-info__icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                            </svg>
                        </div>
                        <div class="cntct-info__text">
                            <span class="cntct-info__label">Facebook Support</span>
                            <a class="cntct-info__val" href="https://discord.gg/cyberskins" target="_blank" rel="noopener">discord.gg/cyberskins</a>
                        </div>
                    </li>

                    <li class="cntct-info__item">
                        <div class="cntct-info__icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <div class="cntct-info__text">
                            <span class="cntct-info__label">Email</span>
                            <a class="cntct-info__val" href="mailto:support@cyberskins.gg">support@cyberskins.gg</a>
                        </div>
                    </li>

                    <li class="cntct-info__item">
                        <div class="cntct-info__icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </div>
                        <div class="cntct-info__text">
                            <span class="cntct-info__label">Response Time</span>
                            <span class="cntct-info__val">Within 24 hours</span>
                        </div>
                    </li>


                </ul>

                <div class="cntct-info__deco" aria-hidden="true">
                    <span class="cntct-info__deco-text">CS</span>
                    <span class="cntct-info__deco-line"></span>
                </div>

            </div><!-- /.cntct-info -->


            <!-- ── RIGHT: Form card ── -->
            <div class="cntct-form-card">

                <div class="cntct-form-card__header">
                    <h3 class="cntct-form-card__title">Send a Message</h3>
                    <p class="cntct-form-card__sub">
                        Fill out the form below and we'll get back to you shortly.
                    </p>
                </div>

                <?php if ( $cf7_shortcode ) : ?>
                    <?php echo do_shortcode( $cf7_shortcode ); ?>
                <?php else : ?>
                <!-- Fallback native form (shows if CF7 not active) -->
                <form class="cntct-native-form" action="#" method="post" novalidate>
                    <div class="cntct-native-form__row">
                        <div class="cntct-native-form__group">
                            <label for="cntct_fname">First Name</label>
                            <input type="text" id="cntct_fname" name="fname" placeholder="John" required>
                        </div>
                        <div class="cntct-native-form__group">
                            <label for="cntct_lname">Last Name</label>
                            <input type="text" id="cntct_lname" name="lname" placeholder="Doe">
                        </div>
                    </div>
                    <div class="cntct-native-form__group">
                        <label for="cntct_email">Email or Discord</label>
                        <input type="text" id="cntct_email" name="email" placeholder="your@email.com or Discord#1234" required>
                    </div>
                    <div class="cntct-native-form__group">
                        <label for="cntct_msg">Message</label>
                        <textarea id="cntct_msg" name="message" placeholder="Tell us how we can help..." required></textarea>
                    </div>
                    <button type="submit" class="cntct-native-form__submit">
                        Send Message
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                    </button>
                </form>
                <?php endif; ?>

            </div><!-- /.cntct-form-card -->

        </div><!-- /.cntct-grid -->
    </div><!-- /.container -->
</section>


<?php get_footer(); ?>
