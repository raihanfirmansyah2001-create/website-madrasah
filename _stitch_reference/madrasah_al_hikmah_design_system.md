---
name: "Madrasah Al-Hikmah — Modern Islamic Madrasah Design System"
description: "Clean white and deep navy-blue institutional design system with soft sky gradients, glassmorphism cards, and Plus Jakarta Sans typography for a modern Indonesian Islamic Madrasah."
---

## Overview

Madrasah Al-Hikmah's design system balances **institutional trustworthiness**, **modern educational clarity**, and **warm Islamic character**. Built for prospective parents, students, teachers, and school administrators in Indonesia, the visual language pairs deep authoritative navy (`#123B83`) and vibrant royal blue (`#2563EB`) with airy sky-blue gradients (`#EAF4FF`), crisp white surfaces, and subtle glassmorphism cards (`backdrop-blur`). Teal (`#14B8A6`) and warm gold (`#F59E0B`) act as purposeful accents for Islamic program highlights, achievement badges, and calls to action.

The aesthetic is **Modern Institutional Glassmorphism**: generous whitespace, soft diffused blue-tinted shadows, rounded corners (`12px`–`24px`), floating decorative blurred circles, and clear typographic hierarchy in Bahasa Indonesia.

## Colors

The palette preserves the Madrasah's core brand colors verbatim alongside contrast-verified surface, text, and container tokens derived from their tonal spreads.

- **Primary Navy (`#123B83`) & Royal Blue (`#2563EB`)**: Anchor the navigation bar, hero gradient, primary CTAs, and footer.
- **Light Blue (`#EAF4FF`) & White (`#FFFFFF`)**: Establish clean, breathable reading surfaces and soft section alternation.
- **Teal (`#14B8A6`) & Gold Accent (`#F59E0B`)**: Highlight Tahfidz/Islamic programs, achievement badges, and PPDB urgency without overwhelming the blue-and-white foundation.
- **Dark Text (`#172554`) & Secondary Text (`#64748B`)**: Ensure crisp readability across all informational cards and editorial articles.

```yaml
colors:
  primary-navy: "#123B83"
  on-primary-navy: "#FFFFFF"
  royal-blue: "#2563EB"
  on-royal-blue: "#FFFFFF"
  light-blue: "#EAF4FF"
  on-light-blue: "#172554"
  teal: "#14B8A6"
  on-teal: "#00201C"
  teal-deep: "#006B5F"
  on-teal-deep: "#FFFFFF"
  gold-accent: "#F59E0B"
  on-gold-accent: "#2A1700"
  gold-soft: "#FFEEDE"
  on-gold-soft: "#653E00"
  dark-text: "#172554"
  secondary-text: "#64748B"
  primary-10: "#001945"
  primary-20: "#002C6F"
  primary-80: "#B0C6FF"
  primary-90: "#D9E2FF"
  primary-95: "#EEF0FF"
  tertiary-95: "#B4FFF1"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  light:
    primary: "#123B83"
    on-primary: "#FFFFFF"
    primary-container: "#D9E2FF"
    on-primary-container: "#001945"
    secondary: "#2563EB"
    on-secondary: "#FFFFFF"
    surface: "#FFFFFF"
    on-surface: "#172554"
    surface-container-low: "#F8FBFF"
    surface-container: "#EAF4FF"
    surface-container-high: "#D9E2FF"
    on-surface-variant: "#475569"
    outline: "#94A3B8"
    outline-variant: "#CBD5E1"
```

## Typography

All interface, editorial, and administrative typography uses **Plus Jakarta Sans** for its clean geometric proportions, generous x-height, and clear Indonesian diacritic legibility across desktop and mobile viewports. Headlines use tight tracking and bold weights (`700`–`800`), while body copy uses comfortable `1.5`–`1.6` line heights. Numerical statistics and dates use `tabular-nums`.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 800
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 800
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
```

## Layout & Spacing

The public website uses a **Fixed-Max-Width Centered Container** (`max-w-7xl` / `1280px`) within a `1440px` desktop canvas, collapsing cleanly to a **Fluid Grid** on tablet (`768px`) and mobile (`390px`). A strict `8px` base spacing scale (`4px` half-step for micro-adjustments) governs padding, card gaps, and section rhythm. Generous vertical section spacing (`64px`–`80px` on desktop) separates hero, feature highlights, about, academic programs, announcements, news, gallery, and admission CTA sections.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 80px
  page-margin: 24px
```

## Elevation & Depth

Depth is conveyed through three harmonious layers rather than heavy borders:
1. **Soft Blue Ambient Shadows**: Cards and floating feature tiles sit on crisp white or translucent white (`bg-white/90 backdrop-blur-md`) surfaces with subtle navy-tinted shadows (`shadow-[0_12px_36px_-8px_rgba(18,59,131,0.12)]`) and hairline light-blue borders (`border-light-outline-variant/60`).
2. **Glassmorphism Header & Floating Badges**: The sticky navigation bar uses a translucent deep navy glass surface (`bg-primary-navy/90 backdrop-blur-md`) with crisp white text; floating hero badges use translucent white glass.
3. **Tonal Section Alternation**: Alternating pure white (`bg-light-surface`), soft sky (`bg-light-surface-container-low`), and light blue (`bg-light-surface-container`) bands separate content sections naturally.

## Shapes

Generous rounded corners soften the institutional authority of the navy palette, creating an approachable, student-friendly aesthetic.

```yaml
rounded:
  sm: 6px
  DEFAULT: 10px
  md: 14px
  lg: 18px
  xl: 24px
  2xl: 32px
  full: 9999px
```

## Motion & Micro-interaction

Transitions are smooth, restrained, and purposeful (`transform`, `opacity`, and `color` only). Interactive buttons and cards lift subtly (`-translate-y-0.5`) on hover; dropdown menus and mobile drawers decelerate smoothly into view.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Language**: 100% Bahasa Indonesia, warm, formal-friendly, and trustworthy for Indonesian parents and students.
- **Tone**: *Berilmu, Berakhlak, Berprestasi* — confident in academic quality and grounded in Islamic values without sounding overly bureaucratic or buzzword-heavy.
- **Capitalisation**: Title Case for navigation items, headings, and button labels (`PPDB Online`, `Jelajahi Madrasah`, `Program Akademik`); sentence case for body copy and descriptions.
- **Numbers & Dates**: Indonesian formatting (`1.200+`, `25+`, `10 Desember 2026`).
- **Action Labels**: Specific verb-led labels (`Daftar PPDB Sekarang`, `Jelajahi Madrasah`, `Baca Selengkapnya`, `Lihat Semua`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
