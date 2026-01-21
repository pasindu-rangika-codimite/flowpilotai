# Single Page Website Project

A responsive single-page website built with **HTML**, **Pure CSS**, and **JavaScript**.

---

## 📁 Project Structure

```
n8n-wrokflow-web/
├── build.js                    # Build script (combines & minifies CSS)
├── package.json                # Node.js dependencies
├── tailwind.config.js          # Tailwind configuration (optional)
├── README.md                   # This documentation
├── agent.md                    # AI Agent instructions for Figma MCP
│
├── public/                     # Main website files
│   ├── home.html               # Main HTML page (single page)
│   └── css/                    # Responsive CSS files
│       ├── xxl.css             # Extra Extra Large screens (≥1400px) - BASE STYLES
│       ├── xl.css              # Extra Large screens (≥1200px)
│       ├── lg.css              # Large screens (≤1199.98px)
│       ├── md.css              # Medium screens (≤991.98px)
│       ├── sm.css              # Small screens (≤767.98px)
│       ├── xs.css              # Extra Small screens (≤575.98px)
│       └── fonts/              # Custom fonts (NewsGothicStd family)
│
├── wp-content/                 # Assets folder
│   └── uploads/                # Images and media files
│       └── *.png, *.jpg, etc.  # All image assets
│
└── .build/                     # Build output (auto-generated)
    ├── combined.css            # Combined CSS
    └── combined.min.css        # Minified CSS for production
```

---

## 🎨 Responsive CSS Architecture

This project uses a **Mobile-First approach with breakpoint-specific CSS files**. Each CSS file targets a specific screen size using media queries.

### CSS Files & Breakpoints

| File      | Breakpoint                   | Target Devices                  |
| --------- | ---------------------------- | ------------------------------- |
| `xxl.css` | Base styles (no media query) | Desktop ≥1400px (default)       |
| `xl.css`  | `max-width: 1399.98px`       | Large Desktop (1200px - 1399px) |
| `lg.css`  | `max-width: 1199.98px`       | Small Desktop / Laptop          |
| `md.css`  | `max-width: 991.98px`        | Tablet (Landscape)              |
| `sm.css`  | `max-width: 767.98px`        | Tablet (Portrait)               |
| `xs.css`  | `max-width: 575.98px`        | Mobile Phones                   |

### How It Works

1. **`xxl.css`** - Contains ALL base styles (colors, fonts, layouts, animations)
2. **`xl.css` to `xs.css`** - Contains ONLY override styles for that breakpoint
3. CSS files are loaded in order (largest to smallest) using media queries
4. Smaller screens inherit styles from larger screens, only overriding what's needed

### CSS Loading Order in HTML

```html
<link rel="stylesheet" href="./css/xxl.css" />
<!-- Base styles -->
<link rel="stylesheet" href="./css/xl.css" />
<!-- XL overrides -->
<link rel="stylesheet" href="./css/lg.css" />
<!-- LG overrides -->
<link rel="stylesheet" href="./css/md.css" />
<!-- MD overrides -->
<link rel="stylesheet" href="./css/sm.css" />
<!-- SM overrides -->
<link rel="stylesheet" href="./css/xs.css" />
<!-- XS overrides -->
```

### CSS Variables (Defined in xxl.css)

```css
:root {
  /* Font families */
  --header-font: "Inter", sans-serif;
  --paragraph-font: "Poppins", sans-serif;

  /* Header text sizes */
  --h1-size: 75px;
  --h2-size: 64px;
  --h3-size: 20px;
  --p-size: 16px;

  /* Light theme colors */
  --header-main-color: #000;
  --header-highlight-color: #036dee;
  --paragraph-color: #34352f;
  --background-white: #fff;

  /* Dark theme colors */
  --header-dark-color: #fff;
  --paragraph-dark-color: #fff;
  --background-dark: #000;
}
```

---

## 🔧 Writing Responsive CSS

### Example: Responsive Typography

**xxl.css (Base - Desktop)**

```css
h1 {
  font-size: var(--h1-size); /* 75px */
}
```

**lg.css (Laptop)**

```css
@media (max-width: 1199.98px) {
  h1 {
    font-size: 60px;
  }
}
```

**md.css (Tablet)**

```css
@media (max-width: 991.98px) {
  h1 {
    font-size: 48px;
  }
}
```

**xs.css (Mobile)**

```css
@media (max-width: 575.98px) {
  h1 {
    font-size: 32px;
  }
}
```

---

## 📦 External Libraries Used

- **Bootstrap 5.3.3** - Grid system & components
- **AOS (Animate On Scroll)** - Scroll animations
- **GSAP + ScrollTrigger** - Advanced animations
- **Swiper.js** - Touch sliders
- **Plyr** - Video player
- **Bootstrap Icons** - Icon library
- **Animate.css** - CSS animations

---

## 🚀 Build Commands

```bash
# Install dependencies
npm install

# Build CSS (combines & minifies all CSS files)
npm run build
```

---

## 📂 Asset Management

### Images & Media

- Store all images in: `wp-content/uploads/`
- Reference in HTML: `../wp-content/uploads/image-name.png`

### Custom Fonts

- Store font files in: `public/css/fonts/`
- Currently includes: NewsGothicStd font family (eot, ttf, woff, woff2)

---

## 📝 Development Guidelines

1. **Always write base styles in `xxl.css`**
2. **Use CSS variables for consistency**
3. **Only add override styles in breakpoint files**
4. **Keep media query wrapper in each breakpoint file**
5. **Test on all screen sizes before committing**
6. **Run `npm run build` before deployment**

---

## 🔗 Figma Integration

See [agent.md](agent.md) for instructions on connecting with Figma MCP for automated design-to-code workflow.
