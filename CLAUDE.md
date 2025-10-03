# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**duit.ku** is a personal finance management web application built as a **frontend-only Laravel prototype**. This is a UI demonstration project with no database connection - all data is mocked/dummy for showcasing the interface and user flows.

**Key Characteristics:**
- Laravel 12 with Blade templating (view-only routes, no controllers/models)
- Dark minimal design (#000 bg, #171717 cards, #262626 borders, Inter font, Font Awesome icons)
- Mobile-first responsive (bottom-nav on mobile, sidebar on desktop)
- All cards MUST have borders - this is a critical design requirement
- No Livewire, no backend logic, no database at this stage
- Data state managed via `window.__state` in localStorage (see [public/js/main.js](public/js/main.js))

## Architecture

### View-Only Routes
All routes defined in [routes/web.php](routes/web.php) are view-only closures that return Blade views. No controllers are used at this stage.

### Blade Component System
Reusable UI components located in `resources/views/components/`:
- `x-card` - Cards with required border styling (varian: default/hoverable/compact)
- `x-button` - Buttons (primary/ghost/outline variants)
- `x-input`, `x-select`, `x-textarea`, `x-field` - Form elements
- `x-upload` - Drag-drop upload with preview
- `x-badge` - Status badges (ongoing/paid/returned)
- `x-modal` - Confirmation modals
- `x-sidebar`, `x-bottom-nav` - Navigation components
- `x-chart` - Chart.js wrapper

### State Management
- Client-side state in `window.__state` (initialized in [public/js/main.js](public/js/main.js:4-74))
- Persisted to localStorage via `window.saveState()`
- Contains: bank/cash balances, transactions, categories, onboarding status
- Dummy data pre-populated for demo purposes

### Layout Structure
- Main layout: [resources/views/layouts/main.blade.php](resources/views/layouts/main.blade.php)
- Desktop: Fixed sidebar (icon-only) + main content area
- Mobile: Bottom navigation (icon-only) + full-width content
- CDN dependencies: Inter font, Font Awesome, Chart.js, simple-notify, dayjs

### Styling
- Custom CSS in [public/css/app.css](public/css/app.css) - utilities and tokens
- Additional animations/transitions in [public/css/main.css](public/css/main.css)
- Tailwind CSS v4 available via Vite (see [package.json](package.json:10))
- Dark theme with strict color palette (DO NOT use arbitrary colors)

## Development Commands

### Start Development Server
```bash
composer dev
```
This runs concurrently: Laravel server, queue listener, Pail logs, and Vite dev server.

### Individual Commands
```bash
php artisan serve              # Start Laravel development server
npm run dev                    # Start Vite dev server (Tailwind CSS)
npm run build                  # Build production assets
```

### Testing
```bash
composer test                  # Run PHPUnit/Pest tests
php artisan test               # Alternative test runner
```

### Code Quality
```bash
vendor/bin/pint                # Laravel Pint (code formatter)
```

## Critical Workflow Stages

Development follows this sequence (from [overview.md](overview.md:165-203)):

1. **Foundation** - Design tokens, layout, nav components
2. **Core Components** - Reusable Blade components (card, button, forms, etc.)
3. **Priority Pages** - Onboarding, Dashboard, Income/Expense CRUD
4. **Debts & Lends** - Hutang/Dihutangkan with Lunas/Kembali actions
5. **Categories, AI Chat, Profile** - Supporting features
6. **Responsive & Accessibility** - Mobile/desktop audit, aria-labels, focus rings
7. **PWA (Optional)** - Service worker for offline capability

## DO NOT TOUCH Rules

From [overview.md](overview.md:256-273), these are IMMUTABLE requirements:

1. **Color Palette** - Use only specified colors: #000, #171717, #fff, #262626, #a3a3a3
2. **Navigation Pattern** - Mobile: bottom-nav (icon-only), Desktop: sidebar (icon-only)
3. **Card Borders** - ALL cards MUST have borders (`.border` class or equivalent)
4. **No Emoji/Bubbles** - Clean minimal design without decorative elements
5. **Component Architecture** - Use Blade components for repeated UI patterns
6. **No Livewire** - Stay within view-only Laravel scope
7. **Form Source Selection** - Transaction forms MUST include Bank/Cash source picker
8. **Category Deletion** - Categories can only be deactivated, never deleted
9. **AI Chat** - UI-only, API key storage is dummy/mock (no real API integration)

## Key Files

- [routes/web.php](routes/web.php) - All view routes
- [overview.md](overview.md) - Complete project specification (Indonesian)
- [resources/views/layouts/main.blade.php](resources/views/layouts/main.blade.php) - Base layout with CDN imports
- [public/js/main.js](public/js/main.js) - State management, formatters, toast/modal helpers
- [public/css/app.css](public/css/app.css) - Core styling and utilities
- [composer.json](composer.json) - PHP dependencies and dev scripts
- [package.json](package.json) - Frontend build tools (Vite, Tailwind)

## Features Implementation Notes

### Dashboard ([home/index.blade.php](resources/views/home/index.blade.php))
- 4-card carousel (swipeable mobile, grid desktop): Bank, Cash, Hutang, Dihutangkan
- Chart.js graphs: 7-day & 12-month expense trends
- Menu grid: Kategori, Hutang, Dihutangkan, AI Chat shortcuts

### Transactions (Income/Expense)
- List view: Filter chips (7d/30d/12m), search, table
- CRUD: Create/Edit/Show with photo upload preview
- Export triggers (CSV/PDF) - UI only, no actual export at this stage
- Source selection (Bank/Cash) required on all forms

### Categories
- Add, Edit, Toggle Active/Inactive
- NO delete action (by design)

### Debts & Lends (Hutang/Dihutangkan)
- CRUD + status actions (Lunas/Kembali)
- Delete action shown in UI but should warn about final implementation

### AI Chat
- Chat UI with session list
- API key form (dummy storage, no real Gemini integration)

### Profile
- Photo upload with preview
- Identity fields, password change (mock)
- API key management (dummy)

## Responsive Behavior

- **Mobile (< md)**: Bottom-nav visible, sidebar hidden, card carousel horizontal scroll
- **Desktop (≥ md)**: Sidebar visible, bottom-nav hidden, card grid layout
- **Touch Targets**: Minimum 44px for accessibility
- **Tables**: Scroll-x on mobile, full-width on desktop

## Performance Notes

- Chart.js loaded only on pages that need it
- JS deferred loading
- CDN dependencies for quick prototyping
- Target: < 100KB initial load (excluding CDN)
- PWA manifest/service worker optional for offline demo
