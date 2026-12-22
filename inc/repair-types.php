<?php
/**
 * Repair prices by problem: /laptop-hinge/, /laptop-screen/, /laptop-fan/ ...
 *
 * These are existing WooCommerce categories holding one repair listing per
 * brand. They used the theme's default archive; this file gives each one a
 * live price list by brand, symptoms, price factors, repair-or-replace
 * advice and FAQs. The brand view of the same listings is inc/repair-cost.php.
 *
 * Prices are always read from the listings. PHP 7.4 compatible.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =====================================================
   CONTENT
   name    - short label ("Hinge")
   service - what the price is for ("laptop hinge repair")
   parts   - matching parts category, or ''
   ===================================================== */
function nss_rt_types() {
    return array(
        'laptop-screen' => array(
            'name' => 'Screen', 'service' => 'laptop screen replacement', 'parts' => 'laptop-screens',
            'title' => 'Laptop Screen Replacement Cost in India | NSS Laptop Parts',
            'h1'    => 'Laptop Screen Replacement Cost in India',
            'desc'  => 'Laptop screen replacement cost from {from}. Prices for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. Price confirmed before work starts.',
            'intro' => 'A cracked, flickering or black laptop screen can usually be replaced without changing the rest of the display.',
            'signs' => array( 'The screen is cracked or has black patches', 'Lines or dead pixels appear on the display', 'The picture flickers or disappears when you move the lid', 'The image is very dim, even at full brightness' ),
            'price' => array( 'Size and resolution: HD, Full HD, 2K or 4K', 'Refresh rate, on gaming laptops with 120 Hz or faster panels', 'Touch or non-touch', 'Panel only, or a full display assembly as on many MacBook and Surface models' ),
            'choice_h' => 'Is it the screen or something else?',
            'choice' => '<p>Connect the laptop to a TV or monitor with an HDMI cable. If the picture there is normal, the fault is in the laptop\'s own panel or display cable. If the external picture is also wrong or missing, the graphics or motherboard needs a check.</p><p>A picture that changes when you move the lid often points to the display cable, which costs less to replace than the panel.</p>',
            'faqs'  => array(
                array( 'q' => 'Can only the outer glass be replaced?', 'a' => 'On most laptops there is no separate glass; the panel is one part. On touch, MacBook and Surface models the glass is bonded to the LCD, so both are replaced together.' ),
                array( 'q' => 'Will I lose data during a screen replacement?', 'a' => 'No. The screen is separate from the storage drive. We still suggest keeping a backup of important files.' ),
            ),
        ),
        'laptop-battery' => array(
            'name' => 'Battery', 'service' => 'laptop battery replacement', 'parts' => 'laptop-batteries',
            'title' => 'Laptop Battery Replacement Cost in India | NSS Laptop Parts',
            'h1'    => 'Laptop Battery Replacement Cost in India',
            'desc'  => 'Laptop battery replacement cost from {from}. Compare prices for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. Pickup or walk in at NSS.',
            'intro' => 'If your laptop works only on the charger or shuts down without warning, the battery is the first thing to check.',
            'signs' => array( 'The laptop switches off soon after you unplug it', 'The battery percentage drops or jumps suddenly', 'Windows or macOS recommends service or replacement', 'The battery is swollen or the case is lifting. Stop using the laptop' ),
            'price' => array( 'Battery capacity in watt-hours', 'Original or compatible battery', 'Internal or removable: internal batteries take longer to fit', 'Glued batteries, as on most MacBook and Surface models' ),
            'choice_h' => 'Check the battery before you replace it',
            'choice' => '<p>On Windows, open Command Prompt and run <code>powercfg /batteryreport</code>. Compare Full Charge Capacity with Design Capacity. Below about 60 percent, a new battery will make a clear difference.</p><p>If the battery is healthy but the laptop does not charge, the charger, charging port or power circuit may be the cause. See <a href="{url:laptop-power-button-jack-ic}">charging port and power repair</a>.</p>',
            'faqs'  => array(
                array( 'q' => 'Is it safe to use a laptop with a swollen battery?', 'a' => 'No. Switch it off, unplug it and keep it away from heat. Do not press on it or try to puncture it. Bring it in or book a pickup.' ),
                array( 'q' => 'How long does a new laptop battery last?', 'a' => 'With daily use, most laptop batteries hold up well for two to three years. Heat and deep discharges shorten that.' ),
            ),
        ),
        'laptop-keyboard' => array(
            'name' => 'Keyboard', 'service' => 'laptop keyboard replacement', 'parts' => 'laptop-keyboards',
            'title' => 'Laptop Keyboard Replacement Cost in India | NSS',
            'h1'    => 'Laptop Keyboard Replacement Cost in India',
            'desc'  => 'Laptop keyboard replacement cost from {from}. Prices for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. Confirmed before any work starts.',
            'intro' => 'Dead keys, repeated letters or a liquid spill usually mean the laptop keyboard has to be replaced.',
            'signs' => array( 'Some keys do not work or need a hard press', 'Letters repeat or appear on their own', 'Keys stopped working after tea, coffee or water was spilled', 'The keyboard backlight has failed' ),
            'price' => array( 'Backlit or standard keyboard', 'Keyboard only, or keyboard fixed to the palmrest', 'Number of parts to remove: some keyboards sit under the motherboard', 'Cleaning or repair of the board after a spill' ),
            'choice_h' => 'One key or the whole keyboard?',
            'choice' => '<p>A missing keycap or clip can sometimes be fitted on its own. When a key does not respond, the circuit under it has failed and the whole keyboard is replaced.</p><p>Test with a USB keyboard before you book. If the USB keyboard misbehaves too, the cause may be software or the motherboard.</p>',
            'faqs'  => array(
                array( 'q' => 'I spilled water on my laptop keyboard. What should I do?', 'a' => 'Switch it off, unplug the charger and do not turn it on again to test. Tilt it so the liquid drains away from the screen and have it opened and cleaned as soon as you can.' ),
                array( 'q' => 'Can I get a backlit keyboard instead of a standard one?', 'a' => 'Only if your motherboard has the backlight connector. Send your model number and we will check.' ),
            ),
        ),
        'laptop-motherboard' => array(
            'name' => 'Motherboard', 'service' => 'laptop motherboard repair', 'parts' => 'laptop-motherboards',
            'title' => 'Laptop Motherboard Repair Cost in India | NSS Laptop Parts',
            'h1'    => 'Laptop Motherboard Repair Cost in India',
            'desc'  => 'Laptop motherboard repair cost from {from}. Chip-level repair or replacement for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI laptops.',
            'intro' => 'No power, no display or no charging often traces back to the motherboard. Many boards can be repaired at chip level instead of being replaced.',
            'signs' => array( 'The laptop does not start, even with a working charger', 'It powers on but shows nothing on either screen', 'USB, Wi-Fi or charging has stopped working', 'It failed after a spill or a power surge' ),
            'price' => array( 'Chip-level repair or a replacement board', 'How far liquid or a short circuit has spread', 'Processor and graphics on the board', 'Availability of the board for your exact model' ),
            'choice_h' => 'Repair the motherboard or replace it?',
            'choice' => '<p>Repair makes sense when one circuit has failed, such as the charging IC or a power rail. It keeps your processor and memory and usually costs far less than a new board.</p><p>Replacement is better when the processor or graphics chip has failed, or when liquid has damaged several areas. If the new board costs more than half the laptop\'s value, ask us about a <a href="{url:refurbished-laptops}">refurbished laptop</a> as well.</p>',
            'faqs'  => array(
                array( 'q' => 'Is my data safe if the motherboard fails?', 'a' => 'On most Windows laptops the data is on a separate drive and can be read. On recent MacBook and some Surface models the storage is soldered to the board, so tell us first if you need the data.' ),
                array( 'q' => 'What is chip-level repair?', 'a' => 'A technician finds the failed component on the board and replaces only that part, instead of changing the whole motherboard.' ),
            ),
        ),
        'laptop-hinge' => array(
            'name' => 'Hinge', 'service' => 'laptop hinge repair', 'parts' => 'laptop-hinges-body-parts',
            'title' => 'Laptop Hinge Repair Cost in India | NSS Laptop Parts',
            'h1'    => 'Laptop Hinge Repair Cost in India',
            'desc'  => 'Laptop hinge repair cost from {from}. Compare prices for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. Broken hinge mounts repaired too.',
            'intro' => 'A loose, stiff or broken laptop hinge gets worse each time you open the lid. Repairing it early often saves the cover and the screen.',
            'signs' => array( 'The lid creaks or feels stiff', 'The plastic near the hinge is cracked or lifting', 'The screen falls back or wobbles while you type', 'A gap opens at the corner when you lift the lid' ),
            'price' => array( 'Hinge only, or hinge with a new back cover or palmrest', 'Condition of the screw mounts in the plastic', 'Damage to the display cable, which runs through the hinge', '360-degree and metal hinges, as on convertibles and MacBooks' ),
            'choice_h' => 'Can a broken hinge be repaired without a new body?',
            'choice' => '<p>Often yes. If the hinge has pulled its screws out but the panel is otherwise sound, the mounts can be rebuilt and the hinge refitted. If the plastic has split around the mount, a new cover or palmrest holds much better. See <a href="{url:laptop-body}">laptop body repair cost</a>.</p><p>Until it is fixed, open the lid slowly from the centre and avoid closing it more than you need to.</p>',
            'faqs'  => array(
                array( 'q' => 'Why do laptop hinges break?', 'a' => 'The hinge stiffens with age, dust and lack of lubrication. The force then goes into the small screw mounts in the plastic, which crack. Opening the lid from one corner speeds this up.' ),
                array( 'q' => 'Should both hinges be replaced together?', 'a' => 'Usually, yes. Both have had the same use, and one stiff hinge puts extra load on a new one.' ),
                array( 'q' => 'Can I glue a broken laptop hinge?', 'a' => 'We do not advise it. Household glue rarely holds the load, can block the screws and makes a proper repair harder.' ),
            ),
        ),
        'laptop-body' => array(
            'name' => 'Body', 'service' => 'laptop body repair', 'parts' => 'laptop-hinges-body-parts',
            'title' => 'Laptop Body Repair & Replacement Cost in India | NSS',
            'h1'    => 'Laptop Body Repair and Replacement Cost in India',
            'desc'  => 'Laptop body repair cost from {from}: back cover, bezel, palmrest and bottom case for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI.',
            'intro' => 'Cracked covers, a broken palmrest or a damaged bottom case can be replaced panel by panel, matched to your model and colour.',
            'signs' => array( 'The back cover or bezel is cracked', 'Screws no longer hold in the bottom case', 'The palmrest has split near the hinge or edge', 'Corners are bent or broken after a fall' ),
            'price' => array( 'Which panel is damaged: A (back cover), B (bezel), C (palmrest) or D (bottom case)', 'Plastic or aluminium', 'Colour and finish', 'Whether the hinges need to be replaced at the same time' ),
            'choice_h' => 'Fabrication or a new panel?',
            'choice' => '<p>Small cracks and broken screw posts can often be rebuilt, which technicians call fabrication. It costs less but the mark may remain visible.</p><p>A replacement panel looks better and is stronger, so choose it when the crack carries weight, for example around a <a href="{url:laptop-hinge}">hinge</a>. Send photos of the damage on WhatsApp and we will tell you which one suits your laptop.</p>',
            'faqs'  => array(
                array( 'q' => 'What are the A, B, C and D panels of a laptop?', 'a' => 'A is the back of the screen, B is the frame around the screen, C is the palmrest around the keyboard, and D is the bottom case.' ),
                array( 'q' => 'Can you match the colour of my laptop?', 'a' => 'We look for a panel in the original colour. For older models a different shade may be the only one available, and we tell you before fitting it.' ),
            ),
        ),
        'laptop-power-button-jack-ic' => array(
            'name' => 'Charging port and power', 'service' => 'laptop charging port and power repair', 'parts' => 'electronic',
            'title' => 'Laptop Charging Port & Power IC Repair Cost | NSS',
            'h1'    => 'Laptop Charging Port, Power Button and IC Repair Cost',
            'desc'  => 'Laptop charging port, power button and charging IC repair cost from {from} for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI laptops.',
            'intro' => 'If your laptop charges only at a certain angle or does not switch on, the charging port, power button or charging IC may need repair.',
            'signs' => array( 'The laptop charges only when the plug is held in place', 'The charging port is loose, burnt or pushed in', 'The power button does not respond', 'The laptop stopped charging after a power cut or surge' ),
            'price' => array( 'Barrel jack or USB-C port', 'Port on a separate cable, or soldered to the motherboard', 'Port repair only, or charging IC work on the board', 'Damage from heat or a wrong charger' ),
            'choice_h' => 'Charger, port or IC?',
            'choice' => '<p>Try another charger with the same voltage and pin. If the laptop charges, only the <a href="{url:laptop-chargers-adapters}">charger</a> needs replacing.</p><p>If the plug feels loose or works at an angle, the port is worn. If the port is firm and a good charger does nothing, the charging IC or power circuit on the motherboard is more likely.</p>',
            'faqs'  => array(
                array( 'q' => 'What is a charging IC in a laptop?', 'a' => 'It is the chip that controls power from the charger to the battery and the laptop. When it fails, the laptop may not charge or start even with a good charger and battery.' ),
                array( 'q' => 'Can a loose charging port damage the motherboard?', 'a' => 'Yes. A loose contact can spark and heat up, and may damage the power circuit. Stop using it at an angle and have the port replaced.' ),
            ),
        ),
        'laptop-fan' => array(
            'name' => 'Fan', 'service' => 'laptop fan repair', 'parts' => 'laptop-parts',
            'title' => 'Laptop Fan Repair & Replacement Cost in India | NSS',
            'h1'    => 'Laptop Fan Repair and Replacement Cost in India',
            'desc'  => 'Laptop fan repair and replacement cost from {from} for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. Fixes noise, heat and shutdowns.',
            'intro' => 'A noisy fan, a hot laptop or sudden shutdowns point to the cooling system. Sometimes cleaning is enough, sometimes the fan has to be replaced.',
            'signs' => array( 'The fan is loud, grinds or rattles', 'The laptop is too hot to keep on your lap', 'It slows down or shuts off in games and video calls', 'A fan error appears at start-up' ),
            'price' => array( 'Cleaning and new thermal paste, or a new fan', 'One fan or two, as on many gaming laptops', 'Fan sold alone or only with the heatsink', 'How much of the laptop has to be opened' ),
            'choice_h' => 'Cleaning or a new fan?',
            'choice' => '<p>If the fan spins quietly but the laptop runs hot, dust in the heatsink or dry thermal paste is the likely cause. Cleaning and fresh paste usually bring the temperature down.</p><p>If the fan scrapes, wobbles or does not start, its bearing has worn and it should be replaced. Use the laptop on a hard surface meanwhile, because beds and cushions block the air intake.</p>',
            'faqs'  => array(
                array( 'q' => 'Can I use a laptop when the fan is not working?', 'a' => 'It is better not to. The processor slows down to protect itself, and constant heat shortens the life of the battery and motherboard.' ),
                array( 'q' => 'How often should a laptop be cleaned inside?', 'a' => 'Once a year suits most homes and offices. In dusty places or with heavy gaming, every six months is better.' ),
            ),
        ),
        'laptop-touchpad' => array(
            'name' => 'Touchpad', 'service' => 'laptop touchpad repair', 'parts' => 'electronic',
            'title' => 'Laptop Touchpad Repair Cost in India | NSS Laptop Parts',
            'h1'    => 'Laptop Touchpad Repair Cost in India',
            'desc'  => 'Laptop touchpad repair and replacement cost from {from} for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. Checked before we quote.',
            'intro' => 'When the pointer jumps, freezes or clicks do not register, the cause can be a setting, the cable or the touchpad itself.',
            'signs' => array( 'The pointer does not move or jumps around', 'Left or right click does not register', 'Scrolling and gestures stopped working', 'The touchpad is cracked, sunk or lifted' ),
            'price' => array( 'Cable, button or full touchpad replacement', 'Touchpad sold alone or only with the palmrest', 'Glass touchpads, as on MacBook and premium models', 'A swollen battery that has to be replaced first' ),
            'choice_h' => 'Try this before you book',
            'choice' => '<p>Check that the touchpad has not been switched off. Many laptops have a key for it, often F5, F6 or F9 with Fn. In Windows, look under Settings, Bluetooth and devices, Touchpad.</p><p>If the touchpad is raised or hard to click, check the battery. A swollen battery pushes the touchpad up from below. Stop using the laptop and see <a href="{url:laptop-battery}">battery replacement cost</a>.</p>',
            'faqs'  => array(
                array( 'q' => 'Why does my touchpad work with a mouse connected but not alone?', 'a' => 'Windows can turn the touchpad off when a mouse is connected, or the reverse after an update. Check the touchpad settings and driver first.' ),
                array( 'q' => 'Is the touchpad replaced with the palmrest?', 'a' => 'On some laptops, yes, because the two are supplied as one part. We tell you which applies to your model with the price.' ),
            ),
        ),
        'laptop-speaker' => array(
            'name' => 'Speaker', 'service' => 'laptop speaker repair', 'parts' => 'electronic',
            'title' => 'Laptop Speaker Repair Cost in India | NSS Laptop Parts',
            'h1'    => 'Laptop Speaker Repair Cost in India',
            'desc'  => 'Laptop speaker repair and replacement cost from {from} for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. No sound or crackling fixed.',
            'intro' => 'No sound, crackling or audio from one side only? We first check whether it is the speakers, the settings or the audio circuit.',
            'signs' => array( 'There is no sound from the laptop, but headphones work', 'Sound crackles at higher volume', 'Only one side plays', 'The sound comes and goes when you move the lid or press the case' ),
            'price' => array( 'Speaker set for your exact model', 'Speakers only, or a fault in the audio circuit', 'How much of the laptop has to be opened', 'Multi-speaker sets on premium models' ),
            'choice_h' => 'Speaker fault or software?',
            'choice' => '<p>Plug in headphones. If they work normally, the speakers or their cable are the likely fault. If headphones are silent too, check the output device and driver, then the audio circuit.</p><p>Speakers are normally replaced as a pair. If the headphone socket is the only problem, see <a href="{url:laptop-headphone-jack}">headphone jack repair cost</a>.</p>',
            'faqs'  => array(
                array( 'q' => 'Can damaged laptop speakers be repaired?', 'a' => 'A loose cable or connector can. A torn or burnt speaker cone cannot, so the speaker set is replaced.' ),
                array( 'q' => 'Why did my laptop speakers start crackling?', 'a' => 'Long use at full volume, dust or liquid can damage the cone. A driver problem can sound similar, so we check that first.' ),
            ),
        ),
        'laptop-headphone-jack' => array(
            'name' => 'Headphone jack', 'service' => 'laptop headphone jack repair', 'parts' => 'electronic',
            'title' => 'Laptop Headphone Jack Repair Cost in India | NSS',
            'h1'    => 'Laptop Headphone Jack Repair Cost in India',
            'desc'  => 'Laptop headphone jack repair cost from {from} for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. Audio and microphone tested after repair.',
            'intro' => 'If headphones are not detected or play on one side only, the 3.5 mm jack or its small audio board may need repair.',
            'signs' => array( 'Headphones are not detected', 'Sound plays in one ear only', 'It crackles when the plug moves', 'A broken plug tip is stuck in the socket' ),
            'price' => array( 'Jack on a small audio board, or soldered to the motherboard', 'Damage to the audio circuit', 'Combined headphone and microphone jacks', 'Removing a broken plug' ),
            'choice_h' => 'Rule out the headphones first',
            'choice' => '<p>Try a second pair of headphones, and try yours on a phone. If the problem follows the headphones, the laptop is fine.</p><p>If a plug tip has broken off inside, do not push it further in or use glue to pull it out. While you wait for the repair, a USB or Bluetooth headset works without the jack.</p>',
            'faqs'  => array(
                array( 'q' => 'Why does my laptop think headphones are always connected?', 'a' => 'A bent contact in the jack tells the laptop that a plug is present, so the speakers stay silent. Cleaning may help; otherwise the jack is replaced.' ),
                array( 'q' => 'Is a USB sound adapter a good alternative?', 'a' => 'Yes, for short-term use or on an older laptop. It costs little and avoids the jack completely.' ),
            ),
        ),
        'laptop-hard-drive' => array(
            'name' => 'Hard drive and SSD', 'service' => 'laptop hard drive or SSD replacement', 'parts' => 'electronic',
            'title' => 'Laptop Hard Drive & SSD Replacement Cost in India | NSS',
            'h1'    => 'Laptop Hard Drive and SSD Replacement Cost in India',
            'desc'  => 'Laptop hard drive and SSD replacement cost from {from} for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. Ask us about copying your data.',
            'intro' => 'A drive that clicks, a very slow start or a missing boot device message usually means the hard drive or SSD needs to be replaced.',
            'signs' => array( 'The laptop takes minutes to start', 'You hear clicking or grinding from the drive', 'A no bootable device message appears', 'Files disappear, freeze or will not open' ),
            'price' => array( 'SSD or hard drive', 'Capacity, usually 256 GB to 2 TB', 'M.2 NVMe, M.2 SATA or 2.5 inch drive', 'Installing Windows and copying your data' ),
            'choice_h' => 'Hard drive or SSD?',
            'choice' => '<p>For almost every laptop we recommend an SSD. It starts Windows several times faster than a hard drive, makes no noise and is not harmed by movement. A hard drive only makes sense when you need a lot of space for the lowest price.</p><p>If the old drive still works, back up your files today. Drives often fail completely soon after the first signs.</p>',
            'faqs'  => array(
                array( 'q' => 'Can you copy my data to the new drive?', 'a' => 'If the old drive can still be read, usually yes. Tell us what you need before the repair and we will confirm whether it is possible and what it costs.' ),
                array( 'q' => 'Can a MacBook SSD be replaced?', 'a' => 'On many models up to 2017 it can. On most later models the storage is soldered to the logic board. Send the A-number and we will check.' ),
            ),
        ),
        'laptop-upgrade' => array(
            'name' => 'RAM and SSD upgrade', 'service' => 'laptop RAM or SSD upgrade', 'parts' => 'electronic',
            'title' => 'Laptop Upgrade Cost in India: RAM & SSD Prices | NSS',
            'h1'    => 'Laptop RAM and SSD Upgrade Cost in India',
            'desc'  => 'Laptop RAM and SSD upgrade cost from {from} for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. We check what your model supports first.',
            'intro' => 'An SSD or more memory can make an older laptop feel quick again, for much less than the price of a new one.',
            'signs' => array( 'The laptop takes a long time to start or open programs', 'It slows down with several tabs or apps open', 'The drive is almost full', 'Memory use in Task Manager stays above 80 percent' ),
            'price' => array( 'Amount of RAM, usually 8 to 32 GB', 'SSD size and type', 'Copying your data and programs to the new SSD', 'Whether your model has free slots' ),
            'choice_h' => 'RAM or SSD: which upgrade first?',
            'choice' => '<ul><li><strong>Still on a hard drive:</strong> fit an SSD first. Nothing else makes a bigger difference.</li><li><strong>Slow only with many apps open:</strong> add RAM.</li><li><strong>Slow at everything on an SSD with 8 GB RAM or more:</strong> check for heat, faults or an ageing processor before you spend.</li></ul><p>Some slim laptops, and most MacBook and Surface models, have soldered memory that cannot be upgraded. We check your model before quoting.</p>',
            'faqs'  => array(
                array( 'q' => 'How much RAM can my laptop support?', 'a' => 'It depends on the processor and the number of slots. Send your model number on WhatsApp and we will tell you the maximum.' ),
                array( 'q' => 'Will I have to reinstall Windows after an SSD upgrade?', 'a' => 'Not always. If the old drive is healthy, it can usually be copied to the new SSD with your programs and files.' ),
            ),
        ),
        'laptop-hardware-repair-diagnostics' => array(
            'name' => 'Diagnosis', 'service' => 'laptop hardware diagnosis', 'parts' => '',
            'title' => 'Laptop Diagnosis & Hardware Repair Cost in India | NSS',
            'h1'    => 'Laptop Diagnosis and Hardware Repair Cost in India',
            'desc'  => 'Laptop hardware diagnosis cost from {from} for HP, Dell, Lenovo, Asus, Acer, MacBook, Surface and MSI. Know the fault and price before you repair.',
            'intro' => 'Not sure what is wrong? A diagnosis finds the faulty part, so you know the repair price before you spend on parts.',
            'signs' => array( 'The laptop restarts or freezes at random', 'It beeps or blinks lights at start-up', 'Blue screen errors keep coming back', 'It does not start and you do not know why' ),
            'price' => array( 'Whether the laptop powers on', 'Liquid or physical damage', 'Testing of the board at component level', 'Number of separate faults' ),
            'choice_h' => 'What to note before you bring it in',
            'choice' => '<ul><li>Write down the error code on the blue screen, or film the blinking lights.</li><li>Note when it happens: at start-up, when moved, when hot or on battery.</li><li>Tell us about any spill, fall or recent repair. It saves testing time.</li><li>Bring the charger.</li></ul><p>If the laptop still starts, back up your files first.</p>',
            'faqs'  => array(
                array( 'q' => 'Do I have to go ahead with the repair after the diagnosis?', 'a' => 'No. We tell you the fault and the price, and nothing is repaired without your approval.' ),
                array( 'q' => 'What do blinking lights or beeps mean?', 'a' => 'They are fault codes from the laptop maker. The pattern points to memory, display, processor or board faults and helps us find the cause faster.' ),
            ),
        ),
    );
}

/* =====================================================
   ROUTING
   ===================================================== */
function nss_rt_get( $slug ) {
    static $types = null;
    if ( null === $types ) $types = nss_rt_types();
    return isset( $types[ $slug ] ) ? $types[ $slug ] : null;
}

/* The current repair-type category, or null. */
function nss_rt_current_term() {
    if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) return null;
    $t = get_queried_object();
    return $t && ! empty( $t->slug ) && nss_rt_get( $t->slug ) ? $t : null;
}

add_filter( 'template_include', 'nss_rt_template', 99 );
function nss_rt_template( $template ) {
    if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['nss_classic'] ) || ! nss_rt_current_term() ) return $template;
    $t = get_stylesheet_directory() . '/templates/repair-type.php';
    return file_exists( $t ) ? $t : $template;
}

/* Category URL by slug, or '' when the category does not exist. */
function nss_rt_term_url( $slug ) {
    if ( '' === $slug ) return '';
    $t = get_term_by( 'slug', $slug, 'product_cat' );
    if ( ! $t || is_wp_error( $t ) ) return '';
    $u = get_term_link( $t );
    return is_wp_error( $u ) ? '' : (string) $u;
}

/* {url:slug} in guide text; the link is dropped (text kept) if the category is gone. */
function nss_rt_links( $html ) {
    return preg_replace_callback( '#<a href="\{url:([a-z0-9-]+)\}">(.*?)</a>#', function ( $m ) {
        $u = nss_rt_term_url( $m[1] );
        return '' !== $u ? '<a href="' . esc_url( $u ) . '">' . $m[2] . '</a>' : $m[2];
    }, $html );
}

/* =====================================================
   DATA
   ===================================================== */
function nss_rt_brand_label( $name ) {
    $b = nss_cat_brand_of( $name );
    if ( 'Apple' === $b ) return 'MacBook';
    if ( 'Microsoft' === $b ) return 'Microsoft Surface';
    return $b;
}

/* Rows for the price list: one per listing, cheapest listing per brand first. */
function nss_rt_rows( $term ) {
    $rank = array_flip( array( 'HP', 'Dell', 'Lenovo', 'Asus', 'Acer', 'MacBook', 'Microsoft Surface', 'MSI' ) );
    $rows = array();
    foreach ( nss_cat_products( $term ) as $p ) {
        $rows[] = array(
            'product' => $p,
            'brand'   => nss_rt_brand_label( $p->get_name() ),
            'price'   => (float) $p->get_price(),
            'regular' => (float) $p->get_regular_price(),
            'url'     => get_permalink( $p->get_id() ),
        );
    }
    usort( $rows, function ( $a, $b ) use ( $rank ) {
        $x = isset( $rank[ $a['brand'] ] ) ? $rank[ $a['brand'] ] : 99;
        $y = isset( $rank[ $b['brand'] ] ) ? $rank[ $b['brand'] ] : 99;
        if ( $x !== $y ) return $x - $y;
        return $a['price'] < $b['price'] ? -1 : ( $a['price'] > $b['price'] ? 1 : 0 );
    } );
    return $rows;
}

/* "Rs 850 (HP, Dell, Lenovo) to Rs 2,499 (Microsoft Surface)" as plain text. */
function nss_rt_price_answer( $type, $rows ) {
    $range = nss_rc_price_range( $rows );
    if ( ! $range[0] ) return 'It depends on your model. Send your model number on WhatsApp and we will share the price before any work starts.';
    $at = function ( $price ) use ( $rows ) {
        $b = array();
        foreach ( $rows as $r ) if ( $r['price'] === $price ) $b[ $r['brand'] ] = true;
        $b = array_keys( $b );
        $last = array_pop( $b );
        return $b ? implode( ', ', $b ) . ' and ' . $last : $last;
    };
    $m = function ( $n ) { return html_entity_decode( nss_rc_money( $n ), ENT_QUOTES, 'UTF-8' ); };
    $s = 'At NSS, ' . $type['service'] . ' starts at ' . $m( $range[0] ) . ' for ' . $at( $range[0] );
    if ( $range[1] > $range[0] ) $s .= '. The highest starting price is ' . $m( $range[1] ) . ' for ' . $at( $range[1] );
    return $s . '. The final price depends on your exact model and is confirmed before any work starts.';
}

function nss_rt_faqs( $type, $rows ) {
    return array_merge(
        array( array( 'q' => 'How much does ' . $type['service'] . ' cost in India?', 'a' => nss_rt_price_answer( $type, $rows ) ) ),
        $type['faqs'],
        array(
            array( 'q' => 'How long does it take?', 'a' => 'It depends on the fault and whether the part is in stock. We tell you the expected time when we confirm your price.' ),
            array( 'q' => 'Is there a warranty on the repair?', 'a' => 'Warranty depends on the part used. We confirm it along with your price, before the repair starts.' ),
            array( 'q' => 'Do you offer doorstep pickup?', 'a' => nss_sc_pickup_answer() ),
        )
    );
}

/* =====================================================
   SEO
   ===================================================== */
add_filter( 'rank_math/frontend/title', 'nss_rt_seo_title', 26 );
function nss_rt_seo_title( $title ) {
    $term = nss_rt_current_term();
    if ( ! $term || '' !== trim( (string) get_term_meta( $term->term_id, 'rank_math_title', true ) ) ) return $title;
    $type = nss_rt_get( $term->slug );
    return $type['title'];
}

add_filter( 'rank_math/frontend/description', 'nss_rt_seo_description', 26 );
function nss_rt_seo_description( $desc ) {
    $term = nss_rt_current_term();
    if ( ! $term || '' !== trim( (string) get_term_meta( $term->term_id, 'rank_math_description', true ) ) ) return $desc;
    $type  = nss_rt_get( $term->slug );
    $range = nss_cat_price_range( nss_cat_products( $term ) );
    return nss_cat_fill( $type['desc'], 0, $range[0] );
}

/* FAQPage built from the same list the page shows. Shared with city pages. */
function nss_rt_faq_schema( $faqs ) {
    $q = array();
    foreach ( $faqs as $f ) {
        $q[] = array( '@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f['a'] ) );
    }
    return array( '@type' => 'FAQPage', 'mainEntity' => $q );
}

function nss_rt_print_schema( $graph ) {
    echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

add_action( 'wp_head', 'nss_rt_schema', 20 );
function nss_rt_schema() {
    $term = nss_rt_current_term();
    if ( ! $term || isset( $_GET['nss_classic'] ) ) return;
    $type  = nss_rt_get( $term->slug );
    $rows  = nss_rt_rows( $term );
    $range = nss_rc_price_range( $rows );
    $service = array(
        '@type'       => 'Service',
        '@id'         => get_term_link( $term ) . '#service',
        'name'        => ucfirst( $type['service'] ),
        'serviceType' => ucfirst( $type['service'] ),
        'description' => $type['intro'],
        'url'         => get_term_link( $term ),
        'provider'    => array( '@id' => home_url( '/#organization' ), '@type' => 'Organization', 'name' => 'NSS Laptop Parts', 'url' => home_url( '/' ) ),
        'areaServed'  => array( '@type' => 'Country', 'name' => 'India' ),
    );
    if ( $range[0] ) {
        $service['offers'] = array( '@type' => 'AggregateOffer', 'priceCurrency' => 'INR', 'lowPrice' => (string) $range[0], 'highPrice' => (string) $range[1], 'offerCount' => count( $rows ) );
    }
    nss_rt_print_schema( array( $service, nss_rt_faq_schema( nss_rt_faqs( $type, $rows ) ) ) );
}

/* =====================================================
   RENDER
   ===================================================== */
function nss_rt_render_steps( $model = 'laptop' ) {
    ?>
    <section class="nss-section nss-section--tint">
        <div class="nss-wrap">
            <h2 class="nss-h2">How the repair works</h2>
            <ol class="nss-steps">
                <li><span class="nss-steps__n">1</span><strong>Tell us the problem</strong><p>WhatsApp or call with your <?php echo esc_html( $model ); ?> model and what's wrong.</p></li>
                <li><span class="nss-steps__n">2</span><strong>Pickup or walk in</strong><p>Book doorstep pickup, or walk in at one of our <?php echo nss_sc_link(); ?>.</p></li>
                <li><span class="nss-steps__n">3</span><strong>Check and confirm price</strong><p>A technician checks the laptop and confirms the price. Nothing is repaired without your approval.</p></li>
                <li><span class="nss-steps__n">4</span><strong>Repair and return</strong><p>We fix and test the laptop, then hand it back or drop it to you.</p></li>
            </ol>
        </div>
    </section>
    <?php
}

function nss_rt_render_faqs( $title, $faqs ) {
    ?>
    <section class="nss-section" id="nss-faq">
        <div class="nss-wrap nss-wrap--narrow">
            <h2 class="nss-h2"><?php echo esc_html( $title ); ?></h2>
            <div class="nss-faq-list">
            <?php foreach ( $faqs as $i => $q ) : ?>
                <details class="nss-faq-item"<?php echo 0 === $i ? ' open' : ''; ?>>
                    <summary><?php echo esc_html( $q['q'] ); ?></summary>
                    <p><?php echo esc_html( $q['a'] ); ?></p>
                </details>
            <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

/* Starting price of every repair type: array( slug, name, from, url ). */
function nss_rt_overview( $skip = '' ) {
    $out = array();
    foreach ( nss_rt_types() as $slug => $type ) {
        if ( $slug === $skip ) continue;
        $t = get_term_by( 'slug', $slug, 'product_cat' );
        if ( ! $t || is_wp_error( $t ) ) continue;
        $url = get_term_link( $t );
        if ( is_wp_error( $url ) ) continue;
        $range = nss_cat_price_range( nss_cat_products( $t ) );
        $out[] = array( 'slug' => $slug, 'name' => $type['name'], 'from' => $range[0], 'url' => $url );
    }
    return $out;
}

/* Price cards by problem. Used on the repair-cost hub and the city pages. */
function nss_rt_render_overview( $title, $text = '', $class = '' ) {
    $items = nss_rt_overview();
    if ( ! $items ) return;
    ?>
    <section class="nss-section <?php echo esc_attr( $class ); ?>" id="nss-prices">
        <div class="nss-wrap">
            <h2 class="nss-h2"><?php echo esc_html( $title ); ?></h2>
            <?php if ( '' !== $text ) : ?><p class="nss-muted"><?php echo esc_html( $text ); ?></p><?php endif; ?>
            <div class="nss-rc-list">
                <?php foreach ( $items as $it ) : ?>
                <a class="nss-rc-item nss-rc-item--plain" href="<?php echo esc_url( $it['url'] ); ?>">
                    <span class="nss-rc-item__name"><?php echo esc_html( $it['name'] ); ?></span>
                    <span class="nss-rc-item__price"><?php if ( $it['from'] > 0 ) : ?><small>From</small> <?php echo nss_rc_money( $it['from'] ); ?><?php else : ?><small>Price on request</small><?php endif; ?></span>
                    <span class="nss-rc-item__go" aria-hidden="true">&rarr;</span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

function nss_rt_render( $term ) {
    $type  = nss_rt_get( $term->slug );
    if ( ! $type ) return;
    $rows  = nss_rt_rows( $term );
    $range = nss_rc_price_range( $rows );
    $f     = nss_pp_facts();
    $wa    = nss_pp_wa( 'Hi NSS, I need a price for ' . $type['service'] . '. My laptop model is: ' );
    $tel   = 'tel:' . $f['phone_tel'];
    $parts = nss_rt_term_url( $type['parts'] );
    ?>
    <div class="nss-page-content nss-rc nss-rt">
        <section class="nss-rc-hero">
            <div class="nss-wrap">
                <nav class="nss-crumbs" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <a href="<?php echo esc_url( nss_rc_url( 'hub' ) ); ?>">Repair cost</a><span aria-hidden="true">/</span>
                    <span aria-current="page"><?php echo esc_html( $type['name'] ); ?></span>
                </nav>
                <div class="nss-rc-hero__grid">
                    <div>
                        <h1 class="nss-rc-h1"><?php echo esc_html( $type['h1'] ); ?></h1>
                        <p class="nss-lead"><?php echo esc_html( $type['intro'] ); ?><?php if ( $range[0] ) : ?> At NSS, <?php echo esc_html( $type['service'] ); ?> starts from <strong><?php echo nss_rc_money( $range[0] ); ?></strong>.<?php endif; ?></p>
                        <p class="nss-proof">
                            <span class="nss-proof__rating"><?php echo nss_pp_icon( 'star' ); ?> <?php echo esc_html( $f['rating'] ); ?></span>
                            <span>Google rating from <?php echo esc_html( $f['reviews'] ); ?> reviews</span>
                            <span class="nss-dot" aria-hidden="true"></span>
                            <span><?php echo esc_html( $f['customers'] ); ?> customers since <?php echo (int) $f['since']; ?></span>
                        </p>
                        <div class="nss-rc-cta">
                            <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Get the price for my laptop</a>
                            <a class="nss-btn nss-btn--line" href="<?php echo esc_attr( $tel ); ?>"><?php echo nss_pp_icon( 'phone' ); ?> <?php echo esc_html( $f['phone_display'] ); ?></a>
                        </div>
                    </div>
                    <ul class="nss-rc-facts">
                        <li><?php echo nss_pp_icon( 'quote' ); ?><span><strong>Price confirmed first.</strong> Nothing is repaired without your approval.</span></li>
                        <li><?php echo nss_pp_icon( 'pin' ); ?><span><strong>Doorstep pickup &amp; drop</strong>, or walk in at one of our <?php echo nss_sc_link(); ?> in <?php echo esc_html( nss_sc_regions_text() ); ?></span></li>
                        <?php if ( '' !== $parts ) : ?>
                        <li><?php echo nss_pp_icon( 'tool' ); ?><span><strong>Only need the part?</strong> <a href="<?php echo esc_url( $parts ); ?>">Buy it online</a> with free delivery across India.</span></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </section>

        <section class="nss-section" id="nss-rc-prices">
            <div class="nss-wrap">
                <h2 class="nss-h2"><?php echo esc_html( $type['name'] ); ?> price list by brand</h2>
                <?php if ( $rows ) : ?>
                <p class="nss-muted">Starting prices for most models. Tap your brand for details and to book.</p>
                <div class="nss-rc-list">
                    <?php foreach ( $rows as $r ) :
                        $img = $r['product']->get_image_id() ? wp_get_attachment_image_url( $r['product']->get_image_id(), 'thumbnail' ) : ''; ?>
                    <a class="nss-rc-item" href="<?php echo esc_url( $r['url'] ); ?>">
                        <?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $r['product']->get_name() ); ?>" width="56" height="56" loading="lazy"><?php else : ?><span class="nss-rc-item__ph"><?php echo nss_pp_icon( 'tool' ); ?></span><?php endif; ?>
                        <span class="nss-rc-item__name"><?php echo esc_html( $r['brand'] ); ?><small><?php echo esc_html( $type['service'] ); ?></small></span>
                        <span class="nss-rc-item__price">
                            <?php if ( $r['price'] > 0 ) : ?><small>From</small> <?php echo nss_rc_money( $r['price'] ); ?><?php if ( $r['regular'] > $r['price'] ) : ?><s><?php echo nss_rc_money( $r['regular'] ); ?></s><?php endif; ?>
                            <?php else : ?><small>Price on request</small><?php endif; ?>
                        </span>
                        <span class="nss-rc-item__go" aria-hidden="true">&rarr;</span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php else : ?>
                <div class="nss-rc-empty"><p>Send your laptop model number and we'll share the price before any work starts.</p>
                <a class="nss-btn nss-btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo nss_pp_wa_svg( 18 ); ?> Get a price on WhatsApp</a></div>
                <?php endif; ?>
            </div>
        </section>

        <section class="nss-section nss-section--tint">
            <div class="nss-wrap nss-grid-2">
                <div>
                    <h2 class="nss-h2">Signs you need this repair</h2>
                    <ul class="nss-list nss-list--signs"><?php foreach ( $type['signs'] as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?></ul>
                </div>
                <div>
                    <h2 class="nss-h2">What changes the price</h2>
                    <ul class="nss-list nss-list--check"><?php foreach ( $type['price'] as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?></ul>
                </div>
            </div>
        </section>

        <section class="nss-section">
            <div class="nss-wrap nss-wrap--narrow nss-cat-guide">
                <h2><?php echo esc_html( $type['choice_h'] ); ?></h2>
                <?php echo wp_kses_post( nss_rt_links( $type['choice'] ) ); ?>
            </div>
        </section>

        <?php nss_rt_render_steps(); ?>
        <?php nss_rt_render_faqs( $type['name'] . ': questions about cost and repair', nss_rt_faqs( $type, $rows ) ); ?>

        <section class="nss-section nss-section--tint nss-rc-others">
            <div class="nss-wrap">
                <h2 class="nss-h2">Prices for other repairs</h2>
                <div class="nss-rc-chips">
                    <?php foreach ( nss_rt_overview( $term->slug ) as $it ) : ?>
                    <a href="<?php echo esc_url( $it['url'] ); ?>"><?php echo esc_html( $it['name'] ); ?></a>
                    <?php endforeach; ?>
                    <a href="<?php echo esc_url( nss_rc_url( 'hub' ) ); ?>" class="is-all">Prices by brand &rarr;</a>
                </div>
            </div>
        </section>

        <?php nss_render_final_cta( array( 'type' => 'service', 'wa' => $wa, 'tel' => $tel ) ); ?>
    </div>
    <?php
}
