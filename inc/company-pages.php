<?php
/**
 * About us (/about-us/) and Contact us (/contact-us/).
 *
 * Both pages keep their WordPress page (URL, Rank Math settings) but render
 * from this file instead of the Elementor demo layout.
 * Add ?nss_classic=1 to see the old Elementor layout.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function nss_co_email() {
    return 'support@nsslaptopparts.in';
}

/* 'about', 'contact' or '' */
function nss_co_page() {
    if ( ! is_page() ) return '';
    $o = get_queried_object();
    if ( ! $o || empty( $o->post_name ) ) return '';
    if ( 'about-us' === $o->post_name ) return 'about';
    if ( 'contact-us' === $o->post_name ) return 'contact';
    return '';
}

add_filter( 'template_include', 'nss_co_template', 99 );
function nss_co_template( $template ) {
    if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['nss_classic'] ) || ! nss_co_page() ) return $template;
    $t = get_stylesheet_directory() . '/templates/company-page.php';
    return file_exists( $t ) ? $t : $template;
}

/* Gravity Form scripts on the contact page. */
add_action( 'wp_enqueue_scripts', 'nss_co_enqueue', 21 );
function nss_co_enqueue() {
    if ( 'contact' !== nss_co_page() ) return;
    if ( function_exists( 'gravity_form_enqueue_scripts' ) && function_exists( 'nss_pp_gf_available' ) && nss_pp_gf_available() ) {
        gravity_form_enqueue_scripts( nss_pp_gf_id(), true );
    }
}

/* SEO fallbacks. A short or missing saved value (the contact page had "Home") is replaced. */
function nss_co_meta_ok( $key ) {
    $o = get_queried_object();
    $v = $o ? trim( (string) get_post_meta( $o->ID, $key, true ) ) : '';
    return strlen( $v ) >= 40 && false === stripos( $v, 'miniture' );
}
add_filter( 'rank_math/frontend/title', 'nss_co_seo_title', 26 );
function nss_co_seo_title( $title ) {
    $pg = nss_co_page();
    if ( ! $pg || nss_co_meta_ok( 'rank_math_title' ) ) return $title;
    return 'about' === $pg
        ? 'About NSS Laptop Parts | Laptop Parts & Repair Since 2012'
        : 'Contact NSS Laptop Parts | WhatsApp, Phone & Service Centres';
}
add_filter( 'rank_math/frontend/description', 'nss_co_seo_description', 26 );
function nss_co_seo_description( $desc ) {
    $pg = nss_co_page();
    if ( ! $pg || nss_co_meta_ok( 'rank_math_description' ) ) return $desc;
    if ( 'about' === $pg ) {
        return 'NSS Laptop Parts is the parts division of NSS Laptop Service Center, repairing laptops since 2012. 50,000+ customers, ' . nss_sc_count() . ' service centres, free delivery across India.';
    }
    return 'Contact NSS Laptop Parts on WhatsApp, phone or email, or visit one of ' . nss_sc_count() . ' NSS service centres. Send your laptop model and we will confirm the right part.';
}

/* =====================================================
   ABOUT
   ===================================================== */
function nss_co_render_about() {
    $f  = nss_pp_facts();
    $wa = nss_pp_wa( 'Hi NSS, I have a question. ' );
    $b2b = nss_pp_wa( 'Hi NSS, I run a repair shop and want to buy laptop parts in bulk. ' );
    $parts  = get_term_by( 'slug', 'laptop-parts', 'product_cat' );
    $refurb = get_term_by( 'slug', 'refurbished-laptops', 'product_cat' );
    $hub    = function_exists( 'nss_rc_hub_slug' ) ? nss_rc_hub_slug() : 'laptop-repair-cost';
    ?>
    <div class="nss-page-content nss-co nss-about">
        <section class="nss-rc-hero">
            <div class="nss-wrap">
                <nav class="nss-crumbs" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <span aria-current="page">About us</span>
                </nav>
                <div class="nss-co-hero">
                    <div>
                        <p class="nss-co-kicker">Repairing laptops since <?php echo (int) $f['since']; ?></p>
                        <h1 class="nss-rc-h1">About NSS Laptop Parts</h1>
                        <p class="nss-lead">We are the parts division of NSS Laptop Service Center. The same team that repairs laptops in our <?php echo (int) nss_sc_count(); ?> service centres sources, checks and ships the parts you buy here.</p>
                        <div class="nss-co-btns">
                            <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Chat on WhatsApp</a>
                            <a class="nss-btn nss-btn--line" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">Shop parts</a>
                        </div>
                    </div>
                    <ul class="nss-co-facts">
                        <li><strong><?php echo (int) $f['since']; ?></strong><span>repairing laptops since</span></li>
                        <li><strong><?php echo esc_html( $f['customers'] ); ?></strong><span>customers served</span></li>
                        <li><strong><?php echo esc_html( $f['rating'] ); ?> <?php echo nss_pp_icon( 'star' ); ?></strong><span>Google rating, <?php echo esc_html( $f['reviews'] ); ?> reviews</span></li>
                        <li><strong><?php echo (int) nss_sc_count(); ?></strong><span>NSS service centres</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="nss-section">
            <div class="nss-wrap nss-co-story">
                <div>
                    <h2 class="nss-h2">Why we started selling parts</h2>
                    <p>Most laptop repairs are held up by one thing: getting the right part. A keyboard that looks the same but has a different connector, a battery with the wrong cell count, a screen with a 30-pin cable instead of 40.</p>
                    <p>After years of fixing these problems at the counter, we opened NSS Laptop Parts so customers, repair shops and technicians could buy the parts we use ourselves, with the same model-number check we do before every repair.</p>
                </div>
                <div>
                    <h2 class="nss-h2">What makes us different</h2>
                    <ul class="nss-co-ticks">
                        <li><strong>Technicians, not just a store.</strong> Parts are matched by people who repair laptops every day.</li>
                        <li><strong>Fit checked before you pay.</strong> Send your model number on WhatsApp and we confirm the part.</li>
                        <li><strong>Tested before dispatch.</strong> Every part is checked before it is packed.</li>
                        <li><strong>Simple to order.</strong> Free delivery across India, secure online payment and 7-day replacement for faulty parts.</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="nss-section nss-section--tint">
            <div class="nss-wrap">
                <h2 class="nss-h2">What we do</h2>
                <div class="nss-co-cards">
                    <a class="nss-co-card" href="<?php echo esc_url( $parts && ! is_wp_error( $parts ) ? get_term_link( $parts ) : home_url( '/shop/' ) ); ?>">
                        <span class="nss-co-card__ic"><?php echo nss_pp_icon( 'box' ); ?></span>
                        <strong>Laptop spare parts</strong>
                        <span>Screens, keyboards, batteries, chargers, fans, hinges, motherboards and more for HP, Dell, Lenovo, Acer, Asus, Apple and other brands.</span>
                        <em>Shop parts &rarr;</em>
                    </a>
                    <a class="nss-co-card" href="<?php echo esc_url( $refurb && ! is_wp_error( $refurb ) ? get_term_link( $refurb ) : home_url( '/refurbished-laptops/' ) ); ?>">
                        <span class="nss-co-card__ic"><?php echo nss_pp_icon( 'check' ); ?></span>
                        <strong>Refurbished laptops</strong>
                        <span>Refurbished laptops from HP, Dell, Lenovo, Asus and more, at a fraction of the new price.</span>
                        <em>See laptops &rarr;</em>
                    </a>
                    <a class="nss-co-card" href="<?php echo esc_url( home_url( '/' . $hub . '/' ) ); ?>">
                        <span class="nss-co-card__ic"><?php echo nss_pp_icon( 'tool' ); ?></span>
                        <strong>Laptop repair</strong>
                        <span>Walk in at an NSS service centre or book doorstep pickup. See repair costs by brand before you book.</span>
                        <em>Repair costs &rarr;</em>
                    </a>
                </div>
            </div>
        </section>

        <section class="nss-section">
            <div class="nss-wrap">
                <h2 class="nss-h2">How buying a part works</h2>
                <ol class="nss-steps">
                    <li><span class="nss-steps__n">1</span><strong>Find your model number</strong><p>It is on the sticker under the laptop or on the battery.</p></li>
                    <li><span class="nss-steps__n">2</span><strong>We confirm the part</strong><p>Send it on WhatsApp. We check the part fits before you order.</p></li>
                    <li><span class="nss-steps__n">3</span><strong>Order online</strong><p>Pay online by UPI, card or netbanking. We take prepaid orders only.</p></li>
                    <li><span class="nss-steps__n">4</span><strong>Free delivery</strong><p>Shipped free across India, with a 7-day replacement for faulty parts.</p></li>
                </ol>
            </div>
        </section>

        <section class="nss-section nss-section--tint">
            <div class="nss-wrap nss-co-split">
                <div>
                    <h2 class="nss-h2">Where to find us</h2>
                    <p>Walk in at any of our <?php echo (int) nss_sc_count(); ?> service centres in <?php echo esc_html( nss_sc_cities_text() ); ?>. In <?php echo count( nss_sc_partner_cities() ); ?> more cities, repairs are handled through NSS partner centres.</p>
                    <ul class="nss-sc-cities">
                        <?php foreach ( nss_sc_centres() as $key => $c ) : ?>
                        <li><a href="<?php echo esc_url( nss_sc_url( $key ) ); ?>"><?php echo esc_html( $c['name'] ); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="nss-co-more"><a href="<?php echo esc_url( nss_sc_url() ); ?>">All centres with addresses and timings &rarr;</a></p>
                </div>
                <div class="nss-co-b2b">
                    <h2 class="nss-h2">For repair shops and technicians</h2>
                    <p>Buying parts for your shop? We supply repair shops and technicians and can help with bulk and repeat orders. Tell us what you need.</p>
                    <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $b2b ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Ask about bulk orders</a>
                </div>
            </div>
        </section>

        <?php nss_render_final_cta( array( 'type' => 'part', 'wa' => nss_pp_wa( 'Hi NSS, I am looking for a laptop part. My laptop model is: ' ), 'tel' => 'tel:' . $f['phone_tel'] ) ); ?>
    </div>
    <?php
}

/* =====================================================
   CONTACT
   ===================================================== */
function nss_co_render_contact() {
    $f    = nss_pp_facts();
    $all  = nss_sc_centres();
    $head = isset( $all['delhi'] ) ? $all['delhi'] : reset( $all );
    $wa   = nss_pp_wa( 'Hi NSS, ' );
    $form = function_exists( 'nss_pp_gf_html' ) ? nss_pp_gf_html() : '';
    $mail = nss_co_email();
    ?>
    <div class="nss-page-content nss-co nss-contact">
        <section class="nss-rc-hero">
            <div class="nss-wrap">
                <nav class="nss-crumbs" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <span aria-current="page">Contact us</span>
                </nav>
                <h1 class="nss-rc-h1">Contact NSS Laptop Parts</h1>
                <p class="nss-lead">Questions about a part, an order or a repair? WhatsApp is the quickest way to reach us. Send your laptop model number and we can check the right part straight away.</p>

                <div class="nss-co-channels">
                    <a class="nss-co-ch nss-co-ch--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">
                        <span class="nss-co-ch__ic"><?php echo nss_pp_wa_svg( 22 ); ?></span>
                        <span class="nss-co-ch__t">WhatsApp</span>
                        <strong>+91 97113 08884</strong>
                        <span class="nss-co-ch__s">Fastest reply</span>
                    </a>
                    <a class="nss-co-ch" href="tel:<?php echo esc_attr( $f['phone_tel'] ); ?>">
                        <span class="nss-co-ch__ic"><?php echo nss_pp_icon( 'phone' ); ?></span>
                        <span class="nss-co-ch__t">Call</span>
                        <strong><?php echo esc_html( $f['phone_display'] ); ?></strong>
                        <span class="nss-co-ch__s">Mon&ndash;Sat, 10 AM &ndash; 7 PM</span>
                    </a>
                    <a class="nss-co-ch" href="mailto:<?php echo esc_attr( $mail ); ?>">
                        <span class="nss-co-ch__ic"><svg class="nss-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
                        <span class="nss-co-ch__t">Email</span>
                        <strong><?php echo esc_html( $mail ); ?></strong>
                        <span class="nss-co-ch__s">Orders, invoices and bulk enquiries</span>
                    </a>
                    <a class="nss-co-ch" href="<?php echo esc_url( nss_sc_maps_url( $head ) ); ?>" target="_blank" rel="noopener">
                        <span class="nss-co-ch__ic"><?php echo nss_pp_icon( 'pin' ); ?></span>
                        <span class="nss-co-ch__t">Head office</span>
                        <strong><?php echo esc_html( $head['area'] ); ?>, New Delhi</strong>
                        <span class="nss-co-ch__s">Get directions</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="nss-section">
            <div class="nss-wrap nss-co-split">
                <div class="nss-co-formbox">
                    <h2 class="nss-h2">Send us a message</h2>
                    <p>Leave your details and we'll call you back.</p>
                    <?php if ( $form ) : ?>
                    <div class="nss-form"><?php echo $form; /* Gravity Forms markup */ ?></div>
                    <?php else : ?>
                    <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Message us on WhatsApp</a>
                    <?php endif; ?>
                </div>
                <div>
                    <h2 class="nss-h2">Head office</h2>
                    <p class="nss-sc-addr"><?php echo nss_pp_icon( 'pin' ); ?><span><?php echo esc_html( $head['street'] . ', ' . $head['locality'] . ' - ' . $head['pin'] ); ?><small><?php echo esc_html( $head['landmark'] ); ?></small></span></p>
                    <div class="nss-sc-hours">
                        <?php foreach ( $head['hours'] as $h ) : ?>
                        <span><strong><?php echo esc_html( $h[0] ); ?></strong> <?php echo esc_html( nss_sc_time( $h[2] ) . ' - ' . nss_sc_time( $h[3] ) ); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <h3 class="nss-co-h3">To help us reply faster, include</h3>
                    <ul class="nss-co-ticks">
                        <li>Your laptop brand and model number</li>
                        <li>The part you need, or the problem you see</li>
                        <li>Your order number, if it is about an order</li>
                        <li>Your city or pincode, for pickup and delivery</li>
                    </ul>
                    <p class="nss-co-links">
                        <a href="<?php echo esc_url( home_url( '/shipping-policy/' ) ); ?>">Shipping policy</a>
                        <a href="<?php echo esc_url( home_url( '/return-refund-policy/' ) ); ?>">Return &amp; refund policy</a>
                    </p>
                </div>
            </div>
        </section>

        <section class="nss-section nss-section--tint">
            <div class="nss-wrap">
                <h2 class="nss-h2">Visit an NSS service centre</h2>
                <div class="nss-co-centres">
                    <?php foreach ( $all as $key => $c ) : ?>
                    <div class="nss-co-centre">
                        <a class="nss-co-centre__name" href="<?php echo esc_url( nss_sc_url( $key ) ); ?>"><?php echo esc_html( $c['name'] ); ?></a>
                        <span><?php echo esc_html( $c['area'] ); ?></span>
                        <div>
                            <a href="tel:+91<?php echo esc_attr( $c['phone'] ); ?>"><?php echo esc_html( nss_sc_phone_display( $c['phone'] ) ); ?></a>
                            <a href="<?php echo esc_url( nss_sc_maps_url( $c ) ); ?>" target="_blank" rel="noopener">Directions</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p class="nss-co-more"><a href="<?php echo esc_url( nss_sc_url() ); ?>">Full addresses and timings &rarr;</a></p>
            </div>
        </section>

        <section class="nss-section" id="nss-faq">
            <div class="nss-wrap nss-wrap--narrow">
                <h2 class="nss-h2">Questions</h2>
                <div class="nss-faq-list">
                    <details class="nss-faq-item" open><summary>How do I know which part fits my laptop?</summary><p>Send your laptop model number on WhatsApp. It is printed on the sticker under the laptop or on the battery. We will confirm the right part before you order.</p></details>
                    <details class="nss-faq-item"><summary>Do you offer Cash on Delivery?</summary><p>No. We take prepaid orders only: pay online by UPI, card or netbanking. Not sure the part fits? Talk to our support team on WhatsApp or by phone first, then place your order. Delivery is free across India.</p></details>
                    <details class="nss-faq-item"><summary>How do I return a part?</summary><p>You can return a part within 7 days of delivery. See our <a href="<?php echo esc_url( home_url( '/return-refund-policy/' ) ); ?>">return and refund policy</a> or message us on WhatsApp with your order number.</p></details>
                    <details class="nss-faq-item"><summary>Can you fit the part for me?</summary><p><?php echo esc_html( nss_sc_pickup_answer() ); ?></p></details>
                </div>
            </div>
        </section>
    </div>
    <?php
}
