import json, html, re
from gen_notes import NOTES  # brand x part notes

B = {
 'hp':   {'kw':'HP Laptop','short':'HP','dev':'HP laptop','tool':'HP PC Hardware Diagnostics (F2 at startup)',
   'series':[('Pavilion',{'mainstream'}),('Pavilion x360',{'convertible'}),('14s / 15s',{'budget'}),('Victus',{'gaming'}),('Omen',{'gaming','premium'}),('Envy x360',{'convertible','premium'}),('Spectre x360',{'convertible','premium','oled','thin'}),('ProBook',{'business'}),('EliteBook',{'business','premium'})]},
 'dell': {'kw':'Dell Laptop','short':'Dell','dev':'Dell laptop','tool':'Dell ePSA / SupportAssist diagnostics (F12 at startup) and the diagnostic lights',
   'series':[('Inspiron 3000',{'budget'}),('Inspiron 5000 / 7000',{'mainstream'}),('Inspiron 2-in-1',{'convertible'}),('Vostro',{'budget','business'}),('Latitude',{'business'}),('XPS',{'premium','thin','oled'}),('G15 / G16',{'gaming'}),('Alienware',{'gaming','premium'}),('Precision',{'workstation','business'})]},
 'asus': {'kw':'Asus Laptop','short':'Asus','dev':'Asus laptop','tool':'MyASUS hardware diagnosis',
   'series':[('VivoBook',{'mainstream'}),('VivoBook Flip',{'convertible'}),('ZenBook',{'premium','thin','oled'}),('TUF Gaming',{'gaming'}),('ROG Strix / Zephyrus',{'gaming','premium'}),('ExpertBook',{'business','thin'})]},
 'acer': {'kw':'Acer Laptop','short':'Acer','dev':'Acer laptop','tool':'the BIOS and Acer Care Center',
   'series':[('Aspire 3',{'budget'}),('Aspire 5 / 7',{'mainstream'}),('Swift',{'thin','premium'}),('Spin',{'convertible'}),('Nitro',{'gaming'}),('Predator Helios',{'gaming','premium'}),('Extensa / TravelMate',{'business'})]},
 'apple':{'kw':'MacBook','short':'MacBook','dev':'MacBook','tool':'Apple Diagnostics (hold D at startup)',
   'series':[('MacBook Air (Intel, 2018-2020)',{'intel_mac','thin'}),('MacBook Air (M1, M2, M3)',{'apple_silicon','thin','fanless'}),('MacBook Pro 13" (2016-2022)',{'intel_mac','premium'}),('MacBook Pro 14" / 16" (M-series)',{'apple_silicon','premium'}),('MacBook Pro 15" (2012-2019)',{'intel_mac','premium','older_mac'})]},
 'microsoft':{'kw':'Surface','short':'Surface','dev':'Surface','tool':'the Surface diagnostic toolkit and UEFI',
   'series':[('Surface Pro',{'tablet'}),('Surface Go',{'tablet','fanless','budget'}),('Surface Laptop',{'thin','premium','surface_laptop'}),('Surface Laptop Go',{'budget','surface_laptop'}),('Surface Book',{'detachable','premium'})]},
 'msi':  {'kw':'MSI Laptop','short':'MSI','dev':'MSI laptop','tool':'temperature, GPU load and power-delivery testing',
   'series':[('Modern',{'thin','budget'}),('Prestige',{'thin','premium'}),('GF63 Thin',{'gaming','budget'}),('Katana / Sword',{'gaming'}),('Stealth',{'gaming','thin','premium'}),('Raider / Titan',{'gaming','premium'}),('Creator',{'workstation','premium'})]},
}

P = {
 'laptop-battery':{'kw':'Battery Replacement','noun':'battery','phys':True},
 'laptop-screen':{'kw':'Screen Replacement','noun':'screen','phys':True},
 'laptop-keyboard':{'kw':'Keyboard Replacement','noun':'keyboard','phys':True},
 'laptop-motherboard':{'kw':'Motherboard Repair','noun':'motherboard','phys':False},
 'laptop-fan':{'kw':'Fan Replacement','noun':'cooling fan','phys':True},
 'laptop-hinge':{'kw':'Hinge Repair','noun':'hinge','phys':True},
 'laptop-body':{'kw':'Body Replacement','noun':'body panel','phys':True},
 'laptop-speaker':{'kw':'Speaker Replacement','noun':'speaker','phys':True},
 'laptop-hard-drive':{'kw':'SSD & Hard Drive Replacement','noun':'SSD or hard drive','phys':False},
 'laptop-hardware-repair-diagnostics':{'kw':'Hardware Diagnosis','noun':'hardware','phys':False},
 'laptop-touchpad':{'kw':'Touchpad Replacement','noun':'touchpad','phys':True},
 'laptop-power-button-jack-ic':{'kw':'Charging Port & Power Repair','noun':'charging port','phys':True},
 'laptop-headphone-jack':{'kw':'Headphone Jack Repair','noun':'headphone jack','phys':True},
 'laptop-upgrade':{'kw':'RAM & SSD Upgrade','noun':'RAM and SSD','phys':False},
}

def has(t,*k): return any(x in t for x in k)

def series_line(part, t):
    if part=='laptop-battery':
        if has(t,'tablet','detachable'): return 'the battery sits behind the bonded screen, so the display is lifted off first and refitted with new adhesive'
        if has(t,'apple_silicon','intel_mac'): return 'the battery is glued to the top case; we remove it safely and fit a new pack with fresh adhesive strips'
        if 'gaming' in t: return 'a high-capacity battery that wears faster when the laptop is gamed on while plugged in'
        if 'business' in t: return 'a long-life battery built for all-day use; a new one restores full working-day backup'
        if 'convertible' in t: return 'a thin battery under the keyboard deck, reached by opening the bottom case'
        if has(t,'thin','premium'): return 'a slim battery fixed under the palm rest, replaced with care around the thin chassis'
        return 'an internal battery behind the bottom panel, which makes it a quick replacement'
    if part=='laptop-screen':
        if has(t,'tablet','detachable'): return 'a touchscreen bonded to the frame, replaced with controlled heat and new adhesive'
        if has(t,'apple_silicon','intel_mac'): return 'a Retina display assembly matched by the A-number on the bottom case'
        if 'convertible' in t: return 'a touch display (panel plus digitizer) built for 360-degree use'
        if 'gaming' in t: return 'a high refresh rate panel (120 Hz to 240 Hz), matched so games stay smooth'
        if 'oled' in t: return 'OLED and high-resolution panel options, replaced with the exact panel type'
        if 'business' in t: return 'an anti-glare FHD panel, with privacy-screen versions on some models'
        if 'workstation' in t: return 'a colour-accurate FHD or 4K panel, matched to the original specification'
        return 'an HD or FHD panel, matched to the size and connector'
    if part=='laptop-keyboard':
        if 'tablet' in t: return 'the detachable Type Cover, replaced as one unit with its touchpad'
        if has(t,'apple_silicon','intel_mac'): return 'a keyboard built into the top case (butterfly on 2016-2019 models, Magic Keyboard after)'
        if 'gaming' in t: return 'an RGB or zone-backlit gaming keyboard, matched to your backlight type'
        if 'business' in t: return 'a spill-resistant keyboard, on many models a separate part screwed to the chassis'
        return 'a keyboard riveted into the palm rest, replaced together with the top case'
    if part=='laptop-motherboard':
        if has(t,'apple_silicon','intel_mac'): return 'a logic board with soldered RAM and storage, so chip-level repair is usually the best option'
        if has(t,'tablet','detachable'): return 'a compact board with soldered RAM, repaired at chip level where possible'
        if 'gaming' in t: return 'a board with a dedicated GPU, where overheated graphics chips and power circuits are the usual faults'
        if 'workstation' in t: return 'a board with a professional GPU, where heat and power faults are diagnosed at component level'
        if 'business' in t: return 'a business-grade board where liquid damage and charging-circuit faults are the typical repairs'
        return 'a board where power IC failures and liquid damage are the most common faults'
    if part=='laptop-fan':
        if 'fanless' in t: return 'a fanless design, so overheating points to a thermal or board fault, which we diagnose'
        if 'gaming' in t: return 'dual fans and heat pipes; cleaning, new thermal paste and pads bring back full gaming performance'
        if 'workstation' in t: return 'heavy-duty cooling for the CPU and professional GPU, which needs regular servicing'
        if has(t,'apple_silicon','intel_mac'): return 'a slim fan that collects dust and gets loud; cleaning or a new fan fixes it'
        if has(t,'thin','premium'): return 'a single slim fan that clogs with dust and runs loud under load'
        return 'a single fan and heatsink, where cleaning or a new fan cures most heat and noise problems'
    if part=='laptop-hinge':
        if 'tablet' in t: return 'a kickstand hinge that loosens and stops holding its angle'
        if 'detachable' in t: return 'a fulcrum hinge and the release mechanism between screen and base'
        if 'convertible' in t: return '360-degree hinges under constant stress from flipping between modes'
        if has(t,'apple_silicon','intel_mac'): return 'a display clutch hinge that is part of the display assembly'
        if 'gaming' in t: return 'strong hinges carrying a heavy lid, whose mounts crack with use'
        return 'hinges whose plastic mounts crack when the hinge stiffens'
    if part=='laptop-body':
        if has(t,'apple_silicon','intel_mac'): return 'an aluminium unibody; dented top or bottom cases are replaced to match the colour'
        if has(t,'tablet','detachable'): return 'a magnesium casing and kickstand that bend or dent after drops'
        if 'gaming' in t: return 'a vented gaming chassis where cracked vents and hinge covers are replaced'
        if 'business' in t: return 'a durable chassis where worn palm rests and bottom covers are replaced'
        if has(t,'premium','thin'): return 'an aluminium or magnesium chassis, with dented panels replaced in the matching finish'
        return 'a plastic display cover, bezel and bottom case replaced in the matching colour'
    if part=='laptop-speaker':
        if has(t,'apple_silicon','intel_mac'): return 'speaker units on either side of the keyboard, replaced as left and right units'
        if has(t,'tablet','detachable'): return 'speakers built into the edge of the display'
        if 'gaming' in t: return 'tuned front or bottom-firing speakers, replaced as a matched pair'
        return 'speakers under the palm rest or along the base'
    if part=='laptop-hard-drive':
        if 'apple_silicon' in t: return 'storage soldered to the logic board; drive faults are diagnosed at board level'
        if 'older_mac' in t: return 'a removable SSD or hard drive on 2012-2015 models, so an SSD upgrade is possible'
        if 'intel_mac' in t: return 'soldered storage on most models from 2016, while 2013-2015 models take a removable SSD'
        if 'surface_laptop' in t or 'tablet' in t:
            return 'a removable M.2 2230 SSD on newer models, with soldered storage on older ones'
        if 'detachable' in t: return 'soldered or M.2 storage depending on the generation'
        if 'gaming' in t: return 'two M.2 slots on most models, so a second SSD can be added'
        return 'an M.2 SSD slot, plus a 2.5 inch bay on some models'
    if part=='laptop-hardware-repair-diagnostics':
        if 'gaming' in t: return 'CPU and GPU load tests to catch heat and power faults'
        if 'workstation' in t: return 'stress tests under professional workloads'
        if has(t,'tablet','detachable'): return 'touch, pen, camera and kickstand checks as well as the board'
        if has(t,'apple_silicon','intel_mac'): return 'logic board, display and battery tests'
        if 'business' in t: return 'port, docking and BIOS log checks'
        return 'power, memory, storage and display tests'
    if part=='laptop-touchpad':
        if has(t,'apple_silicon','intel_mac'): return 'a Force Touch trackpad, which a swollen battery often stops from clicking'
        if 'tablet' in t: return 'a touchpad that is part of the Type Cover'
        if 'gaming' in t: return 'a large touchpad where the connecting cable is the usual fault'
        return 'a clickpad that a swollen battery can push up from below'
    if part=='laptop-power-button-jack-ic':
        if 'apple_silicon' in t: return 'USB-C or MagSafe 3 charging, where the port board or charging IC is the usual fault'
        if 'intel_mac' in t: return 'MagSafe 2 or USB-C charging, with port and charging IC repairs'
        if has(t,'tablet','detachable','surface_laptop'): return 'the Surface Connect port and USB-C, where port damage stops charging'
        if 'gaming' in t: return 'a high-wattage barrel charger (150 W to 280 W) whose DC jack wears with use'
        if 'business' in t: return 'USB-C charging on newer models and barrel chargers on older ones'
        return 'a barrel or USB-C charging port, repaired or replaced'
    if part=='laptop-headphone-jack':
        if has(t,'apple_silicon','intel_mac'): return 'a headphone jack on a small audio board'
        if has(t,'tablet','detachable'): return 'a jack on the main board'
        if 'gaming' in t: return 'separate headphone and microphone jacks on some models'
        return 'a combo 3.5 mm jack on the board or a small IO board'
    if part=='laptop-upgrade':
        if 'apple_silicon' in t: return 'soldered RAM and storage, so no upgrade is possible; we advise the right spec instead'
        if 'older_mac' in t: return 'upgradeable RAM on 2012 models and a removable SSD on 2012-2015 models'
        if 'intel_mac' in t: return 'soldered RAM and storage on most models from 2016'
        if 'tablet' in t or 'surface_laptop' in t: return 'soldered RAM, with an SSD upgrade on newer models'
        if 'gaming' in t: return 'two RAM slots and two M.2 slots on most models'
        if 'business' in t or 'workstation' in t: return 'SO-DIMM RAM and an M.2 slot on most models'
        if has(t,'thin','premium','oled'): return 'soldered RAM on most models, with an upgradeable SSD'
        return 'one RAM slot and an M.2 slot on most models'
    return ''

SYM = {
 'laptop-battery':['drains in under an hour or the percentage jumps','shuts down without warning off the charger','shows "Plugged in, not charging" or "Service Recommended"','has a bulging case or a lifted touchpad (a swollen battery: stop using it)'],
 'laptop-screen':['has a cracked or shattered display','shows lines, flicker, patches or dead pixels','goes black while still running (an external monitor works)','has a dim display or touch that stopped working'],
 'laptop-keyboard':['has keys that do not type or type the wrong character','has sticky keys after a spill','has a backlight that no longer works','is missing keys or key caps'],
 'laptop-motherboard':['does not power on or shows no display','will not charge even with a good charger','stopped working after liquid damage','has dead USB ports, Wi-Fi or audio'],
 'laptop-fan':['is loud, grinding or clicking','runs very hot and slows down','shuts down while gaming or under load','has a fan that does not spin'],
 'laptop-hinge':['has a loose or wobbly screen','has a stiff or creaking hinge','is cracking or separating near the hinge','has a display that flickers when the lid moves'],
 'laptop-body':['has a cracked back cover, bezel or palm rest','has a cracked bottom case or missing feet','is lifting near the hinges','is dented after a drop'],
 'laptop-speaker':['has no sound from the speakers (headphones work)','crackles, buzzes or distorts','plays from one side only','lost volume after liquid damage'],
 'laptop-hard-drive':['is slow to start and open files','shows "no bootable device" or disk errors','has missing files or an undetected drive','needs more storage or a faster SSD'],
 'laptop-hardware-repair-diagnostics':['will not start, beeps or shows error lights','restarts, freezes or shows blue screens','has a fault you cannot pin down','needs a second opinion before a costly repair'],
 'laptop-touchpad':['has a cursor that freezes or jumps','will not click or the touchpad is raised','has gestures that stopped working','has a cracked or loose touchpad'],
 'laptop-power-button-jack-ic':['charges only at an angle or not at all','has a loose or broken charging port','has a power button that does not respond','died after a power surge'],
 'laptop-headphone-jack':['gives no sound through headphones','plays in one ear only or crackles','does not detect headphones','has a loose 3.5 mm jack'],
 'laptop-upgrade':['slows down with many tabs or apps open','takes minutes to start Windows','has run out of storage','needs more power for work, study or games'],
}
STEPS = {
 'laptop-battery':['Check battery health and charging current, so we know the battery (not the charger or charging circuit) is the fault.','Fit a battery matched to your model, voltage and connector.','Run a charge and discharge test and calibrate the battery reading.'],
 'laptop-screen':['Confirm whether the panel, display cable or graphics board is at fault.','Fit the panel or display assembly matching size, resolution, connector and refresh rate.','Test brightness, colour, dead pixels and touch where fitted.'],
 'laptop-keyboard':['Test every key and the keyboard cable.','Fit the keyboard with the right layout and backlight, or the full top case where the keyboard is built in.','Test all keys, the backlight and the touchpad.'],
 'laptop-motherboard':['Diagnose the board at component level to find the failed circuit or chip.','Repair at chip level where possible, which costs less than a new board, or fit a matching board.','Stress-test power, charging, display and ports.'],
 'laptop-fan':['Measure fan speed and temperatures under load.','Clean or replace the fan, clean the heatsink and replace thermal paste or pads.','Load-test to confirm temperatures and noise are back to normal.'],
 'laptop-hinge':['Check the hinges, hinge mounts and display cable.','Replace the hinges and repair broken mounts or replace the cover.','Test opening angle, tension and the display.'],
 'laptop-body':['Identify every damaged panel: back cover, bezel, palm rest or bottom case.','Fit panels matched to your model and colour.','Check hinges, keyboard, touchpad and ports after reassembly.'],
 'laptop-speaker':['Test the audio output, speaker cable and audio circuit.','Fit the speaker set matched to your model.','Test left and right channels at full volume.'],
 'laptop-hard-drive':['Check drive health and the slot type (2.5 inch SATA or M.2 SATA / NVMe).','Fit the new SSD or drive; data copy and Windows installation on request.','Test speed, health and boot.'],
 'laptop-hardware-repair-diagnostics':['Run hardware diagnostics and bench tests on power, memory, storage, display and ports.','Give you a clear report of the faulty part and the repair price.','Start no repair without your approval.'],
 'laptop-touchpad':['Check drivers, the touchpad cable and the battery underneath.','Replace the touchpad, its cable or a swollen battery as needed.','Test clicking, tracking and gestures.'],
 'laptop-power-button-jack-ic':['Test the charger, charging port and power circuit.','Replace the DC jack or USB-C port, the power button board or the failed charging IC.','Test charging and power-on.'],
 'laptop-headphone-jack':['Test the jack, audio board and drivers.','Replace the jack or audio board, or resolder the jack on the motherboard.','Test audio output and the microphone.'],
 'laptop-upgrade':['Check what your model supports: free RAM slots, maximum RAM and SSD slot type.','Fit RAM and/or an SSD and copy your data across if needed.','Test memory, storage speed and boot.'],
}
PRICE = {
 'laptop-battery':['original or compatible battery','capacity (cell count and Wh)','how the battery is fixed (screws or adhesive)'],
 'laptop-screen':['screen size and resolution','touch or non-touch','panel only or full display assembly'],
 'laptop-keyboard':['separate keyboard or keyboard built into the top case','backlit or non-backlit','layout (US or UK)'],
 'laptop-motherboard':['chip-level repair or a replacement board','extent of liquid or short-circuit damage','processor and graphics on the board'],
 'laptop-fan':['cleaning only or a new fan','single or dual fans','thermal paste or pad replacement'],
 'laptop-hinge':['hinge only or hinge plus cover','damage to the hinge mounts','display cable damage'],
 'laptop-body':['which panel is damaged','colour and finish','aluminium or plastic case'],
 'laptop-speaker':['speaker set for your model','audio circuit damage','how much of the laptop must be opened'],
 'laptop-hard-drive':['SSD or hard drive','capacity (256 GB to 2 TB)','data copy or recovery'],
 'laptop-hardware-repair-diagnostics':['depth of testing needed','whether the laptop powers on','liquid or physical damage'],
 'laptop-touchpad':['touchpad or cable','touchpad built into the top case','a swollen battery found underneath'],
 'laptop-power-button-jack-ic':['DC jack or USB-C port','port on a cable or soldered to the board','charging IC or power circuit work'],
 'laptop-headphone-jack':['jack on an audio board or on the motherboard','audio circuit damage','combo jack with microphone'],
 'laptop-upgrade':['amount of RAM (8 GB to 32 GB)','SSD capacity and type','data copy to the new SSD'],
}

def esc(s): return html.escape(s, quote=False)

def title_and_kw(b, p):
    kw = f"{B[b]['kw']} {P[p]['kw']} Cost"
    t = f"{kw} in India | NSS"
    if len(t) > 60: t = f"{kw} | NSS"
    if len(t) > 60: t = kw
    focus = f"{B[b]['kw'].lower()} {P[p]['kw'].lower().replace(' & ',' ')} cost"
    return t, focus

def build(b, p):
    br=B[b]; pa=P[p]; note=NOTES[b][p]
    head = f"{br['kw']} {pa['kw']} Cost in India"
    srv = f"{br['kw']} {pa['kw'].lower()}"
    srv = re.sub(r'\bssd\b','SSD',srv); srv=re.sub(r'\bram\b','RAM',srv)
    srv = srv.replace(' Laptop ',' laptop ')
    syms = SYM[p][:]
    if b!='apple': syms=[x.replace('"Service Recommended"','"Consider replacing your battery"') for x in syms]
    steps = STEPS[p][:]
    price = PRICE[p][:]
    if b=='apple':
        syms=[s.replace(' or touch that stopped working','') for s in syms]
        steps=[s.replace(', dead pixels and touch where fitted',' and dead pixels').replace(' and touch where fitted','').replace('DC jack or USB-C port','MagSafe or USB-C port board') for s in steps]
        price=[x for x in price if x not in ('touch or non-touch','backlit or non-backlit','layout (US or UK)')] or price
        price=[x.replace('DC jack or USB-C port','MagSafe or USB-C port board') for x in price]
    if b=='microsoft':
        steps=[s.replace('DC jack or USB-C port','Surface Connect or USB-C port') for s in steps]
        price=[x.replace('DC jack or USB-C port','Surface Connect or USB-C port') for x in price]
    h=[]
    h.append(f"<h2>{esc(head)}</h2>")
    h.append(f"<p>{esc(srv)} at NSS starts at [nss_price]. {esc(note)} Our technicians check your {esc(br['dev'])} first and confirm the exact price before any work begins.</p>")
    h.append(f"<h3>When your {esc(br['dev'])} needs {esc(pa['noun'])} repair</h3>")
    h.append("<p>Book a check if your "+esc(br['dev'])+":</p><ul>"+''.join(f"<li>{esc(s)}</li>" for s in syms)+"</ul>")
    h.append(f"<h3>{esc(br['short'])} {esc(pa['noun'])} by model series</h3>")
    groups=[]
    for n,t in br['series']:
        line=series_line(p,t)
        for g in groups:
            if g[1]==line: g[0].append(n); break
        else: groups.append([[n],line])
    h.append("<p>Every "+esc(br['short'])+" range is built differently, which changes how the "+esc(pa['noun'])+" is repaired and what it costs:</p><ul>"+''.join(f"<li><strong>{esc(', '.join(g[0]))}:</strong> {esc(g[1])}.</li>" for g in groups)+"</ul>")
    h.append(f"<h3>What decides the {esc(br['short'])} {esc(pa['noun'])} price</h3>")
    h.append("<p>The starting price is [nss_price]. The final price depends on:</p><ul>"+''.join(f"<li>{esc(x[0].upper()+x[1:])}</li>" for x in price)+f"<li>Your exact {esc(br['short'])} model and part availability</li></ul>")
    h.append(f"<h3>How NSS repairs your {esc(br['dev'])}</h3>")
    s0 = steps[0].rstrip('.') + f", using {br['tool']} alongside our bench tests."
    h.append("<ol>"+''.join(f"<li>{esc(x)}</li>" for x in [s0]+steps[1:])+"</ol>")
    if pa['phys']:
        h.append(f"<h3>Original or compatible {esc(br['short'])} {esc(pa['noun'])}?</h3>")
        h.append(f"<p>We fit original {esc(br['short'])} parts or high-quality compatible parts made to the same specification, and tell you which options exist for your model and the warranty on each before you choose.</p>")
    h.append(f"<h3>{esc(srv)} near you</h3>")
    h.append("<p>Walk in at an NSS service centre in Delhi, Gurugram, Noida, Mumbai (Dadar), Thane, Navi Mumbai, Pune, Vadodara or Indore, or book doorstep pickup. Send your "+esc(br['dev'])+" model number on WhatsApp at +91 97113 08884 for the exact price and warranty.</p>")
    desc='\n'.join(h)
    short=f"{srv} from [nss_price]. {note.split(';')[0].split(', so')[0].split(', while')[0].split(', and')[0].rstrip('.')}. Price confirmed after a check, with doorstep pickup or walk-in at 9 NSS centres."
    title, focus = title_and_kw(b,p)
    return desc, short, title, focus

if __name__=='__main__':
    rows=[l.split('|') for l in open('rows_all.txt').read().split()]
    out=[]
    for i,b,p in rows:
        d,s,t,f=build(b,p)
        out.append({'id':int(i),'brand':b,'part':p,'description':d,'short_description':s,'title':t,'focus':f})
    json.dump(out,open('out2.json','w'),ensure_ascii=False,indent=1)
    print(len(out))
