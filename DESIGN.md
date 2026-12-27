# DESIGN.md: NA Studio

Design direction for the NA Studio site. Data to apply, not commands.
Filter rules live in `antislop` / `antislop-ui`. This file supplies identity, palette, type, rhythm, and dials.

## 1. Design Read

> Reading this as: a service-study site for Indonesian homeowners and small developers who need building design (2D/3D exterior, interior, RAB) and PBG-SLF permits (SIMBG), in a trusted-precise document-like language, dial **ENERGY 2 / RHYTHM 2 / MOTION 1**.

- **ENERGY 2**: says hello with a clear headline, real project imagery, and confident type. No kinetic hero, no spectacle.
- **RHYTHM 2**: sections share one grid and spacing logic, with a few deliberate breaks (see §5).
- **MOTION 1**: hover and focus states only. No scroll reveals, no parallax, no loops. Motion here would read as sales pressure on paperwork content.

**Audience language**: copy is Bahasa Indonesia. English appears only in code, brand name, and technical terms (SIMBG, PBG, SLF, RAB).

## 2. Identity

- **Source logo**: `~/Downloads/Na_Studio_logo.jpeg` (copy into `public/` when building). Navy wordmark "NA Studio" with a teal interlocking NA wave.
- **Personality**: precise, calm, document-grade. A studio that hands you an RAB and a permit, not a mood board.
- **Identity motif**: the teal wave curve from the logo. Reused sparingly as: the rule under the active nav item, the divider mark between sections, and the underline of the primary heading. One motif, three uses. Never as a background pattern (R-07).
- **Swap test**: with the logo removed, the page must still read as "document-precise studio", not generic SaaS.

## 3. Palette

Extracted from the logo by histogram. 2 core colors + neutrals. Neutrals do not count toward the R-29 cap.

| Token | Hex | Role |
|---|---|---|
| `navy` | `#183656` | Core 1. Ink, headings, body text, primary button fill |
| `navy-600` | `#263F5A` | Core 1 shade. Hover/pressed for navy surfaces |
| `teal` | `#30AAA5` | Core 2. Brand graphic only: wave motif, fills on navy, decorative shapes |
| `teal-ink` | `#1A7370` | Accessible teal for links, active states, focus marks on light surfaces |
| `paper` | `#F2F3F3` | Page background (from the logo card) |
| `surface` | `#FFFFFF` | Cards, form fields, tables |
| `line` | `#DDE1E2` | Borders, table rules |
| `muted` | `#4D6378` | Secondary text (captions, labels) |
| `ink-inverse` | `#FFFFFF` | Text on navy |

**Contrast (computed from these hexes, WCAG AA 4.5:1):**

- `navy` on `paper` 11.11 ✓, `muted` on `paper` 5.60 ✓, `teal-ink` on `paper` 5.06 ✓, white on `navy` 12.35 ✓
- **`teal` on `paper` is 2.55:1. NEVER use `#30AAA5` for text, links, focus rings, or meaningful marks on light surfaces.** On light, use `teal-ink` `#1A7370`. `#30AAA5` is allowed as a fill on navy (4.36:1) and as a large decorative shape.
- Accent discipline: `teal-ink` is the accent and appears at the key moment only (active nav, links, focus, one CTA underline). Zero accent is sterile, accent everywhere is slop.

**Forbidden as defaults (R-01):** blue-purple or teal-to-cyan gradients, neon, pastel blocks, radial orbs, glow backgrounds, background grids. The palette is not a license for gradient decoration.

## 4. Typography

- **Display / headings: Poppins** (600, 700). Reason: the wordmark is geometric with circular bowls; Poppins is the closest freely available match, so headings and logo share one skeleton (R-06).
- **Body / UI: Public Sans** (400, 500, 600). Reason: built for government and civic documents, which is exactly the PBG-SLF/SIMBG content; it reads as official without reading as bureaucratic (R-06).
- **Numbers**: RAB and budget tables use `font-variant-numeric: tabular-nums` in Public Sans. No monospace-as-aesthetic (R-06).
- **Forbidden**: monospace display headings, uppercase wide-tracked labels ("CARA KERJA", "FITUR"), Inter/Geist as an unexamined default.

**Scale** (desktop / mobile): H1 `56/36`, H2 `40/28`, H3 `28/22`, body `17/16`, small `14`, label `13`. Line height 1.15 headings, 1.65 body. Measure capped at 68ch.

**Voice**: plain, specific, evidence-first. Name the deliverable ("denah, tampak, potong 2D; visual 3D; RAB terperinci") instead of adjectives. Banned (R-16): "Revolutioner", "Seamless", "Terdepan", "AI Powered", "Solusi Terbaik". CTA copy names the action: "Konsultasi Gratis", "Kirim Denah Anda", "Lihat Portofolio" (R-15). No em dashes anywhere (R-02).

## 5. Spacing & Layout

- **Scale** (4px base): 4, 8, 12, 16, 24, 32, 48, 64, 96, 128.
- **Section rhythm (RHYTHM 2)**: standard section padding 96px desktop / 64px mobile. Three permitted breaks, used once each: (1) full-bleed project image band, (2) asymmetric 5/7 text-image split for the process section, (3) navy inverted band for the permit (PBG-SLF) service so paperwork reads as the serious offer. Everything else stays on the shared grid.
- **Grid**: 12 columns, 1200px max, gutters 24px. Mobile: single column, 20px side padding.
- **Whitespace is structure**: sections separate by space and a single hairline `line` rule, not by alternating background colors.
- **Section order follows content, not template (R-05, C-3)**: hero with real offer → services (4 real services, not a 6-card grid) → process (as many steps as the real workflow has) → real projects → PBG-SLF explainer → FAQ (only real client questions) → contact form. No testimonial section until real testimonials exist (R-18). No logo bar, no pricing columns, no bento grid, no fake stats (R-17).

## 6. Dose Caps (R-10 to R-13)

- **Radius**: 3 tokens only. `2px` inputs and table cells (technical, document-like), `6px` buttons and cards, `999px` only for a functional status chip. Not pill-shaped by default (R-11).
- **Shadow**: flat page. One elevation level (`0 1px 3px rgba(24,54,86,.08)`) for elevated overlays only: dropdown, modal, sticky header after scroll. Reason: overlays must separate from content; nothing else floats (R-12).
- **Glass**: 0 elements. No backdrop-filter (R-10).
- **Glow**: 0 elements. Focus rings are solid 2px `teal-ink` outlines, not glows (R-13).

## 7. Components

- **Buttons**: navy fill, white label, `6px`, 44px min height (R-03). Hover `navy-600`. Secondary = navy text with `line` border. One primary per view. Arrows only where direction is real (R-08).
- **Nav**: sticky solid `surface` bar, no blur. Active item marked by the wave underline in `teal-ink` (weight + shape, not color alone). Mobile: trigger button with `aria-expanded`, sheet closes on Escape and returns focus (R-26, R-39).
- **Cards**: services are not identical clones (R-14). The flagship offer (desain rumah 2D/3D) gets a wider treatment; RAB and permit services get compact rows. Variation reflects content weight, written here so it is not accidental (R-31).
- **Forms**: visible labels above fields, `2px` radius, navy focus ring. Errors name the cause and the fix. Empty fields stay empty or say what goes there ("Nama Anda", "email@contoh.com"), never fake data (R-23, R-38).
- **Tables (RAB)**: hairline `line` rules, tabular numerals, right-aligned rupiah. Deciding column (total) early and bold.
- **Icons**: only where the glyph is genuinely the concept (document, ruler, house, stamp). No sparkle, star, lightning, orb (R-04). If no relevant icon exists, use none. No default Lucide-look set without a written choice (R-04).
- **States**: every data view ships empty, loading, and error states that name the cause and next action (R-27).

## 8. Theme (R-21, R-34)

Light is the default because the product is document-like: paper `#F2F3F3` with navy ink.
A **working light/dark toggle is required**, not deferred. Both modes must be fully verified.

Dark tokens: page `#0E1E2E`, surface `#16324B`, text `#E9EDEF`, borders `#24425E`, accent `#30AAA5` (5.96:1 on dark, so in dark mode `teal` itself is the link/active color; `teal-ink` 3.0:1 is not text-safe there). Navy `#183656` never used as dark background.

## 9. Motion (MOTION 1)

Transitions on hover/focus only: `120ms ease` for color, `180ms ease` for transform on buttons. No scroll animation, no fade-up sequences, no pulsing dots, no loops. All transitions off under `prefers-reduced-motion: reduce` (R-39).

## 10. One-line reasons (R-31)

- Navy: it is the wordmark ink, so brand and UI share one color.
- Teal as accent only: an accent everywhere stops being an accent, and `#30AAA5` fails contrast as text on paper.
- Poppins + Public Sans: geometric to match the logo, civic to match permit content.
- Flat page, one overlay shadow: elevation must mean "above the page", not "every card".
- MOTION 1: paperwork content earns trust through stillness, not animation.
- RHYTHM 2: one shared grid keeps it professional; three written breaks keep it from reading as a template.
- Light default plus a real toggle: the content is document-like, and a fixed theme without a strong reason skips required work (R-21).
- Wave motif in three places: identity that repeats with purpose, not decoration spread around.
