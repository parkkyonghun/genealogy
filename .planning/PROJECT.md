# Family Genealogy App

## What This Is

A customized Laravel-based genealogy management application for personal/family use. Forked from a template and tailored with warm, family-oriented aesthetics, Khmer-first localization, and a tree-themed visual identity. Manages family trees, person records, relationships, photos, and GEDCOM data for extended family research.

## Core Value

**Family connection through visual storytelling** — Preserve and present family heritage in a warm, inviting interface that feels personal, not clinical.

## Requirements

### Validated

<!-- Existing capabilities from forked codebase -->

- ✓ User authentication with teams (multi-tenant) — existing
- ✓ Person CRUD with family relationships — existing
- ✓ GEDCOM 5.5/7.0 import/export — existing
- ✓ Activity logging — existing
- ✓ Multi-language support (Khmer + 8 others) — existing
- ✓ Database backups — existing
- ✓ PostgreSQL database — migrated from MySQL
- ✓ Warm/family-oriented visual redesign — v1.0
- ✓ Natural/earthy color palette — v1.0
- ✓ Tree/genealogy-themed logo — v1.0
- ✓ Custom design images — v1.0
- ✓ Khmer as primary language — v1.0

## Current Milestone: v1.1 Backend Stabilization

**Goal:** Fix photo upload functionality and ensure PostgreSQL integration is solid.

**Target features:**
- Photo upload fix (person photos not saving)
- Verify PostgreSQL compatibility for all features
- Ensure file storage paths work correctly

### Out of Scope

- Changing core Laravel architecture — template structure preserved
- Adding new database entities — current models sufficient
- Complex feature additions — UI/content focus only

## Context

This is a **forked template** being customized for personal family use. The original codebase provides:
- Laravel 11 + Jetstream + Livewire + TallStackUI stack
- Multi-tenant team-based data isolation
- Person model with complex family relationships (parents, children, partners)
- GEDCOM genealogical data interchange support
- 9 supported languages including Khmer

**Design inspiration:** Family heritage, natural elements, warm community feeling.

## Context

This is a **forked template** being customized for personal family use. The original codebase provides:
- Laravel 11 + Jetstream + Livewire + TallStackUI stack
- Multi-tenant team-based data isolation
- Person model with complex family relationships (parents, children, partners)
- GEDCOM genealogical data interchange support
- 9 supported languages including Khmer
- PostgreSQL database (migrated from MySQL)

**Design inspiration:** Family heritage, natural elements, warm community feeling.

## Constraints

- **Tech stack**: Laravel 11, Livewire, Tailwind CSS — do not change
- **Database**: PostgreSQL — do not revert to MySQL
- **Localization**: Khmer primary, English secondary — all UI strings
- **Visual style**: Warm, family-oriented — not corporate or clinical

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| PostgreSQL database | Better performance, modern stack | ✓ Working |
| Warm/family-oriented design | Personal use, heritage preservation | ✓ Validated |
| Natural/earthy colors | Complement genealogy theme, feel organic | ✓ Validated |
| Tree-themed logo | Visual connection to family tree concept | ✓ Validated |
| Khmer-first localization | Primary audience speaks Khmer | ✓ Validated |

---
*Last updated: 2026-03-21 after v1.1 milestone start*
