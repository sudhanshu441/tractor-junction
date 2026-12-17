# Tractor Sarthi — Brand & UI Guide

White surfaces, green brand. Green is the only brand colour; everything else is either
neutral or a state signal.

---

## 1. Logo

The mark is a **rounded tractor in side profile** on a green gradient tile — cab with a
light-green window, big rear wheel, small front wheel, exhaust stack, a ground line. The
name already carries the idea of a guide (*sarthi*, the one who steers), so the mark
says plainly what the guide is for rather than repeating the metaphor.

A steering wheel was drawn first and abandoned: a ringed hub with three radial spokes
reads as the Mercedes-Benz star, which is not a resemblance a vehicle marketplace can
afford. Any future mark has to clear the same bar.

The December 2026 redraw (concept "C" of four shown to the owner) softened the corners,
added the cab window and ground line in `--green-200`, and moved the wordmark to
**Plus Jakarta Sans 800** for *Tractor* and **Instrument Serif italic** for *Sarthi*. The
wordmark is outlined to paths in the SVGs, so it renders the same without the fonts.

| File | Use |
|---|---|
| `assets/brand/logo-mark.svg` | App icon / avatar — white art on a green tile |
| `assets/brand/logo-mark-green.svg` | Mark alone on white or light surfaces |
| `assets/brand/logo-horizontal.svg` | Primary lockup — header, letterhead, invoices |
| `assets/brand/logo-horizontal-white.svg` | Lockup on green or photographic backgrounds |
| `assets/brand/favicon.svg` | Browser tab, 32 px and below |
| `assets/brand/favicon-32.png`, `favicon-16.png` | Tab fallback where SVG icons are ignored |
| `assets/brand/apple-touch-icon.png` | 180 px — iOS home screen |
| `assets/brand/icon-192.png`, `icon-512.png` | Android home screen and app stores |

All of these live in `public/assets/brand/`. A second copy sits in `assets/brand/`
at the repository root purely so `prototype/index.html` has an icon when opened
straight off disk, outside the web root — keep the two in step, or the prototype
quietly shows the old logo.

**Rules**
- Clear space on all sides = the diameter of the rear wheel hub (¼ of the mark).
- Minimum sizes: mark 20 px, horizontal lockup 120 px wide.
- Wordmark is two-tone: *Tractor* in `--green-900`, *Sarthi* in `--green-700` (on dark green: white and `--green-200`).
- Never: stretch it, rotate it, add a drop shadow, recolour it outside the palette, or
  place the green-on-white mark on a green ground (use the white version).
- **The favicon is its own drawing, not the mark scaled down.** Below about 24 px the
  exhaust stack and the wheel hubs turn to mud, so it drops them and thickens what is
  left. Redraw it whenever the mark changes; do not export it.
- PNG exports are generated from the SVG by `php artisan brand:icons`, which rasterises
  through the headless browser already used for testing — the PNGs are committed so a
  deployment never depends on that browser being present.

## 2. Colour

Green carries the brand; white carries the content.

| Token | Hex | Where |
|---|---|---|
| `--green-900` | `#0B3D20` | Wordmark, headings on tinted panels, secondary CTA |
| `--green-800` | `#10552B` | Hover state of the primary button |
| `--green-700` | `#15703A` | **Primary** — buttons, links, active nav, logo |
| `--green-600` | `#1B8C48` | Charts, secondary emphasis |
| `--green-400` | `#4FB273` | Second chart series, illustrations |
| `--green-200` | `#B8EBA0` | Light-green accents on dark green, the lime action tile |
| `--green-100` | `#E3F6DA` | Active chips, selected rows, hero wash |
| `--green-50` | `#F1FAEC` | Highlighted table rows, subtle fills |
| `--surface` | `#FFFFFF` | Cards, tables, modals, header |
| `--ground` | `#F3F8F1` | Page background, under a soft light-green corner wash |
| `--sunk` | `#E9F2E6` | Inset fields, image placeholders |
| `--ink` | `#0E1B13` | Body text |
| `--ink-2` | `#3F5245` | Secondary text |
| `--ink-3` | `#6A7D70` | Labels, captions, placeholders |
| `--line` | `#E1EBDD` | Borders, dividers |

**State colours are not brand colours.** They exist so a farmer can tell "approved" from
"pending" from "rejected", and appear only in badges, alerts and validation:

| Token | Hex | Meaning |
|---|---|---|
| `--danger` `#B42318` / soft `#FDECEA` | Rejected, blocked, overdue, destructive |
| `--warn` `#B54708` / soft `#FCF0E4` | Pending review, SLA running out, docs missing |
| `--info` `#175CD3` / soft `#E8F0FD` | Assigned, informational notes |

Success reuses `--green-700` / `--green-100`, so "good" always reads as the brand colour.

**Contrast:** `--green-700` on white is 5.1:1 (AA for text and UI). White on `--green-700`
is the same. `--ink` on white is 16:1. Never put `--green-400` behind white text.

## 3. Type

| Role | Family | Use |
|---|---|---|
| Display + body | **Plus Jakarta Sans** 400–800 (one variable file) | Headings 700/800, UI 500/600, text 400 |
| Accent | **Instrument Serif** italic | One word per page heading — "Find the *right tractor*" — via `<x-accent>` |
| Data | **IBM Plex Mono** 400/500 | Specs, HP, hours, reference numbers, prices in tables |
| Hindi | **IBM Plex Sans Devanagari** | Mirrors the body weights |

Scale: 30 / 22 / 19 / 15 / 14 / 12.5 / 11.5 / 10.5 px. Uppercase labels get `.07em`
letter-spacing. Every column of digits gets `font-variant-numeric: tabular-nums`.

## 4. Components (Bootstrap 5 mapping)

The UI is Bootstrap 5 with the brand applied through Sass variable overrides, not by
fighting Bootstrap with `!important`:

```scss
$primary:        #15703A;
$secondary:      #0B3D20;
$success:        #15703A;
$danger:         #B42318;
$warning:        #B54708;
$info:           #175CD3;
$body-bg:        #F4F8F5;
$body-color:     #0E1B13;
$border-color:   #DCE8E0;
$border-radius:  .75rem;   // cards 1.5rem, buttons and chips fully round
$font-family-sans-serif: "Plus Jakarta Sans", system-ui, sans-serif;
$headings-font-family:   "Plus Jakarta Sans", system-ui, sans-serif;
```

| Prototype element | Bootstrap component |
|---|---|
| Product / listing card | `.card` with a 4:3 `.ratio` image |
| Filter chip | `.btn.btn-sm.btn-outline-success`, active = `.btn-success` |
| Status badge | `.badge` with brand/state utility classes |
| Filter sidebar (mobile) | `.offcanvas` |
| Compare table | `.table` in `.table-responsive`, sticky first column |
| Sell / loan wizard | Custom stepper + `.tab-pane`, AJAX-saved per step |
| Admin list screens | `.table` + DataTables (server-side) |
| Toasts, modals, tooltips | Bootstrap JS plugins |

House rules on top of Bootstrap (December 2026 restyle):

- **Soft surfaces.** Cards and panels are white, borderless, 24 px radius, with a soft
  green-tinted shadow (`--kj-shadow-sm`). The page ground carries a light-green wash.
- **Pills.** Every button, chip, pagination link and nav item is fully rounded. Outline
  buttons are white pills; the active item is always the darkest green (`--green-900`).
- **Admin shell.** The sidebar floats as a rounded panel; the active link is a dark green
  pill; the signed-in user sits at its foot.
- **Page headings.** Big and bold (800), with at most one italic serif accent word
  (`<x-accent :text="..." :word="..." />`). A `.kj-chip` above says where you are.
- **Action tiles** (`.kj-tile`, tones `lime` / `mint` / `sage` / `deep`): a number that
  needs someone, one line of context, and a round `.kj-go` arrow. Only greens — a warning
  tile uses `.kj-tile--alert`, the state colour, never a brand tint.
- Gradients only on the hero wash, the page ground, action tiles and the logo tile.

## 5. Imagery

Machinery photography on white or a very light green ground. No stock photos of farmers
with saturated sunset filters. Placeholder art is the inline SVG machinery outline used in
the prototype. Full asset plan in [08-CONTENT-MEDIA-PLAN.md](08-CONTENT-MEDIA-PLAN.md).
