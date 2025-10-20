# Theme Color Scheme - Yellow & Green

## Overview
A warm, stable, and strong color theme combining golden yellows with vibrant greens to create a light, energetic, yet grounded user experience.

## Color Psychology
- **Yellow**: Represents light, warmth, optimism, and energy
- **Green**: Symbolizes growth, stability, harmony, and strength
- **Together**: Creates a natural, fresh, and trustworthy feeling

## Light Mode Colors

### Primary Colors
- **Primary** (`hsl(145 55% 35%)`): Strong forest green
  - Represents stability and strength
  - Used for main actions and emphasis
  - Foreground: Warm cream white

- **Secondary** (`hsl(48 95% 88%)`): Warm golden yellow
  - Represents light and warmth
  - Used for secondary actions
  - Foreground: Deep forest green

### Background Colors
- **Background** (`hsl(48 30% 98%)`): Light warm cream
  - Subtle yellow tint for warmth
  - Easy on the eyes for long sessions

- **Card** (`hsl(48 35% 97%)`): Slightly warmer card background
  - Distinguishes content areas
  - Maintains warmth and light feel

### Accent & Interactive
- **Accent** (`hsl(45 95% 65%)`): Vibrant sunflower yellow
  - High energy and attention
  - Used for highlights and hover states

- **Ring** (`hsl(45 90% 55%)`): Golden focus ring
  - Clear focus indication
  - Maintains theme consistency

### Supporting Colors
- **Muted** (`hsl(100 25% 93%)`): Soft sage green
  - Subtle backgrounds
  - Disabled states

- **Border** (`hsl(80 20% 88%)`): Light olive green
  - Gentle separation
  - Natural feel

### Sidebar
- **Sidebar Background** (`hsl(100 20% 96%)`): Light sage green
  - Distinguishes navigation area
  - Calm and stable

- **Sidebar Accent** (`hsl(48 80% 90%)`): Soft yellow highlight
  - Active/hover states
  - Warm and inviting

## Dark Mode Colors

### Primary Colors
- **Primary** (`hsl(85 70% 55%)`): Bright lime green
  - Vibrant and energetic
  - Excellent contrast in dark mode
  - Represents growth and vitality

- **Secondary** (`hsl(80 25% 20%)`): Deep olive
  - Grounded and stable
  - Supports primary without competing

### Background Colors
- **Background** (`hsl(150 25% 8%)`): Deep forest green
  - Rich, dark base
  - Easy on eyes at night
  - Professional and strong

- **Card** (`hsl(150 20% 12%)`): Slightly lighter forest
  - Clear content separation
  - Maintains depth

### Accent & Interactive
- **Accent** (`hsl(48 90% 50%)`): Golden yellow glow
  - Stands out beautifully
  - Warm contrast to green base

- **Ring** (`hsl(48 90% 60%)`): Bright golden focus
  - High visibility
  - Maintains accessibility

### Supporting Colors
- **Muted** (`hsl(140 15% 18%)`): Dark sage
  - Subtle differentiation
  - Maintains readability

- **Border** (`hsl(120 15% 22%)`): Darker olive
  - Subtle separation
  - Not too harsh

## Chart Colors
Designed for data visualization with clear distinction:

### Light Mode Charts
1. `hsl(145 60% 45%)` - Medium forest green
2. `hsl(85 65% 55%)` - Light lime green
3. `hsl(50 90% 60%)` - Bright golden yellow
4. `hsl(160 55% 40%)` - Deep teal green
5. `hsl(40 85% 65%)` - Warm amber yellow

### Dark Mode Charts
1. `hsl(145 65% 50%)` - Bright forest green
2. `hsl(85 70% 60%)` - Vivid lime green
3. `hsl(50 95% 65%)` - Glowing golden yellow
4. `hsl(160 60% 45%)` - Bright teal green
5. `hsl(40 90% 70%)` - Luminous amber yellow

## Accessibility
- All color combinations meet WCAG 2.1 AA standards for contrast
- Focus states use high-contrast golden rings
- Text on colored backgrounds maintains readability
- Dark mode optimized for reduced eye strain

## Usage Guidelines

### When to Use Green
- Primary actions (submit, save, confirm)
- Success states
- Stability indicators
- Main navigation

### When to Use Yellow
- Secondary actions
- Highlights and attention areas
- Warning states (when not destructive)
- Active/hover states
- Focus indicators

### Combining Colors
- Use green as the dominant color for trust and stability
- Add yellow accents for warmth and energy
- Maintain proper contrast ratios
- Let white space breathe between colors

## Implementation
Colors are defined in `resources/css/app.css` using CSS custom properties with HSL values for easy adjustment and consistency across light and dark modes.
