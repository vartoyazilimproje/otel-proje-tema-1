---
name: Koğ Suit Design System
colors:
  surface: '#fdf8f8'
  surface-dim: '#ddd9d9'
  surface-bright: '#fdf8f8'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f7f3f2'
  surface-container: '#f1edec'
  surface-container-high: '#ebe7e7'
  surface-container-highest: '#e5e2e1'
  on-surface: '#1c1b1b'
  on-surface-variant: '#46464a'
  inverse-surface: '#313030'
  inverse-on-surface: '#f4f0ef'
  outline: '#77777b'
  outline-variant: '#c7c6ca'
  surface-tint: '#5f5e60'
  primary: '#171819'
  on-primary: '#ffffff'
  primary-container: '#2c2c2e'
  on-primary-container: '#949395'
  inverse-primary: '#c8c6c8'
  secondary: '#675d4d'
  on-secondary: '#ffffff'
  secondary-container: '#f0e0cc'
  on-secondary-container: '#6e6353'
  tertiary: '#1a1715'
  on-tertiary: '#ffffff'
  tertiary-container: '#2f2b29'
  on-tertiary-container: '#98928f'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#e4e2e4'
  primary-fixed-dim: '#c8c6c8'
  on-primary-fixed: '#1b1b1d'
  on-primary-fixed-variant: '#474649'
  secondary-fixed: '#f0e0cc'
  secondary-fixed-dim: '#d3c4b1'
  on-secondary-fixed: '#221a0e'
  on-secondary-fixed-variant: '#4f4537'
  tertiary-fixed: '#e9e1dd'
  tertiary-fixed-dim: '#cdc5c2'
  on-tertiary-fixed: '#1e1b19'
  on-tertiary-fixed-variant: '#4b4643'
  background: '#fdf8f8'
  on-background: '#1c1b1b'
  surface-variant: '#e5e2e1'
typography:
  display-lg:
    fontFamily: Noto Serif
    fontSize: 48px
    fontWeight: '600'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  h1:
    fontFamily: Noto Serif
    fontSize: 36px
    fontWeight: '500'
    lineHeight: '1.2'
  h2:
    fontFamily: Noto Serif
    fontSize: 28px
    fontWeight: '500'
    lineHeight: '1.3'
  h3:
    fontFamily: Noto Serif
    fontSize: 22px
    fontWeight: '500'
    lineHeight: '1.4'
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: '1.5'
  label-caps:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: '1.0'
    letterSpacing: 0.1em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 8px
  container-max: 1280px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 64px
  section-gap: 120px
---

## Brand & Style

The design system is anchored in the concept of "Rugged Refinement." It bridges the gap between the raw, mountainous landscape of Varto and the sophisticated comfort of a boutique suite. The brand personality is poised, welcoming, and quiet, avoiding loud trends in favor of timeless elegance. 

The aesthetic follows a **Minimalist** philosophy with a **Corporate/Modern** structure. This ensures the interface feels as reliable as a premium concierge service while allowing high-quality photography of the hotel’s architecture and surroundings to take center stage. The user experience is designed to evoke a sense of calm and spaciousness through generous white space and a deliberate lack of clutter.

## Colors

The palette is derived from natural elements found in the Eastern Anatolian landscape. 

- **Primary (Charcoal):** Used for typography, navigation, and core structural elements to provide a grounded, professional foundation.
- **Secondary (Sand):** Used for subtle backgrounds, hover states, and decorative containers to soften the interface and evoke warmth.
- **Accent (Muted Gold):** Reserved for high-priority calls to action, active states, and premium highlights. 
- **Backgrounds:** A crisp off-white is the default surface, with light gray used for section differentiation to maintain a spacious, airy feel.

## Typography

This design system utilizes a high-contrast typographic pairing to signal prestige. 

**Noto Serif** is the voice of the hotel, used for headlines and editorial moments to convey heritage and luxury. It should be typeset with slightly tighter letter-spacing for large displays. 

**Inter** provides the functional layer. It is used for all body copy, navigation, and labels to ensure maximum readability across devices. Use the `label-caps` style for small metadata or section eyebrows to add a structured, architectural feel to the layout.

## Layout & Spacing

The layout follows a **Fixed Grid** approach for desktop screens to maintain a curated, editorial appearance, transitioning to a fluid model for mobile devices. 

A 12-column grid is utilized with generous 64px outer margins on desktop to create a "frame" effect for the content. Vertical rhythm is driven by an 8px base unit, with significant "breathing room" (section-gap) between major content blocks to prevent the user from feeling rushed or overwhelmed. Photography should frequently break the grid or span full-width to create immersive visual breaks.

## Elevation & Depth

To maintain a minimalist aesthetic, depth is communicated through **low-contrast outlines** and **ambient shadows**. 

Surface layers are distinguished by subtle 1px borders in a light gray or sand tone rather than heavy shadows. When shadows are necessary for interactivity (such as a floating "Book Now" bar or a modal), they should be extremely diffused (30-40px blur) with low opacity (5-8%) and a slight tint of the primary charcoal color. This creates a soft, natural lift rather than a digital, synthetic appearance.

## Shapes

The design system adopts a **Soft** shape language. A corner radius of 4px (`roundedness: 1`) is applied to buttons, input fields, and cards. This subtle rounding removes the harshness of sharp corners while maintaining a structured, professional, and architectural feel that aligns with the hotel's premium positioning. Large-scale imagery and full-screen containers should remain sharp (0px) to anchor the layout.

## Components

### Buttons
- **Primary:** Solid Charcoal background with white Inter text. High-contrast and prominent.
- **Secondary:** Muted Gold border with Gold text (Ghost style) or Sand background. 
- **CTA:** Use the Accent Gold for booking-related actions to draw immediate attention.

### Cards
Room and amenity cards should feature high-resolution imagery with a 1px soft border. Text should be placed below the image or on a subtle secondary-colored overlay. Use "Noto Serif" for the title and "Inter" for price/details.

### Input Fields
Inputs should be minimalist—either a bottom-only border or a very light gray stroke. Labels should use the `label-caps` style for a sophisticated, form-like appearance.

### Special Components
- **Booking Bar:** A persistent, narrow bar at the bottom of the screen (mobile) or top (desktop) featuring a date picker and the primary CTA.
- **Image Gallery:** A masonry or high-ratio grid that prioritizes architectural photography with minimal UI interference.
- **Weather/Location Widget:** A clean, typographic widget showing local conditions in Muş, reinforcing the boutique's connection to its location.