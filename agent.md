# AI Agent Instructions for Figma MCP Integration

This document provides instructions for AI agents (like GitHub Copilot) to understand the project structure and generate code from Figma designs.

---

## 🎯 Project Overview

- **Type**: Single Page Website
- **Technologies**: HTML, Pure CSS, JavaScript
- **Framework**: Bootstrap 5.3.3 (Grid & Components)
- **Animation Libraries**: AOS, GSAP, Animate.css, Swiper.js

---

## 📁 File Structure for Code Generation

### HTML Files

| Location           | Purpose                      |
| ------------------ | ---------------------------- |
| `public/home.html` | Main single-page website     |
| `public/*.html`    | Additional pages (if needed) |

### CSS Files (Responsive Breakpoints)

| File                 | Media Query            | Screen Size       |
| -------------------- | ---------------------- | ----------------- |
| `public/css/xxl.css` | None (base)            | ≥1400px (Desktop) |
| `public/css/xl.css`  | `max-width: 1399.98px` | 1200-1399px       |
| `public/css/lg.css`  | `max-width: 1199.98px` | 992-1199px        |
| `public/css/md.css`  | `max-width: 991.98px`  | 768-991px         |
| `public/css/sm.css`  | `max-width: 767.98px`  | 576-767px         |
| `public/css/xs.css`  | `max-width: 575.98px`  | <576px            |

### Assets

| Location              | Content                    |
| --------------------- | -------------------------- |
| `wp-content/uploads/` | Images, icons, media files |
| `public/css/fonts/`   | Custom font files          |

---

## 🎨 Design Token Mapping (Figma → CSS)

When extracting from Figma, map design tokens to CSS variables:

```css
/* Typography */
--header-font: "Inter", sans-serif; /* For headings */
--paragraph-font: "Poppins", sans-serif; /* For body text */

/* Font Sizes */
--h1-size: 75px; /* Hero headings */
--h2-size: 64px; /* Section headings */
--h3-size: 20px; /* Sub-headings */
--p-size: 16px; /* Body text */

/* Colors - Light Section */
--header-main-color: #000; /* Primary heading color */
--header-highlight-color: #036dee; /* Accent/brand color */
--paragraph-color: #34352f; /* Body text color */
--background-white: #fff; /* Light background */

/* Colors - Dark Section */
--header-dark-color: #fff; /* Heading on dark bg */
--paragraph-dark-color: #fff; /* Text on dark bg */
--background-dark: #000; /* Dark background */
```

---

## 📐 Responsive Design Rules

### 1. Desktop-First Approach

- Write base styles in `xxl.css`
- Add override styles in smaller breakpoint files

### 2. Breakpoint-Specific CSS Template

**For lg.css, md.css, sm.css, xs.css:**

```css
@media (max-width: [BREAKPOINT]px) {
  /* Override styles only */
  .component {
    /* Changed properties only */
  }
}
```

### 3. Common Responsive Patterns

**Font Size Scaling:**

```
Desktop (xxl): 100% of Figma size
Laptop (lg): 80-90% of desktop
Tablet (md): 70-80% of desktop
Mobile (xs): 50-60% of desktop
```

**Container Widths:**

```
Desktop: max-width: 1320px
Laptop: max-width: 960px
Tablet: max-width: 720px
Mobile: 100% with padding
```

**Layout Changes:**

```
Desktop: Multi-column flex/grid
Tablet: 2 columns or stacked
Mobile: Single column, stacked
```

---

## 🖼️ Image Handling

### Export from Figma

1. Export images as: PNG (photos), SVG (icons/logos)
2. Use 2x resolution for retina displays
3. Optimize file size before adding

### File Naming Convention

```
hero-banner.png
icon-feature-1.svg
logo-dark.png
logo-light.png
bg-section-name.jpg
```

### Save Location

```
wp-content/uploads/[image-name].[ext]
```

### Reference in HTML

```html
<img src="../wp-content/uploads/image-name.png" alt="Description" />
```

---

## 🧩 Component Generation Guidelines

### Section Template

```html
<section id="section-name" class="section-class">
  <div class="container">
    <div class="row">
      <!-- Content here -->
    </div>
  </div>
</section>
```

### Use Bootstrap Classes

- Grid: `row`, `col-lg-6`, `col-md-12`
- Spacing: `py-5`, `mb-4`, `gap-3`
- Flex: `d-flex`, `align-items-center`, `justify-content-between`
- Display: `d-none`, `d-lg-block`

### Animation Attributes (AOS)

```html
<div data-aos="fade-up" data-aos-duration="1000">
  <!-- Animated content -->
</div>
```

---

## 🔄 Workflow: Figma to Code

### Step 1: Analyze Figma Frame

- Identify sections and components
- Note breakpoint variations (Desktop/Tablet/Mobile)
- Extract colors, fonts, spacing values

### Step 2: Generate HTML Structure

- Create semantic HTML in `public/home.html`
- Use Bootstrap grid system
- Add appropriate class names

### Step 3: Write CSS

- Base styles → `xxl.css`
- Tablet overrides → `md.css`
- Mobile overrides → `xs.css`

### Step 4: Export & Add Images

- Export from Figma
- Save to `wp-content/uploads/`
- Update image paths in HTML

### Step 5: Add Interactivity

- Add AOS attributes for scroll animations
- Write JavaScript for dynamic features
- Initialize libraries in script tags

---

## 📋 Checklist for AI Agent

When generating code from Figma:

- [ ] HTML structure follows semantic patterns
- [ ] Bootstrap grid used for layout
- [ ] Base CSS written in `xxl.css`
- [ ] Responsive overrides in appropriate breakpoint files
- [ ] CSS variables used for colors and fonts
- [ ] Images referenced from `wp-content/uploads/`
- [ ] AOS animations added where appropriate
- [ ] All breakpoints tested

---

## 🔌 Figma MCP Server Connection

### What is Figma MCP?

Figma MCP (Model Context Protocol) allows AI agents to directly access Figma design files, extract design tokens, components, and layout information programmatically.

### Prerequisites

1. Figma account with API access
2. Figma Personal Access Token
3. Figma MCP Server installed and configured

### Connection Setup

#### Step 1: Generate Figma Personal Access Token

1. Go to Figma → Settings → Account
2. Scroll to "Personal Access Tokens"
3. Click "Create new token"
4. Copy and save the token securely

#### Step 2: Install Figma MCP Server

```bash
# Using npm
npm install -g @anthropic/figma-mcp-server

# Or using npx (no install)
npx @anthropic/figma-mcp-server
```

#### Step 3: Configure VS Code Settings

Add to your `.vscode/settings.json`:

```json
{
  "mcp.servers": {
    "figma": {
      "command": "npx",
      "args": ["@anthropic/figma-mcp-server"],
      "env": {
        "FIGMA_ACCESS_TOKEN": "your-figma-personal-access-token"
      }
    }
  }
}
```

#### Step 4: Provide Figma File Link

Format: `https://www.figma.com/design/[FILE_ID]/[FILE_NAME]`

Example:

```
https://www.figma.com/design/ABC123xyz/My-Website-Design
```

### How to Use with AI Agent

1. **Share Figma Link**: Paste the Figma file URL in chat
2. **Specify Frame**: Tell which frame/page to convert
3. **Request Generation**: Ask to generate HTML/CSS

Example prompts:

- "Convert the Hero section from this Figma design to HTML/CSS"
- "Generate responsive CSS for the navbar component"
- "Extract all colors and create CSS variables"

---

## 📝 Notes for Future Development

- Keep this file updated as project evolves
- Add new component patterns as they're created
- Document any custom CSS utilities
- Track design system changes from Figma

---

**Last Updated**: January 2026
**Maintained By**: AI Agent / Developer
