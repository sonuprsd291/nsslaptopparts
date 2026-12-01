COPY = {
'laptop-battery': dict(
 intro="A Surface that drains fast, shuts down early or will not charge past a certain percentage needs a battery check. We replace batteries in Surface Pro, Surface Laptop, Surface Go and Surface Book models.",
 found="Surface batteries are glued in. On Surface Pro and Surface Go the battery sits behind the bonded screen, so the display has to be removed safely first. On Surface Laptop 3 and later the bottom of the keyboard deck comes off, which makes the job simpler than on the glued Alcantara Surface Laptop 1 and 2.",
 tip="Run powercfg /batteryreport in Command Prompt and note the full charge capacity. It shows how much battery life your Surface has lost."),
'laptop-keyboard': dict(
 intro="Keyboard problems on a Surface depend on the model. Surface Pro and Surface Go use a detachable Type Cover, while Surface Laptop and Surface Book have the keyboard built into the body.",
 found="On Surface Pro and Go, a keyboard that stops responding is often a dirty or worn magnetic connector, not a broken keyboard. Cleaning the contacts fixes many, and a new Type Cover fixes the rest. On Surface Laptop the keyboard is part of the top deck, so a spill or dead keys mean a keyboard deck replacement.",
 tip="On a Surface Pro or Go, detach the Type Cover, clean both sets of gold connector pins with a dry cloth and reattach it before booking."),
'laptop-screen': dict(
 intro="A cracked Surface screen, touch that has stopped working, or a display that flickers needs a screen replacement. Surface displays are touch panels bonded to the glass, so the glass, display and touch layer are replaced together.",
 found="Surface Pro screens crack most often from drops onto a corner with the kickstand open. Removing a Surface Pro display takes careful heat and tools because it is glued to the body. Flickering on some Surface Pro 4 units is a known display fault that also needs a new panel.",
 tip="Check whether the pen still works on the screen. It helps us tell a touch layer fault from a cracked panel."),
'laptop-motherboard': dict(
 intro="A Surface that will not start, shows only the Surface logo, or stopped working after a spill may have a motherboard fault. We repair Surface boards at component level where possible instead of replacing the whole board.",
 found="Power circuit failures and liquid damage are the most common Surface board faults we see. Because the processor, RAM and on many models the storage are soldered to the board, component-level repair is usually the most affordable way to bring a Surface back.",
 tip="Try a two-button shutdown first: hold the power and volume-up buttons for about 15 seconds, then start normally. Tell us whether it made any difference."),
'laptop-fan': dict(
 intro="A Surface that runs hot, throttles or has a loud fan needs a cooling service. Fanless models such as Surface Go and the Core m3 Surface Pro have no fan, so heat on those is diagnosed differently.",
 found="Surface Pro i5 and i7 models and Surface Laptop models have a small fan that collects dust over time, which reduces airflow and makes the device throttle. We clean the fan and heatsink, replace the thermal paste and fit a new fan if it is noisy.",
 tip="Avoid using a Surface Pro flat on a bed or blanket. Its vents run around the edges of the display."),
'laptop-hinge': dict(
 intro="A Surface Pro kickstand that no longer holds its angle, or a Surface Book whose screen wobbles on its hinge, needs hinge repair. We repair kickstand hinges and Surface Book hinge mechanisms.",
 found="On Surface Pro, the kickstand hinges loosen after years of use or snap after a fall with the stand open. We replace the kickstand hinges or the full kickstand. On Surface Book the larger fulcrum hinge also carries the screen connection, so it is tested carefully after repair.",
 tip="Close the kickstand before picking up a Surface Pro. Lifting it with the stand open strains the hinges."),
'laptop-body': dict(
 intro="A bent Surface kickstand, dented corners, a cracked back cover or damaged Alcantara on a Surface Laptop can be replaced with parts matched to your model and colour.",
 found="Drops cause most Surface body damage, usually bending a corner of the magnesium body or the kickstand. On Surface Laptop 1 and 2, stained or worn Alcantara fabric is also a common reason to replace the keyboard deck.",
 tip="Note your exact model (for example Surface Pro 7 or Surface Laptop 4) and colour. Panels differ between generations."),
'laptop-speaker': dict(
 intro="Quiet, crackling or missing sound from Surface speakers is fixed by replacing the speakers. On Surface Pro the speakers sit behind the display edges, so the screen has to come off to reach them.",
 found="Speaker faults on Surface devices are often caused by liquid or a damaged speaker cable after an earlier screen repair. We test with headphones and Bluetooth audio first, so we know whether the speakers or the audio circuit need repair.",
 tip="Check the volume in Windows and in the app you use, and test with headphones before booking."),
'laptop-hard-drive': dict(
 intro="A Surface that is slow, cannot update or is out of space may need an SSD replacement or a larger drive. Whether that is possible depends on the model.",
 found="Surface Pro 7+, Surface Pro 8 and later, and Surface Laptop 3 and later have a removable M.2 2230 SSD that can be replaced or upgraded. Earlier Surface Pro and Surface Laptop models have storage soldered to the board, where a storage fault is a board repair. We confirm which applies to your Surface before quoting.",
 tip="Back up to OneDrive or an external drive if your Surface still starts, and tell us if you need data copied to the new SSD."),
'laptop-hardware-repair-diagnostics': dict(
 intro="If your Surface restarts by itself, will not get past the logo, or has an unclear fault, a hardware diagnosis finds the cause first. We test with the Surface UEFI, the Surface Diagnostic Toolkit and our bench equipment.",
 found="Many Surface faults that look like software problems turn out to be battery, heat or charging faults. The Surface UEFI (hold volume up while pressing power) shows whether the hardware is detected, which helps us separate hardware from Windows problems.",
 tip="Note whether the Surface shows the logo, a UEFI screen or nothing at all, and whether the charger light comes on."),
'laptop-touchpad': dict(
 intro="A Surface touchpad that will not click or track properly can be repaired. On Surface Pro and Go the touchpad is part of the Type Cover, while on Surface Laptop it is built into the keyboard deck.",
 found="On a Surface Pro or Go, touchpad problems are usually fixed by cleaning the Type Cover connector or replacing the Type Cover. On Surface Laptop, a touchpad that has lifted or stopped clicking needs the battery checked as well as the touchpad.",
 tip="Try a different Type Cover if you can borrow one. If the touchpad works, the fault is in the cover, not the Surface."),
'laptop-power-button-jack-ic': dict(
 intro="A Surface that will not charge, shows a flashing charger light, or does not respond to the power button needs a charging port or power circuit repair. We repair the Surface Connect port, USB-C ports and the power button.",
 found="Worn Surface Connect ports and damaged chargers are the most common charging faults. A flashing light on the Surface Connect plug usually points to the charger or its cable. We test with a known-good Surface charger first, then repair the port or the charging circuit on the board.",
 tip="Check the light on the Surface Connect plug. Steady on means the charger is working; flashing or off points to the charger or port."),
'laptop-headphone-jack': dict(
 intro="If headphones are not detected or sound crackles on your Surface, the headphone jack needs repair. Surface Pro 7 and earlier, Surface Go and Surface Laptop models have a 3.5 mm jack; Surface Pro 8 and later do not.",
 found="Bent jack contacts from plugs pulled at an angle and lint inside the jack cause most Surface headphone faults. On Surface Pro the jack is reached by removing the display, so we test the rest of the device at the same time.",
 tip="Test with a second pair of wired headphones. Damaged headphone plugs cause the same symptoms."),
'laptop-upgrade': dict(
 intro="On every Surface model the RAM is soldered to the board, so it cannot be upgraded. The upgrade that is possible is a larger SSD on models with removable storage.",
 found="Surface Pro 7+, Surface Pro 8 and later, and Surface Laptop 3 and later take a replaceable M.2 2230 SSD, which we upgrade to a larger drive and copy your data across. For older models we tell you honestly that storage cannot be changed, so you can decide on a repair or replacement instead.",
 tip="Note your exact Surface model from Settings, then System, then About. It tells us straight away whether an SSD upgrade is possible."),
}
