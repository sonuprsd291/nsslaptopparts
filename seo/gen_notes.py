import json, html

BRANDS = {
 'hp':        {'name':'HP', 'dev':'HP laptop', 'series':['Pavilion','Pavilion x360','14s / 15s','Victus','Omen','Envy','Spectre','ProBook','EliteBook']},
 'dell':      {'name':'Dell','dev':'Dell laptop','series':['Inspiron','Vostro','Latitude','XPS','G series','Precision','Alienware']},
 'asus':      {'name':'Asus','dev':'Asus laptop','series':['VivoBook','ZenBook','TUF Gaming','ROG','ExpertBook']},
 'acer':      {'name':'Acer','dev':'Acer laptop','series':['Aspire','Nitro','Swift','Spin','Predator','Extensa','TravelMate']},
 'apple':     {'name':'MacBook','dev':'MacBook','series':['MacBook Air (Intel and M-series)','MacBook Pro 13"','MacBook Pro 14" / 16"','older MacBook Pro 15"']},
 'microsoft': {'name':'Microsoft Surface','dev':'Surface','series':['Surface Laptop','Surface Pro','Surface Go','Surface Book','Surface Laptop Go']},
 'msi':       {'name':'MSI','dev':'MSI laptop','series':['Modern','Prestige','GF / Thin series','Katana','Sword','Stealth','Raider']},
}

PARTS = {
 'laptop-battery': {'label':'battery replacement','noun':'battery',
   'symptoms':['Battery drains in under an hour or the percentage jumps','Laptop shuts down suddenly or only works on the charger','"Plugged in, not charging" or "consider replacing your battery" warnings','Bulging bottom case or a lifted touchpad (swollen battery: stop using it)'],
   'steps':['We check battery health and charging current to confirm the battery is the fault, not the charger or charging circuit.','A battery matched to your model, voltage and connector is fitted.','We run a charge and discharge test and calibrate the battery reading before handover.'],
   'price':['Original or compatible battery','Capacity (cell count and Wh)','Internal or removable design','Whether the battery is glued in']},
 'laptop-screen': {'label':'screen replacement','noun':'screen',
   'symptoms':['Cracked or broken display','Lines, flicker or patches on the screen','Black screen while the laptop runs (external monitor works)','Touch not working on a touchscreen model'],
   'steps':['We confirm whether the fault is the panel, the display cable or the graphics board.','The panel or full display assembly matching your size, resolution, connector and refresh rate is fitted.','We test brightness, colour, dead pixels and touch before handover.'],
   'price':['Screen size and resolution','Touch or non-touch','Panel only or full display assembly','High refresh rate or OLED panels']},
 'laptop-keyboard': {'label':'keyboard replacement','noun':'keyboard',
   'symptoms':['Keys not working or typing the wrong characters','Sticky or stuck keys after a spill','Backlight not working','Keys or key caps broken off'],
   'steps':['We test every key and the keyboard cable to confirm the fault.','A keyboard with the right layout and backlight option is fitted; on top-case designs the full palm rest is replaced.','Every key, the backlight and the touchpad are tested before handover.'],
   'price':['Separate keyboard or keyboard built into the top case','Backlit or non-backlit','Layout (US or UK)','Liquid damage to the keyboard area']},
 'laptop-motherboard': {'label':'motherboard repair','noun':'motherboard',
   'symptoms':['Laptop does not power on or shows no display','Not charging even with a working charger and battery','Restarts, freezes or shuts down after liquid damage','USB ports, Wi-Fi or audio not working'],
   'steps':['We diagnose the board at component level to find the failed power circuit, chip or connector.','Where possible the board is repaired at chip level, which costs less than a new board; otherwise a matching board is fitted.','The laptop is stress-tested for power, charging, display and ports before handover.'],
   'price':['Chip-level repair or board replacement','Extent of liquid or short-circuit damage','Processor and graphics on the board','Board availability for your model']},
 'laptop-fan': {'label':'fan and cooling service','noun':'fan',
   'symptoms':['Loud, grinding or clicking fan noise','Laptop very hot and slowing down under load','Shuts down while gaming or rendering','Fan not spinning at all'],
   'steps':['We check fan speed and temperatures under load.','The fan is cleaned or replaced, the heatsink is cleaned and thermal paste is replaced.','A load test confirms temperatures and noise are back to normal.'],
   'price':['Cleaning only or a new fan','Single or dual fan design','Thermal paste or pad replacement','How far the laptop must be dismantled']},
 'laptop-hinge': {'label':'hinge repair','noun':'hinge',
   'symptoms':['Screen loose, wobbly or will not stay open','Hinge stiff, creaking or cracking','Case separating near the hinge','Display cable damaged by a broken hinge'],
   'steps':['We check the hinges, hinge mounts and the display cable.','Hinges are replaced and broken mounts in the case are repaired or the cover is replaced.','We test opening angle, tension and the display before handover.'],
   'price':['Hinge only or hinge plus back cover','Damage to the hinge mounts','Display cable damage','Convertible (360 degree) hinges']},
 'laptop-body': {'label':'body and panel replacement','noun':'body panel',
   'symptoms':['Cracked or broken back cover, bezel or palm rest','Bottom case cracked or missing screws and feet','Case lifting near the hinges','Dents or damage after a drop'],
   'steps':['We identify which panels are damaged: display back cover, bezel, palm rest or bottom case.','Matching panels for your model and colour are fitted.','Hinges, keyboard, touchpad and ports are checked after reassembly.'],
   'price':['Which panel (back cover, bezel, palm rest, bottom)','Colour and finish','Aluminium or plastic case','Whether the hinges also need work']},
 'laptop-speaker': {'label':'speaker repair','noun':'speakers',
   'symptoms':['No sound from the speakers (headphones work)','Crackling, buzzing or distorted sound','Sound only from one side','Low volume after liquid damage'],
   'steps':['We test the audio output, speaker cable and audio circuit to confirm the fault.','The speaker set matched to your model is fitted.','Left and right channels are tested at full volume before handover.'],
   'price':['Speaker set price for your model','Whether the audio circuit needs repair','Access (palm rest or bottom case removal)']},
 'laptop-hard-drive': {'label':'hard drive and SSD replacement','noun':'drive',
   'symptoms':['Laptop slow to start or open files','Clicking drive or "no bootable device" error','Files missing or the drive not detected','Want more storage or a faster SSD'],
   'steps':['We check drive health and confirm the slot type (2.5 inch SATA or M.2 SATA / NVMe).','A new SSD or hard drive is fitted; data copy and Windows installation are available on request.','We test speed, health and boot before handover.'],
   'price':['SSD or hard drive','Capacity (256 GB to 2 TB)','SATA or NVMe','Data copy or recovery needed']},
 'laptop-hardware-repair-diagnostics': {'label':'hardware diagnosis','noun':'hardware fault',
   'symptoms':['Laptop not starting, beeping or showing error lights','Random shutdowns, blue screens or freezing','Fault you cannot pin down to one part','Second opinion before a costly repair'],
   'steps':['A technician runs hardware diagnostics and bench tests power, memory, storage, display and ports.','You get a clear report of the faulty part and the repair price before any work starts.','Nothing is repaired or replaced without your approval.'],
   'price':['Depth of testing needed','Whether the laptop powers on','Liquid or physical damage','Diagnosis is adjusted against the repair if you go ahead']},
 'laptop-touchpad': {'label':'touchpad repair','noun':'touchpad',
   'symptoms':['Cursor not moving or jumping','Click not working or touchpad pushed up','Gestures not working','Touchpad cracked or loose'],
   'steps':['We check drivers, the touchpad cable and the battery underneath (a swollen battery often pushes the touchpad up).','The touchpad, its cable or the battery is replaced as needed.','Click, tracking and gestures are tested before handover.'],
   'price':['Touchpad or cable','Touchpad built into the top case','Swollen battery replacement if found']},
 'laptop-power-button-jack-ic': {'label':'power button, charging jack and IC repair','noun':'charging port',
   'symptoms':['Laptop not charging or charging only at an angle','Loose or broken charging port','Power button not responding','Laptop dead after a power surge'],
   'steps':['We test the charger, charging port and power circuit to find the fault.','The DC jack or USB-C port, power button board or failed charging IC is replaced.','Charging and power-on are tested before handover.'],
   'price':['DC jack or USB-C port','Port soldered to the motherboard or on a cable','Charging IC or power circuit repair','Damage from a surge or wrong charger']},
 'laptop-headphone-jack': {'label':'headphone jack repair','noun':'headphone jack',
   'symptoms':['No sound through headphones','Sound only in one ear or crackling','Headphones not detected','Loose or broken 3.5 mm jack'],
   'steps':['We test the jack, audio board and drivers to confirm the fault.','The jack or audio daughter board is replaced, or the jack is resoldered on the motherboard.','Audio in, out and microphone are tested before handover.'],
   'price':['Jack on a daughter board or on the motherboard','Audio circuit damage','Microphone combo jack']},
 'laptop-upgrade': {'label':'RAM and SSD upgrade','noun':'upgrade',
   'symptoms':['Laptop slow with many tabs or apps open','Windows takes minutes to start','Storage full','Need more power for work or study'],
   'steps':['We check what your model supports: free RAM slots, maximum RAM and SSD slot type.','RAM and/or an SSD is fitted; your data can be copied to the new drive.','We test memory, storage speed and boot before handover.'],
   'price':['Amount of RAM (8 GB to 32 GB)','SSD capacity and type','Soldered or upgradeable components','Data copy to the new SSD']},
}

NOTES = {
 'hp': {
  'laptop-battery':'Most current HP Pavilion, 14s/15s and Victus models have an internal battery behind the bottom panel, while some older ProBook and EliteBook models use removable packs.',
  'laptop-screen':'HP uses 14, 15.6 and 16.1 inch panels with 30-pin or 40-pin connectors, and Pavilion x360 and Envy x360 convertibles use a touch layer bonded to the panel.',
  'laptop-keyboard':'On most Pavilion and 14s/15s models the keyboard is riveted to the palm rest, so it is replaced together with the top case.',
  'laptop-motherboard':'Liquid spills and failed power ICs are the most common HP board faults we see, and many can be fixed at chip level.',
  'laptop-fan':'Victus and Omen gaming models work their fans hard; dust in the fan and heatsink is the usual cause of noise and throttling.',
  'laptop-hinge':'Hinges on Pavilion and 15s models often pull their mounts out of the case when they stiffen, so we check the cover as well as the hinge.',
  'laptop-body':'Cracked display back covers and bottom cases near the hinges are common on Pavilion x360 and 15s models.',
  'laptop-speaker':'Many HP models have Bang & Olufsen tuned speakers under the palm rest or at the front edge.',
  'laptop-hard-drive':'Older HP models use 2.5 inch SATA drives and newer ones M.2 NVMe SSDs; swapping a hard drive for an SSD is the most popular change.',
  'laptop-hardware-repair-diagnostics':'Alongside bench tests we use HP PC Hardware Diagnostics, built into most HP laptops (F2 at startup).',
  'laptop-touchpad':'On Pavilion and 15s models a touchpad that will not click is often a swollen battery pushing from below.',
  'laptop-power-button-jack-ic':'Older HP models use barrel chargers with a centre pin and newer ones USB-C; a worn DC jack is common on the 15-da and 15s series.',
  'laptop-headphone-jack':'The combo audio jack sits on the motherboard on many HP models and on a small daughter board on others.',
  'laptop-upgrade':'Many Pavilion, 14s/15s and Victus models have an upgradeable RAM slot or a spare M.2 slot, while slimmer Spectre and some Envy models have soldered RAM.',
 },
 'dell': {
  'laptop-battery':'Current Inspiron, Vostro and Latitude models have internal batteries; swelling is common on older Inspiron and Latitude units.',
  'laptop-screen':'Inspiron and Vostro mostly use 15.6 inch HD or FHD panels with a 30-pin connector, while XPS touch and high-resolution displays are usually replaced as a full assembly.',
  'laptop-keyboard':'On many Inspiron 3000 and 5000 models the keyboard is part of the palm rest, while Latitude keyboards are usually a separate part.',
  'laptop-motherboard':'No power, no display and liquid damage are the usual Dell board faults; the diagnostic lights and beep codes help us find them quickly.',
  'laptop-fan':'Dell G series, Alienware and Precision models run hot under load and benefit from regular fan cleaning and new thermal paste.',
  'laptop-hinge':'Inspiron 15 3000 series hinges often break their mounts inside the display back cover, so the cover is usually repaired or replaced too.',
  'laptop-body':'Cracked palm rests and display back covers around the hinges are the most common Dell Inspiron body repairs.',
  'laptop-speaker':'Dell speakers usually sit under the palm rest or at the front of the base, so the bottom case is opened to replace them.',
  'laptop-hard-drive':'Dell SupportAssist often warns of a failing drive first; Inspiron, Vostro and Latitude models take 2.5 inch SATA or M.2 SSDs.',
  'laptop-hardware-repair-diagnostics':'Alongside bench tests we use Dell built-in diagnostics (ePSA / SupportAssist, F12 at startup) and the diagnostic light codes.',
  'laptop-touchpad':'Dell touchpads usually fail because of the ribbon cable or a swollen battery underneath.',
  'laptop-power-button-jack-ic':'Dell barrel chargers carry an ID pin; a worn jack or ID line causes "AC adapter type cannot be determined" and slow charging. Newer XPS and Latitude models charge over USB-C.',
  'laptop-headphone-jack':'On many Inspiron models the audio jack is on a small IO board, which makes it a quick part swap.',
  'laptop-upgrade':'Most Inspiron, Vostro and Latitude models have SO-DIMM RAM and an M.2 slot, while some newer Inspiron and XPS models have soldered RAM.',
 },
 'asus': {
  'laptop-battery':'VivoBook and ZenBook models use internal batteries; the MyASUS app shows battery health and charging limits.',
  'laptop-screen':'VivoBook models mostly use 14 and 15.6 inch panels, while ZenBook OLED and ROG high refresh rate screens are higher-cost panels.',
  'laptop-keyboard':'On most VivoBook and ZenBook models the keyboard is built into the palm rest, so the full top case is replaced.',
  'laptop-motherboard':'Charging circuit and liquid damage faults are common on VivoBook boards; RAM is soldered on many models, so board repair is often the best option.',
  'laptop-fan':'TUF and ROG gaming laptops depend on clean fans and heat pipes; dust build-up causes loud fans and frame drops.',
  'laptop-hinge':'Thin VivoBook and ZenBook lids put strain on the hinge mounts, so a stiff hinge can crack the display cover.',
  'laptop-body':'VivoBook plastic bottom cases and display covers crack near the hinges; ZenBook metal panels dent after drops.',
  'laptop-speaker':'ZenBook and VivoBook speakers are often Harman Kardon tuned and sit under the palm rest or along the base.',
  'laptop-hard-drive':'Most current Asus laptops use M.2 NVMe SSDs, and some VivoBook models also have a 2.5 inch bay.',
  'laptop-hardware-repair-diagnostics':'Alongside bench tests we use the MyASUS hardware diagnosis and the BIOS to narrow down the fault.',
  'laptop-touchpad':'ZenBook models with a NumberPad touchpad need the matching part; a swollen battery can also lift the touchpad.',
  'laptop-power-button-jack-ic':'Asus uses round barrel chargers on many VivoBook and TUF models and USB-C on newer ZenBook models; a loose DC jack is a common fault.',
  'laptop-headphone-jack':'The audio jack on Asus laptops is usually soldered to the motherboard or a small IO board.',
  'laptop-upgrade':'TUF and many VivoBook models have one RAM slot and a spare M.2 slot, while ZenBook models usually have soldered RAM.',
 },
 'acer': {
  'laptop-battery':'Aspire, Swift and Nitro models use internal batteries; Acer batteries are matched by the part number printed on the cells.',
  'laptop-screen':'Aspire models mostly use 14 and 15.6 inch HD or FHD panels, while Nitro and Predator gaming screens are 144 Hz or faster.',
  'laptop-keyboard':'On most Aspire and Nitro models the keyboard is built into the palm rest, so the top case is replaced with it.',
  'laptop-motherboard':'No-power faults and liquid damage are common on Aspire boards; many can be repaired at chip level.',
  'laptop-fan':'Nitro and Predator gaming laptops need clean fans and fresh thermal paste to avoid throttling and shutdowns.',
  'laptop-hinge':'Aspire 5 and Aspire 3 hinges often loosen or crack their plastic mounts in the display cover.',
  'laptop-body':'Cracked display covers, bezels and bottom cases are common on Aspire models after drops or hinge failures.',
  'laptop-speaker':'Acer speakers usually sit at the front or bottom of the base and are replaced as a pair.',
  'laptop-hard-drive':'Many Aspire models have both an M.2 slot and a 2.5 inch bay, so an SSD can be added while keeping the old drive.',
  'laptop-hardware-repair-diagnostics':'Alongside bench tests we check the BIOS and Acer Care Center readings to narrow down the fault.',
  'laptop-touchpad':'Acer touchpads usually fail through the connecting cable or pressure from a swollen battery.',
  'laptop-power-button-jack-ic':'Most Acer models use round barrel chargers, with USB-C on newer Swift models; a DC jack mounted on a cable is a quick repair.',
  'laptop-headphone-jack':'On Aspire models the audio jack is usually soldered to the motherboard or an IO board.',
  'laptop-upgrade':'Most Aspire and Nitro models have a spare RAM slot and an extra M.2 or 2.5 inch bay, which makes them easy to upgrade.',
 },
 'apple': {
  'laptop-battery':'MacBook batteries are glued into the case, and macOS shows "Service Recommended" when the battery has worn out.',
  'laptop-screen':'MacBook Retina displays are replaced as a complete display assembly matched to your model number (A-number).',
  'laptop-keyboard':'MacBook keyboards are part of the top case, and 2016 to 2019 butterfly keyboards are a common failure.',
  'laptop-motherboard':'MacBook logic board faults such as liquid damage and no power are repaired at chip level wherever possible; RAM and storage are soldered on most models.',
  'laptop-fan':'MacBook Pro models with fans need regular cleaning; MacBook Air models with Apple silicon are fanless.',
  'laptop-hinge':'A loose MacBook hinge is fixed by tightening or replacing the clutch, which is part of the display assembly on most models.',
  'laptop-body':'Dented MacBook bottom cases and top cases are replaced with parts matched to your model and colour.',
  'laptop-speaker':'MacBook speakers sit beside the keyboard or under the top case and are replaced as left and right units.',
  'laptop-hard-drive':'Storage is soldered on MacBooks from about 2016 onwards; older models such as the 2013 to 2015 MacBook Air and Pro take a removable SSD.',
  'laptop-hardware-repair-diagnostics':'Alongside bench tests we use Apple Diagnostics (hold D at startup) to narrow down MacBook faults.',
  'laptop-touchpad':'Force Touch trackpads that stop clicking are often pushed up by a swollen battery, so we check the battery first.',
  'laptop-power-button-jack-ic':'Older MacBooks charge through MagSafe and newer ones through USB-C or MagSafe 3; charging faults are often a port board or charging IC.',
  'laptop-headphone-jack':'On many MacBooks the headphone jack is on a small audio board, which makes the repair a part swap.',
  'laptop-upgrade':'RAM and SSD are soldered on most MacBooks from about 2016 onwards, so upgrades are possible on older models such as the 2012 MacBook Pro and the 2013 to 2015 Air and Pro.',
 },
 'microsoft': {
  'laptop-battery':'Surface batteries are glued in, and on Surface Pro and Go the screen has to be removed first to reach the battery.',
  'laptop-screen':'Surface Pro and Go screens are bonded to the frame, so a screen replacement needs careful heating and new adhesive.',
  'laptop-keyboard':'On Surface Pro and Go the keyboard is the detachable Type Cover, while Surface Laptop keyboards are part of the top case.',
  'laptop-motherboard':'Surface boards have soldered RAM and, on many models, soldered storage, so chip-level repair is usually the best option.',
  'laptop-fan':'Surface Pro i7 and Surface Laptop models have fans that need cleaning, while Surface Go and Pro i5 models are fanless.',
  'laptop-hinge':'Surface Pro and Go use a kickstand hinge, and Surface Laptop and Surface Book have conventional or fulcrum hinges.',
  'laptop-body':'Surface magnesium and aluminium bodies dent and bend after drops; the kickstand and back panel can be repaired or replaced.',
  'laptop-speaker':'Surface speakers sit behind the screen edge on Pro and Go models and under the keyboard on Surface Laptop.',
  'laptop-hard-drive':'Surface Pro 7+ and later and Surface Laptop 3 and later have a replaceable M.2 2230 SSD; older Surface models have soldered storage.',
  'laptop-hardware-repair-diagnostics':'Alongside bench tests we use the Surface diagnostic toolkit and UEFI to narrow down faults.',
  'laptop-touchpad':'Surface Laptop touchpads are part of the top case, while Type Cover touchpads are fixed by replacing the cover.',
  'laptop-power-button-jack-ic':'Surface models charge through the Surface Connect port, or USB-C on newer models; a damaged port or charging IC stops charging.',
  'laptop-headphone-jack':'The headphone jack is on the main board or a small daughter board, depending on the Surface model.',
  'laptop-upgrade':'RAM is soldered on all Surface models; newer Surface Pro and Surface Laptop models allow an SSD upgrade.',
 },
 'msi': {
  'laptop-battery':'MSI gaming laptops use large internal batteries, and heat from long gaming sessions wears batteries faster.',
  'laptop-screen':'MSI Katana, GF and Stealth models use 144 Hz to 240 Hz gaming panels, so the replacement must match the refresh rate and connector.',
  'laptop-keyboard':'MSI gaming keyboards have RGB or zone backlighting on many models, and on many the keyboard is part of the top case.',
  'laptop-motherboard':'GPU and power circuit faults are common on MSI gaming boards that have run hot for long periods.',
  'laptop-fan':'MSI gaming laptops use Cooler Boost dual-fan cooling, and dust in the heat pipes causes noise, throttling and shutdowns.',
  'laptop-hinge':'Heavy gaming laptop lids strain the hinges, so MSI hinges loosen or crack their mounts with use.',
  'laptop-body':'MSI gaming chassis panels crack around the hinges and vents, and we replace the affected panel only.',
  'laptop-speaker':'Many MSI models have Dynaudio speakers with Nahimic audio software, placed under the palm rest or along the base.',
  'laptop-hard-drive':'Most MSI gaming laptops have two M.2 slots, so a second SSD can be added without removing the first.',
  'laptop-hardware-repair-diagnostics':'Alongside bench tests we check temperatures, GPU load and power delivery, which cause most MSI faults.',
  'laptop-touchpad':'MSI touchpads usually fail through the cable or a swollen battery underneath.',
  'laptop-power-button-jack-ic':'MSI gaming laptops use high-wattage barrel chargers (from about 120 W up to 280 W on flagship models), and a loose DC jack is a common fault.',
  'laptop-headphone-jack':'MSI gaming laptops often have separate headphone and microphone jacks, and either can be replaced.',
  'laptop-upgrade':'Most MSI gaming laptops have two RAM slots and two M.2 slots, so they are some of the easiest laptops to upgrade.',
 },
}

def esc(s): return html.escape(s, quote=False)

ADJUST = {
 ('apple','laptop-screen'): {'drop':['Touch not working','Touch or non-touch','OLED'],'replace':{'We test brightness, colour, dead pixels and touch before handover.':'We test brightness, colour, True Tone and dead pixels before handover.'}},
 ('apple','laptop-battery'): {'drop':['Internal or removable design']},
 ('microsoft','laptop-battery'): {'drop':['Internal or removable design']},
 ('apple','laptop-power-button-jack-ic'): {'replace':{'DC jack or USB-C port':'MagSafe or USB-C port','The DC jack or USB-C port, power button board or failed charging IC is replaced.':'The MagSafe or USB-C port board, power button or failed charging IC is replaced.'}},
 ('microsoft','laptop-power-button-jack-ic'): {'replace':{'DC jack or USB-C port':'Surface Connect or USB-C port','The DC jack or USB-C port, power button board or failed charging IC is replaced.':'The Surface Connect or USB-C port, power button or failed charging IC is replaced.'}},
 ('microsoft','laptop-hinge'): {'replace':{'Convertible (360 degree) hinges':'Kickstand or laptop hinge'}},
 ('apple','laptop-hinge'): {'drop':['Convertible (360 degree) hinges']},
 ('apple','laptop-hard-drive'): {'replace':{'SATA or NVMe':'Soldered or removable SSD (by year)'}},
 ('microsoft','laptop-fan'): {'replace':{'Single or dual fan design':'Fan or fanless model'}},
}

def adj(brand, part, items):
    a = ADJUST.get((brand, part), {})
    out=[]
    for x in items:
        if any(d in x for d in a.get('drop',[])): continue
        out.append(a.get('replace',{}).get(x, x))
    return out

def build(brand, part, name):
    B=BRANDS[brand]; P=dict(PARTS[part]); note=NOTES[brand][part]
    for k in ('symptoms','steps','price'): P[k]=adj(brand, part, P[k])
    head = f"{B['name']} {P['label']}" if brand not in ('apple',) else f"MacBook {P['label']}"
    h=[]
    h.append(f"<h2>{esc(head)}</h2>")
    h.append(f"<p>{esc(note)} NSS technicians diagnose the fault first and tell you the price before any work starts.</p>")
    h.append(f"<h3>Signs your {esc(B['dev'])} needs {esc(P['label'])}</h3><ul>" + ''.join(f"<li>{esc(x)}</li>" for x in P['symptoms']) + "</ul>")
    h.append("<h3>How the repair works</h3><ol>" + ''.join(f"<li>{esc(x)}</li>" for x in P['steps']) + "</ol>")
    h.append(f"<h3>What affects the price</h3><ul>" + ''.join(f"<li>{esc(x)}</li>" for x in P['price']) + "</ul>")
    h.append(f"<p>The price shown is the starting price. Send your {esc(B['dev'])} model number on WhatsApp for the exact price and the warranty on the part.</p>")
    h.append(f"<h3>{esc(B['name'])} models we repair</h3><p>{esc(', '.join(B['series']))} and other {esc(B['name'])} models.</p>")
    h.append("<p>Walk in at any NSS service centre or book doorstep pickup. Your data stays on your laptop unless the repair involves the storage drive, and we tell you first if it does.</p>")
    desc='\n'.join(h)
    first = note.split(';')[0].split(', so')[0].split(', while')[0].split(', and')[0].rstrip('.')
    short=f"{head} by NSS technicians. {first}. Diagnosis first, price confirmed before work, doorstep pickup or walk-in."
    md=f"{head} at NSS: diagnosis first, price before work, doorstep pickup or walk in at 9 service centres."
    return desc, short, md

if __name__=='__main__':
    rows=json.load(open('rows.json'))
    out=[]
    for r in rows:
        d,s,m=build(r['brand'], r['part'], r['name'])
        out.append({'id':r['id'],'name':r['name'],'description':d,'short_description':s,'md':m})
    json.dump(out, open('out.json','w'), ensure_ascii=False, indent=1)
    print(len(out), max(len(o['md']) for o in out), max(len(o['short_description']) for o in out))
