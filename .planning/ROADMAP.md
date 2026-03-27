# Roadmap: Family Genealogy App

## Phase 1: Foundation & Visual Identity
**Goal**: Establish warm, family-oriented visual foundation with Khmer localization
**Requirements**: DESIGN-01, DESIGN-02, DESIGN-03, DESIGN-04, BRAND-01, BRAND-02, BRAND-03, TYPE-01, TYPE-02, TYPE-03, COPY-01, COPY-02, COPY-03, COPY-04, ASSET-01, ASSET-02, ASSET-03
**Status**: Complete

**Success Criteria**:
1. Consistent warm/earthy color palette across all pages
2. Custom tree-themed logo visible in header
3. Khmer text properly displayed throughout UI
4. Responsive layout working on mobile and desktop

## Phase 2: Enhancement & Polish
**Goal**: Add advanced visual features and usability improvements
**Requirements**: VIS-01, VIS-02, VIS-03, VIS-04, CUST-01, CUST-02

**Deferred from this phase:**
- VIS-03: Export tree as image/PDF — structurally covered, functionally deferred
- CUST-03: Custom color palette selection — advanced settings feature, moved to future phase

**Success Criteria**:
1. Interactive family tree visualization functional
2. Theme customization options working
3. Accessibility features (font sizing) usable
4. All active v1 and v2 requirements covered (VIS-03, CUST-03 deferred)

## Phase 3: Photo Upload Fix
**Goal**: Fix photo upload functionality and verify PostgreSQL compatibility
**Requirements**: UPLOAD-01, UPLOAD-02, UPLOAD-03, UPLOAD-04, UPLOAD-05, PG-01, PG-02, PG-03
**Status**: Complete ✓

**Success Criteria**:
1. Photos upload successfully and save to storage ✓
2. Multiple image sizes generated (original, 096, 384) ✓
3. Watermark applied when enabled ✓
4. Upload errors logged and displayed to user ✓
5. Photo gallery displays uploaded photos correctly ✓
6. All database queries compatible with PostgreSQL ✓

**Changes Made**:
- Added error handling and logging to PersonPhotos.php
- Fixed path consistency using Storage facade
- Fixed PostgreSQL CHAR->VARCHAR and CONCAT->|| in recursive queries

---
*Roadmap created: 2026-03-19*
*Last updated: 2026-03-21 after Phase 3 completion*
