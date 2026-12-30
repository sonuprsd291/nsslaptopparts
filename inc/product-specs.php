<?php
/**
 * Product page details for spare parts, accessories and laptops.
 *
 *  - A specification table for each product (also sent as schema
 *    additionalProperty). Values come from the product's own listing; anything
 *    that varies by unit is left out rather than guessed.
 *  - Signs the part has failed, and a link to the matching repair service.
 *  - A readable product heading, the same title Google Shopping shows.
 *
 * @package nss-laptop-parts
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* "Label: value | Label: value" per product ID. */
function nss_ps_data() {
    return array(
        8456  => 'Part: Internal speaker set, left and right | Fits: ASUS ROG G531GT | Connection: Plugs into the motherboard socket',
        8468  => 'Part: DC power jack (charging port) | Fits: Model specific, send your laptop model number | Fitting: Soldering needed',
        8473  => 'Brand: Seagate | Model number: ST1000LM035 | Capacity: 1 TB | Size: 2.5 inch | Interface: SATA 6 Gb/s | Speed: 5400 RPM',
        8478  => 'Part: Laptop battery | Fits: Acer Nitro 16 (AN16-41, AN16-51) | Replaces: AP21D8M, KT.0040G.015 | Cell type: Lithium-ion',
        8489  => 'Part: DC power jack with cable | Fits: HP 15-da series, 15-db, 15-dw | Fitting: Plug-in cable, no soldering',
        8494  => 'Part: Touchpad (trackpad) | Fits: HP 14s-cf0055TU',
        8502  => 'Part: Motherboard | Fits: Acer Aspire ES1-131 | Processor: Intel Celeron, on board | Graphics: On board',
        9540  => 'Part: Retina display | Fits: MacBook Air 13 inch A2337 (M1, 2020) | Size: 13 inch | Resolution: 2560 x 1600',
        9546  => 'Part: Full display assembly with lid | Fits: MacBook Air 13 inch A1369 (Mid 2011) | Size: 13 inch',
        9553  => 'Part: Battery | Fits: MacBook Air 11 inch A1465 (Mid 2012 to Early 2015) | Cell type: Lithium-polymer',
        9556  => 'Part: Battery | Fits: MacBook Air 11 inch A1465 (Early 2014, Core i7) | Cell type: Lithium-polymer',
        9559  => 'Part: Battery | Battery model: A1417 | Fits: MacBook Pro 15 inch Retina (Mid 2012 to Early 2013) | Cell type: Lithium-polymer',
        9562  => 'Part: Battery | Battery model: A1494 | Fits: MacBook Pro 15 inch Retina ME293, ME294 (Late 2013 to Mid 2014) | Cell type: Lithium-polymer',
        9565  => 'Part: Power adapter | Connector: MagSafe L-tip | Fits: MacBook and MacBook Pro A1278, A1181, A1150, A1151, A1172, A1184, A1185 | Output: 45W or 60W, depending on your model',
        9568  => 'Part: Hinge set | Fits: MacBook Air 13 inch A1369 (Mid 2011) | Material: Metal alloy',
        9571  => 'Part: Keyboard | Fits: MacBook Air 13 inch A1369 (Mid 2011) | Layout: US English',
        9574  => 'Part: Keyboard | Fits: MacBook Air 11 inch A1465 (Early 2015) | Layout: US English | Key type: Scissor switch',
        9577  => 'Part: Keyboard | Fits: MacBook Pro 13 inch A1502 (Early 2015) | Layout: US English | Key type: Scissor switch',
        9580  => 'Part: Keyboard | Fits: MacBook Pro 13 inch A1706 with Touch Bar (2017) | Layout: US English | Key type: Butterfly, 2nd generation',
        9583  => 'Part: Logic board | Fits: MacBook Pro A1151 | Processor: Intel Core Duo 2.16 GHz, on board',
        9588  => 'Part: LED display | Fits: MacBook Pro 13 inch A1278 (2008 to 2012) | Size: 13.3 inch | Resolution: 1280 x 800',
        9591  => 'Part: Full display assembly with lid, hinges and Wi-Fi antenna | Fits: MacBook Pro 15 inch A1398 (2012 to 2015) | Size: 15.4 inch | Resolution: 2880 x 1800 | Panel: IPS, LED backlight',
        9595  => 'Part: Full display assembly with lid, camera, hinges and Wi-Fi antenna | Fits: MacBook Air 13 inch A1466 (Mid 2013 to 2017) | Size: 13 inch | Resolution: 1440 x 900',
        9599  => 'Part: Battery | Fits: MacBook Air 13 inch A1369 (Mid 2010 and Mid 2011) | Voltage: 7.3 V | Capacity: 50 Wh | Cell type: Lithium-polymer',
        9600  => 'Part: Battery | Fits: MacBook Pro 16 inch A2141 (2019 to 2020) | Capacity: 8790 mAh, 99.8 Wh | Cell type: Lithium-polymer',
        9601  => 'Part: Keyboard | Fits: MacBook Air 13 inch A2337 (M1, 2020) | Key type: Scissor switch',
        9603  => 'Part: Keyboard | Fits: MacBook Pro 16 inch A2141 (2019 to 2020) | Key type: Scissor switch | Backlight: Yes',
        9606  => 'Part: Power adapter | Output: 96W | Connector: USB-C, Power Delivery | Works with: USB-C MacBook Pro, MacBook Air and iPad Pro',
        9609  => 'Part: Magnetic USB-C charger | Output: Up to 87W | Fits: A1706, A1707, A1708, A1718',
        9611  => 'Part: Hinge set | Fits: MacBook Pro 13 inch A1278 (2008 to 2012) | Material: Metal alloy',
        9613  => 'Part: Hinge set, left and right | Fits: MacBook Air 13 inch A2337 (M1, 2020)',
        9615  => 'Part: Logic board | Fits: MacBook Pro 15 inch A1286 Unibody | Processor: Intel 2.4 GHz, on board',
        9617  => 'Part: Logic board | Fits: MacBook Pro 17 inch A1261 (Early 2008) | Processor: Intel Core 2 Duo 2.6 GHz | Graphics: NVIDIA GeForce 8600M GT',
        9667  => 'Part: LCD screen | Fits: Dell Alienware 13 R2 | Size: 13.3 inch',
        9675  => 'Part: Display screen | Fits: HP Pavilion x360 13-u131TU and 13-u series | Before you order: Tell us if your screen is touch or non-touch',
        9720  => 'Part: LCD screen | Fits: Dell Alienware 15 R4 | Resolution: Full HD or 4K, depending on your model | Before you order: Check your connector (30 or 40 pin)',
        9726  => 'Part: LCD screen | Fits: Dell G3 3500 | Resolution: Full HD 1920 x 1080 | Finish: Anti-glare | Before you order: Check your connector (30 or 40 pin)',
        9729  => 'Part: LED display panel | HP part number: L20376-001 | Finish: Anti-glare | Before you order: Check your screen size, resolution and connector',
        9735  => 'Part: LCD screen | Fits: HP 15s-du0094tu | Size: 15.6 inch | Resolution: Full HD 1920 x 1080 | Panel: IPS | Connector: 30 pin eDP | Finish: Matte',
        9746  => 'Part: LCD screen | Fits: Lenovo IdeaPad 110 series, non-touch | Size: 15.6 inch | Resolution: HD 1366 x 768 | Connector: 30 pin eDP | Finish: Matte or glossy',
        9749  => 'Part: LCD screen | Fits: Lenovo ThinkPad L420 | Size: 14 inch | Resolution: HD 1366 x 768 | Connector: 40 pin, bottom left | Finish: Matte',
        9752  => 'Part: LCD screen | Fits: Asus ZenBook 14 UX433FA | Size: 14 inch | Resolution: Full HD 1920 x 1080 | Panel: IPS | Connector: 30 pin eDP | Finish: Matte',
        9758  => 'Part: LCD screen | Fits: Asus ROG Flow X16 | Size: 16 inch, 16:10 | Resolution: QHD+ 2560 x 1600 | Refresh rate: 165 Hz | Panel: IPS',
        9761  => 'Part: Main LCD screen | Fits: Asus ROG Zephyrus Duo 16 | Size: 16 inch, 16:10 | Connector: 40 pin eDP | Resolution: QHD+ or 4K UHD+, depending on your model',
        9764  => 'Part: LCD with touch screen | Fits: Microsoft Surface Book 2, 13.5 inch | Size: 13.5 inch | Resolution: 3000 x 2000',
        9774  => 'Part: LCD with touch screen | Fits: Microsoft Surface Book 3, 15 inch | Size: 15 inch | Resolution: 3240 x 2160',
        9777  => 'Part: LCD with touch screen | Fits: Microsoft Surface Laptop 5, 13.5 inch | Size: 13.5 inch | Resolution: 2256 x 1504',
        9891  => 'Part: Keyboard | Fits: HP 2000, 430, 431, 435, 630 | Layout: English QWERTY',
        9904  => 'Part: Keyboard | Fits: Dell Alienware 15 R2 | Layout: US English QWERTY',
        9908  => 'Part: Keyboard | Fits: Lenovo ThinkPad Edge E430, E430C, E435',
        9910  => 'Brand: HyperX | Model: Alloy Core RGB | Type: Gaming keyboard | Lighting: RGB light bar, 6 effects | Extras: Media keys, spill resistant',
        9919  => 'Brand: Zebronics | Model: K5000MW | Type: Wireless keyboard | Connection: 2.4 GHz USB receiver | Power: 2 AAA batteries | Colour: White',
        9932  => 'Part: Laptop battery | Battery model: SR03XL | Voltage: 11.55 V | Capacity: 4550 mAh | Cells: 3',
        9935  => 'Part: Laptop battery | Fits: Dell Inspiron 15, by model number | Cell type: Lithium-ion',
        9938  => 'Part: AC adapter | Output: 45W | Works with: Lenovo laptops that need 45W, check your charger tip',
        9941  => 'Part: AC adapter | Output: 65W | Connector: 4.5 mm blue pin | Works with: HP laptops that need 65W',
        9945  => 'Part: AC adapter | Output: 90W | Connector: 4.5 mm blue pin | Works with: HP laptops that need 90W',
        9948  => 'Part: AC adapter | Output: 65W | Connector: USB-C, Power Delivery | Works with: Dell laptops that charge by USB-C',
        9952  => 'Part: Hinge set, left and right | Fits: HP Pavilion 15-p001tx | Material: Metal alloy',
        9980  => 'Brand: MSI | Model: G255F | Size: 25 inch | Resolution: Full HD 1920 x 1080 | Panel: IPS | Refresh rate: 180 Hz | Response time: 1 ms GtG',
        9988  => 'Brand: Acer | Model: EK220Q Ebi | Size: 21.5 inch | Resolution: Full HD 1920 x 1080 | Panel: IPS | Refresh rate: 75 Hz | Response time: 1 ms VRB',
        10023 => 'Brand: Sony | Model: INZONE M10S | Size: 27 inch class, 26.5 inch viewable | Resolution: QHD 2560 x 1440 | Refresh rate: 480 Hz | HDR: Yes',
        10101 => 'Brand: Dell | Model: Latitude 7490 | Processor: Intel Core i5, 8th Gen | RAM: 8 GB | Storage: 256 GB SSD | Display: 14 inch Full HD | Windows: Windows 10 Pro | Colour: Black | Condition: Refurbished',
        10104 => 'Brand: HP | Model: EliteBook 840 G3 | Processor: Intel Core i5, 6th Gen | RAM: 16 GB | Storage: 512 GB SSD | Display: 14 inch HD | Windows: Windows 10 Pro | Condition: Refurbished',
        10107 => 'Brand: Lenovo | Model: E40-70 | Processor: Intel Core i5, 4th Gen | Display: 14 inch HD | Windows: Windows 10 | Condition: Refurbished',
        10111 => 'Brand: Microsoft | Model: Surface Laptop | Processor: Intel Core i5 | Display: Touchscreen | Condition: Refurbished',
        10116 => 'Brand: Apple | Model: MacBook Pro A1278 | Processor: Intel Core i5 | RAM: 4 GB | Storage: 500 GB hard drive | Display: 13.3 inch | Condition: Refurbished',
        10119 => 'Brand: HP | Model: HP 450 | Processor: Intel Core i3, 3rd Gen | RAM: 4 GB | Storage: 320 GB hard drive | Condition: Refurbished',
        10122 => 'Brand: Lenovo | Model: ThinkPad T480 | Processor: Intel Core i5 | RAM: 8 GB or 16 GB, confirm before you order | Storage: 256 GB SSD | Display: 14 inch Full HD | Condition: Refurbished',
        10127 => 'Brand: Dell | Model: Precision 5530 | Processor: Intel Core i7 | Graphics: NVIDIA Quadro | Storage: SSD | Condition: Refurbished',
        10134 => 'Brand: Lenovo | Model: V310 | Processor: Intel Core i5, 7th Gen | RAM: 8 GB or 16 GB, confirm before you order | Storage: 256 GB SSD | Display: 15.6 inch | Condition: Refurbished',
        10144 => 'Brand: HP | Model: EliteBook 830 G7 | Processor: Intel Core i5, 10th Gen | Display: 13.3 inch | Windows: Windows 10 Pro | Condition: Refurbished',
        10147 => 'Brand: Apple | Model: MacBook Air 2025 | Chip: Apple M4 | Memory: 16 GB | Storage: 256 GB SSD | Condition: New, sealed pack',
        10150 => 'Brand: Apple | Model: MacBook Pro 2023, A2779 | Chip: Apple M2 Pro | Display: 14 inch Liquid Retina XDR | Condition: Refurbished',
        10157 => 'Brand: Dell | Model: Latitude 5470 | Processor: Intel Core i5, 6th Gen | RAM: 8 GB | Storage: 256 GB SSD | Display: 14 inch | Condition: Refurbished',
        10163 => 'Brand: Dell | Model: Latitude 5410 | Processor: Intel Core i5, 10th Gen | RAM: 8 GB DDR4 | Storage: 512 GB SSD | Display: HD | Condition: Refurbished',
        10166 => 'Brand: ASUS | Model: ZenBook Flip S OLED | Processor: Intel Core i7, 11th Gen | RAM: 16 GB | Storage: 1 TB SSD | Display: 13.3 inch 4K OLED touchscreen | Windows: Windows 10 Home | Condition: Refurbished',
        10182 => 'Part: Motherboard | Board number: IDH50 LA-M369P | Fits: Dell Inspiron 15 3530 | Processor: Intel Core i3-N305, on board',
        10185 => 'Part: Motherboard | Board number: LA-B972P or LA-A992P | Fits: HP Pavilion 15-r series | Processor: Intel Core i5',
        11873 => 'Part: LCD back cover with front bezel | Fits: Dell Inspiron 15 3510, 3511, 3515, 3520, 3525 | Colour: Black or silver, subject to stock',
        12149 => 'Part: Keyboard | Fits: Dell Latitude 14 3420 | Dell part number: 04PX9K | Layout: US English | Backlight: Yes | Colour: Grey',
        12152 => 'Part: Detachable keyboard | Touchpad: Built in | Works with: Surface Pro 8, 9, 11 and Pro 10 for Business | Attachment: Magnetic | Pen storage: Slim Pen slot | Colour: Black',
        12154 => 'Part: Laptop LCD screen | Maker: InnoLux | Model number: N156HCA-EAB Rev.C4 | Size: 15.6 inch | Resolution: Full HD 1920 x 1080 | Panel: IPS, slim | Connector: 30 pin',
        12156 => 'Part: Detachable keyboard | Touchpad: Built in | Works with: Surface Pro 3, 4, 5, 6, 7 and 7+ | Layout: English QWERTY | Backlight: Yes | Attachment: Magnetic | Colour: Grey, Alcantara-style finish',
        12158 => 'Part: Keyboard | Fits: Surface Laptop 3 and 4, models 1867, 1868, 1872, 1873, 1950, 1951, 1953 | Layout: US English | Backlight: No',
        12161 => 'Part: Detachable keyboard | Touchpad: Built in | Works with: Surface Pro 8, 9, 10 and 11 | Model number: 1964 | Product code: EP2-01942 | Layout: English | Pen storage: Slim Pen slot | Colour: Platinum, Alcantara',
        12163 => 'Part: Keyboard | Fits: Surface Laptop 1 and 2, 13.5 inch, models 1769 and 1782 | Layout: US English | Colour: Grey | Touchpad: Not included',
        12165 => 'Part: AC adapter | Output: 65W | Connector: Surface magnetic connector | Works with: Surface Laptop, Surface Pro and Surface Go with the magnetic port | Colour: Black',
        12167 => 'Part: AC adapter | Output: 44W, 15 V 2.58 A | Connector: Surface magnetic connector | Works with: Surface Pro and Surface Laptop models that use a 44W charger | Colour: Black',
        12169 => 'Part: AC adapter | Model number: 1798 | Output: 102W, 15 V 6.33 A | Input: 100 to 240 V, 50 to 60 Hz | Connector: Surface Connect, magnetic | Extra port: USB-A charging | Colour: Black',
        12173 => 'Part: Battery | Available for: Surface Book 1, 2 and 3, Surface Laptop 2, 3 and 4 | Before you order: Send your model number. Each model uses its own battery',
        12176 => 'Part: Body panel | Fits: HP Omen 16, by model number | Panels: A cover (lid), B cover (bezel), C cover (palmrest), D cover (bottom base) | Before you order: Tell us which panel you need',
        12178 => 'Part: Battery | Battery model: G3HTA038H | Fits: Surface Pro 5 and Pro 6, models 1796, 1807 and 1809 | Capacity: 5400 mAh, 41.3 Wh | Voltage: 7.57 V | Cells: 4 | Cell type: Lithium-ion',
        12180 => 'Part: Touchpad (trackpad) | Fits: HP Envy laptops, model specific, send your laptop model number',
        12182 => 'Part: LCD screen | Fits: HP Pavilion Aero 13 | Size: 13.3 inch | Panel: IPS | Resolution: WUXGA 1920 x 1200 or WQXGA 2560 x 1600, depending on your model | Before you order: Tell us your resolution',
        12184 => 'Part: Battery | Battery model: G3HTA052H, DYNT02 | Fits: Surface Laptop 3 13.5 inch, models 1867 and 1868 | Replaces: G3HTA053H, G3HTA057H, G3HTA058H | Capacity: 6041 mAh | Voltage: 7.58 V | Cell type: Lithium-ion',
        12186 => 'Part: Battery | Battery model: G3HTA027H | Fits: Surface Pro 4, model 1724, 12.3 inch | Cells: 2 | Cell type: Lithium-ion',
        12188 => 'Part: LCD screen | Fits: HP Pavilion Gaming 15-ec series, such as 15-ec1544AX, 15-ec2004AX, 15-ec2008AX and 15-ec2048AX | Size: 15.6 inch | Resolution: Full HD 1920 x 1080 | Refresh rate: 144 Hz',
        12190 => 'Part: Touchpad (trackpad) with flex cable | Fits: HP Victus 15 and 16 series, including 15-fa and 15-fb',
        12192 => 'Part: Battery | Battery model: G3HTA036H, DYNK01 | Fits: Surface Laptop 1 and 2, models 1769 and 1782 | Capacity: 5970 mAh',
        12194 => 'Part: Hinge set, left and right | Fits: ASUS Vivobook 16X M1603, X1603, X1605 and K3605 series | Material: Metal',
        12196 => 'Part: Body panel | Fits: ASUS Vivobook Pro 15 K3500, X3500 and M6500 series, by model number | Panels: A cover (lid), B cover (bezel), C cover (palmrest), D cover (bottom base) | Before you order: Tell us which panel you need',
        12198 => 'Part: Hinge set, left and right | Fits: ASUS Vivobook, ZenBook, TUF and ROG, model specific, send your laptop model number | Material: Metal',
        12200 => 'Part: OLED display screen | Fits: ASUS ZenBook 14 OLED UX3402 | Size: 14 inch | Panel: OLED',
        12202 => 'Part: LCD screen | Fits: HP Pavilion, Victus, Envy, EliteBook, ProBook and Omen, model specific, send your laptop model number | Before you order: Tell us your model number. Size, resolution and connector differ',
        12204 => 'Part: Body panel | Fits: HP Victus, by model number | Panels: A cover (lid), B cover (bezel), C cover (palmrest), D cover (bottom base) | Before you order: Tell us which panel you need',
        12206 => 'Part: Laptop battery | Fits: HP Victus gaming laptops, model specific, send your laptop model number',
        12208 => 'Part: Hinge set, left and right | Fits: HP Victus gaming laptops, model specific, send your laptop model number',
        12210 => 'Part: LCD screen | Fits: HP laptops, model specific, send your laptop model number | Before you order: Tell us your model number. Size, resolution and connector differ',
        12212 => 'Part: LCD screen | Fits: HP Omen 16 | Size: 16.1 inch | Panel: IPS | Resolution: Full HD or QHD, depending on your model | Refresh rate: 144, 165 or 240 Hz, depending on your model | Before you order: Tell us your model number',
        12214 => 'Part: LCD screen | Fits: HP 15s-fq, 15s-eq and 15s-du series | Size: 15.6 inch | Resolution: HD or Full HD, depending on your model | Before you order: Check your connector (30 or 40 pin)',
        12216 => 'Part: Touchpad (trackpad) | Fits: HP Envy x360 13, 14, 15 and 16, model specific, send your laptop model number',
        12229 => 'Part: LCD display screen | Fits: ASUS ZenBook 14 with an LCD panel, model specific, send your laptop model number | Size: 14 inch | Panel: LCD',
        12239 => 'Part: Touchpad (trackpad) | Fits: HP Victus 15 and 16, model specific, send your laptop model number',
        12241 => 'Part: Internal SSD | Model: P4X4 | Storage: 512GB | Interface: NVMe, PCIe Gen4 | Form factor: M.2 2280',
        12243 => 'Part: Hinge set, left and right | Fits: ASUS VivoBook 15 X512U, X512D and F512D',
        12245 => 'Part: OLED display screen | Fits: ASUS Vivobook S14 OLED K3402 and M3402 series, confirm your model | Size: 14 inch | Panel: OLED',
        12247 => 'Part: LCD screen | Fits: ASUS ROG Strix G15 G512 and G513 series, confirm your model | Size: 15.6 inch | Before you order: Tell us your model number. Resolution and refresh rate differ',
        12249 => 'Part: Body panel | Fits: ASUS TUF Gaming F15, F17, A15, A16 and A17, by model number | Panels: A cover (lid), B cover (bezel), C cover (palmrest), D cover (bottom base) | Before you order: Tell us which panel you need and send your laptop model number',
        12251 => 'Part: Touchpad (trackpad) | Fits: ASUS VivoBook laptops, model specific, send your laptop model number',
        12253 => 'Part: Hinge set, left and right | Fits: ASUS TUF Gaming laptops, model specific, send your laptop model number',
        12255 => 'Part: Hinge set, left and right | Fits: ASUS VivoBook 16X, model specific, send your laptop model number',
        12257 => 'Part: LCD screen | Fits: ASUS ZenBook 14 Q407, Q407I, Q407IQ and Q407IQ-BR5N4, non touch | Size: 14 inch | Resolution: Full HD 1920 x 1080 | Connector: 30 pin | Touchscreen: No',
        12259 => 'Part: LCD screen | Fits: ASUS VivoBook 16X, model specific, send your laptop model number | Size: 16 inch',
        12261 => 'Part: Body panel | Fits: ASUS VivoBook, by model number | Panels: A cover (lid), B cover (bezel), C cover (palmrest), D cover (bottom base) | Before you order: Tell us which panel you need and send your laptop model number',
        12263 => 'Part: LCD screen | Fits: ASUS VivoBook 15, model specific, send your laptop model number | Size: 15.6 inch',
        12265 => 'Part: Cooling fan | Fits: HP laptops, model specific, send your laptop model number',
        12267 => 'Part: Motherboard | Fits: HP Victus 15 and 16, model specific, send your laptop model number | Before you order: Tell us your processor and graphics card',
        12269 => 'Part: Touchscreen display | Fits: HP Pavilion x360, Envy x360 and Spectre x360, model specific, send your laptop model number | Touchscreen: Yes',
        12271 => 'Part: Hinge set, left and right | Fits: HP Victus 15 and 16, model specific, send your laptop model number',
        12273 => 'Part: Speaker set, left and right | Fits: HP Pavilion, model specific, send your laptop model number',
        12275 => 'Part: Hinge set, left and right | Fits: HP Envy, model specific, send your laptop model number | Material: Metal',
        12277 => 'Part: Touchpad (trackpad) | Fits: HP Omen, model specific, send your laptop model number',
        12279 => 'Part: LCD screen | Fits: HP Envy, model specific, send your laptop model number',
        12281 => 'Part: Laptop battery | Fits: HP Victus 15 and 16, model specific, send your laptop model number',
        12283 => 'Part: Speaker set, left and right | Fits: HP Pavilion Gaming 15-dk and 15-ec series, confirm your model',
        12285 => 'Part: Body panel | Fits: HP Pavilion x360, by model number | Panels: A cover (lid), B cover (bezel), C cover (palmrest), D cover (bottom base) | Before you order: Tell us which panel you need and send your laptop model number',
        12287 => 'Part: Body panel | Fits: HP Envy x360, by model number | Panels: A cover (lid), B cover (bezel), C cover (palmrest), D cover (bottom base) | Before you order: Tell us which panel you need and send your laptop model number',
        12289 => 'Part: Hinge set, left and right | Fits: Lenovo IdeaPad Slim 5, model specific, send your laptop model number',
        12291 => 'Part: Keyboard | Fits: HP Envy x360, model specific, send your laptop model number | Backlight: By model',
        12293 => 'Part: Motherboard | Fits: Lenovo Yoga Slim 6, model specific, send your laptop model number',
        12295 => 'Part: LCD screen | Fits: HP Pavilion, model specific, send your laptop model number',
        12297 => 'Part: LCD screen | Fits: Lenovo Legion 5, model specific, send your laptop model number',
        12299 => 'Part: Touchpad (trackpad) | Fits: HP Envy x360, model specific, send your laptop model number',
        12301 => 'Part: Hinge set, left and right | Fits: HP Envy x360, model specific, send your laptop model number',
        12305 => 'Part: Hinge set, left and right | Fits: HP Victus 15-fa, 15-fb, 16-d, 16-e, 16-r and 16-s, confirm your model',
        12307 => 'Part: Body panel | Fits: HP Pavilion Gaming, by model number | Panels: A cover (lid), B cover (bezel), C cover (palmrest), D cover (bottom base) | Before you order: Tell us which panel you need and send your laptop model number',
        12309 => 'Part: Touchscreen display | Fits: HP Pavilion x360, model specific, send your laptop model number | Touchscreen: Yes',
        12311 => 'Part: LCD screen | Fits: HP Pavilion Gaming 15-dk and 15-ec series, confirm your model | Resolution: Full HD 1920 x 1080 | Refresh rate: 144 Hz | Before you order: Tell us your model number. Not every Pavilion Gaming laptop supports 144 Hz',
        12313 => 'Part: Motherboard | Fits: Lenovo Legion 5i, model specific, send your laptop model number | Before you order: Tell us your processor and graphics card',
        12315 => 'Part: LCD screen | Fits: HP ZBook, model specific, send your laptop model number',
        12317 => 'Part: Motherboard | Fits: HP Envy x360, model specific, send your laptop model number | Before you order: Tell us your processor',
        12319 => 'Part: Motherboard | Fits: Lenovo LOQ 15IRH8, 15APH8, 15IAX9 and 15IRX9 with RTX 3050, confirm your model | Graphics: NVIDIA GeForce RTX 3050',
        12321 => 'Part: Motherboard | Fits: HP laptops with Core i5 12th Gen, model specific, send your laptop model number | Processor: Intel Core i5 12th Gen',
        12323 => 'Part: Body panel | Fits: HP 15s, by model number | Panels: A cover (lid), B cover (bezel), C cover (palmrest), D cover (bottom base) | Before you order: Tell us which panel you need and send your laptop model number',
        12325 => 'Part: LCD screen | Fits: Lenovo ThinkPad, model specific, send your laptop model number',
        12327 => 'Part: LCD screen | Fits: HP Chromebook x360, model specific, send your laptop model number',
        12329 => 'Part: Touchscreen display | Fits: HP Spectre x360, model specific, send your laptop model number | Panel: LCD or OLED, by model',
        12331 => 'Part: Speaker set, left and right | Fits: ASUS laptops, model specific, send your laptop model number',
        12333 => 'Part: Laptop battery | Fits: Lenovo LOQ 15IRH8, 15APH8, 15IAX9, 15IRX9 and 15AHP9, confirm your model',
        12335 => 'Part: OLED display screen | Fits: ASUS laptops with an OLED screen, model specific, send your laptop model number | Panel: OLED',
        12337 => 'Part: Motherboard | Fits: HP Chromebook, model specific, send your laptop model number',
        12340 => 'Part: Motherboard | Fits: ASUS Vivobook Pro 15 N3500 and K3500 series, confirm your model | Before you order: Tell us your processor and graphics card',
        12342 => 'Part: Cooling fan | Fits: ASUS laptops, model specific, send your laptop model number',
        12344 => 'Part: Motherboard | Fits: Lenovo LOQ 15IAX9 with Core i5 12th Gen and RTX 2050, confirm your model | Processor: Intel Core i5 12th Gen | Graphics: NVIDIA GeForce RTX 2050',
        12346 => 'Part: Keyboard | Fits: HP Victus 15 and 16, model specific, send your laptop model number | Backlight: By model',
        12348 => 'Part: LCD screen | Fits: ASUS ZenBook, model specific, send your laptop model number',
        12350 => 'Part: Display screen | Fits: Lenovo IdeaPad Flex 5, model specific, send your laptop model number | Touchscreen: By model',
        12352 => 'Part: Laptop battery | Fits: Lenovo LOQ 15IRH8, 15APH8, 15IAX9, 15IRX9 and 15AHP9, confirm your model',
        12355 => 'Part: Keyboard | Fits: Lenovo LOQ, model specific, send your laptop model number | Backlight: By model',
        12357 => 'Part: Hinge set, left and right | Fits: Lenovo IdeaPad Slim 3, model specific, send your laptop model number',
        12359 => 'Part: LCD screen | Fits: Lenovo IdeaPad Slim 3, model specific, send your laptop model number | Resolution: HD or Full HD, by model',
        12361 => 'Part: Motherboard | Fits: ASUS VivoBook 14 X1400, X1402, X1403, X1404, X1405, M1402 and M1405, confirm your model | Before you order: Tell us your processor and RAM',
        12363 => 'Part: CPU and GPU cooling fans | Fits: ASUS TUF Gaming F15 FX506LH, FX506LU, FX506HC, FX506HE, FX506HM and FX507 series, confirm your model',
        12365 => 'Part: Speaker set, left and right | Fits: ASUS VivoBook, model specific, send your laptop model number',
        12367 => 'Part: Touchpad (trackpad) | Fits: ASUS VivoBook, model specific, send your laptop model number',
        12369 => 'Part: Body panel | Fits: ASUS TUF Gaming F17, model specific, send your laptop model number | Before you order: Tell us if you need the lid or the palmrest',
        12371 => 'Part: Body covers | Fits: ASUS TUF Gaming F17 FX706 and FX707 series, confirm your model | Before you order: Tell us which panels you need',
        12375 => 'Part: LCD screen | Fits: Lenovo Legion, model specific, send your laptop model number | Before you order: Tell us the screen size, resolution and refresh rate',
        12379 => 'Part: LCD screen | Fits: Lenovo IdeaPad 3, model specific, send your laptop model number | Resolution: HD or Full HD, by model',
        12381 => 'Part: Keyboard | Fits: Lenovo Yoga Slim 7, model specific, send your laptop model number | Backlight: By model',
        12383 => 'Part: Motherboard | Fits: Lenovo Legion, LOQ and IdeaPad Gaming, model specific, send your laptop model number | Before you order: Tell us your processor and graphics card',
        12385 => 'Part: LCD screen | Fits: ASUS TUF Gaming A15, model specific, send your laptop model number | Size: 15.6 inch',
        12387 => 'Part: LCD screen | Fits: ASUS laptops, model specific, send your laptop model number',
        12391 => 'Part: Internal SSD | Works with: laptops with a 2.5 inch SATA drive bay, confirm your model | Storage: 512GB | Interface: SATA | Form factor: 2.5 inch',
        12393 => 'Part: Keyboard | Fits: ASUS TUF Gaming A14, model specific, send your laptop model number | Backlight: By model',
        12395 => 'Part: Speaker set, left and right | Fits: ASUS VivoBook, ZenBook, TUF Gaming, ROG and ExpertBook, model specific, send your laptop model number',
        12397 => 'Part: Motherboard | Fits: ASUS VivoBook Pro 15, model specific, send your laptop model number | Before you order: Tell us your processor and graphics card',
        12399 => 'Part: Cooling fan | Fits: ASUS VivoBook, ZenBook, TUF Gaming, ROG and ExpertBook, model specific, send your laptop model number',
        12401 => 'Part: Cooling fan | Fits: ASUS TUF Gaming F15 FX506 and FX507 series, confirm your model | Before you order: Tell us if you need the CPU fan, the GPU fan or both',
        12406 => 'Part: Body panel | Panel: Bottom base (D cover) | Fits: ASUS VivoBook, model specific, send your laptop model number',
        12408 => 'Part: Body panel | Panel: Palmrest with keyboard (C cover) | Fits: ASUS VivoBook 15, model specific, send your laptop model number',
        12410 => 'Part: LCD back cover | Panel: Lid behind the screen (A cover) | Fits: ASUS VivoBook 15, model specific, send your laptop model number',
        12412 => 'Part: LCD back cover | Panel: Lid behind the screen (A cover) | Fits: ASUS TUF Gaming F17, model specific, send your laptop model number',
        12414 => 'Part: Laptop RAM | Works with: laptops with a free DDR4 SODIMM slot, confirm your model | Memory: 8GB DDR4 | Form factor: SODIMM',
        9960  => 'Part: Bottom base cover | Fits: HP laptops, model specific, send your laptop model number',
    );
}

function nss_ps_get( $id ) {
    $data = nss_ps_data();
    if ( ! isset( $data[ (int) $id ] ) ) return array();
    $out = array();
    foreach ( explode( ' | ', $data[ (int) $id ] ) as $row ) {
        list( $k, $v ) = explode( ': ', $row, 2 );
        $out[ $k ] = $v;
    }
    return $out;
}

/* ---------- when the part fails, and who can fit it ---------- */

function nss_ps_kind( $id ) {
    $specs = nss_ps_get( $id );
    $part  = strtolower( $specs['Part'] ?? '' );
    foreach ( array( 'back cover' => 'body', 'body panel' => 'body', 'hinge set' => 'hinge', 'speaker' => 'speaker', 'touchpad' => 'touchpad', 'keyboard' => 'keyboard', 'battery' => 'battery', 'motherboard' => 'motherboard', 'logic board' => 'motherboard', 'power jack' => 'charging port', 'display' => 'screen', 'screen' => 'screen', 'lcd' => 'screen' ) as $needle => $kind ) {
        if ( false !== strpos( $part, $needle ) ) return $kind;
    }
    return '';
}

function nss_ps_signs( $kind ) {
    $map = array(
        'panel'         => array( 'The lid, bezel or palmrest is cracked or broken', 'The body splits near the hinges', 'The bottom cover is loose or its screw mounts are broken' ),
        'body'          => array( 'The lid or bezel is cracked or broken', 'The cover is loose or lifts at a corner', 'The screen no longer sits firmly in the lid' ),
        'hinge'         => array( 'The lid does not stay at an angle', 'The screen wobbles while you type', 'The hinge is loose, stiff or cracked' ),
        'speaker'       => array( 'There is no sound from the speakers', 'Sound crackles or is distorted', 'Only one side plays sound' ),
        'touchpad'      => array( 'The cursor jumps or does not move', 'Clicks do not register', 'Scrolling and gestures stop working' ),
        'keyboard'      => array( 'Keys do not respond or get stuck', 'Keys type the wrong characters', 'Keys stopped working after a liquid spill' ),
        'battery'       => array( 'The laptop shuts down soon after you unplug it', 'The battery percentage drops suddenly', 'The battery looks swollen. Stop using the laptop and have it checked' ),
        'motherboard'   => array( 'The laptop does not start, even with a good charger', 'It powers on but shows no display', 'It stopped working after a liquid spill' ),
        'charging port' => array( 'The laptop charges only at a certain angle', 'The charging port feels loose', 'The laptop does not charge with a good charger' ),
        'screen'        => array( 'The display is cracked or broken', 'You see lines, patches or dead pixels', 'The screen flickers, is very dim or stays black' ),
    );
    return $map[ $kind ] ?? array();
}

/* Repair service page (product ID) for a brand and kind of part. */
function nss_ps_repair_id( $brand, $kind ) {
    $map = array(
        'hp'        => array( 'motherboard' => 11252, 'charging port' => 11264, 'touchpad' => 11270, 'speaker' => 11288, 'hinge' => 11300, 'battery' => 11306, 'keyboard' => 11312, 'screen' => 11318, 'body' => 11324 ),
        'dell'      => array( 'motherboard' => 11336, 'touchpad' => 11354, 'speaker' => 11372, 'hinge' => 11384, 'battery' => 11390, 'keyboard' => 11396, 'screen' => 11402, 'body' => 11408 ),
        'acer'      => array( 'motherboard' => 11420, 'battery' => 11474, 'screen' => 11486 ),
        'asus'      => array( 'speaker' => 11540, 'screen' => 11570 ),
        'microsoft' => array( 'screen' => 11730 ),
        'apple'     => array( 'motherboard' => 11748, 'hinge' => 11788, 'battery' => 11794, 'keyboard' => 11800, 'screen' => 11806 ),
        'lenovo'    => array( 'battery' => 12067, 'screen' => 12069, 'keyboard' => 12073 ),
    );
    return $map[ strtolower( $brand ) ][ $kind ] ?? 0;
}

/** Specification section, first block under the product tabs. */
function nss_ps_render( $c ) {
    $id    = $c['product']->get_id();
    $specs = nss_ps_get( $id );
    if ( ! $specs ) return;
    $kind   = 'part' === $c['type'] ? nss_ps_kind( $id ) : '';
    $panel  = 0 === strpos( $specs['Part'] ?? '', 'Body panel' );
    $signs  = nss_ps_signs( $panel ? 'panel' : $kind );
    $repair = $kind ? nss_ps_repair_id( $c['brand'], $kind ) : 0;
    $url    = $repair && 'publish' === get_post_status( $repair ) ? get_permalink( $repair ) : '';
    ?>
    <section class="nss-section nss-section--tint" id="nss-specs">
        <div class="nss-wrap<?php echo $signs ? ' nss-grid-2' : ''; ?>">
            <div>
                <h2 class="nss-h2"><?php echo esc_html( ucfirst( trim( ( function_exists( 'nss_pl_short_name' ) ? nss_pl_short_name( $id ) : '' ) . ' specifications' ) ) ); ?></h2>
                <table class="nss-specs">
                    <tbody>
                    <?php foreach ( $specs as $k => $v ) : ?>
                        <tr><th scope="row"><?php echo esc_html( $k ); ?></th><td><?php echo esc_html( $v ); ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ( $signs ) : ?>
            <div>
                <h2 class="nss-h2">Signs you need a new <?php echo esc_html( $panel ? 'body panel' : ( 'body' === $kind ? 'back cover' : $kind ) ); ?></h2>
                <ul class="nss-list nss-list--signs">
                    <?php foreach ( $signs as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?>
                </ul>
                <?php if ( $url ) : ?>
                <p>Want us to fit it? See <a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( ( 'Apple' === $c['brand'] ? 'MacBook' : $c['brand'] . ' laptop' ) . ' ' . $kind . ' repair and price' ); ?></a>.</p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

add_action( 'wp_head', 'nss_ps_css', 40 );
function nss_ps_css() {
    if ( ! nss_is_product() ) return;
    echo '<style id="nss-specs-css">.nss-specs{width:100%;border-collapse:collapse;margin:0;border:0}.nss-specs th,.nss-specs td{padding:12px 12px 12px 0;border:0;border-bottom:1px solid rgba(0,0,0,.12);text-align:left;vertical-align:top;background:none;font-size:16px;line-height:1.5}.nss-specs th{width:38%;font-weight:600}</style>' . "\n";
}

/* ---------- schema ---------- */

function nss_ps_schema( $entity, $id ) {
    $props = array();
    foreach ( nss_ps_get( $id ) as $k => $v ) {
        if ( in_array( $k, array( 'Brand', 'Condition', 'Before you order' ), true ) ) continue;
        $props[] = array( '@type' => 'PropertyValue', 'name' => $k, 'value' => $v );
    }
    if ( $props && empty( $entity['additionalProperty'] ) ) $entity['additionalProperty'] = $props;
    return $entity;
}

/* ---------- heading ---------- */

/* Only this product's own title, only in the page body: cart, orders, emails,
 * wp-admin and the SEO title keep the stored product name. */
add_filter( 'the_title', 'nss_ps_heading', 20, 2 );
function nss_ps_heading( $title, $id = 0 ) {
    if ( ! $id || is_admin() || ! nss_is_product() || (int) $id !== (int) get_queried_object_id() ) return $title;
    if ( ! did_action( 'wp_head' ) || doing_action( 'wp_head' ) ) return $title;
    $titles = nss_pd_feed_titles();
    if ( isset( $titles[ (int) $id ] ) ) return esc_html( $titles[ (int) $id ] );
    $r = function_exists( 'nss_pl_repair' ) ? nss_pl_repair( $id, get_post_field( 'post_name', $id ) ) : null;
    return $r ? esc_html( $r['name'] . ' Cost' ) : $title;
}
