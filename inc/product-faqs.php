<?php
/**
 * Questions and answers on product pages, also sent as FAQPage schema.
 *
 *  - Repairs: the first question uses the words people search for ("What is the
 *    HP laptop battery price in India?") with the live price, then one or two
 *    questions about that kind of repair.
 *  - Parts and laptops: answers built from the product's checked facts.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* Kind of repair => searched words, what changes the price, extra questions. */
function nss_pf_kinds() {
    return array(
        'battery' => array( 'battery price', 'the battery your model uses',
            array( 'Is a swollen laptop battery dangerous?', 'Yes, it can be. Switch the laptop off, unplug the charger and do not press or puncture the battery. Have it replaced before you use the laptop again.' ),
            array( 'How do I know the battery needs replacing?', 'The usual signs are a laptop that shuts down soon after you unplug it, a charge level that jumps, or a "service battery" message. A faulty charger or charging port can look the same, so both are worth checking first.' ) ),
        'screen' => array( 'screen price', 'your exact model, the screen size, resolution, connector and whether it is a touchscreen',
            array( 'Can only the display panel be replaced?', 'Often yes. On many laptops the panel can be changed on its own. On most MacBooks, and on touchscreens bonded to the glass, the display comes as one unit, which costs more.' ),
            array( 'Is a flickering or black screen always a broken display?', 'No. The display cable, the graphics chip or a setting can cause it too. If a monitor connected by HDMI shows a clear picture, the fault is more likely in the screen or its cable.' ) ),
        'keyboard' => array( 'keyboard price', 'the layout, the backlight and whether the keyboard is built into the top case',
            array( 'Can a single key be repaired?', 'Sometimes. A loose key cap or clip can often be refitted. If several keys do not work or liquid got inside, the whole keyboard usually needs replacing.' ),
            array( 'What should I do after spilling water on the keyboard?', 'Switch the laptop off at once, unplug the charger and leave it off. Do not test it to see if it works, because liquid on a powered board causes more damage.' ) ),
        'motherboard' => array( 'motherboard price', 'your exact model, the processor and graphics on the board, and whether the board can be repaired',
            array( 'Can the motherboard be repaired instead of replaced?', 'Often yes. Faults in the charging circuit, a shorted part or light liquid damage can be repaired on the board, which usually costs less than a new board. A technician checks the board first and tells you which one makes sense.' ),
            array( 'Will I lose my data?', 'If your drive is separate from the motherboard, the data normally stays on it. On laptops with storage soldered to the board, such as recent MacBooks, it may not. Keep a backup and tell us if the data matters.' ) ),
        'hinge' => array( 'hinge repair cost', 'whether the hinges alone are damaged or the lid and base around them too',
            array( 'Can I keep using a laptop with a broken hinge?', 'It is better not to. Each time you open the lid, a stiff or broken hinge pulls on the body and the display cable. A small hinge repair can turn into a new lid or screen.' ) ),
        'power-button-jack-ic' => array( 'IC repair cost', 'which part has failed: the charging port, the power button or a chip on the motherboard',
            array( 'How do I know if it is the charger, the port or the charging IC?', 'Try another charger of the same rating first. If the laptop charges only when you hold the plug at an angle, suspect the port. If no charger works and the port feels firm, the charging IC on the motherboard may have failed.' ),
            array( 'What does a power IC or charging IC do?', 'It is a chip on the motherboard that controls charging and shares power with the rest of the laptop. When it fails, the laptop may not charge or may not turn on at all.' ) ),
        'fan' => array( 'fan price', 'the fan your model uses, and whether it has one fan or two',
            array( 'Does an overheating laptop always need a new fan?', 'No. Dust in the vents or dry thermal paste can cause the same heat, and cleaning may be enough. A fan that grinds, rattles or does not spin needs replacing.' ) ),
        'speaker' => array( 'speaker price', 'the speaker set your model uses',
            array( 'Is it the speaker or a sound setting?', 'Plug in headphones. If the sound is clear there but crackles or is missing on the laptop, the speakers are the likely fault. If there is no sound anywhere, check the sound settings and driver first.' ) ),
        'touchpad' => array( 'touchpad price', 'the touchpad your model uses',
            array( 'Why is my touchpad lifting or hard to click?', 'A swollen battery under the touchpad is a common cause. Stop using the laptop and have the battery checked first.' ) ),
        'hard-drive' => array( 'SSD and hard disk replacement cost', 'the type of drive your laptop takes and the storage size you choose',
            array( 'Can you copy my old data to the new drive?', 'If the old drive can still be read, the data can usually be copied. If it clicks or is not detected, recovery may not be possible. Tell us before the work starts if you need your files.' ),
            array( 'Should I choose an SSD or a hard disk?', 'For most laptops, an SSD. It starts up and opens apps much faster, and has no moving parts. A hard disk only makes sense when you need a lot of storage at a low price.' ) ),
        'headphone-jack' => array( 'headphone jack repair cost', 'whether the jack is on its own small board or fixed to the motherboard',
            array( 'Is it the jack or my headphones?', 'Try the headphones on a phone, and another pair on the laptop. If every pair crackles or plays on one side only, the jack is the likely fault.' ) ),
        'hardware-repair-diagnostics' => array( 'repair service charge', 'the fault the technician finds',
            array( 'What does the diagnosis check?', 'The technician looks for the part that has failed, such as the battery, charging circuit, memory, drive, screen or motherboard, then tells you what it needs and what it costs.' ),
            array( 'Do I have to go ahead with the repair?', 'No. Nothing is repaired without your approval. Ask us about any checking charge when you book.' ) ),
        'body' => array( 'body price', 'which panel is damaged',
            array( 'What are the A, B, C and D covers of a laptop?', 'A is the lid behind the screen, B is the bezel around the screen, C is the palmrest around the keyboard, and D is the bottom cover. Usually only the damaged one needs replacing.' ) ),
        'upgrade' => array( 'RAM and SSD upgrade price', 'the memory type and the size you choose',
            array( 'Can every laptop take more RAM?', 'No. Some thin laptops, and MacBooks made in recent years, have the memory soldered to the motherboard. Send us your model number and we will tell you what it supports.' ),
            array( 'Which upgrade makes the bigger difference, RAM or SSD?', 'If your laptop still uses a hard disk, the SSD. If it already has an SSD but slows down with many tabs or apps open, more RAM helps.' ) ),
    );
}

/* "HP laptop battery price", or '' for a repair with no kind. */
function nss_pf_searched( $r ) {
    $k = nss_pf_kinds()[ $r['kind'] ] ?? null;
    if ( ! $k || $r['model'] ) return '';
    return str_replace( ' Laptop', ' laptop', nss_pl_repair_brands()[ $r['brand'] ][1] ) . ' ' . $k[0];
}

/* Price question, then the questions about this kind of repair. */
function nss_pf_repair_faqs( $r, $price ) {
    $k = nss_pf_kinds()[ $r['kind'] ] ?? null;
    if ( ! $k ) return array();
    $what = nss_pf_searched( $r );
    $out  = array( array(
        'q' => '' !== $what ? 'What is the ' . $what . ' in India?' : 'How much does ' . $r['phrase'] . ' cost?',
        'a' => ( $price ? ucfirst( $r['phrase'] ) . ' at NSS starts at ' . $price . '. ' : '' ) . 'The final price depends on ' . ( 12171 === $r['id'] ? 'the fault and the parts the board needs' : $k[1] ) . '. A technician checks your laptop and confirms the price with you before starting work.',
    ) );
    foreach ( array_slice( $k, 2 ) as $f ) $out[] = array( 'q' => $f[0], 'a' => $f[1] );
    /* The console is not a laptop. */
    return 12171 === $r['id'] ? array( array( 'q' => $out[0]['q'], 'a' => str_replace( 'your laptop', 'your console', $out[0]['a'] ) ) ) : $out;
}

/* Questions answered by the product's own facts. */
function nss_pf_product_faqs( $id, $name, $price, $label, $laptop, $phone ) {
    $specs = nss_ps_get( $id );
    $out   = array();
    $money = $price > 0 ? nss_pl_rupees( $price ) : '';
    $fits  = $specs['Fits'] ?? ( $specs['Works with'] ?? '' );
    $open  = ! $laptop && ( isset( $specs['Before you order'] ) || preg_match( '/send your|by model|model specific/i', $fits ) );
    if ( $money ) $out[] = array( 'q' => 'What is the price of the ' . $name . ' in India?', 'a' => ( $open ? 'It is listed at ' : 'It costs ' ) . $money . ' at NSS Laptop Parts, with free delivery across India.' . ( $open ? ' Tell us your model first, and we confirm the right version and its price before you order.' : '' ) );
    if ( $laptop ) {
        $bits = array();
        foreach ( array( 'Processor', 'Chip', 'RAM', 'Memory', 'Storage', 'Display', 'Graphics', 'Operating system' ) as $k ) {
            if ( isset( $specs[ $k ] ) && ! preg_match( '/confirm|depending/i', $specs[ $k ] ) ) $bits[] = $k . ': ' . $specs[ $k ];
        }
        if ( count( $bits ) > 1 ) $out[] = array( 'q' => 'What are the specifications of this laptop?', 'a' => implode( '. ', $bits ) . '.' );
        return $out;
    }
    if ( '' !== $fits && isset( $specs['Part'] ) ) {
        $ask  = (bool) preg_match( '/send your|by model|model specific/i', $fits );
        $list = trim( preg_replace( '/,?\s*(?:model specific|by model number|send your laptop model number)\b/i', '', $fits ), ' ,' );
        $a    = $ask
            ? ( '' !== $list ? 'It is available for ' . $list . '. ' : '' ) . 'The right version depends on your exact model, so send your model number on WhatsApp to ' . $phone . ' before you order.'
            : 'It is listed for ' . $list . '. Check the model number on your device, or send it on WhatsApp to ' . $phone . ' and we will confirm the fit before you order.';
        $out[] = array( 'q' => 'Which models does this ' . $label . ' fit?', 'a' => $a );
    }
    return $out;
}

/** FAQPage schema for every product page: the same questions the page shows. */
function nss_pf_schema( $faqs ) {
    return array(
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map( function ( $faq ) {
            return array( '@type' => 'Question', 'name' => $faq['q'], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $faq['a'] ) );
        }, $faqs ),
    );
}
