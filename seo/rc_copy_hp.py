# Hand-written copy for HP repair-cost products.
# Each entry: intro, found (what technicians usually find), tip (before you book).
COPY = {
'laptop-battery': dict(
 intro="An HP laptop that dies twenty minutes after you unplug it, or only stays on with the charger connected, almost always needs a new battery. We replace batteries across the Pavilion, 14s/15s, Victus, Envy and EliteBook ranges.",
 found="Most batteries we replace come from laptops that have spent two or three years on the charger all day. The cells lose capacity and Windows starts showing a low health figure. Swollen batteries are less common, but they lift the touchpad or bottom cover and must be replaced straight away.",
 tip="Run powercfg /batteryreport in Command Prompt before you visit. The design capacity against full charge capacity figure tells us how worn your battery is."),
'laptop-keyboard': dict(
 intro="Dead keys, keys that repeat, or a keyboard that stopped working after tea or water was spilled on it are the main reasons HP owners book this repair. On most Pavilion and 14s/15s models the keyboard is fixed into the palm rest, so we replace the whole top case and you get a fresh palm rest as well.",
 found="Spills cause most of the HP keyboard jobs we see. Liquid runs under the keys, corrodes the membrane and often reaches the board below. We check the motherboard for liquid traces at the same time, so a hidden problem is not left behind.",
 tip="If you spilled something, switch the laptop off, unplug it and do not try to dry it with a hair dryer. Bring it in as soon as you can."),
'laptop-screen': dict(
 intro="A cracked HP screen, lines across the display, or a picture that only appears on an external monitor are fixed with a screen replacement. We stock and source 14, 15.6 and 16 inch panels for Pavilion, 14s/15s, Victus, Envy and ProBook models.",
 found="Cracks from pressure on a closed lid are the most common HP screen damage, often from a charger or earphones left on the keyboard. Flicker and lines that change when you move the lid usually point to the display cable, which costs less than a new panel.",
 tip="Note whether your screen is touch or non-touch and whether it is HD or FHD. The model number on the bottom sticker lets us match the exact panel."),
'laptop-motherboard': dict(
 intro="When an HP laptop shows no power, no display or no charging after a spill or a power surge, the motherboard is usually the fault. We repair HP boards at chip level, replacing the failed power IC, charging circuit or component instead of the whole board where that is possible.",
 found="Burnt charging ICs from cheap chargers, liquid damage around the keyboard area and shorted power rails are the faults we see most on HP boards. A chip-level repair usually costs far less than a new board and keeps the original processor and RAM.",
 tip="Do not keep pressing the power button on a laptop that will not start after liquid damage. Repeated power attempts can spread the short."),
'laptop-fan': dict(
 intro="A loud HP fan, a laptop that throttles in games or video calls, or one that shuts down when it gets hot needs a fan service. Victus and Omen gaming models need it most, but Pavilion and 15s laptops also clog up in dusty rooms.",
 found="Most HP fans we open are not broken, just packed with dust and lint that block the heatsink. Cleaning, new thermal paste and sometimes new thermal pads bring temperatures back down. A fan that grinds or wobbles is replaced.",
 tip="Use the laptop on a hard, flat surface. Beds and cushions block the air intake and are a major cause of overheating."),
'laptop-hinge': dict(
 intro="A wobbly HP screen, a hinge that creaks, or a lid that has started to split near the corner needs a hinge repair before the damage spreads. Pavilion, 15s and Pavilion x360 models are the ones we repair most often.",
 found="On many HP laptops the hinge stiffens with age and, instead of turning, pulls its screw mounts out of the plastic cover. We replace the hinges and repair or replace the cracked cover so the new hinges have a solid base.",
 tip="Open and close the lid from the centre of the top edge, not one corner. It spreads the force across both hinges."),
'laptop-body': dict(
 intro="Cracked display covers, broken bezels, a split palm rest or a damaged bottom case on an HP laptop can all be replaced with panels matched to your model and colour. We fit body parts for Pavilion, 15s, Victus and Envy models.",
 found="Hinge damage causes most of the HP body repairs we do. The hinge mount breaks, the cover cracks around it and the bezel lifts. Drops are the next most common cause and usually damage the corners of the bottom case.",
 tip="Tell us the exact colour of your laptop (for example Natural Silver or Mineral Silver). HP uses several shades within the same series."),
'laptop-speaker': dict(
 intro="No sound, crackling at higher volume or audio from only one side of your HP laptop is fixed by repairing or replacing the speakers. Many Pavilion, Envy and Spectre models use Bang & Olufsen tuned speakers, which we replace with matching units.",
 found="Speaker cones damaged by playing music at full volume for long periods, and speaker cables pinched during earlier repairs, are the usual HP speaker faults. If headphones also have no sound, the fault is in the audio circuit, which we test first.",
 tip="Check the HP Audio Control or Bang & Olufsen app settings and try headphones before booking. It tells us whether the speakers or the audio circuit is at fault."),
'laptop-hard-drive': dict(
 intro="A slow HP laptop that takes minutes to start, a drive that clicks, or a \"no bootable device\" message are fixed by replacing the drive. Swapping an old hard drive for an SSD is the most popular upgrade we do on Pavilion and 15s models.",
 found="Older HP laptops still running a 2.5 inch hard drive are the biggest group. Moving them to an SSD typically makes Windows start several times faster. Newer models already use M.2 NVMe SSDs, which we replace when they fail or need more space.",
 tip="Back up your files if the laptop still starts. If it does not, ask us about copying your data across to the new drive."),
'laptop-hardware-repair-diagnostics': dict(
 intro="If your HP laptop has a fault you cannot pin down, such as random restarts, error beeps, a blinking caps lock light or a blue screen, a hardware diagnosis finds the cause before you spend on parts. We test with HP's own diagnostics and our bench equipment.",
 found="Blinking caps lock or num lock lights on HP laptops are error codes, and the pattern points to memory, processor, display or BIOS faults. Combined with HP PC Hardware Diagnostics (press F2 at startup), it lets us tell you the exact fault and the repair price.",
 tip="Count the blinks of the caps lock light and note any error message or code on the screen. It speeds up the diagnosis."),
'laptop-touchpad': dict(
 intro="An HP touchpad that will not click, a cursor that jumps, or gestures that stopped working can be repaired. On Pavilion and 15s models we always check the battery too, because a swollen battery often pushes the touchpad up from below.",
 found="Many HP touchpad problems we see turn out to be a swelling battery, not the touchpad itself. The rest are worn click mechanisms, a loose ribbon cable or a driver problem that we can fix without parts.",
 tip="If the touchpad looks raised or the bottom case bulges, stop using the laptop and bring it in. A swollen battery is a safety risk."),
'laptop-power-button-jack-ic': dict(
 intro="An HP laptop that charges only when the cable is held at an angle, will not turn on, or stopped charging after a power cut needs a charging port, power button or charging IC repair. We repair barrel-pin and USB-C HP models.",
 found="Worn DC jacks on the 15-da, 15s and Pavilion series are the most common job. Repeated plugging loosens the jack and charging becomes unreliable. Laptops that died after a power surge usually have a failed charging IC on the board, which we replace at chip level.",
 tip="Try another original HP charger if you have one. If the laptop charges with it, the problem is the charger, not the laptop."),
'laptop-headphone-jack': dict(
 intro="If headphones give no sound, crackle or are not detected on your HP laptop, the 3.5 mm combo jack or its audio board needs repair. On some models the jack sits on a small daughter board, which makes the repair quicker.",
 found="Headphone plugs pulled out at an angle bend the contacts inside the jack and can crack its solder joints. We resolder or replace the jack and test both audio output and the microphone.",
 tip="Test with a second pair of headphones first. A damaged headphone plug causes the same symptoms."),
'laptop-upgrade': dict(
 intro="Adding RAM or an SSD is the most cost-effective way to speed up an older HP laptop. Many Pavilion, 14s/15s and Victus models have a free RAM slot or a spare M.2 slot, while slim Spectre and some Envy models have soldered RAM and can only take a bigger SSD.",
 found="Most HP laptops we upgrade came with 8 GB of RAM and either a hard drive or a small SSD. Moving to 16 GB of RAM and a larger SSD makes multitasking and start-up noticeably faster. We check your exact model's supported RAM before quoting.",
 tip="Tell us what you use the laptop for (office work, design, gaming). It decides how much RAM and storage are worth fitting."),
}
