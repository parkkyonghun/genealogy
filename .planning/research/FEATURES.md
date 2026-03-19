# Genealogy/Family Tree Application UI/UX Features

Research document for warm, family-oriented genealogy application design.

---

## TABLE STAKES

Essential features that any modern application must have to be considered viable. These form the baseline user expectations.

### Clean Navigation

| Feature | Description | Implementation Notes |
|---------|-------------|---------------------|
| **Persistent Navigation** | Always-visible nav bar or sidebar | Fixed header with key sections (Tree, Search, Profile) |
| **Breadcrumb Navigation** | Show current location in hierarchy | Especially important for deep tree exploration |
| **Clear CTAs** | Primary actions prominently placed | Use consistent placement across pages |
| **Responsive Hamburger Menu** | Mobile-first collapsible nav | Essential for mobile family users |
| **Skip Navigation Links** | Accessibility requirement | For keyboard/screen reader users |

### Readable Typography

| Feature | Description | Best Practices |
|---------|-------------|----------------|
| **Sufficient Font Size** | Minimum 16px body text | 18px+ recommended for elderly accessibility |
| **High Contrast Text** | WCAG AA minimum (4.5:1 ratio) | 7:1 ratio preferred for AAA compliance |
| **Readable Font Family** | Sans-serif for UI, serif options for content | Consider system fonts for performance |
| **Consistent Line Height** | 1.5-1.6 for body text | Prevents text crowding |
| **Scalable Units** | Use rem/em, not px | Allows browser zoom without breaking layout |

### Intuitive Forms

| Feature | Description | Best Practices |
|---------|-------------|----------------|
| **Auto-save** | Prevent data loss | Save draft every 30 seconds |
| **Inline Validation** | Show errors immediately | Use green checkmarks for success |
| **Smart Defaults** | Pre-fill common values | e.g., country, date format based on locale |
| **Date Picker** | Calendar for date selection | Support approximate dates (circa, unknown) |
| **Smart Autocomplete** | Reduce typing errors | For names, places, relationships |
| **Clear Labels** | Above-field placement | Avoid placeholder-only labels |

### Basic Accessibility (WCAG 2.1 AA)

| Feature | Description |
|---------|-------------|
| **Keyboard Navigation** | Full functionality without mouse |
| **Screen Reader Support** | Proper ARIA labels and landmarks |
| **Focus Indicators** | Visible focus states for all interactive elements |
| **Color Independence** | Information not conveyed by color alone |
| **Touch Targets** | Minimum 44x44px on mobile |

---

## DIFFERENTIATORS

Features that elevate the application beyond basic functionality and create emotional connection with users.

### Warm Color Schemes

#### Palette Direction: Heritage Warmth

| Color Role | Recommendation | Rationale |
|------------|----------------|-----------|
| **Primary** | Terracotta, warm amber, or burgundy | Evokes warmth, tradition, heritage |
| **Secondary** | Cream, ivory, soft sage | Grounding, natural, calming |
| **Accent** | Muted gold, dusty rose | Highlights without overwhelming |
| **Background** | Warm white (#FFF8F0) or parchment tones | Softer than pure white, easier on eyes |
| **Text** | Warm charcoal (#3D3D3D) over pure black | Reduces eye strain |

#### Example Palettes

**Heritage Warm:**
```
Primary:   #B87333 (Copper)
Secondary: #F5E6D3 (Warm Cream)
Accent:    #C9A227 (Antique Gold)
Background: #FFF8F0 (Warm White)
Text:      #3D3531 (Warm Charcoal)
```

**Natural Earth:**
```
Primary:   #8B5A2B (Saddle Brown)
Secondary: #E8DFD0 (Parchment)
Accent:    #6B8E23 (Olive Green)
Background: #FAF6F1 (Off White)
Text:      #2F2F2F (Soft Black)
```

### Tree Visualizations

#### Visualization Types

| Type | Best For | Considerations |
|------|----------|----------------|
| **Top-down Hierarchical** | Traditional family view | Best for clear generations |
| **Horizontal Fan Chart** | Showing siblings and spouses | Good for large families |
| **Circular/Radial** | Visual impact, artistic | Better for smaller trees |
| **Timeline View** | Chronological understanding | Life events, migrations |
| **DNA/Genetic View** | Genetic connections | Scientific exploration |

#### Technical Libraries

| Library | Framework | Features | GitHub |
|---------|-----------|----------|--------|
| **react-d3-tree** | React | Collapsible nodes, custom styling, zoom/pan | 2.4k stars |
| **family-chart** | Any | D3-powered, visual builder, multi-framework | Active |
| **react-family-tree** | React | Lightweight, simple API | 3.2k stars |
| **pedigree-chart** | React | GA4GH standard, Canvas-based | Medical-grade |

#### Visualization Best Practices

- **Progressive Disclosure**: Start collapsed, allow drill-down
- **Relationship Labels**: Show "father of", "married to", etc.
- **Photo Integration**: Show profile photos on nodes
- **Color Coding**: Optional by branch, region, or generation
- **Export Options**: PDF, image, SVG for printing

### Heritage Aesthetics

| Element | Implementation |
|---------|----------------|
| **Subtle Textures** | Paper grain, linen backgrounds at low opacity |
| **Elegant Borders** | Double lines, ornamental dividers for sections |
| **Classic Typography** | Optional serif fonts (Lora, Merriweather) for headings |
| **Vintage Accents** | Subtle flourish icons, heritage-style badges |
| **Muted Photography Filters** | Sepia, warm tones for historical photos |
| **Watermarks** | Optional heritage-style watermarks on exports |

### Family-Oriented UI Patterns

#### Welcoming Onboarding

| Pattern | Description |
|---------|-------------|
| **Progressive Profiling** | Ask for minimal info first, expand over time |
| **Template Starters** | "Start with yourself", "Import from spreadsheet" |
| **Quick Add Mode** | Fast entry without full form |
| **Tutorial Overlays** | Contextual hints for first-time users |
| **Sample Data Option** | Allow exploring with demo family |

#### Collaborative Features

| Feature | Description |
|---------|-------------|
| **Family Sharing** | Invite relatives with role-based permissions |
| **Comment/Notes** | On profiles, photos, events |
| **Activity Feed** | See recent family contributions |
| **Discussion Threads** | On branches, ancestors, photos |
| **Real-time Collaboration** | Multiple editors, presence indicators |

#### Emotional Touchpoints

| Feature | Description |
|---------|-------------|
| **Memory Preservation** | Stories, anecdotes attached to profiles |
| **Milestone Markers** | Birthdays, anniversaries, reunions |
| **Relationship Discovery** | "Did you know?" facts, common ancestors |
| **Heritage Mapping** | Geographic visualization of origins |
| **Time Capsule** | Add memories for future generations |

---

## LOCALIZATION: KHMER LANGUAGE

Khmer (Central) presents unique considerations for genealogy applications.

### Directionality

| Aspect | Consideration |
|--------|---------------|
| **Writing Direction** | LTR (left-to-right) - Khmer is NOT RTL | 
| **Text Alignment** | Left-aligned body text, may vary by content |
| **Number Formatting** | Western numerals (1, 2, 3) standard |
| **Date Format** | dd/mm/yyyy or d/mm/yyyy (Khmer calendar optional) |

### Typography Requirements

| Requirement | Details |
|-------------|---------|
| **Font Selection** | Use Khmer Unicode fonts: Khmer OS, Khmer OS Battambang, Hanuman |
| **Font Loading** | Self-host fonts or use Google Fonts with Khmer support |
| **Font Stacking** | Fallback chain: Khmer font -> system-ui -> sans-serif |
| **Line Breaking** | Use CSS `line-break: auto` for proper Khmer word wrap |
| **Font Sizing** | Khmer text may need slightly larger sizes (1.1x) for readability |

### Implementation Example

```css
/* Khmer Typography */
body[lang="km"] {
  font-family: 'Khmer OS Battambang', 'Khmer OS', 
               'Noto Sans Khmer', system-ui, sans-serif;
  font-size: 1.1em; /* Slightly larger for readability */
}

/* Proper rendering */
.khmer-text {
  -webkit-font-smoothing: antialiased;
  text-rendering: optimizeLegibility;
}
```

### Cultural Considerations

| Aspect | Recommendation |
|--------|----------------|
| **Honorifics** | Support Khmer titles: "Bong", "Mek", "Pa", "Maa" |
| **Name Order** | Khmer names (single name or family-first) |
| **Nicknames** | Often used; display prominently |
| **Photo Layouts** | Mirrored layouts for RTL sections if adding Arabic support later |
| **Festival Integration** | Khmer New Year (April), Pchum Ben markers |

### Localization Checklist

- [ ] All UI strings externalized to translation files
- [ ] Date/time formatted per locale conventions
- [ ] Number formatting (decimals, thousands separators)
- [ ] Pluralization rules for Khmer
- [ ] Gender-neutral or culturally appropriate pronouns
- [ ] RTL support architecture (even if Khmer is LTR)
- [ ] Khmer font subsetting for performance (200KB+ typical)

---

## IMAGE & LOGO INTEGRATION

### Photo Best Practices

| Aspect | Best Practice |
|--------|---------------|
| **Profile Photos** | Circular crop, minimum 200x200px display, responsive |
| **Aspect Ratios** | 3:4 portrait for faces, 16:9 for landscapes |
| **Formats** | WebP primary, JPEG fallback, PNG for transparency |
| **Thumbnails** | Lazy loading, blur-up placeholder |
| **Max Upload** | 10-20MB per photo, auto-compress for web |
| **EXIF Handling** | Strip location data for privacy unless opted in |

### Family Tree Node Images

| Approach | Pros | Cons |
|----------|------|------|
| **Circle Avatar** | Clean, consistent | No full face, limited identity |
| **Rounded Rectangle** | Modern, shows more | Inconsistent if photos vary |
| **Full Photo Frame** | Rich detail | Busy tree, small sizes |
| **Silhouette Fallback** | Professional when no photo | Less personal |

### Logo Integration

| Context | Recommendation |
|---------|----------------|
| **Header Logo** | Left-aligned (LTR), link to home |
| **Favicon** | Simplified mark, works at 16x16px |
| **Export Watermark** | Subtle, bottom corner, 10-20% opacity |
| **Print Materials** | Vector format (SVG), CMYK color |
| **Social Sharing** | OG image 1200x630px, app icon 1024x1024px |

### Image UI Components

| Component | Description |
|-----------|-------------|
| **Photo Gallery** | Grid view, lightbox, swipe navigation |
| **Before/After** | Side-by-side or slider for old photo restoration |
| **Photo Timeline** | Chronological view with zoom |
| **Tagging** | Tag people in photos, face detection (optional) |
| **Privacy Controls** | Per-photo visibility settings |

---

## ACCESSIBILITY FOR FAMILY AUDIENCES

Genealogy apps serve multi-generational users with varying abilities.

### Senior-Friendly Design

#### Vision Considerations

| Feature | Recommendation |
|---------|----------------|
| **Font Size Options** | User-adjustable, 3 levels (normal, large, extra-large) |
| **High Contrast Mode** | Toggle for increased contrast |
| **Color Blind Modes** | Protanopia, deuteranopia safe palettes |
| **Reading Mode** | Simplified view, larger text, less clutter |
| **VoiceNarration** | Read-aloud for profiles, stories |

#### Motor/Interaction Design

| Feature | Recommendation |
|---------|----------------|
| **Large Touch Targets** | 48x48px minimum, 56x56px for primary actions |
| **Gesture Alternatives** | Tap always works, not just swipe |
| **Auto-complete** | Reduce typing burden |
| **Confirmation Dialogs** | Prevent accidental deletions |
| **Undo Capability** | 30-second undo window for mistakes |

#### Cognitive Accessibility

| Feature | Recommendation |
|---------|----------------|
| **Progressive Disclosure** | Don't overwhelm with options |
| **Consistent Patterns** | Same UI patterns throughout |
| **Clear Labels** | Descriptive, not just icons |
| **Help Tooltips** | Contextual, dismissible |
| **Simplified Views** | Toggle for reduced complexity |

### Child-Friendly Considerations

| Feature | Recommendation |
|---------|----------------|
| **Visual Storytelling** | Photos with minimal text |
| **Gamification** | Badges, achievements, progress indicators |
| **Age-Appropriate Content** | Family-safe content filters |
| **Parental Controls** | Moderation for young users |
| **Activity Suggestions** | "Add a photo of grandma", guided tasks |

### Universal Design Principles

| Principle | Application |
|-----------|-------------|
| **Equitable Use** | Same features work for all abilities |
| **Flexibility in Use** | Multiple input methods, preferences |
| **Simple and Intuitive** | Clear language, predictable behavior |
| **Perceptible Information** | Multi-sensory feedback |
| **Tolerance for Error** | Prevent mistakes, easy recovery |
| **Low Physical Effort** | Minimal clicks, optional voice input |
| **Size and Space** | Appropriate for all, including mobility aids |

### Accessibility Testing

| Method | Frequency |
|--------|-----------|
| **Screen Reader Testing** | VoiceOver, NVDA, JAWS |
| **Keyboard-only Navigation** | Every release |
| **Color Contrast Audit** | Automated + manual |
| **Senior User Testing** | 2-3 participants, 60+ age group |
| **Child User Testing** | With parental consent, 8-12 age group |
| **WCAG Compliance Check** | Automated tools (axe, Lighthouse) |

---

## IMPLEMENTATION PRIORITY

### Phase 1: Table Stakes (MVP)

- Clean navigation with mobile support
- Basic tree visualization (top-down hierarchical)
- Profile creation with photo upload
- Form inputs with validation
- Core accessibility (keyboard, screen reader basics)

### Phase 2: Core Differentiators

- Warm color theming implementation
- Enhanced tree visualizations (multiple views)
- Heritage aesthetics for export/print
- Khmer localization basics
- Photo gallery functionality

### Phase 3: Family Features

- Sharing and collaboration
- Activity feeds
- Memory/story preservation
- Multi-generational accessibility modes
- Full localization (Khmer + others)

### Phase 4: Polish & Excellence

- Advanced accessibility features
- Child-friendly modes
- AI-assisted features (photo restoration, suggestions)
- Custom heritage theming options
- Offline capabilities

---

## RESOURCES & REFERENCES

### Design Inspiration

- Archoral genealogy platform UX case study
- MobileFamilyTree app for iOS/macOS
- Treemily (artistic family tree visualization)
- FamilySearch for enterprise genealogy patterns

### Technical Libraries

- [react-d3-tree](https://www.npmjs.com/package/react-d3-tree) - React tree visualization
- [family-chart](https://github.com/donatso/family-chart) - D3 family tree
- [pedigree-chart](https://github.com/TrakGene/pedigree-chart) - Medical-grade pedigree

### Accessibility Standards

- [WCAG 2.1 Guidelines](https://www.w3.org/WAI/WCAG21/quickref/)
- [Inclusive Design Principles](https://inclusivedesignprinciples.org/)
- [Age-inclusiveness UX checklist](https://www.nngroup.com/articles/usability-for-senior-citizens/)

### Khmer Language Resources

- [Unicode Consortium - Khmer Script](https://unicode.org/charts/PDF/U1780.pdf)
- [Khmer Fonts - Google Noto](https://fonts.google.com/noto/specimen/Noto+Sans+Khmer)
- [W3C Internationalization](https://www.w3.org/International/)

---

*Document Version: 1.0*
*Last Updated: March 2026*
