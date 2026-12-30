<?php
/**
 * Written copy for sub-categories, monitors and components.
 *
 * Each category gets its own title, description, H1, intro, guide and FAQs,
 * so it no longer repeats its parent's text. Values saved in WordPress win:
 * Rank Math title / description, and the "NSS on-page SEO" panel fields.
 *
 * Tokens in 'desc': {n} = number of products, {from} = lowest live price.
 * Facts here must hold whatever is in stock; do not name stock or prices.
 *
 * Slugs with the rupee sign are stored %-encoded by WordPress.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function nss_cc_faq( $q, $a ) {
    return array( 'q' => $q, 'a' => $a );
}

/* Delivery and return answers shown under every part category. */
function nss_cc_order_faqs() {
    return array(
        nss_cc_faq( 'Is delivery free, and can I pay Cash on Delivery?', 'Delivery is free across India. We take prepaid orders only, so there is no Cash on Delivery: pay online by UPI, card or netbanking. If you want to check the part first, talk to our support team, then place your order.' ),
        nss_cc_faq( 'What if the part is faulty or the wrong one?', 'Tell us within 7 days of delivery, before the part is altered, and we will replace it or refund you under our Return and Refund Policy.' ),
    );
}

function nss_cc_refurb_faqs() {
    return array(
        nss_cc_faq( 'Is there a warranty on refurbished laptops?', 'Warranty depends on the laptop. Check the product page, or ask us on WhatsApp and we will confirm it before you order.' ),
        nss_cc_faq( 'Is delivery free, and can I pay Cash on Delivery?', 'Delivery is free across India. We take prepaid orders only, so there is no Cash on Delivery: pay online by UPI, card or netbanking. If you want to check the part first, talk to our support team, then place your order.' ),
    );
}

/* Windows 11 support, used in several refurbished guides. */
function nss_cc_win11() {
    return '<p><strong>Windows 11:</strong> Microsoft officially supports it on Intel 8th generation processors and newer. On a 6th or 7th generation laptop, plan to run Windows 10 or ask us about your options first.</p>';
}

/* title, desc, h1, intro, guide, faqs for one category. */
function nss_cc_entry( $title, $desc, $h1, $intro, $guide, $faqs, $type = 'part' ) {
    return array(
        'title' => $title,
        'desc'  => $desc,
        'h1'    => $h1,
        'intro' => $intro,
        'guide' => $guide,
        'faqs'  => array_merge( $faqs, 'refurb' === $type ? nss_cc_refurb_faqs() : nss_cc_order_faqs() ),
    );
}

function nss_cc_all() {
    static $all = null;
    if ( null === $all ) $all = nss_cc_screens() + nss_cc_keyboards() + nss_cc_power() + nss_cc_boards() + nss_cc_macbook() + nss_cc_refurb() + nss_cc_other();
    return $all;
}

function nss_cc_get( $slug ) {
    $all = nss_cc_all();
    $slug = strtolower( (string) $slug );
    return isset( $all[ $slug ] ) ? $all[ $slug ] : null;
}

/* =====================================================
   SCREENS
   ===================================================== */
function nss_cc_screens() {
    return array(
        'dell-screen' => nss_cc_entry(
            'Dell Laptop Screens: Replacement Displays & Prices | NSS',
            'Dell laptop screens from {from}: replacement LCD panels for Dell G series and Alienware. Free delivery, online payment. Send your service tag to check fit.',
            'Dell Laptop Screens',
            'Replacement LCD screens for Dell laptops, including G series and Alienware gaming models. Send us your Dell service tag and we will confirm the panel before you order.',
            '<h2>How to match a Dell laptop screen</h2><p>Dell sold many models with more than one screen option, so the laptop name alone is not enough. The Alienware 15 R4, for example, came with Full HD and 4K panels that are not interchangeable without checking the cable.</p><ul><li><strong>Service tag:</strong> the 7-character code on the sticker under the laptop. It identifies the exact configuration Dell shipped.</li><li><strong>Panel label:</strong> the part number on the back of the old screen is the most reliable match.</li><li><strong>Connector:</strong> 30 pin for most 60 Hz panels, 40 pin for touch, 4K and high refresh rate panels.</li><li><strong>Refresh rate:</strong> on G series and Alienware models, match 60, 120 or 144 Hz to your original panel.</li></ul><h3>Screen or something else?</h3><p>Connect an external monitor over HDMI. If the picture there is normal, the fault is the panel or its cable. If the external picture is wrong too, the fault is more likely on the motherboard.</p>',
            array(
                nss_cc_faq( 'Where is the service tag on a Dell laptop?', 'On the sticker under the laptop. If it has worn off, restart and press F2 to open the BIOS, where the service tag is shown on the main page.' ),
                nss_cc_faq( 'Can NSS fit the Dell screen for me?', 'Yes. You can walk in at an NSS service centre or book a pickup. See our laptop screen replacement cost page for starting prices.' ),
            )
        ),
        'hp-screens' => nss_cc_entry(
            'HP Laptop Screens: Replacement Displays & Prices | NSS',
            'HP laptop screens from {from}: 15s, Pavilion and other HP panels. Free delivery across India, online payment. Send your product number to confirm the fit.',
            'HP Laptop Screens',
            'Replacement display panels for HP laptops such as the 15s and Pavilion. Send the product number from under your laptop and we will match the panel.',
            '<h2>How to match an HP laptop screen</h2><p>HP uses one series name for many different laptops. Two HP 15s models can have different screens, so match the <strong>product number</strong> (for example 7XE83PA) or the full model code (for example 15s-du0094tu), not the series.</p><ul><li><strong>Find it:</strong> look at the label under the laptop, or press Fn + Esc to open HP System Information.</li><li><strong>HP part number:</strong> screens carry a spare part code such as L20376-001 on the label at the back.</li><li><strong>Resolution:</strong> HD (1366 x 768) or Full HD (1920 x 1080). Stay with the one your laptop came with unless we confirm the cable supports the other.</li><li><strong>Touch or non-touch:</strong> x360 models have a touch panel bonded to the glass, which is a different part.</li></ul>',
            array(
                nss_cc_faq( 'Is the HP 15s screen the same for all 15s laptops?', 'No. The 15s name covers many models with different resolutions and connectors. Send the full model code or product number and we will check.' ),
                nss_cc_faq( 'Can NSS fit the HP screen for me?', 'Yes. You can walk in at an NSS service centre or book a pickup. See our laptop screen replacement cost page for starting prices.' ),
            )
        ),
        'lenovo-screens' => nss_cc_entry(
            'Lenovo Laptop Screens: Replacement Displays & Prices | NSS',
            'Lenovo laptop screens from {from} for IdeaPad and ThinkPad models. Free delivery across India, online payment. Send your machine type to confirm the fit.',
            'Lenovo Laptop Screens',
            'Replacement LCD screens for Lenovo IdeaPad and ThinkPad laptops, in HD and Full HD. Send your machine type and we will confirm size, resolution and connector.',
            '<h2>How to match a Lenovo laptop screen</h2><p>Lenovo identifies laptops by <strong>machine type</strong>, a 4-character code on the label under the laptop, for example 80R9 on an IdeaPad 100S. Use it together with the model name.</p><ul><li><strong>FRU number:</strong> the original screen has a label starting with FRU. This is Lenovo\'s own spare part number.</li><li><strong>Connector side:</strong> on older ThinkPads the 40-pin connector position (left or right) matters as well as the pin count.</li><li><strong>Finish:</strong> ThinkPads normally use matte panels. IdeaPads use matte or glossy.</li><li><strong>Brackets:</strong> check whether your old panel has screw tabs at the sides or top. Slim panels without brackets are held by adhesive.</li></ul>',
            array(
                nss_cc_faq( 'Where is the machine type on a Lenovo laptop?', 'On the label under the laptop, next to MT or MTM. On ThinkPads you can also find it in the BIOS main screen.' ),
                nss_cc_faq( 'Matte or glossy: which one should I buy?', 'Matte reflects less light, which suits offices. Glossy looks more vivid but shows reflections. Both work if size, resolution and connector match.' ),
            )
        ),
        'asus-screen' => nss_cc_entry(
            'Asus Laptop Screens: ROG & ZenBook Displays | NSS',
            'Asus laptop screens from {from}: ROG Zephyrus, ROG Flow and ZenBook panels. Free delivery across India, online payment. Send your model code to check fit.',
            'Asus Laptop Screens',
            'Replacement screens for Asus laptops, from ZenBook ultrabooks to ROG gaming laptops. Send your full model code and we will confirm the right panel.',
            '<h2>How to match an Asus laptop screen</h2><p>Asus puts the exact model code on the label under the laptop, for example UX433FA or G531GT. The letters after the number matter: they show the processor and graphics version, which can change the panel.</p><ul><li><strong>ROG and TUF:</strong> match the refresh rate and resolution. Gaming panels usually use a 40-pin connector.</li><li><strong>ROG Zephyrus Duo:</strong> it has a main screen and a second screen above the keyboard. Tell us which one is damaged.</li><li><strong>ROG Flow and Flip models:</strong> these are touch screens and use a glass and panel assembly.</li><li><strong>ZenBook:</strong> thin bezels mean the panel is often fixed with adhesive, so take care when removing it.</li></ul>',
            array(
                nss_cc_faq( 'How do I find my Asus model code?', 'Look at the label under the laptop, or press Windows + R, type msinfo32 and read the System Model line.' ),
                nss_cc_faq( 'Can I fit a higher refresh rate panel in my Asus laptop?', 'Only if the motherboard and display cable support it. Send your model code and we will check before you spend on a panel.' ),
            )
        ),
        'microsoft-surface-screens' => nss_cc_entry(
            'Microsoft Surface Screens: Laptop & Book Displays | NSS',
            'Microsoft Surface replacement screens from {from} for Surface Laptop and Surface Book, with touch. Free delivery across India. Send your model to check.',
            'Microsoft Surface Screens',
            'Replacement LCD and touch screen assemblies for Microsoft Surface Laptop and Surface Book. Send your Surface model number and we will confirm the assembly.',
            '<h2>How to match a Surface screen</h2><p>Surface screens are supplied as one assembly: the LCD, touch layer and glass are bonded together. If only the glass is cracked, the whole assembly is still replaced.</p><ul><li><strong>Model number:</strong> a 4-digit number printed in small text on the back or underneath, such as 1950.</li><li><strong>Size:</strong> Surface Laptop comes in 13.5 and 15 inch, Surface Book in 13.5 and 15 inch. The two families do not share screens.</li><li><strong>Generation:</strong> a Surface Laptop 5 screen may not fit an earlier generation of the same size.</li></ul><h3>Get it fitted by a technician</h3><p>The screen is glued in place and has to be heated and lifted without damaging the cables. We recommend having it fitted at a service centre rather than at home.</p>',
            array(
                nss_cc_faq( 'Can the glass alone be replaced on a Surface?', 'We replace the full assembly, because the glass, touch layer and LCD are bonded together.' ),
                nss_cc_faq( 'Will touch and the Surface Pen work after replacement?', 'The assemblies listed here include the touch layer. Tell us if you use a pen, and we will confirm support for your model before you order.' ),
            )
        ),
    );
}

/* =====================================================
   KEYBOARDS
   ===================================================== */
function nss_cc_keyboards() {
    return array(
        'hp-laptop-keyboard' => nss_cc_entry(
            'HP Laptop Keyboards: Replacement & Price | NSS Laptop Parts',
            'HP laptop keyboard replacement from {from}. Matched by HP model and spare part number. Free delivery across India, online payment, 7-day replacement.',
            'HP Laptop Keyboards',
            'Replacement keyboards for HP laptops. The right one depends on your exact HP model, the frame and whether your keyboard is backlit, so check those first.',
            '<h2>How to choose an HP laptop keyboard</h2><p>Older HP models such as the 430, 431, 435 and 630 share a keyboard that lifts out from the top after removing a few screws. Many newer Pavilion and 15s laptops have the keyboard riveted to the palmrest, which is a longer job.</p><ul><li><strong>HP spare part number:</strong> printed on the sticker at the back of the keyboard, for example 6 digits followed by a dash and 3 digits.</li><li><strong>With or without frame:</strong> compare photos of your old keyboard. The plastic frame around the keys must match.</li><li><strong>Ribbon cable:</strong> check its position and width. A backlit keyboard has a second, thinner cable.</li><li><strong>Number pad:</strong> 15.6 inch HP laptops often have one, 14 inch models do not.</li></ul>',
            array(
                nss_cc_faq( 'How much does an HP laptop keyboard cost?', 'The current price of each keyboard is shown above. If you want us to fit it, the HP keyboard replacement service has its own starting price on our HP laptop repair cost page.' ),
                nss_cc_faq( 'Some keys stopped working. Do I need a new keyboard?', 'Test with a USB keyboard first. If that works normally, the built-in keyboard or its cable is the fault. If both misbehave, it may be software or the motherboard.' ),
            )
        ),
        'dell-laptop-keyboard' => nss_cc_entry(
            'Dell Laptop Keyboards: Replacement & Price | NSS',
            'Dell laptop keyboard replacement from {from}. Matched by service tag and Dell part number. Free delivery across India, online payment, 7-day replacement.',
            'Dell Laptop Keyboards',
            'Replacement keyboards for Dell laptops, including Alienware. Send your service tag and we will confirm the layout, backlight and part number.',
            '<h2>How to choose a Dell laptop keyboard</h2><p>Dell prints a part number on the back of every keyboard, usually five characters after the letters DP/N. Matching that number is the safest way to order.</p><ul><li><strong>Service tag:</strong> lets us look up the keyboard your laptop shipped with.</li><li><strong>Alienware:</strong> keyboards have multi-zone lighting and macro keys on some models, so a standard Dell keyboard will not fit.</li><li><strong>Latitude:</strong> models with a pointing stick between the G, H and B keys need a keyboard with the same stick.</li><li><strong>Inspiron and Vostro:</strong> many recent models have the keyboard fixed under the palmrest.</li></ul>',
            array(
                nss_cc_faq( 'Can I add a backlit keyboard to a Dell laptop that did not have one?', 'Only if the motherboard has the backlight connector. Send your service tag and we will check.' ),
                nss_cc_faq( 'Can NSS fit the Dell keyboard?', 'Yes. Walk in at an NSS service centre or book a pickup. Starting prices are on our Dell laptop repair cost page.' ),
            )
        ),
        'lenovo-laptop-keyboard' => nss_cc_entry(
            'Lenovo Laptop Keyboards: Replacement & Price | NSS',
            'Lenovo laptop keyboard replacement from {from} for ThinkPad and more. Matched by FRU number. Free delivery across India, online payment.',
            'Lenovo Laptop Keyboards',
            'Replacement keyboards for Lenovo laptops, including ThinkPad Edge models. Match the FRU number on your old keyboard or send us your machine type.',
            '<h2>How to choose a Lenovo laptop keyboard</h2><p>ThinkPad and IdeaPad keyboards are built differently, so start with your laptop family.</p><ul><li><strong>ThinkPad:</strong> the keyboard is a separate part held by screws and can be replaced on its own. It includes the red TrackPoint and its buttons on many models.</li><li><strong>IdeaPad:</strong> the keyboard is often fixed to the palmrest, so more of the laptop has to be opened.</li><li><strong>FRU number:</strong> printed on the label behind the keyboard. Two keyboards with the same FRU are interchangeable.</li><li><strong>Shared models:</strong> one keyboard can fit several laptops. The E430, E430c and E435, for example, use the same one.</li></ul>',
            array(
                nss_cc_faq( 'Does the ThinkPad keyboard come with the TrackPoint?', 'It depends on the keyboard. Check the product photos, or ask us on WhatsApp before you order.' ),
                nss_cc_faq( 'The Fn and Ctrl keys are swapped on my ThinkPad. Is that a fault?', 'No. Many ThinkPads place Fn at the bottom left. You can swap the two in the BIOS or in the Lenovo Vantage app.' ),
            )
        ),
        'backlit-keyboards' => nss_cc_entry(
            'Backlit Keyboards: Prices & Buying Guide | NSS Laptop Parts',
            'Backlit keyboards from {from}, with free delivery across India and online payment. Need a backlit laptop keyboard? Send your model and we will check it.',
            'Backlit Keyboards',
            'Keyboards with lit keys for working or gaming in low light. If you need a backlit replacement for the keyboard inside your laptop, send us your model number first.',
            '<h2>Backlit keyboards: external or built-in?</h2><p>An <strong>external</strong> backlit keyboard plugs in by USB and works with any laptop or desktop. A <strong>built-in</strong> replacement has to match your laptop model exactly.</p><h3>Checking a laptop for backlight support</h3><ul><li>Look for a light symbol on the F-keys or the space bar.</li><li>Check the motherboard: a backlit keyboard needs a second small connector next to the main keyboard socket.</li><li>If your model was sold with and without backlight, the connector may be missing on the version without it.</li></ul><h3>Lighting types</h3><p>Single-colour backlight is common on office laptops. Zone or per-key RGB is found on gaming models and needs the matching control board.</p>',
            array(
                nss_cc_faq( 'My laptop keyboard light does not come on. Is it broken?', 'Try the backlight key first, often F4, F5 or Fn + Space, and check the timeout setting in the BIOS. If it still stays off, the backlight cable or keyboard may be faulty.' ),
                nss_cc_faq( 'Can I replace a normal laptop keyboard with a backlit one?', 'Sometimes. The laptop needs the backlight connector on its motherboard. Send your model number and we will check.' ),
            )
        ),
        'non-backlit-keyboards' => nss_cc_entry(
            'Non-Backlit Keyboards: Prices & Options | NSS Laptop Parts',
            'Standard keyboards without backlight from {from}. Free delivery across India, online payment and 7-day replacement. Ask us to match your laptop model.',
            'Non-Backlit Keyboards',
            'Standard keyboards without key lighting. They cost less than backlit versions and suit everyday office, study and home use.',
            '<h2>When a non-backlit keyboard is the right choice</h2><ul><li><strong>Your laptop never had a backlight:</strong> a standard replacement is the exact match and there is no benefit in paying more.</li><li><strong>You want a wireless or USB keyboard:</strong> without a backlight, batteries in wireless keyboards last longer.</li><li><strong>You are waiting for a repair:</strong> an external keyboard keeps you working when the built-in one fails.</li></ul><h3>If the built-in keyboard keeps typing by itself</h3><p>An external keyboard alone will not stop stuck keys on the built-in one. The built-in keyboard has to be disabled or disconnected. A technician can do this if you do not want to replace it yet.</p>',
            array(
                nss_cc_faq( 'Can I fit a non-backlit keyboard in a laptop that had a backlit one?', 'Often yes, if the size, frame and main cable match. You lose the key lighting. Send your model number and we will confirm.' ),
                nss_cc_faq( 'Will a wireless keyboard work with my laptop?', 'Yes, if you have a free USB port for its receiver, or Bluetooth for Bluetooth keyboards. Check the connection type on the product page.' ),
            )
        ),
    );
}

/* =====================================================
   BATTERIES AND CHARGERS
   ===================================================== */
function nss_cc_power() {
    return array(
        'original-oem-batteries' => nss_cc_entry(
            'Original (OEM) Laptop Batteries: Price & Fit | NSS',
            'Original (OEM) laptop batteries from {from}. Match the battery code on your old battery. Free delivery across India, online payment, 7-day replacement.',
            'Original (OEM) Laptop Batteries',
            'Batteries listed as original equipment (OEM) for your laptop brand. Match the model code printed on your old battery, such as SR03XL, before you order.',
            '<h2>What OEM means for a laptop battery</h2><p>An OEM battery carries the laptop maker\'s battery code and matches the original cell count, voltage and connector. A compatible battery is made by another manufacturer to the same specification.</p><h3>Match these four things</h3><ul><li><strong>Battery code:</strong> for example SR03XL on an HP battery.</li><li><strong>Voltage:</strong> for example 11.55 V. It must match your old battery.</li><li><strong>Capacity:</strong> shown in Wh or mAh.</li><li><strong>Connector and screw points:</strong> compare with your old battery.</li></ul><h3>After fitting</h3><p>Charge the new battery fully, then use the laptop normally. Windows may need a few charge cycles before the percentage reading is accurate.</p>',
            array(
                nss_cc_faq( 'How can I check my current battery\'s health?', 'In Windows, open Command Prompt and run: powercfg /batteryreport. Compare Full Charge Capacity with Design Capacity. Below about 60 percent, replacement is usually worth it.' ),
                nss_cc_faq( 'Should I buy an original or a compatible battery?', 'Both work when the code, voltage and connector match. Ask us which options we have for your model and choose on price and capacity.' ),
            )
        ),
        'high-capacity-replacement-batteries' => nss_cc_entry(
            'Replacement Laptop Batteries: Capacity & Price | NSS',
            'Replacement laptop batteries from {from}, matched by battery code and voltage. Free delivery across India, online payment. Ask us to check your model.',
            'Replacement Laptop Batteries',
            'Compatible replacement batteries for laptops that no longer hold a charge. Match your battery code and voltage, then compare capacity.',
            '<h2>How to compare battery capacity</h2><p>Capacity in <strong>watt-hours (Wh)</strong> is the fair way to compare two batteries, because it includes voltage. If a label shows only mAh, multiply it by the voltage and divide by 1,000. A 4,000 mAh battery at 11.4 V holds about 45.6 Wh.</p><ul><li><strong>Higher Wh</strong> means longer run time in the same laptop.</li><li><strong>Voltage</strong> must match your original battery. Do not mix 7.6 V, 11.4 V and 14.8 V versions.</li><li><strong>Size:</strong> a larger battery fits only if your model was also sold with that size.</li></ul><h3>How long should a laptop battery last?</h3><p>Most lithium batteries lose noticeable capacity after two to three years of daily use. Heat speeds this up.</p>',
            array(
                nss_cc_faq( 'Will a higher capacity battery damage my laptop?', 'No, if the voltage and connector match and the battery is made for your model. The laptop draws only the power it needs.' ),
                nss_cc_faq( 'Which battery fits my Dell Inspiron 15?', 'Inspiron 15 covers many models with different batteries. Send your service tag or the code on the old battery and we will confirm.' ),
            )
        ),
        '45w-charger' => nss_cc_entry(
            '45W Laptop Chargers: Price & Compatibility | NSS',
            '45W laptop chargers from {from} for slim and entry-level laptops. Check voltage and pin before you buy. Free delivery across India, online payment.',
            '45W Laptop Chargers',
            '45 watt adapters for thin and light laptops. Check that your original charger is also 45 W, and that the voltage and pin match.',
            '<h2>Is a 45W charger right for your laptop?</h2><p>45 W is the standard for many slim laptops with low-power processors. Read the output line on your old charger. Lenovo 45 W adapters are usually 20 V 2.25 A, while HP and Dell 45 W adapters are usually 19.5 V 2.31 A.</p><ul><li><strong>Old charger says 45 W:</strong> a 45 W charger with the same voltage and pin is correct.</li><li><strong>Old charger says 65 W or more:</strong> a 45 W charger may charge slowly, only while the laptop is off, or not at all.</li><li><strong>Pin:</strong> Lenovo has used round, square and USB-C pins. Match yours by photo.</li></ul>',
            array(
                nss_cc_faq( 'Can I use a 65W charger on a 45W laptop?', 'Yes, if the voltage and pin are the same. The laptop takes only the power it needs.' ),
                nss_cc_faq( 'Where do I find my charger\'s voltage?', 'On the adapter label, in the line marked Output. It shows volts (V) and amps (A). Multiply them to get watts.' ),
            )
        ),
        '65w-charger' => nss_cc_entry(
            '65W Laptop Chargers: Price & Compatibility | NSS',
            '65W laptop chargers from {from}. The most common size for everyday laptops. Match voltage and pin. Free delivery across India, online payment.',
            '65W Laptop Chargers',
            '65 watt adapters, the most common size for everyday 14 and 15 inch laptops. Match the voltage and the pin to your original charger.',
            '<h2>Choosing a 65W laptop charger</h2><p>Most mainstream laptops without a separate graphics chip use a 65 W adapter. The wattage is only one of three things to match.</p><ul><li><strong>Voltage:</strong> HP and Dell normally use 19.5 V. Lenovo and USB-C chargers use 20 V. Acer and Asus often use 19 V.</li><li><strong>Pin:</strong> newer HP laptops use a 4.5 mm pin with a thin centre pin, often blue. Older HP laptops use a larger 7.4 mm pin.</li><li><strong>Power cord:</strong> check whether the listing includes the wall cord.</li></ul><h3>Charger connected but not charging?</h3><p>Try another wall socket and look for a loose pin. If a known good charger does not work either, the charging port or battery may be the fault.</p>',
            array(
                nss_cc_faq( 'Can I use a 90W charger instead of 65W?', 'Yes, if the voltage and pin match. A higher wattage charger is safe because the laptop controls how much power it draws.' ),
                nss_cc_faq( 'What is the difference between the HP 4.5 mm and 7.4 mm pin?', 'They are different sizes and do not fit each other\'s ports. Measure the outer width of the pin or send us a photo.' ),
            )
        ),
        '90w-charger' => nss_cc_entry(
            '90W Laptop Chargers: Price & Compatibility | NSS',
            '90W laptop chargers from {from} for laptops with dedicated graphics or larger screens. Free delivery across India, online payment. Ask us to check the pin.',
            '90W Laptop Chargers',
            '90 watt adapters for laptops that need more power, such as models with dedicated graphics. Match the voltage and pin to your original charger.',
            '<h2>Which laptops need a 90W charger?</h2><p>Laptops with a separate graphics chip or an H-series processor often ship with 90 W or higher adapters. Your old charger\'s label shows what was supplied.</p><ul><li><strong>Replacing a 90 W charger with 65 W:</strong> the battery can drain under load even while plugged in. HP and Dell laptops may also show a low-power adapter warning.</li><li><strong>Using 90 W on a 65 W laptop:</strong> this is fine if voltage and pin match.</li><li><strong>Gaming laptops:</strong> many need 120 W to 230 W. A 90 W charger is not enough for them.</li></ul><p>A 90 W HP adapter with the blue 4.5 mm pin is normally rated 19.5 V 4.62 A.</p>',
            array(
                nss_cc_faq( 'My laptop shows an adapter warning. Why?', 'The laptop checks the charger\'s wattage. The message appears when the adapter is below the required wattage or its centre pin is damaged.' ),
                nss_cc_faq( 'Is a compatible charger safe to use?', 'Yes, when voltage, wattage and pin match your laptop. Ask us whether an adapter is original or compatible before you order.' ),
            )
        ),
        'type-c-adapters' => nss_cc_entry(
            'USB Type-C Laptop Chargers: Price & Fit | NSS Laptop Parts',
            'USB Type-C laptop chargers from {from}. Check USB-C charging support and wattage before you buy. Free delivery across India, online payment.',
            'USB Type-C Laptop Chargers',
            'USB-C power adapters for laptops that charge through a Type-C port. Check that your laptop supports USB-C charging and how many watts it needs.',
            '<h2>Does your laptop charge over USB-C?</h2><p>A Type-C port is not always a charging port. Look for a battery, plug or lightning symbol next to it, or check whether the laptop came with a USB-C charger.</p><ul><li><strong>Power Delivery (PD):</strong> laptop charging uses this standard. A basic phone charger may not supply 20 V.</li><li><strong>Wattage:</strong> 45 W suits small laptops, 65 W most 13 to 15 inch laptops, and 90 to 100 W larger or more powerful models.</li><li><strong>Cable:</strong> charging above 60 W needs a cable rated for 5 A.</li></ul><h3>One charger for several devices</h3><p>A 65 W USB-C PD charger can also charge most USB-C phones and tablets. The devices agree on the voltage automatically.</p>',
            array(
                nss_cc_faq( 'Can I use a Dell USB-C charger with a Lenovo or HP laptop?', 'Usually yes, if the other laptop supports USB-C charging and the wattage is enough. Send us both model numbers if you are unsure.' ),
                nss_cc_faq( 'Why does my laptop say slow charger over USB-C?', 'The charger or cable is supplying less power than the laptop expects. Use one with the wattage of your original charger.' ),
            )
        ),
    );
}

/* =====================================================
   MOTHERBOARDS AND BODY PARTS
   ===================================================== */
function nss_cc_boards() {
    return array(
        'hp-pavilion-motherboard' => nss_cc_entry(
            'HP Pavilion Motherboard: Price & Replacement | NSS',
            'HP Pavilion laptop motherboards from {from}. Match the board number and processor. Free delivery across India, online payment. Ask us about repair first.',
            'HP Pavilion Motherboards',
            'Replacement motherboards for HP Pavilion laptops. Match the board number (it usually starts with LA- or DA0) and the processor before you order.',
            '<h2>Matching an HP Pavilion motherboard</h2><p>The Pavilion 15 name covers many laptops with different boards. The number printed on the board, such as LA-B972P, is what decides the fit.</p><ul><li><strong>Processor:</strong> on most Pavilion laptops it is soldered to the board, so a Core i3 board and a Core i5 board are different parts.</li><li><strong>Graphics:</strong> boards with a separate graphics chip need the matching cooling assembly.</li><li><strong>HP spare part number:</strong> a 6-digit number with a dash suffix on the board\'s sticker.</li></ul><h3>Check repair first</h3><p>No power, no display and charging faults are often one failed component. A chip-level repair usually costs less than a new board and keeps your original configuration.</p>',
            array(
                nss_cc_faq( 'How much does an HP motherboard repair cost?', 'Starting prices are on our laptop motherboard repair cost page. We check the board and confirm the price before any work starts.' ),
                nss_cc_faq( 'Will my data be safe if the motherboard is replaced?', 'Your files are stored on the hard drive or SSD, not on the motherboard. Back them up anyway if the laptop still starts.' ),
            )
        ),
        'dell-inspiron-motherboard' => nss_cc_entry(
            'Dell Inspiron Motherboard: Price & Replacement | NSS',
            'Dell Inspiron laptop motherboards from {from}. Match the board number and processor. Free delivery across India. Ask us whether a repair would cost less.',
            'Dell Inspiron Motherboards',
            'Replacement motherboards for Dell Inspiron laptops. Match the board number, the Dell part number and the processor before you order.',
            '<h2>Matching a Dell Inspiron motherboard</h2><p>Dell boards carry two useful numbers: the manufacturer\'s board number, such as LA-M369P, and a five-character Dell part number after DP/N. Match both where you can.</p><ul><li><strong>Service tag:</strong> tells us the processor and graphics your Inspiron shipped with.</li><li><strong>Soldered processor:</strong> the board includes the processor on most recent models, which is a large part of the price.</li><li><strong>After fitting:</strong> the service tag may need to be set again on the new board, and Windows may need to be activated again.</li></ul><h3>When a new board makes sense</h3><p>Replace the board when it has heavy liquid damage or a failed processor. For a single fault, ask us for a repair price first and compare it with the laptop\'s current value.</p>',
            array(
                nss_cc_faq( 'Is it worth replacing a Dell Inspiron motherboard?', 'It depends on the age of the laptop and the board price. Send your service tag and the fault, and we will compare repair and replacement for you.' ),
                nss_cc_faq( 'How do I know the motherboard is the problem?', 'If a known good charger gives no lights, or the laptop starts with no display on both its own screen and an external one, the board is a likely cause. A diagnosis confirms it.' ),
            )
        ),
        'hinges-bezel-kits' => nss_cc_entry(
            'Laptop Hinges & Bezels: Price & Replacement | NSS',
            'Laptop hinges and bezels from {from}. Match your exact model, touch or non-touch. Free delivery across India, online payment, 7-day replacement.',
            'Laptop Hinges and Bezels',
            'Replacement hinges and screen bezels for laptops with a loose, stiff or cracked lid. Match your exact model, and check touch or non-touch.',
            '<h2>Hinges: replace them before the lid breaks</h2><p>A stiff hinge pulls on its screw mounts each time you open the lid. If it is ignored, the plastic cracks and the back cover or palmrest has to be replaced too.</p><ul><li><strong>Order both sides:</strong> hinges wear together, and left and right are different parts.</li><li><strong>Touch or non-touch:</strong> touch screens are heavier and often use stronger hinges.</li><li><strong>Check the mounts:</strong> if the brass inserts have come out of the plastic, new hinges alone will not hold.</li></ul><h3>Bezels</h3><p>The bezel is the frame around the screen. Match the camera opening and the clip positions, not only the screen size.</p>',
            array(
                nss_cc_faq( 'Can a broken hinge be repaired?', 'Often yes. The hinge is replaced and the mount or cover is repaired or changed. See our laptop hinge repair cost page for starting prices by brand.' ),
                nss_cc_faq( 'Can I keep using a laptop with a broken hinge?', 'Move the lid as little as possible. A broken hinge can crack the screen or cut the display cable.' ),
            )
        ),
        'lower-body-parts' => nss_cc_entry(
            'Laptop Bottom Case & Lower Body Parts: Price | NSS',
            'Laptop bottom cases and lower body parts from {from}. Match your exact model and ports. Free delivery across India, online payment, 7-day replacement.',
            'Laptop Bottom Cases and Lower Body Parts',
            'Bottom cases (D panels) and other lower body parts for laptops with cracks, broken screw posts or missing covers. Match your exact model number.',
            '<h2>Matching a laptop bottom case</h2><p>The bottom case, also called the D panel or base, holds the motherboard, battery and hinges in place. Small differences matter.</p><ul><li><strong>Ports:</strong> compare the cut-outs on both sides with your laptop, especially the charging port, USB-C and LAN port.</li><li><strong>DVD drive:</strong> some models were sold with and without one, and the cases differ.</li><li><strong>Vents:</strong> versions with dedicated graphics may have different vents.</li><li><strong>Colour:</strong> send a photo if you want an exact match.</li></ul><h3>Before fitting</h3><p>Move across the rubber feet, speakers and screw covers from your old case if the new one does not include them.</p>',
            array(
                nss_cc_faq( 'Does the bottom case include screws and rubber feet?', 'It depends on the listing. Check the photos or ask us before you order, and keep your old screws until the new case is fitted.' ),
                nss_cc_faq( 'Can NSS fit body parts for me?', 'Yes. Starting prices are on our laptop body repair cost page. The price depends on the panel and your model.' ),
            )
        ),
    );
}

/* =====================================================
   MACBOOK
   ===================================================== */
function nss_cc_macbook() {
    $find = '<p>The A-number is printed in small text on the bottom case. Send it to us if you are not sure which part you need.</p>';
    return array(
        'macbook-display' => nss_cc_entry(
            'MacBook Screens: Air & Pro Replacement Displays | NSS',
            'MacBook replacement screens from {from} for MacBook Air and MacBook Pro. Matched by A-number. Free delivery across India, online payment.',
            'MacBook Replacement Screens',
            'Replacement displays for MacBook Air and MacBook Pro. Every screen is matched by the A-number on the bottom case and the model year.',
            '<h2>MacBook screen: panel or full assembly?</h2><p>MacBook displays are sold in two forms. An <strong>LCD panel</strong> is only the screen itself. A <strong>full assembly</strong> includes the lid, hinges, camera and cables, already put together.</p><ul><li><strong>Older unibody Pro (A1278, A1286):</strong> the panel and glass can be replaced separately.</li><li><strong>Air and Retina models:</strong> the panel is bonded into the lid, so a full assembly is quicker and safer to fit.</li></ul>' . $find . '<h3>Check the year as well</h3><p>The same A-number can cover several years. Open the Apple menu and choose About This Mac to see the year of your model.</p>',
            array(
                nss_cc_faq( 'My MacBook makes sound but shows no picture. Is it the screen?', 'Connect an external display. If that works, the screen, its cable or the backlight is the likely fault. If not, the logic board needs a check.' ),
                nss_cc_faq( 'How much does it cost to have a MacBook screen fitted?', 'See our MacBook repair cost page for the current starting price. We confirm the final price after checking your model.' ),
            )
        ),
        'macbook-air-screen' => nss_cc_entry(
            'MacBook Air Screen Replacement: A1369 to A2337 | NSS',
            'MacBook Air replacement screens from {from}. Full display panels matched by A-number, with free delivery across India and online payment.',
            'MacBook Air Screens',
            'Full display panels for MacBook Air 13 inch models. Check your A-number first: a screen for one MacBook Air rarely fits another.',
            '<h2>MacBook Air models and their screens</h2><ul><li><strong>A1369 (2010 to 2011):</strong> 13 inch, 1440 x 900.</li><li><strong>A1466 (2012 to 2017):</strong> 13 inch, 1440 x 900. The 2012 display uses a different camera cable from later years.</li><li><strong>A1465 (2012 to 2015):</strong> 11 inch, 1366 x 768.</li><li><strong>A1932 and A2179 (2018 to 2020):</strong> 13 inch Retina, Intel.</li><li><strong>A2337 (2020):</strong> 13 inch Retina, Apple M1.</li></ul>' . $find . '<h3>Fitting</h3><p>On the MacBook Air the lid is replaced as one unit. The logic board has to be reached to disconnect the display cable, so most owners have it fitted by a technician.</p>',
            array(
                nss_cc_faq( 'Will an A2179 screen fit my M1 MacBook Air (A2337)?', 'Do not assume so. The two look alike but are different models. Send your A-number and we will confirm the correct display.' ),
                nss_cc_faq( 'Does True Tone work after a screen replacement?', 'True Tone data is stored in the original display, so it may not be available after a replacement. Ask us about your model before you order.' ),
            )
        ),
        'macbook-pro-screen' => nss_cc_entry(
            'MacBook Pro Screen Replacement: A1278 to A1990 | NSS',
            'MacBook Pro replacement screens from {from}, matched by A-number and year. Free delivery across India, online payment. Send your model to confirm the fit.',
            'MacBook Pro Screens',
            'Replacement screens for MacBook Pro 13 and 15 inch models. Match the A-number and the year before you order.',
            '<h2>MacBook Pro models and their screens</h2><ul><li><strong>A1278 (2008 to 2012):</strong> 13 inch, 1280 x 800, not Retina.</li><li><strong>A1398 (2012 to 2015):</strong> 15 inch Retina, 2880 x 1800.</li><li><strong>A1502 (2013 to 2015):</strong> 13 inch Retina, 2560 x 1600. Early 2015 uses a different display from 2013 and 2014.</li><li><strong>A1706 and A1708 (2016 to 2017):</strong> 13 inch Retina.</li><li><strong>A1990 (2018 to 2019):</strong> 15 inch Retina with True Tone.</li></ul>' . $find . '<h3>Backlight fading at the bottom?</h3><p>On 2016 and later Pro models, uneven light at the bottom of the screen that gets worse as you open the lid points to a worn display cable.</p>',
            array(
                nss_cc_faq( 'Is the A1398 screen the same for all years?', 'No. The 2012 and early 2013 displays differ from the late 2013 to 2015 ones. Tell us the year shown in About This Mac.' ),
                nss_cc_faq( 'Can only the glass be replaced on a MacBook Pro?', 'On the older A1278 the front glass is a separate part. On Retina models the glass and LCD are bonded, so the display is replaced as a unit.' ),
            )
        ),
        'macbook-battery' => nss_cc_entry(
            'MacBook Batteries: Price for Air & Pro Models | NSS',
            'MacBook replacement batteries from {from} for MacBook Air and Pro. Matched by A-number. Free delivery across India, online payment, 7-day replacement.',
            'MacBook Batteries',
            'Replacement batteries for MacBook Air and MacBook Pro. The laptop and the battery each have their own A-number, so check which one you are reading.',
            '<h2>Two A-numbers: laptop and battery</h2><p>The number on the bottom case is the laptop model. The battery inside has a different A-number. For example, a MacBook Pro 15 inch A1398 uses battery A1417, A1494 or A1618 depending on the year.</p><h3>Check your battery\'s condition</h3><ul><li>Hold the Option key, open the Apple menu and choose System Information, then Power.</li><li>Look at <strong>Cycle Count</strong> and <strong>Condition</strong>. Most MacBooks since 2009 are rated for 1,000 cycles.</li><li>If macOS shows Service Recommended, plan a replacement.</li></ul><h3>Swollen battery</h3><p>If the trackpad is hard to click or the bottom case no longer sits flat, stop charging the MacBook and have the battery replaced.</p>',
            array(
                nss_cc_faq( 'Can I replace a MacBook battery myself?', 'On older Air and unibody Pro models it is held by screws. On Retina models it is glued to the case, and a technician should replace it.' ),
                nss_cc_faq( 'How much does MacBook battery replacement cost with fitting?', 'See our MacBook repair cost page for the current starting price. We confirm it for your A-number before any work starts.' ),
            )
        ),
        'macbook-air-battery' => nss_cc_entry(
            'MacBook Air Battery: A1369, A1465 & More, Price | NSS',
            'MacBook Air batteries from {from}, matched by A-number. Free delivery across India, online payment and 7-day replacement. Send your model to confirm.',
            'MacBook Air Batteries',
            'Replacement batteries for 11 and 13 inch MacBook Air models. Match the A-number under your MacBook to the right battery.',
            '<h2>Which battery fits which MacBook Air?</h2><ul><li><strong>A1369 (13 inch, 2010 to 2011):</strong> battery A1377 or A1405.</li><li><strong>A1465 (11 inch, 2012 to 2015):</strong> battery A1406 or A1495.</li><li><strong>A1466 (13 inch, 2012 to 2017):</strong> battery A1405 or A1496.</li><li><strong>A2337 (13 inch, M1 2020):</strong> battery A2389.</li></ul>' . $find . '<h3>Tips for longer battery life</h3><p>Keep the MacBook cool and avoid leaving it at 0 percent for weeks. On macOS Big Sur and later, leave Optimised Battery Charging switched on.</p>',
            array(
                nss_cc_faq( 'Are 11 inch and 13 inch MacBook Air batteries the same?', 'No. They differ in size and capacity and cannot be swapped.' ),
                nss_cc_faq( 'My MacBook Air works only when plugged in. Is it the battery?', 'Very likely, but the charger, port or logic board can cause the same symptom. Check the battery condition in System Information first.' ),
            )
        ),
        'macbook-pro-battery' => nss_cc_entry(
            'MacBook Pro Battery: A1417, A1494, A2141, Price | NSS',
            'MacBook Pro batteries from {from}, including 15 and 16 inch models. Matched by A-number. Free delivery across India, online payment.',
            'MacBook Pro Batteries',
            'Replacement batteries for MacBook Pro models. Check the A-number and year of your MacBook, because one model can use different batteries.',
            '<h2>Which battery fits which MacBook Pro?</h2><ul><li><strong>A1278 (13 inch, 2009 to 2012):</strong> battery A1322.</li><li><strong>A1398 (15 inch Retina):</strong> battery A1417 for 2012 and early 2013, A1494 for late 2013 to mid 2014, A1618 for 2015.</li><li><strong>A1502 (13 inch Retina):</strong> battery A1493 for 2013 to 2014, A1582 for 2015.</li><li><strong>A1706 (13 inch, Touch Bar):</strong> battery A1819.</li><li><strong>A2141 (16 inch, 2019):</strong> battery A2113.</li></ul>' . $find . '<h3>Glued batteries</h3><p>From the first Retina models onwards the cells are glued to the top case. They must be loosened without bending them, so have these fitted by a technician.</p>',
            array(
                nss_cc_faq( 'How do I know the year of my MacBook Pro?', 'Open the Apple menu and choose About This Mac. The year is shown next to the model name.' ),
                nss_cc_faq( 'Can I use an A1417 battery in place of an A1494?', 'No. They are made for different years of the 15 inch Retina MacBook Pro. Send your model and year and we will confirm the right one.' ),
            )
        ),
        'macbook-adapter' => nss_cc_entry(
            'MacBook Chargers: MagSafe & USB-C Adapters, Price | NSS',
            'MacBook chargers from {from}: MagSafe and USB-C adapters for Air and Pro. Free delivery across India, online payment. Check wattage for your model first.',
            'MacBook Chargers and Adapters',
            'Power adapters for MacBook Air and MacBook Pro, with MagSafe or USB-C connectors. Match the connector first, then the wattage.',
            '<h2>Which charger does your MacBook use?</h2><ul><li><strong>MagSafe 1 (until 2012):</strong> magnetic, with a T-shaped or L-shaped tip.</li><li><strong>MagSafe 2 (2012 to 2017):</strong> magnetic, wider and thinner than MagSafe 1. The two do not fit each other without an adapter.</li><li><strong>USB-C (2015 onwards):</strong> any USB-C port on the MacBook can be used for charging.</li><li><strong>MagSafe 3 (2021 onwards):</strong> on newer Pro and Air models, which also charge by USB-C.</li></ul><h3>Wattage</h3><p>MagSafe: 45 W for Air, 60 W for 13 inch Pro, 85 W for 15 inch Pro. USB-C: 30 W or more for Air, 61 to 67 W for 13 inch Pro, and 87 to 96 W for 15 and 16 inch Pro. A higher wattage adapter is safe to use.</p>',
            array(
                nss_cc_faq( 'Can I charge a MacBook Air with a 96W USB-C adapter?', 'Yes, if your Air charges by USB-C. It takes only the power it needs.' ),
                nss_cc_faq( 'The light on my MagSafe charger does not come on. What should I check?', 'Clean the contacts on the charger and the port, and try another socket. If a second charger also fails, the port or logic board may need repair.' ),
            )
        ),
        'macbook-hinge' => nss_cc_entry(
            'MacBook Hinges: Replacement for Air & Pro, Price | NSS',
            'MacBook replacement hinges from {from} for Air and Pro models. Matched by A-number. Free delivery across India, online payment, 7-day replacement.',
            'MacBook Hinges',
            'Replacement hinge sets for MacBook Air and MacBook Pro when the lid drops, wobbles or will not hold its angle.',
            '<h2>Loose MacBook lid: tighten or replace?</h2><p>On older MacBook Pro models the hinge screws can work loose. Tightening them sometimes fixes a wobbly lid. If the lid still falls back under its own weight, the hinge has worn and needs replacing.</p><ul><li><strong>Match the A-number:</strong> hinges differ between Air and Pro, and between years.</li><li><strong>Replace as a set:</strong> left and right wear at about the same rate.</li><li><strong>Check the display cable:</strong> it passes close to the hinge and can be damaged by a loose one.</li></ul>' . $find,
            array(
                nss_cc_faq( 'Can MacBook hinges be changed without a new screen?', 'On many models yes. It depends on how the hinge is fixed to the lid. Send your A-number and we will tell you.' ),
                nss_cc_faq( 'What does MacBook hinge repair cost?', 'The current starting price is on our laptop hinge repair cost page. We confirm the price after checking your MacBook.' ),
            )
        ),
        'macbook-keyboard' => nss_cc_entry(
            'MacBook Keyboards: Replacement for Air & Pro, Price | NSS',
            'MacBook replacement keyboards from {from} for Air and Pro. US layout and other options by A-number. Free delivery across India, online payment.',
            'MacBook Keyboards',
            'Replacement keyboards for MacBook Air and MacBook Pro. Match the A-number, the year and the key layout.',
            '<h2>What to check before ordering a MacBook keyboard</h2><ul><li><strong>Layout:</strong> a US keyboard has a wide, flat Enter key. A UK keyboard has a tall, L-shaped one. The openings in the top case differ, so stay with your layout.</li><li><strong>Switch type:</strong> 2016 to 2019 models used butterfly switches. Earlier and later models use scissor switches. They cannot be swapped.</li><li><strong>Backlight:</strong> check whether the backlight sheet is included, or reuse the old one.</li></ul>' . $find . '<h3>Fitting takes time</h3><p>MacBook keyboards are held by dozens of tiny screws or by rivets, under the battery and logic board. That is why fitting costs more than on most Windows laptops.</p>',
            array(
                nss_cc_faq( 'Is it possible to replace one MacBook key?', 'A missing keycap or clip can often be replaced on its own. If the key does not respond, the keyboard usually has to be changed.' ),
                nss_cc_faq( 'Water spilled on my MacBook keyboard. What now?', 'Switch it off, unplug it and do not charge it. Have it opened and cleaned soon, because liquid can also reach the logic board.' ),
            )
        ),
        'macbook-air-keyboard' => nss_cc_entry(
            'MacBook Air Keyboard: A1369, A1465, A2337, Price | NSS',
            'MacBook Air replacement keyboards from {from}, matched by A-number and layout. Free delivery across India, online payment and 7-day replacement.',
            'MacBook Air Keyboards',
            'Replacement keyboards for MacBook Air 11 and 13 inch models, from the 2011 A1369 to the M1 A2337.',
            '<h2>MacBook Air keyboard by model</h2><ul><li><strong>A1369 and A1466 (13 inch):</strong> the two look alike, but the power key and cable changed between years. Match your year.</li><li><strong>A1465 (11 inch):</strong> a narrower case with its own keyboard.</li><li><strong>A1932 (2018 to 2019):</strong> butterfly keys and Touch ID.</li><li><strong>A2179 (2020, Intel):</strong> scissor keys and Touch ID.</li><li><strong>A2337 (2020, M1):</strong> scissor keys with Dictation, Spotlight and Do Not Disturb on the function row.</li></ul>' . $find . '<h3>Touch ID</h3><p>The Touch ID button is paired to the original logic board. Keep your old button, because a different one will work only as a power button.</p>',
            array(
                nss_cc_faq( 'Do 2011 and 2012 MacBook Air keyboards fit each other?', 'Do not rely on it. The cable and power key can differ. Tell us your A-number and year and we will match it.' ),
                nss_cc_faq( 'Is the backlight included?', 'It depends on the listing. Check the product page, or ask us on WhatsApp before you order.' ),
            )
        ),
        'macbook-pro-keyboard' => nss_cc_entry(
            'MacBook Pro Keyboard: A1502, A1706, A2141, Price | NSS',
            'MacBook Pro replacement keyboards from {from}, matched by A-number and layout. Free delivery across India, online payment and 7-day replacement.',
            'MacBook Pro Keyboards',
            'Replacement keyboards for MacBook Pro 13, 15 and 16 inch models. Match the A-number, year and layout.',
            '<h2>MacBook Pro keyboard by model</h2><ul><li><strong>A1278 (2009 to 2012):</strong> scissor keys, separate backlight sheet.</li><li><strong>A1502 and A1398 (Retina, to 2015):</strong> scissor keys, fixed under a glued battery.</li><li><strong>A1706 and A1707 (2016 to 2017):</strong> butterfly keys and Touch Bar.</li><li><strong>A1989 and A1990 (2018 to 2019):</strong> butterfly keys with a thin membrane under each key.</li><li><strong>A2141 (2019) and later:</strong> scissor keys with a separate Esc key.</li></ul>' . $find . '<h3>Sticky or repeating butterfly keys</h3><p>Dust under a butterfly key can make it repeat or stop working. Compressed air sometimes clears it. If the fault returns, the keyboard needs to be replaced.</p>',
            array(
                nss_cc_faq( 'Do I need a full top case or only the keyboard?', 'The keyboard alone is enough if the metal case is undamaged. A top case, which also includes the battery on some models, is quicker to fit but costs more.' ),
                nss_cc_faq( 'Can a butterfly keyboard be replaced with a scissor keyboard?', 'No. They have different thickness and mounting. You need the type your MacBook came with.' ),
            )
        ),
        'macbook-logicboard' => nss_cc_entry(
            'MacBook Logic Boards: Price & Replacement | NSS',
            'MacBook Pro logic boards from {from}, matched by A-number and processor. Free delivery across India. Ask us whether a chip-level repair would cost less.',
            'MacBook Logic Boards',
            'Replacement logic boards for MacBook Pro models, matched by A-number, processor and year. Ask us about a repair before you buy a board.',
            '<h2>Before you replace a MacBook logic board</h2><p>The logic board is the MacBook\'s motherboard. It holds the processor and graphics, and on most models since 2012 the memory too. The board you choose decides how fast the MacBook is.</p><ul><li><strong>Board number:</strong> starts with 820- and is printed on the board. It must match.</li><li><strong>Storage:</strong> on 2016 and later Pro models the SSD may be soldered to the board. Replacing the board means losing data that is not backed up.</li><li><strong>Touch ID:</strong> it is paired with the original board and stops working with another one.</li></ul><h3>Repair or replace?</h3><p>Liquid damage, no power and no backlight can often be repaired at chip level. We check the board first and give you both prices where both are possible.</p>',
            array(
                nss_cc_faq( 'What does MacBook logic board repair cost?', 'The starting price is on our laptop motherboard repair cost page. The final price depends on the fault and is confirmed before work starts.' ),
                nss_cc_faq( 'Can I upgrade my MacBook by fitting a faster logic board?', 'It is possible within the same A-number and year on some models, but it is rarely good value compared with a newer MacBook.' ),
            )
        ),
    );
}

/* =====================================================
   REFURBISHED LAPTOPS
   ===================================================== */
function nss_cc_refurb() {
    $r   = "\u{20B9}";
    $enc = '%e2%82%b9';
    $w11 = nss_cc_win11();
    return array(
        'by-brand' => nss_cc_entry(
            'Refurbished Laptops by Brand: Dell, HP, Lenovo, Apple | NSS',
            'Refurbished laptops by brand: Dell, HP, Lenovo, Apple and Microsoft, {n} laptops from {from}. Free delivery across India and online payment.',
            'Refurbished Laptops by Brand',
            'Compare our refurbished laptops brand by brand. Dell, HP and Lenovo business models are the best value; choose Apple or Microsoft for design and display.',
            '<h2>Which brand should you choose?</h2><ul><li><strong>Dell Latitude and Precision:</strong> easy to service, with parts widely available.</li><li><strong>HP EliteBook:</strong> metal body, light, good keyboards.</li><li><strong>Lenovo ThinkPad:</strong> known for its keyboard and long working life.</li><li><strong>Apple MacBook:</strong> strong display and speakers. Check which macOS version the model supports.</li><li><strong>Microsoft Surface:</strong> thin, with a sharp touch display. Memory and storage cannot usually be upgraded.</li></ul><h3>Brand matters less than condition</h3><p>Two laptops of the same model can have very different battery health. Ask us for the battery condition, the screen condition and what is in the box before you decide.</p>',
            array( nss_cc_faq( 'Which refurbished laptop brand lasts longest?', 'Business ranges such as Dell Latitude, HP EliteBook and Lenovo ThinkPad are built for years of daily use, and their spare parts are easy to find.' ) ), 'refurb'
        ),
        'refurbished-dell-laptops' => nss_cc_entry(
            'Refurbished Dell Laptops: Latitude & Precision Price | NSS',
            'Refurbished Dell laptops from {from}: Latitude and Precision models with SSD. Free delivery across India, online payment. Ask us which one suits you.',
            'Refurbished Dell Laptops',
            'Refurbished Dell Latitude and Precision laptops. Latitude suits office work and study, Precision is a workstation for design and engineering software.',
            '<h2>Dell Latitude or Precision?</h2><p><strong>Latitude</strong> laptops are office machines: light, reliable and easy to repair. <strong>Precision</strong> laptops have professional graphics and faster processors for CAD, video and 3D work, but they are heavier and use more battery.</p><h3>Reading a Latitude model number</h3><ul><li>The first digit is the range: 5 is mainstream, 7 is premium and lighter.</li><li>The third digit points to the generation. A 5470 has 6th generation Intel, a 7490 has 8th, and a 5410 has 10th.</li></ul>' . $w11 . '<h3>Check the service tag</h3><p>Every Dell laptop has a service tag under the base. Enter it on Dell\'s support site to see the original configuration.</p>',
            array( nss_cc_faq( 'Is a refurbished Dell Latitude good for students?', 'Yes. An 8th generation Core i5 with 8 GB RAM and an SSD handles classes, browsing, Office and light coding comfortably.' ) ), 'refurb'
        ),
        'refurbished-hp-laptops' => nss_cc_entry(
            'Refurbished HP Laptops: EliteBook Price in India | NSS',
            'Refurbished HP laptops from {from}, including EliteBook business models. Free delivery across India and online payment. Ask us which model suits you.',
            'Refurbished HP Laptops',
            'Refurbished HP laptops, including EliteBook business models with a metal body. Tell us your budget and we will suggest the right one.',
            '<h2>Choosing a refurbished HP laptop</h2><p>The <strong>EliteBook</strong> is HP\'s premium business range. The 800 series is the most common: 830 is 13.3 inch, 840 is 14 inch and 850 is 15.6 inch.</p><ul><li><strong>G number:</strong> shows the generation. G3 has 6th generation Intel, G5 has 8th, and G7 has 10th.</li><li><strong>Memory:</strong> the 840 G3 has two RAM slots, so it can be upgraded later.</li><li><strong>Older HP 450 models:</strong> fine for typing and browsing. Add an SSD if yours still has a hard drive.</li></ul>' . $w11,
            array( nss_cc_faq( 'HP EliteBook 840 G3 or 830 G7: which is better?', 'The 830 G7 is newer and faster and supports Windows 11. The 840 G3 costs less and is enough for office work and browsing.' ) ), 'refurb'
        ),
        'refurbished-lenovo-laptops' => nss_cc_entry(
            'Refurbished Lenovo Laptops: ThinkPad Price in India | NSS',
            'Refurbished Lenovo laptops from {from}, including ThinkPad models. Free delivery across India and online payment. Ask us which one fits your budget.',
            'Refurbished Lenovo Laptops',
            'Refurbished Lenovo laptops, from ThinkPad business models to everyday Lenovo notebooks. Good keyboards, easy repairs and sensible prices.',
            '<h2>ThinkPad or a standard Lenovo?</h2><p><strong>ThinkPad</strong> laptops are built for offices: spill-resistant keyboards, strong hinges and parts that are easy to replace. <strong>V and E series</strong> Lenovo laptops cost less and suit home use and study.</p><h3>ThinkPad ranges</h3><ul><li><strong>T series</strong> (such as the T480): the all-rounder. The T480 can hold two batteries and has two RAM slots.</li><li><strong>X series</strong> (such as the X390): small and light. The memory is soldered, so choose the RAM you need from the start.</li></ul>' . $w11,
            array( nss_cc_faq( 'Can I upgrade the RAM on a ThinkPad T480?', 'Yes. It has two memory slots. Ask us for the price of an upgrade when you order.' ) ), 'refurb'
        ),
        'refurbished-microsoft-surface-laptops' => nss_cc_entry(
            'Refurbished Microsoft Surface Laptops: Price in India | NSS',
            'Refurbished Microsoft Surface laptops from {from}. Touch display, slim body. Free delivery across India and online payment. Ask about battery health.',
            'Refurbished Microsoft Surface Laptops',
            'Refurbished Microsoft Surface laptops with a sharp touch display and a slim body. Choose the memory and storage carefully, because they are hard to change later.',
            '<h2>What to check on a refurbished Surface</h2><ul><li><strong>Memory:</strong> it is soldered to the board. Choose 8 GB or more if you keep many tabs and apps open.</li><li><strong>Storage:</strong> on early models the SSD is soldered as well. Use cloud or external storage if you need more.</li><li><strong>Battery:</strong> it is sealed inside, so ask for its condition before you buy.</li><li><strong>Screen:</strong> check all four corners for touch response and marks.</li><li><strong>Alcantara keyboard deck:</strong> the fabric on some models can show stains.</li></ul><h3>Who it suits</h3><p>A Surface is a good choice for writing, browsing, video calls and travel. For gaming or heavy design work, look at a Dell Precision instead.</p>',
            array( nss_cc_faq( 'Can a Surface laptop be repaired in India?', 'Yes. NSS repairs Surface screens, batteries, keyboards and boards. Starting prices are on our Microsoft Surface repair cost page.' ) ), 'refurb'
        ),
        'refurbished-apple-macbooks' => nss_cc_entry(
            'Refurbished Apple MacBooks: Air & Pro Price in India | NSS',
            'Refurbished Apple MacBooks from {from}. Compare model year, chip and macOS support before you buy. Free delivery across India and online payment.',
            'Refurbished Apple MacBooks',
            'Refurbished MacBooks at less than the new price. Check the chip, the year and the macOS version it supports before you choose.',
            '<h2>Intel or Apple silicon?</h2><p>MacBooks with Apple chips (M1, M2 and later, from late 2020) are much faster, run cooler and still receive new macOS versions. Intel MacBooks cost less, but many no longer get updates.</p><ul><li><strong>MacBook Pro A1278 (2009 to 2012):</strong> memory and storage can be upgraded. The last official macOS for the 2012 model is Catalina.</li><li><strong>MacBook Pro 14 inch (2021 onwards):</strong> for video, photo and development work.</li></ul><h3>Before you pay</h3><ul><li>Ask for the battery cycle count and condition.</li><li>Make sure the MacBook is signed out of the previous owner\'s Apple account and that Activation Lock is off.</li><li>Ask which charger is included.</li></ul>',
            array( nss_cc_faq( 'Is an old MacBook Pro A1278 still worth buying?', 'It is fine for writing, browsing and music. It does not support recent macOS versions, so check that the apps you need will run.' ) ), 'refurb'
        ),
        'by-price-range' => nss_cc_entry(
            'Refurbished Laptops by Price: Under ' . $r . '30,000 & Up | NSS',
            'Refurbished laptops by price, {n} laptops from {from}, lowest first. Free delivery across India and online payment. Tell us your budget on WhatsApp.',
            'Refurbished Laptops by Price',
            'All our refurbished laptops, lowest price first. Use the ranges above to see what your budget gets you.',
            '<h2>What each budget gets you</h2><ul><li><strong>Under ' . $r . '30,000:</strong> business laptops with Core i5 processors, 8 GB RAM and usually an SSD. Enough for office work, classes and browsing.</li><li><strong>' . $r . '30,000 to ' . $r . '50,000:</strong> newer processors, lighter designs or workstation graphics.</li><li><strong>' . $r . '50,000 to ' . $r . '80,000:</strong> recent premium laptops.</li><li><strong>Above ' . $r . '80,000:</strong> high-end machines such as the MacBook Pro.</li></ul><h3>Spend on the right thing</h3><p>An SSD and enough memory make more difference in daily use than a faster processor. If you have to choose, take the laptop with 8 GB or more RAM and an SSD.</p>',
            array( nss_cc_faq( 'What is a good price for a refurbished laptop?', 'Compare it with a new laptop that has the same processor generation, RAM and SSD. A good refurbished business laptop should cost clearly less and be better built.' ) ), 'refurb'
        ),
        'under-' . $enc . '30000' => nss_cc_entry(
            'Refurbished Laptops Under ' . $r . '30,000 in India | NSS',
            'Refurbished laptops under ' . $r . '30,000: {n} Dell, HP, Lenovo and more from {from}. Free delivery across India and online payment. Ask us to help choose.',
            'Refurbished Laptops Under ' . $r . '30,000',
            'Refurbished laptops that cost less than ' . $r . '30,000. In this budget, a business laptop is usually better built than a new entry-level one.',
            '<h2>Best use of a ' . $r . '30,000 budget</h2><p>Look for at least a <strong>Core i5, 8 GB RAM and a 256 GB SSD</strong>. Several laptops in this range meet that.</p><ul><li><strong>Under ' . $r . '15,000:</strong> 6th or 7th generation processors and older. Good for typing, browsing, billing and online classes.</li><li><strong>' . $r . '15,000 to ' . $r . '20,000:</strong> 14 inch business laptops, some with 8th generation processors.</li><li><strong>' . $r . '20,000 to ' . $r . '30,000:</strong> 8th to 10th generation processors, with 16 GB RAM on some.</li></ul>' . $w11 . '<h3>Keep a little aside</h3><p>A larger SSD or more RAM is an inexpensive way to extend the life of a laptop in this range.</p>',
            array( nss_cc_faq( 'Can I get an i5 laptop with SSD under ' . $r . '30,000?', 'Yes. Most refurbished laptops in this range have a Core i5, and many come with an SSD. Check the product title or ask us.' ) ), 'refurb'
        ),
        $enc . '30000-' . $enc . '50000' => nss_cc_entry(
            'Refurbished Laptops ' . $r . '30,000 to ' . $r . '50,000 | NSS',
            'Refurbished laptops between ' . $r . '30,000 and ' . $r . '50,000: premium business laptops and workstations from {from}. Free delivery across India, online payment.',
            'Refurbished Laptops ' . $r . '30,000 to ' . $r . '50,000',
            'Premium refurbished laptops between ' . $r . '30,000 and ' . $r . '50,000: thin business models, OLED convertibles and workstations.',
            '<h2>What to look for between ' . $r . '30,000 and ' . $r . '50,000</h2><p>At this price you can expect a 10th generation or newer Intel processor, or a workstation with professional graphics.</p><ul><li><strong>For travel and meetings:</strong> a 13 inch EliteBook or ZenBook, light and with a good screen.</li><li><strong>For design, CAD and video:</strong> a Dell Precision with a Quadro graphics chip and a larger display.</li><li><strong>For coding:</strong> 16 GB RAM matters more than graphics.</li></ul><h3>Compare with a new laptop</h3><p>A new laptop at this price usually has a plastic body and 8 GB RAM. A refurbished premium model gives you a better screen, keyboard and build, but ask about battery health.</p>',
            array( nss_cc_faq( 'Is a refurbished workstation good for video editing?', 'Yes. A Core i7 workstation with dedicated graphics and 16 GB RAM or more handles Full HD editing well. Tell us which software you use.' ) ), 'refurb'
        ),
        $enc . '50000-' . $enc . '80000' => nss_cc_entry(
            'Premium Laptops ' . $r . '50,000 to ' . $r . '80,000 | NSS',
            'Premium laptops between ' . $r . '50,000 and ' . $r . '80,000 from {from}. Check whether each one is sealed or refurbished. Free delivery across India, online payment.',
            'Laptops ' . $r . '50,000 to ' . $r . '80,000',
            'Recent premium laptops between ' . $r . '50,000 and ' . $r . '80,000. Some are sealed units and some are refurbished; the product title says which.',
            '<h2>Buying a premium laptop in this range</h2><p>Laptops at this price are recent models, so check details that affect value.</p><ul><li><strong>Sealed or refurbished:</strong> a sealed laptop has not been opened. A refurbished one has been used, checked and cleaned.</li><li><strong>Warranty:</strong> ask who provides it and from which date it runs.</li><li><strong>Apple models:</strong> memory and storage cannot be added later, so choose the size you will need for the next few years.</li><li><strong>Invoice:</strong> make sure the serial number on the laptop matches the paperwork.</li></ul><p>Stock in this range changes often. If you do not see the model you want, send us its name on WhatsApp.</p>',
            array( nss_cc_faq( 'How do I check the warranty on a sealed MacBook?', 'Enter the serial number on Apple\'s Check Coverage page. Ask us for the serial number before you order.' ) ), 'refurb'
        ),
        'premium-refurbished-' . $enc . '80000' => nss_cc_entry(
            'Premium Refurbished Laptops Above ' . $r . '80,000 | NSS',
            'High-end refurbished laptops above ' . $r . '80,000, from {from}. For video, design and development work. Free delivery across India. Ask us about condition.',
            'Premium Refurbished Laptops Above ' . $r . '80,000',
            'High-end refurbished laptops for professional work, above ' . $r . '80,000. Ask us for photos and the battery report before you decide.',
            '<h2>Who needs a laptop above ' . $r . '80,000?</h2><p>This range is for work that keeps a laptop busy for hours: 4K video, large photo libraries, software builds, music production and 3D. For office work, a laptop under ' . $r . '50,000 will feel just as quick.</p><h3>Check before you buy</h3><ul><li><strong>Exact chip:</strong> for Apple laptops, compare Pro and Max chips and the number of cores.</li><li><strong>Memory and storage:</strong> fixed on MacBook Pro models. 16 GB is the minimum for professional work.</li><li><strong>Battery:</strong> ask for the cycle count and maximum capacity.</li><li><strong>Display:</strong> look for marks, pressure spots and uneven light.</li><li><strong>Account lock:</strong> the laptop must be free of any previous account.</li></ul>',
            array( nss_cc_faq( 'Is a refurbished MacBook Pro worth it?', 'Yes, if you need the performance and the price is clearly below a new one. Check the chip, storage and battery cycle count first.' ) ), 'refurb'
        ),
        'by-configuration' => nss_cc_entry(
            'Refurbished Laptops by Processor, RAM & SSD | NSS',
            'Refurbished laptops by configuration: Core i3, i5 and i7, 8 or 16 GB RAM, 256 GB to 1 TB SSD, from {from}. Free delivery across India, online payment.',
            'Refurbished Laptops by Configuration',
            'Pick a refurbished laptop by processor, memory or storage. If you are not sure what you need, start with a Core i5, 8 GB RAM and an SSD.',
            '<h2>Which configuration do you need?</h2><ul><li><strong>Browsing, billing and classes:</strong> Core i3 or i5, 8 GB RAM, 256 GB SSD.</li><li><strong>Office work with many tabs, or coding:</strong> Core i5, 16 GB RAM, 512 GB SSD.</li><li><strong>Design, CAD and video:</strong> Core i7, 16 GB RAM or more, dedicated graphics.</li></ul><h3>Generation matters more than i3, i5 or i7</h3><p>The digits after the dash show the generation: i5-<strong>8</strong>350U is 8th, i5-<strong>10</strong>310U is 10th. An 8th generation Core i5 is faster than a 6th generation Core i7 in most work, because it has four cores instead of two.</p>',
            array( nss_cc_faq( 'Can I upgrade RAM or SSD later?', 'On many Latitude, ThinkPad T and EliteBook models, yes. On MacBook, Surface and very slim laptops the memory is usually soldered. Ask us about the model.' ) ), 'refurb'
        ),
        'i3-configuration' => nss_cc_entry(
            'Refurbished Core i3 Laptops: Price in India | NSS',
            'Refurbished Intel Core i3 laptops from {from} for browsing, billing and classes. Free delivery across India and online payment. Ask us about an SSD.',
            'Refurbished Core i3 Laptops',
            'Low-cost refurbished laptops with Intel Core i3 processors, for simple everyday work such as typing, browsing and billing software.',
            '<h2>Is a Core i3 enough for you?</h2><p>A Core i3 handles documents, email, video lessons, billing software and one or two browser windows. It is not a good choice for video editing, gaming or many programs at once.</p><h3>Make an older i3 feel faster</h3><ul><li><strong>Add an SSD:</strong> the biggest improvement if the laptop still has a hard drive.</li><li><strong>Go to 8 GB RAM:</strong> 4 GB is tight for modern browsers.</li><li><strong>Keep start-up apps off:</strong> disable the ones you do not need.</li></ul><h3>When to pay a little more</h3><p>If your budget allows about ' . $r . '15,000, compare a 6th or 7th generation Core i5 with 8 GB RAM. It will stay useful for longer.</p>',
            array( nss_cc_faq( 'Can a 3rd generation i3 laptop run Windows 11?', 'Not officially. It is best used with Windows 10 or a light Linux version.' ) ), 'refurb'
        ),
        'i5-configuration' => nss_cc_entry(
            'Refurbished Core i5 Laptops: Price in India | NSS',
            'Refurbished Intel Core i5 laptops: {n} Dell, HP, Lenovo and more from {from}. Free delivery across India, online payment. Compare generations before buying.',
            'Refurbished Core i5 Laptops',
            'Refurbished laptops with Intel Core i5 processors, the best balance of price and speed for office work, study and home use.',
            '<h2>Compare the generation, not only the i5 badge</h2><ul><li><strong>4th generation:</strong> basic work only.</li><li><strong>6th and 7th generation:</strong> two cores. Fine for office work and browsing.</li><li><strong>8th generation:</strong> four cores, a clear step up, and the first Intel generation officially supported by Windows 11.</li><li><strong>10th generation:</strong> similar speed to 8th with newer connections and better battery life.</li></ul><h3>What to pair it with</h3><p>Choose 8 GB RAM as a minimum and an SSD. For coding, large spreadsheets or many browser tabs, 16 GB is worth paying for.</p>',
            array( nss_cc_faq( 'Is an 8th generation i5 still good?', 'Yes, for office work, study, coding and streaming. It has four cores and supports Windows 11.' ) ), 'refurb'
        ),
        'i7-configuration' => nss_cc_entry(
            'Refurbished Core i7 Laptops: Price in India | NSS',
            'Refurbished Intel Core i7 laptops from {from}, including workstations with dedicated graphics. Free delivery across India and online payment.',
            'Refurbished Core i7 Laptops',
            'Refurbished laptops with Intel Core i7 processors for design, development and heavy multitasking.',
            '<h2>Two kinds of Core i7</h2><p>The letters at the end of the processor name tell you what to expect.</p><ul><li><strong>H or HQ</strong> (such as i7-8850H): full power, usually six cores, in workstations like the Dell Precision. Best for CAD, video and 3D. The laptop is heavier and warmer.</li><li><strong>U or G</strong> (such as i7-1165G7): low power, in thin laptops. Quick for daily work, with better battery life.</li></ul><h3>Do you need an i7?</h3><p>For office work, a Core i5 of the same generation feels almost identical. Choose an i7 if you compile code, edit video, use engineering software or run virtual machines.</p>',
            array( nss_cc_faq( 'Is a refurbished i7 workstation good for AutoCAD?', 'Yes. A Core i7 H-series processor with Quadro graphics and 16 GB RAM is a good match for AutoCAD and similar software.' ) ), 'refurb'
        ),
        'ram-8gb' => nss_cc_entry(
            'Refurbished Laptops With 8GB RAM: Price in India | NSS',
            'Refurbished laptops with 8 GB RAM from {from}, ready for office work and classes. Free delivery across India, online payment. Ask us about upgrades.',
            'Refurbished Laptops With 8GB RAM',
            'Refurbished laptops with 8 GB of memory, enough for office work, online classes and everyday browsing.',
            '<h2>Is 8 GB RAM enough?</h2><p>For documents, email, video calls and around ten browser tabs, yes. You will notice the limit when you run virtual machines, edit video or keep several heavy apps open.</p><h3>Check whether it can be upgraded</h3><ul><li><strong>Two slots, one used:</strong> add another 8 GB module and you have 16 GB.</li><li><strong>Two 4 GB modules:</strong> both have to be replaced to go higher.</li><li><strong>Soldered memory:</strong> it cannot be changed. This is common on very slim laptops.</li></ul><p>To see how much memory you use now, press Ctrl + Shift + Esc in Windows and open the Performance tab.</p>',
            array( nss_cc_faq( 'Can NSS upgrade the laptop to 16GB before delivery?', 'Ask us on WhatsApp with the laptop you are looking at. If the model has a free slot, we will quote the upgrade.' ) ), 'refurb'
        ),
        'ram-16gb' => nss_cc_entry(
            'Refurbished Laptops With 16GB RAM: Price in India | NSS',
            'Refurbished laptops with 16 GB RAM from {from}, for coding, design and heavy multitasking. Free delivery across India and online payment.',
            'Refurbished Laptops With 16GB RAM',
            'Refurbished laptops with 16 GB of memory for developers, designers and anyone who keeps many apps and tabs open.',
            '<h2>Who should choose 16 GB RAM?</h2><ul><li><strong>Developers:</strong> code editors, containers and test browsers use memory quickly.</li><li><strong>Designers:</strong> Photoshop and Illustrator run better with room to spare.</li><li><strong>Office power users:</strong> large Excel files, video calls and many tabs at the same time.</li><li><strong>Long-term buyers:</strong> 16 GB will stay comfortable for more years than 8 GB.</li></ul><h3>Confirm what is fitted</h3><p>Some listings offer a choice of 8 or 16 GB. Tell us which one you want when you order, and check it on arrival under Settings, System, About in Windows.</p>',
            array( nss_cc_faq( 'Is 16GB RAM worth it over 8GB?', 'For browsing and documents, 8 GB is fine. For coding, design work or many open apps, 16 GB makes the laptop noticeably smoother.' ) ), 'refurb'
        ),
        'ssd-256gb' => nss_cc_entry(
            'Refurbished Laptops With 256GB SSD: Price | NSS',
            'Refurbished laptops with a 256 GB SSD from {from}. Fast start-up for office work and study. Free delivery across India and online payment.',
            'Refurbished Laptops With 256GB SSD',
            'Refurbished laptops with a 256 GB SSD, a good fit if you keep most of your files in the cloud or on an office network.',
            '<h2>Is 256 GB enough storage?</h2><p>Windows and common programs take about 60 to 80 GB. That leaves well over 100 GB for your files, which is plenty for documents, presentations and a modest photo collection.</p><h3>Choose more if you</h3><ul><li>Store videos, RAW photos or music projects on the laptop.</li><li>Install several large games or design programs.</li><li>Work offline often and cannot use cloud storage.</li></ul><h3>Adding space later</h3><p>On many Latitude, ThinkPad and EliteBook laptops the SSD can be replaced with a larger one, and your data can be copied across. An external drive is the simplest option for backups.</p>',
            array( nss_cc_faq( 'Is a 256GB SSD better than a 500GB hard drive?', 'For daily use, yes. The laptop starts and opens programs much faster. Choose the hard drive only if space matters more than speed.' ) ), 'refurb'
        ),
        'ssd-512gb' => nss_cc_entry(
            'Refurbished Laptops With 512GB SSD: Price | NSS',
            'Refurbished laptops with a 512 GB SSD from {from}: room for work files, photos and software. Free delivery across India and online payment.',
            'Refurbished Laptops With 512GB SSD',
            'Refurbished laptops with a 512 GB SSD, enough space for work files, software and photos without an external drive.',
            '<h2>Why 512 GB is a comfortable size</h2><p>After Windows and programs you still have around 400 GB free. That holds years of office files, a large photo library or a few big software projects.</p><h3>SATA or NVMe?</h3><ul><li><strong>SATA SSD:</strong> up to about 550 MB per second. Already far faster than a hard drive.</li><li><strong>NVMe SSD:</strong> several times faster for copying large files. In browsing and office work you will hardly notice the difference.</li></ul><h3>Check the drive on arrival</h3><p>Open This PC in Windows. A 512 GB drive shows as about 476 GB, because Windows counts in a different unit. That is normal.</p>',
            array( nss_cc_faq( 'Can I add a second drive for more space?', 'Some laptops have a spare M.2 or 2.5 inch bay. Send us the model name and we will check.' ) ), 'refurb'
        ),
        'ssd-1tb' => nss_cc_entry(
            'Refurbished Laptops With 1TB SSD: Price in India | NSS',
            'Refurbished laptops with a 1 TB SSD from {from}, for video, photo and project files. Free delivery across India and online payment. Ask about upgrades.',
            'Refurbished Laptops With 1TB SSD',
            'Refurbished laptops with a 1 TB SSD for people who carry large video, photo or project files with them.',
            '<h2>When 1 TB makes sense</h2><ul><li><strong>Video editing:</strong> footage and cache files fill a small drive quickly.</li><li><strong>Photography:</strong> RAW files run to tens of megabytes each.</li><li><strong>Development and engineering:</strong> virtual machines and simulation data need space.</li></ul><h3>Another way to get 1 TB</h3><p>If you like a laptop with a smaller SSD, compare the cost of upgrading it. On models with a standard M.2 slot, a 1 TB drive can be fitted and your data copied across. Our laptop upgrade cost page shows starting prices.</p><h3>Back up anyway</h3><p>More space means more to lose. Keep a second copy of important files on an external drive or in the cloud.</p>',
            array( nss_cc_faq( 'Can a 256GB laptop be upgraded to 1TB?', 'Often yes, if the SSD is a standard M.2 or 2.5 inch drive. It is not possible where storage is soldered, as on MacBook and some Surface models.' ) ), 'refurb'
        ),
    );
}

/* =====================================================
   MONITORS AND COMPONENTS
   ===================================================== */
function nss_cc_other() {
    return array(
        'monitors' => nss_cc_entry(
            'Computer & Gaming Monitors: Price in India | NSS',
            'Computer and gaming monitors from {from}. Compare size, refresh rate and ports for your laptop. Free delivery across India and online payment.',
            'Computer and Gaming Monitors',
            'Monitors for a second screen, a desk setup or gaming. Check the size, refresh rate and ports against your laptop or PC before you order.',
            '<h2>How to choose a monitor for your laptop</h2><ul><li><strong>Size:</strong> 21 to 22 inch suits a small desk, 24 to 25 inch is the common choice for work and gaming, and 27 inch is better for detailed work.</li><li><strong>Resolution:</strong> Full HD is sharp enough up to about 24 inches. Choose 1440p for 27 inch screens.</li><li><strong>Refresh rate:</strong> 60 to 100 Hz is fine for office work. 144 Hz and above is for gaming, and needs a graphics chip that can keep up.</li><li><strong>Panel:</strong> IPS has better colours and viewing angles. OLED has deep blacks and very fast response.</li></ul><h3>Check the ports</h3><p>Most laptops have HDMI or USB-C. HDMI 1.4 is limited to lower refresh rates at high resolution, so use DisplayPort or USB-C for fast gaming monitors.</p>',
            array(
                nss_cc_faq( 'Can I use a monitor with a laptop that has a broken screen?', 'Yes. Connect it by HDMI or USB-C and press Windows + P, then choose Second screen only. It is a good way to keep working until the screen is repaired.' ),
                nss_cc_faq( 'Which cable do I need?', 'Match the ports on your laptop and the monitor. If your laptop has only USB-C, make sure that port supports video output. Send us both models if you are unsure.' ),
            )
        ),
        'electronic' => nss_cc_entry(
            'Laptop Components: DC Jacks, RAM, SSD & Speakers | NSS',
            'Laptop components from {from}: charging ports, RAM, SSDs, hard drives, speakers and trackpads. Free delivery across India and online payment.',
            'Laptop Components and Upgrades',
            'Internal laptop parts that do not fit another category: charging ports, memory, SSDs and hard drives, speakers and trackpads.',
            '<h2>Matching small laptop parts</h2><ul><li><strong>DC power jack:</strong> compare the plug size, cable length and connector. Some jacks plug in, others are soldered to the board.</li><li><strong>RAM:</strong> laptops use SO-DIMM modules. Match DDR3, DDR4 or DDR5, because they do not fit each other\'s slots.</li><li><strong>SSD:</strong> check for an M.2 slot and whether it supports NVMe or only SATA. Older laptops take a 2.5 inch drive.</li><li><strong>Speakers and trackpads:</strong> match your exact laptop model.</li></ul><h3>Upgrade or repair?</h3><p>If a slow laptop still has a hard drive, start with an SSD. If the laptop is slow only when many programs are open, add memory.</p>',
            array(
                nss_cc_faq( 'How do I know which RAM my laptop takes?', 'In Windows, press Ctrl + Shift + Esc, open Performance and choose Memory to see the speed and slots used. Send us your laptop model and we will confirm the type.' ),
                nss_cc_faq( 'Can NSS fit an SSD or RAM for me?', 'Yes. Starting prices are on our laptop upgrade cost page. You can walk in at a service centre or book a pickup.' ),
            )
        ),
    );
}

/* =====================================================
   REFURBISHED GROUPS
   Products were filed under one brand, price or configuration each, so
   most groups showed a single laptop. These rules list every refurbished
   laptop that belongs in the group, from its name and live price.
   ===================================================== */
function nss_cc_is_new_laptop( $name ) {
    return (bool) preg_match( '/^\s*new\b|seal(ed)?\s*pack/i', $name );
}

/* true / false = in the group or not; null = not a refurbished group. */
function nss_cc_in_group( $slug, $name, $price ) {
    $slug   = strtolower( (string) $slug );
    $name   = html_entity_decode( (string) $name, ENT_QUOTES, 'UTF-8' );
    $price  = (float) $price;
    $enc    = '%e2%82%b9';
    $brands = array(
        'refurbished-dell-laptops'              => 'Dell',
        'refurbished-hp-laptops'                => 'HP',
        'refurbished-lenovo-laptops'            => 'Lenovo',
        'refurbished-microsoft-surface-laptops' => 'Microsoft',
        'refurbished-apple-macbooks'            => 'Apple',
    );
    $ranges = array(
        'under-' . $enc . '30000'                => array( 1, 30000 ),
        $enc . '30000-' . $enc . '50000'         => array( 30000, 50000 ),
        $enc . '50000-' . $enc . '80000'         => array( 50000, 80000 ),
        'premium-refurbished-' . $enc . '80000'  => array( 80000, PHP_INT_MAX ),
    );
    if ( in_array( $slug, array( 'by-brand', 'by-price-range', 'by-configuration' ), true ) ) return true;
    if ( isset( $brands[ $slug ] ) ) return ! nss_cc_is_new_laptop( $name ) && nss_cat_brand_of( $name ) === $brands[ $slug ];
    if ( isset( $ranges[ $slug ] ) ) return $price >= $ranges[ $slug ][0] && $price < $ranges[ $slug ][1];
    if ( preg_match( '/^(i[357])-configuration$/', $slug, $m ) ) return (bool) preg_match( '/\b' . $m[1] . '\b/i', $name );
    if ( preg_match( '/^ram-(\d+)gb$/', $slug, $m ) ) return ! nss_cc_is_new_laptop( $name ) && in_array( (int) $m[1], nss_cc_ram( $name ), true );
    if ( preg_match( '/^ssd-(\d+)(gb|tb)$/', $slug, $m ) ) return ! nss_cc_is_new_laptop( $name ) && in_array( $m[1] . $m[2], nss_cc_storage( $name ), true );
    return null;
}

/* Memory sizes a laptop's title offers: "(8/16 GB DDR4 RAM/256 GB SSD)" -> 8, 16 */
function nss_cc_ram( $name ) {
    $out = array();
    if ( preg_match_all( '#(?<![\d.])(\d{1,2})(?:\s*/\s*(\d{1,2}))?\s*GB(?!\s*(?:SSD|HDD))#i', $name, $m, PREG_SET_ORDER ) ) {
        foreach ( $m as $x ) {
            $out[] = (int) $x[1];
            if ( ! empty( $x[2] ) ) $out[] = (int) $x[2];
        }
    }
    return array_values( array_unique( array_filter( $out, function ( $n ) { return in_array( $n, array( 4, 8, 16, 32, 64 ), true ); } ) ) );
}

/* SSD sizes in a title: 256gb, 512gb, 1tb. Hard drive sizes (320, 500 GB) do not match. */
function nss_cc_storage( $name ) {
    $out = array();
    if ( preg_match_all( '#(?<!\d)(128|256|512)\s*GB\b|(?<!\d)([12])\s*TB\b(?!\s*HDD)#i', $name, $m, PREG_SET_ORDER ) ) {
        foreach ( $m as $x ) $out[] = ! empty( $x[2] ) ? $x[2] . 'tb' : $x[1] . 'gb';
    }
    return array_values( array_unique( $out ) );
}

/* Order for the three overview pages: by brand, by price, by processor. */
function nss_cc_sort( $slug, $products ) {
    $key = null;
    if ( 'by-brand' === $slug ) {
        $key = function ( $p ) { return nss_cat_brand_of( $p->get_name() ); };
    } elseif ( 'by-configuration' === $slug ) {
        $key = function ( $p ) { return preg_match( '/\bi([357])\b/i', $p->get_name(), $m ) ? $m[1] : '9'; };
    } elseif ( 'by-price-range' !== $slug ) {
        return $products;
    }
    usort( $products, function ( $a, $b ) use ( $key ) {
        if ( $key && $key( $a ) !== $key( $b ) ) return strcmp( $key( $a ), $key( $b ) );
        $x = (float) $a->get_price();
        $y = (float) $b->get_price();
        return $x === $y ? $a->get_id() - $b->get_id() : ( $x < $y ? -1 : 1 );
    } );
    return $products;
}
