# Stitch Design Prompt — Apex Digital Agency Website Redesign

## Overview & Brand Identity

Redesign a **digital agency website for "Apex Digital"** — a bilingual (English/Bulgarian) agency offering Web Development, SEO, and Digital Marketing services. The current site has a bold, dark, cinematic personality driven by GSAP-powered animations, 3D CSS dodecahedron geometry, parallax scrolling, and smooth page transitions. The redesign must **preserve and enhance** this distinctive motion-driven personality while dramatically improving layout clarity, visual hierarchy, content structure, and user experience.

**Brand voice:** Premium, confident, technically sophisticated, approachable. The site feels like a high-end creative studio — not a cookie-cutter template.

---

## Color Palette (MUST preserve)

| Role | Value | Usage |
|------|-------|-------|
| **Primary Accent** | `rgb(255, 152, 0)` / `#FF9800` — Warm amber/orange | CTAs, active states, highlights, progress bars, hover accents |
| **Dark Background** | `rgb(0, 0, 0)` / `#000000` — Pure black | Hero sections, menu overlay, dark sections, footer |
| **Light Text** | `rgb(255, 255, 255)` / `#FFFFFF` | Headings and body on dark backgrounds |
| **Muted Text** | `rgba(255, 255, 255, 0.4)` to `rgba(255, 255, 255, 0.9)` | Secondary text on dark backgrounds |
| **Soft Background** | `rgb(242, 242, 242)` / `#F2F2F2` — Near-white gray | FAQ section, alternating light sections |
| **Dark Text** | `rgb(0, 0, 0)` with `rgba(0, 0, 0, 0.5)` for body | Headings and body on light backgrounds |

The site alternates between **dark inverted sections** (backdrop-filter: invert) and **light/soft gray sections** to create dramatic contrast rhythm.

---

## Typography (MUST preserve)

- **Font Family:** "Outfit" (Google Fonts) — geometric sans-serif, entire site
- **Heading weights:** Mix of `font-weight: 500` (bold words) and `font-weight: 100` (thin words) **within the same heading** to create a distinctive typographic rhythm (e.g., "WE **Handle** *The*" or "Let's *make an* **impact**")
- **H1:** 86px (desktop), scales down to 34px (mobile)
- **H2:** 68px (desktop), scales down to 36px (mobile)
- **H3:** 42px, **H4:** 28px, **H5:** 20px, **H6:** 18px
- **Body:** 16px, weight 300, line-height 150%, color `rgba(0,0,0,0.5)`
- **Uppercase labels/suptitles:** 12px, weight 500, letter-spacing 2px
- **Line-height for headings:** 120%

---

## Global Layout System

- **Grid:** Bootstrap Grid (12-column, container-based)
- **Content width:** Standard Bootstrap container (~1140px)
- **Spacing scale:** 120px / 90px / 60px / 30px vertical padding rhythm (reduces on mobile)
- **Section pattern:** Alternating dark (inverted with `backdrop-filter: invert(100%)`) and light/gray sections

---

## Navigation & Frame System (CRITICAL — preserve this distinctive pattern)

### Fixed Frame Overlay
The entire site is wrapped in a **fixed "frame"** that floats over content:
- **Top-left:** "A." logo (42px, weight 500)
- **Top-right:** Hamburger menu button (3 lines, animates to X when active)
- **Bottom-left (desktop only):** Current page name, rotated -90° vertically
- **Bottom-right (desktop only):** "Back to top" link, rotated -90° vertically
- **Right edge:** Orange accent progress bar (4px wide) that grows with scroll position
- Frame has `pointer-events: none` except for interactive elements

### Full-Screen Menu Overlay
Clicking the hamburger opens a **full-screen black overlay** (`opacity 0 → 1` transition):
- **Left column (5/12):** Main menu items — large text (34px), vertically stacked:
  - Homepage (highlighted in orange when active)
  - Portfolio
  - Services
  - Blog
  - Start Now (contact CTA)
- **Right column (7/12):** Split into two sub-columns:
  - "Projects" list — dynamically populated portfolio items
  - "Helpful information" — recent blog posts
  - A **rotating 3D dodecahedron** wireframe floats in the upper portion
- Active menu item gets an orange dot indicator and left padding shift
- Menu content slides in with `translateX(-30px) → 0` with staggered `transition-delay`

### Page Transitions (Swup)
All internal navigation uses **Swup.js** for SPA-like transitions:
- A black "curtain" div (`opacity: 0 → 1`) covers the screen
- The frame scales down (`scale(0.9)`) and fades
- 3D animation frames shift up with `margin-top: -90px`
- Line decorations shift down with `margin-top: 90px`
- Content container marked with `.mil-main-transition` orchestrates the exit/enter

---

## Animation Patterns (CRITICAL — these define the site's identity)

### 1. Preloader Sequence (GSAP Timeline)
On initial page load, a full-screen black preloader runs a **choreographed text reveal**:
1. Three words fade up in sequence with stagger: "Pioneering" → "Creative" → "Excellence"
2. Words fade out upward
3. An **orange reveal box** slides across (width 0% → 100% → 0%), unveiling "APEX DIGITAL"
4. Brand name fades out
5. Preloader fades to `opacity: 0`
6. Page content fades up from below (`y: 40px, opacity: 0 → y: 0, opacity: 1, scale: .98 → 1`)

### 2. Scroll-Triggered "mil-up" Entrance Animations
Elements tagged with `.mil-up` class use an **IntersectionObserver** (with GSAP fallback):
- **Initial state:** `opacity: 0`, `translateY(40px)`, `scale(0.98)`
- **Visible:** `opacity: 1`, `translateY(0)`, `scale(1)` with 0.4s ease transition
- **Reverse on exit:** Elements fade back out when scrolled past (bidirectional)
- 10% intersection threshold, `-10%` root margin

### 3. Parallax & Scale Effects
- `.mil-parallax`: Elements shift vertically based on scroll position (configurable via `data-value-1` / `data-value-2` attributes)
- `.mil-scale`: Elements scale between two values on scroll (e.g., dodecahedrons scale `7 → 1.6`)
- `.mil-rotate`: Elements rotate on scroll (e.g., circular "Scroll down" text rotates 360°)
- All driven by GSAP ScrollTrigger with `scrub: true`

### 4. Custom Cursor
Desktop-only custom cursor (`.mil-ball`):
- 20px black circle, `opacity: 0.1`, follows mouse with `0.6s ease` GSAP tween
- **On drag areas:** Expands to 90px, `opacity: 1`, shows drag icon
- **On "More" links:** Expands and shows "More" text label
- **On accent elements:** Changes to orange background
- **On regular links/inputs:** Scales to 0 (disappears)
- **On click:** Scales to 0.1, then bounces back

### 5. 3D Dodecahedron Wireframes
Pure CSS 3D dodecahedrons (12 pentagons with `transform-style: preserve-3d`):
- Continuously rotate via `@keyframes rotate` (100s infinite linear)
- Float up and down via `@keyframes jump` (10s infinite linear, ±30px)
- Multiple positioned instances at different sizes and delays
- White wireframe lines on dark backgrounds, dark on light backgrounds
- Opacity 0.2 — subtle, ambient geometry

### 6. Animated Line Decorations
SVG line artwork (rectangles, circles, paths) positioned absolutely:
- Animated with `@keyframes move` — vertical oscillation (±75px over 10s)
- Opacity 0.05 (dark) or 0.2 (light) — extremely subtle ambient decoration
- Hidden on mobile (<992px)

### 7. Accordion Animations
FAQ sections use GSAP-animated accordions:
- Content height animates from `0 → auto` over 0.4s
- Plus symbol fades to minus; symbol background transitions to orange accent
- Only one accordion can be open at a time (others close automatically)

---

## Page-by-Page Structure

### Homepage (frontpage.php)

**Section 1 — Hero Banner** (full viewport height, dark inverted background):
- Full-height dark section with `backdrop-filter: invert(100%)`
- Multiple floating 3D dodecahedron wireframes at different positions and scales
- Large heading: "APEX DIGITAL" (bold) + "The Agency that meets all digital needs." (thin variant)
- Subtitle paragraph in white
- Two CTAs side by side:
  - **"Our Services"** — orange pill button with black arrow circle
  - **"Portfolio"** — text link with arrow circle
- **Circular "Scroll down" SVG text** rotating continuously (360° on scroll), with a down-arrow button at center
- Animated lines decoration in the background

**Section 2 — SEO Services** (light background):
- Two-column layout (text left 5/12, image right 5/12)
- Large heading: "Search Engine Optimization"
- Body text + bullet list with **custom icon bullets** (small colored circular icons + text)
  - Keyword & Competitor Research, On-Page Optimization, Technical SEO, Link Building, Local SEO, Content Strategy
- Orange CTA button: "Free SEO audit + strategy"
- Right side: Full-height device mockup image (laptop showing "SEO" with keywords), with `mil-scale` parallax effect and decorative animated lines behind it

**Section 3 — Web Design Services** (dark inverted background):
- Subtitle right-aligned with horizontal line: "Professionals focused on growing your brand."
- **Giant centered headline:** "WE **Handle** *The* Web **Design** *for you.*" with inline orange CTA button "Get a free AUDIT!"
- **3-column service card grid** below, separated by thin white border lines:
  - "Understanding Your Vision" / "Designing and Building" / "Launch and Growth"
  - Each card: title (h5), hidden description that reveals on hover, small orange arrow button that scales from 0.3 to 1.0 on hover
  - Orange progress bar animates across top of card on hover (width 0% → 100%)

**Section 4 — Digital Marketing** (light background):
- Two-column layout (text left ~50%, image right)
- Heading: "Digital Marketing & Content Moderation"
- Bullet list with circular icons: Audience Research, Ad Creation, A/B Testing, Budget Optimization, Reporting
- Orange CTA: "Read more"
- Tagline: "We **deliver** exceptional **results.**"
- Right side: Phone mockup with social media icons (Facebook, Instagram, TikTok, Google Ads) floating around it, with parallax scale effect

**Section 5 — FAQ** (soft gray background):
- Centered section title using typographic splitting: "**F**requently **A**sked **Q**uestions" with first letters bold, rest thin
- 6 accordion items in a centered single column (6/12 width):
  - Web design services, agency pricing, SEO cost, SEO for small businesses, PPC explained, PPC necessity
  - Each: uppercase label text + plus/minus toggle with GSAP animation

**Section 6 — Partners Carousel** (soft gray background, continuation):
- Infinite auto-scrolling Swiper carousel (5000ms speed, no delay, linear timing)
- 4 logos visible (desktop), 2 on mobile, with 30px spacing
- Partner logos include: Robin Ruth, Simon Hegele, PhytoLife, Memoriez, Musti ja Mirri, Manekin, Fili, Julius Spital, Business Garden, Demium, ExpensePoint, Auge, Bain & Company, Accountor, Euphoria, Fit Residence, Goldsmith, Goody's

**Section 7 — Footer** (dark background):
- 3-column layout:
  - Left: "Apex Digital" logo text + newsletter email signup (pill input with orange arrow submit)
  - Center: Footer navigation (Home, Portfolio, Services, Contact, Blog) — large text (28px), hover shifts right with orange color
  - Right: Policy links (Privacy Policy, Terms, Cookie Policy) — small muted text

---

### Services Page

**Banner** (dark inverted background):
- Breadcrumbs: Homepage / Services
- Large heading: "This is *what* we do *best*"
- Down arrow link: "Our services"

**Services Grid** (dark inverted, continuation):
- Animated lines decoration on left
- **2-column card layout** with offset positioning:
  - **Web Development:** Title, description, service list (Competitive Rates, Custom Development, Accessibility & SEO First, Dedicated Hosting), "Read more" link
  - **Search Engine Optimization:** Organic Traffic, Conversions, Expertise & Authority, Functionality Speed
  - **Digital Marketing:** PPC, AD Creation, Social Media Management, Budget Optimization
- Cards use `.mil-more` cursor interaction (cursor expands with "More" text on hover)
- Alternating offset via `margin-top: 60px` on odd cards

**Call to Action** (soft gray):
- "Let's make an *impact* together. Ready *when you are*"
- "Contact us" orange button

---

### Portfolio Page

- Full-screen **Swiper portfolio slider** with parallax effects
- Each slide contains:
  - Large cover image frame (height = viewport - 360px)
  - Description bar at bottom (180px, gray background): client label, date, project title, "View Project" button
  - Image parallax scale effect on slide transition (`data-swiper-parallax-scale="1.3"`)
- **Mousewheel navigation** enabled
- **Navigation controls:** Fraction pagination (1 / 5) + prev/next arrow buttons in pill container
- Uses `.mil-drag` cursor state (expanded cursor with drag arrow icon)

### Single Portfolio Item

- Breadcrumb: Homepage / Portfolio / [Project Name]
- **Two-column layout:**
  - Left (4/12): Client name + logo, project description sections (About, Project Goal, Steps Taken, Results), "Visit website" external link
  - Right (7/12): Gallery of project images in horizontal frames with Fancybox lightbox zoom buttons
- Prev/Next project navigation at bottom with "All projects" center link

---

### Blog Page

- Banner: "Exploring *the World* Through Our *Blog*" with down-arrow "Publications" link
- **Popular Publications** section (soft gray): 2-column blog card grid
- **Main blog listing** with AJAX category filtering
- **Newsletter CTA** at bottom: "Stay up-to-date *with the* latest news by *subscribing* to our *newsletter!*"
- Blog cards: Cover image (65% padding-bottom ratio), labels (category + date), title, excerpt, "Read more" link. Image scales to 1.05 on hover.

### Single Blog Post

- Breadcrumbs + title banner with animated dodecahedron
- Full article content
- Share/navigation

---

### Contact Page

- Breadcrumbs: Homepage / Contact
- Large heading: "Let's *Talk*"
- Contact Form 7 integration below (full-width form with underline-style inputs)

---

### 404 Page

- Full-screen dark banner with large dodecahedron
- **Glitch-animated "404" text** using CSS `clip-rect` animation, with orange and gray text shadows that shift and flicker
- "Oops! Something went wrong :(" message
- "Back to homepage" orange button

---

## Interactive Elements to Preserve

1. **Buttons:** Orange pill shape (`border-radius: 70px`), 70px height, with embedded black circle arrow icon. Scale to 1.015 and brighten on hover; inner arrow scales to 1.15.
2. **Text links:** Uppercase, 12px, letter-spacing 2px, with circular arrow icon (40px). Arrow grows on hover.
3. **Service cards (small):** Orange top-border animates from width 0→100% on hover; hidden description fades in; arrow button scales from 0.3→1.0.
4. **Service cards (large/other):** Background turns orange on hover.
5. **Blog cards:** Cover image zooms to `scale(1.05)` on hover.
6. **Team cards:** Overlay appears on hover with description text sliding up; orange bottom-border animates.
7. **Image frames:** Zoom button fades in on hover.
8. **Footer menu links:** Shift right 10px on hover, turn orange.
9. **Scroll progress bar:** 4px wide orange bar on right edge, height tracks scroll position.

---

## Responsive Breakpoints

| Breakpoint | Key changes |
|---|---|
| **< 1400px** | H1 shrinks to 74px; secondary dodecahedrons hidden |
| **< 1200px** | Frame collapses to 90px fixed top bar with blurred dark background; bottom frame elements hidden; menu centered |
| **< 992px** | Most dodecahedrons/lines hidden; progress bar hidden; heading sizes reduce; columns stack vertically |
| **< 768px** | Smallest heading sizes; text-images hidden; complex-text columns vertically; portrait frames limited to 400px |

---

## Design Enhancement Goals (for the redesign)

While preserving all the above animation DNA, please enhance:

1. **Visual hierarchy on the homepage:** The current layout jumps between service sections without clear visual delineation. Add stronger section transitions and consider numbered steps or visual indicators.
2. **Service card grid:** The 3-column dark grid cards currently hide their descriptions until hover, which means the cards look mostly empty by default. Consider showing a short preview by default.
3. **Mobile experience:** Ensure all sections look intentional on mobile — many elements are simply hidden rather than adapted.
4. **CTA prominence:** The "Get a free AUDIT!" buttons compete with section content. Give them a clearer visual lane.
5. **Portfolio showcase on homepage:** Currently the homepage lacks a portfolio teaser. Consider adding a featured work section.
6. **Testimonials/Social proof:** The homepage has a reviews slider in the JS but no reviews section in the template — consider adding one.
7. **Footer refinement:** Add social media icons and polish the newsletter input styling.
8. **Consistency in icon bullet lists:** Both SEO and Digital Marketing sections use icon bullets — standardize their sizing and spacing.
9. **Contact page depth:** Currently very bare (just a form). Add office info, map, or supplementary content.

---

## Summary for Stitch

Design a sleek, dark-themed, animation-forward digital agency website for "Apex Digital" with the following DNA:
- **Color:** Black + orange `#FF9800` + white + near-white gray
- **Font:** Outfit (Google Fonts), mixing weight 500 and weight 100 in headings for dramatic typographic contrast
- **Animations:** GSAP scroll-triggered fade-up entrances, parallax images, continuously rotating 3D CSS dodecahedron wireframes, smooth Swup page transitions with black curtain, custom cursor, orange scroll progress bar, accordion toggle animations, infinite logo carousel
- **Layout:** Bootstrap grid, alternating dark (invert-filtered) and light sections, fixed floating "frame" with logo/menu/progress
- **Pages:** Homepage (hero + SEO + web design services + digital marketing + FAQ + partners + footer), Services, Portfolio (slider), Single Portfolio (gallery), Blog, Contact, 404 (glitch text)
- **Personality:** Cinematic, premium, technically sophisticated. Every scroll reveals content with intention. The dodecahedron wireframes are the visual signature. Orange is the electric accent that cuts through the darkness.
