# Requirements: Family Genealogy App

**Defined:** 2026-03-19
**Last Updated:** 2026-03-21
**Core Value:** Family connection through visual storytelling — Preserve and present family heritage in a warm, inviting interface that feels personal, not clinical.

## v1.0 Requirements (Completed)

### Visual Design
- [x] **DESIGN-01**: Warm/earthy color palette applied throughout
- [x] **DESIGN-02**: Custom Tailwind theme with CSS variables
- [x] **DESIGN-03**: Heritage-inspired card styling
- [x] **DESIGN-04**: Responsive design optimized for all devices

### Logo & Branding
- [x] **BRAND-01**: Tree/genealogy-themed logo design
- [x] **BRAND-02**: Logo integrated into navigation header
- [x] **BRAND-03**: Favicon matching the tree theme

### Typography
- [x] **TYPE-01**: Khmer fonts (Hanuman, Koulen) properly configured
- [x] **TYPE-02**: Readable font sizes meeting WCAG AA standards
- [x] **TYPE-03**: Consistent heading hierarchy throughout

### Content & Copy
- [x] **COPY-01**: Primary UI strings in Khmer
- [x] **COPY-02**: Welcome messages and page headings in Khmer
- [x] **COPY-03**: Person field labels in Khmer
- [x] **COPY-04**: Placeholder text appropriate for family use

### Images & Assets
- [x] **ASSET-01**: Custom hero/welcome images
- [x] **ASSET-02**: Empty state illustrations
- [x] **ASSET-03**: Consistent image styling across the app

## v1.1 Requirements (Backend Stabilization)

### Photo Upload Fix

- [x] **UPLOAD-01**: Photos upload successfully and save to storage
- [x] **UPLOAD-02**: Multiple image sizes are generated (original, 096, 384)
- [x] **UPLOAD-03**: Watermark is applied when enabled
- [x] **UPLOAD-04**: Upload errors are logged and displayed to user
- [x] **UPLOAD-05**: Photo gallery displays uploaded photos correctly

### PostgreSQL Verification

- [x] **PG-01**: Database connections work with PostgreSQL
- [x] **PG-02**: File uploads don't depend on database (filesystem-only)
- [x] **PG-03**: All queries are compatible with PostgreSQL

## v2 Requirements (Deferred)

### Tree Visualization Features

- **VIS-01**: Interactive family tree visualization (top-down or radial view)
- **VIS-02**: Relationship highlighting and filtering
- **VIS-03**: Export tree as image or PDF
- **VIS-04**: Animated transitions between views

### Advanced Customization

- **CUST-01**: Theme switcher (warm/dark modes)
- **CUST-02**: Font size adjustment for accessibility
- **CUST-03**: Custom color palette selection

## Out of Scope

| Feature | Reason |
|---------|--------|
| Complex GEDCOM validation rules | Core import/export sufficient for v1 |
| Real-time collaboration features | Personal/family focus, add later if needed |
| Advanced charting/statistics | Focus on basic tree view first |
| Mobile app | Web-first approach, responsive design sufficient |
| Social media sharing | Privacy-focused, can add later |

## Traceability

| Requirement | Phase | Status |
|-------------|-------|--------|
| DESIGN-01 | Phase 1 | Complete |
| DESIGN-02 | Phase 1 | Complete |
| DESIGN-03 | Phase 1 | Complete |
| DESIGN-04 | Phase 1 | Complete |
| BRAND-01 | Phase 1 | Complete |
| BRAND-02 | Phase 1 | Complete |
| BRAND-03 | Phase 1 | Complete |
| TYPE-01 | Phase 1 | Complete |
| TYPE-02 | Phase 1 | Complete |
| TYPE-03 | Phase 1 | Complete |
| COPY-01 | Phase 1 | Complete |
| COPY-02 | Phase 1 | Complete |
| COPY-03 | Phase 1 | Complete |
| COPY-04 | Phase 1 | Complete |
| ASSET-01 | Phase 1 | Complete |
| ASSET-02 | Phase 1 | Complete |
| ASSET-03 | Phase 1 | Complete |
| UPLOAD-01 | Phase 3 | Complete |
| UPLOAD-02 | Phase 3 | Complete |
| UPLOAD-03 | Phase 3 | Complete |
| UPLOAD-04 | Phase 3 | Complete |
| UPLOAD-05 | Phase 3 | Complete |
| PG-01 | Phase 3 | Complete |
| PG-02 | Phase 3 | Complete |
| PG-03 | Phase 3 | Complete |
| VIS-01 | Future | Deferred |
| VIS-02 | Future | Deferred |
| VIS-03 | Future | Deferred |
| VIS-04 | Future | Deferred |
| CUST-01 | Future | Deferred |
| CUST-02 | Future | Deferred |
| CUST-03 | Future | Deferred |

**Coverage:**
- v1 requirements: 16 total (all complete)
- v1.1 requirements: 8 total (all complete)
- Mapped to phases: 24
- Unmapped: 0 ✓

---
*Requirements defined: 2026-03-19*
*Last updated: 2026-03-21 after Phase 3 completion*
