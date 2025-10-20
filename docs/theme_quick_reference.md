# Quick Color Reference Guide

## Light Mode Palette

### Main Colors
```
🟢 Primary (Forest Green)     hsl(145 55% 35%)  #2D7F4A
🟡 Secondary (Golden Yellow)  hsl(48 95% 88%)   #FDF6CF
🌻 Accent (Sunflower Yellow)  hsl(45 95% 65%)   #F7D84D
```

### Backgrounds
```
🤍 Background (Warm Cream)    hsl(48 30% 98%)   #FDFBF7
📄 Card (Light Cream)         hsl(48 35% 97%)   #FCF9F3
🗨️  Popover (Bright Cream)    hsl(48 40% 99%)   #FEFDFB
```

### Text & Borders
```
📝 Foreground (Dark Green)    hsl(150 35% 15%)  #19352B
🌿 Muted (Sage Green)         hsl(100 25% 93%)  #EFF3ED
─  Border (Light Olive)       hsl(80 20% 88%)   #E4E7DE
```

### Interactive
```
💍 Focus Ring (Golden)        hsl(45 90% 55%)   #F2C93C
```

---

## Dark Mode Palette

### Main Colors
```
🟢 Primary (Lime Green)       hsl(85 70% 55%)   #9DD74D
🌲 Secondary (Deep Olive)     hsl(80 25% 20%)   #2E3324
✨ Accent (Golden Glow)       hsl(48 90% 50%)   #F2C43C
```

### Backgrounds
```
🌲 Background (Deep Forest)   hsl(150 25% 8%)   #0F1812
🃏 Card (Forest Green)        hsl(150 20% 12%)  #18221D
🗨️  Popover (Dark Forest)     hsl(150 22% 10%)  #131D18
```

### Text & Borders
```
📝 Foreground (Cream)         hsl(48 80% 95%)   #FBF7E9
🌿 Muted (Dark Sage)          hsl(140 15% 18%)  #272D2A
─  Border (Dark Olive)        hsl(120 15% 22%)  #2E352F
```

### Interactive
```
💍 Focus Ring (Bright Gold)   hsl(48 90% 60%)   #F5CF52
```

---

## Color Meanings

### 🟢 Green Variants
- **Forest Green** (Primary Light): Trust, stability, main actions
- **Lime Green** (Primary Dark): Energy, growth, vitality
- **Sage Green**: Calm, subtle, backgrounds
- **Deep Forest**: Professional, strong, base

### 🟡 Yellow Variants
- **Sunflower Yellow**: Energy, attention, highlights
- **Golden Yellow**: Warmth, premium, focus
- **Warm Cream**: Light, comfortable, base

### Color Usage
- **Buttons**: Forest/Lime green for primary, Golden yellow for secondary
- **Backgrounds**: Cream (light) / Deep forest (dark)
- **Highlights**: Sunflower/Golden yellow
- **Text**: Dark green (light) / Cream (dark)
- **Focus**: Golden ring in both modes

---

## Testing the Theme

### Quick Visual Check
1. Open the application in light mode
2. Look for:
   - Warm cream backgrounds
   - Forest green primary buttons
   - Golden yellow accents
   - Sage green subtle areas

3. Switch to dark mode
4. Look for:
   - Deep forest green backgrounds
   - Bright lime green primary buttons
   - Golden glow accents
   - Dark sage muted areas

### Accessibility Check
- All text should be easily readable
- Focus states should be clearly visible
- Buttons should have good contrast
- No color combinations should cause strain

---

## Adjusting Colors

To tweak colors, edit `resources/css/app.css`:

### Making colors warmer
- Increase yellow hue (45-60 range)
- Increase saturation (+5-10%)

### Making colors cooler
- Shift toward blue-green (160-180 range)
- Decrease saturation (-5-10%)

### Adjusting brightness
- Light mode: Increase lightness (+5-10%)
- Dark mode: Decrease lightness (-5-10%)

### Example adjustment
```css
/* Make primary more vibrant */
--primary: hsl(145 65% 40%);  /* was: hsl(145 55% 35%) */
```
