---
name: SmartNDT 2.0
colors:
  surface: '#f7fafc'
  surface-dim: '#d7dadc'
  surface-bright: '#f7fafc'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f1f4f6'
  surface-container: '#ebeef0'
  surface-container-high: '#e5e9eb'
  surface-container-highest: '#e0e3e5'
  on-surface: '#181c1e'
  on-surface-variant: '#444748'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eef1f3'
  outline: '#747878'
  outline-variant: '#c4c7c8'
  surface-tint: '#5d5f5f'
  primary: '#5d5f5f'
  on-primary: '#ffffff'
  primary-container: '#ffffff'
  on-primary-container: '#747676'
  inverse-primary: '#c6c6c7'
  secondary: '#0060ac'
  on-secondary: '#ffffff'
  secondary-container: '#68abff'
  on-secondary-container: '#003e73'
  tertiary: '#505f76'
  on-tertiary: '#ffffff'
  tertiary-container: '#ffffff'
  on-tertiary-container: '#67778e'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#e2e2e2'
  primary-fixed-dim: '#c6c6c7'
  on-primary-fixed: '#1a1c1c'
  on-primary-fixed-variant: '#454747'
  secondary-fixed: '#d4e3ff'
  secondary-fixed-dim: '#a4c9ff'
  on-secondary-fixed: '#001c39'
  on-secondary-fixed-variant: '#004883'
  tertiary-fixed: '#d3e4fe'
  tertiary-fixed-dim: '#b7c8e1'
  on-tertiary-fixed: '#0b1c30'
  on-tertiary-fixed-variant: '#38485d'
  background: '#f7fafc'
  on-background: '#181c1e'
  surface-variant: '#e0e3e5'
typography:
  display-lg:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Inter
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Inter
    fontSize: 11px
    fontWeight: '500'
    lineHeight: 14px
  headline-md-mobile:
    fontFamily: Inter
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  container-max: 1440px
  sidebar-width: 260px
---

## Brand & Style

The design system is engineered for the rigorous environment of Non-Destructive Testing (NDT) professional training. The visual narrative centers on **Industrial Precision** and **Operational Clarity**. It targets administrative professionals and technical participants who require high-density information without cognitive overload.

The style is **Modern Corporate**, blending minimalist efficiency with structural durability. It utilizes a disciplined layout, generous use of whitespace within data containers, and a focus on functional hierarchy. The emotional response is one of stability, expertise, and institutional trust—essential for a platform managing certifications and technical compliance.

## Colors

The palette is rooted in industrial tones but has been updated to emphasize a clean, high-clarity workspace. The **Primary White (#FFFFFF)** creates a light, expansive foundation for the application's core surfaces and navigation elements, promoting an airy and focused environment. **Steel Blue** serves as the primary action color, offering a modern, tech-forward contrast for interactive elements.

The background strategy uses **Slate Grey (#F4F7F9)** for the application canvas to reduce eye strain during long administrative sessions, while pure white is reserved for cards and navigation sidebars to create a clear "layer of truth." Status colors are high-chroma to ensure critical alerts and certification states are immediately identifiable against the muted industrial base.

## Typography

The design system utilizes **Inter** exclusively to leverage its exceptional legibility in data-heavy environments. The typographic scale is optimized for high information density. 

- **Headlines:** Use tighter letter spacing and semi-bold weights to convey structure and importance.
- **Body Text:** Optimized for readability in forms and tables. 14px is the standard for data grids.
- **Labels:** Used for table headers and status badges, often employing all-caps for distinct visual separation from data values.
- **Numerical Data:** Tabular lining should be enabled to ensure numbers align perfectly in vertical columns within financial and batch reports.

## Layout & Spacing

The layout employs a **12-column fluid grid** for content areas, with a fixed sidebar for the administrative interface. 

- **Grid System:** 24px gutters provide enough breathing room between high-density data modules.
- **Sidebar (Admin):** A fixed 260px vertical navigation bar on the left ensures persistence of context.
- **Top-bar (Participant):** A 64px tall horizontal bar that maximizes vertical space for learning materials and document uploads.
- **Density:** Padding within table cells and form fields follows a strict 8px/16px rhythm to maintain a compact yet professional "industrial" feel. 
- **Breakpoints:** Mobile (under 768px) collapses the sidebar into a hamburger menu and stacks form fields into a single column.

## Elevation & Depth

This design system prioritizes flat hierarchy with **Tonal Layers** rather than dramatic shadows. Depth is used sparingly to indicate interactivity or containment.

- **Level 0 (Surface):** Slate Grey (#F4F7F9) for the global background.
- **Level 1 (Cards/Containers):** White background with a 1px border (#E2E8F0) and a very subtle 2px blur shadow (4% opacity) to separate content from the slate background.
- **Level 2 (Overlays/Modals):** A distinct 8px shadow with 10% opacity, used for dropdowns and confirmation dialogs.
- **Interactive Elements:** Buttons use a solid color fill without gradients, shifting 10% darker on hover to provide immediate physical feedback.

## Shapes

The shape language is **Soft (0.25rem)**. This subtle rounding removes the harshness of a purely technical interface while maintaining a "square" professional aesthetic suitable for industrial applications.

- **Standard Elements:** 4px radius for input fields, buttons, and small cards.
- **Status Badges:** Use a slightly higher radius (8px) or a full pill shape to differentiate them from functional UI components.
- **Visual Dividers:** 1px solid lines (#E2E8F0) are used to delineate sections within a single container.

## Components

### Navigation
- **Admin Sidebar:** Pure White background (#FFFFFF) with a subtle right border. Icons are Steel Blue when active. 
- **Top-bar:** High-contrast white background with a subtle bottom border. Contains breadcrumbs and user profile.

### Cards & Tables
- **Data Grids:** Use a "Zebra Stripe" pattern with the neutral background color for every second row. Header text is all-caps `label-md`.
- **Status Badges:** 
    - *Menunggu Verifikasi:* Warning Amber background (15% opacity) with solid Amber text.
    - *Invoice Terbit:* Info Blue background (15% opacity) with solid Blue text.
    - *Lunas:* Success Green background (15% opacity) with solid Green text.

### Forms & Inputs
- **Inputs:** White background, 1px Slate border. On focus, the border changes to Steel Blue with a subtle 2px glow.
- **Buttons:** 
    - *Primary:* Solid Steel Blue with white text.
    - *Secondary:* Ghost style with Steel Blue border and text.
    - *Danger:* Solid Red for "Reject" or "Delete" actions.

### Document Uploads
- **File Dropzone:** Dashed Steel Blue border with a light blue tint background. Includes a clear progress bar for multi-file technical document uploads.