# Connect Collaborate — Agent Guidelines (`AGENTS.md`)

## Repository Ground Truth
- **Active Production Branch**: `prod_branch` (NOT `main` — `origin/main` is a stale 2024 ARA scaffold; always branch from `prod_branch`).
- **Stack**: PHP 8.2 (XAMPP) + CodeIgniter 3 + MySQL (`advisor_portal_db`) + AdminLTE (Desktop `>=769px`) + Figma Mobile Design System (`<=768px`, `402px` iPhone 16 Pro target canvas).
- **Primary Visual Source of Truth**: Figma `Connect Collaborate New Design` (`402px` mobile frames, 54 frames across 6 modules). Extracted 2x Retina PNGs live in `dist/img/figma/` and design tokens live in `dist/css/cc-figma-tokens.css`.

## Standing Engineering Guardrails
1. **Desktop Parity First**: On hybrid views (`Home_connect_ai.php`, `Productivity_view.php`, `Leaderboard_view.php`), NEVER break AdminLTE desktop (`>=769px`) containers, modals (`#aiModal`, `#aiListModal`), or existing AJAX endpoints (`connect-ai/dashboard`, `connect-ai/insights`, `connect-ai/ask`, `productivity/*`). Scope mobile Figma shells cleanly under `@media (max-width: 768px)` or dedicated mobile views.
2. **PHP 8.2 Null-Safety**: Legacy CI3 code assumes PHP 7 behavior. Always guard `is_array()`, `isset()`, `is_object()`, and `count()` (never pass `null` to `sizeof()` or `str_replace()`).
3. **Pixel-Accurate Figma Tokens**: Always include `application/views/includes/cc_figma_head.php` (`Montserrat` + `Inter` + `dist/css/cc-figma-tokens.css`) and reuse `application/views/includes/cc_bottom_nav.php` on main tabbed screens (Beranda, GrowthHub, TownHall, Stats, Quest, Project 100, Try Me). Do NOT add bottom nav to standalone assessment flows (`Polis`, `Checkfin`).
4. **No Windows Emojis in Figma UI**: Replace UI icons/badges with crisp inline SVGs or extracted Figma PNGs from `dist/img/figma/` so Windows/Android/iOS render identically to Figma.
5. **Box-Sizing Isolation Inside AdminLTE**: Always declare `box-sizing: border-box` on mobile wrapper roots and their descendants (`*, *::before, *::after`) when embedded inside legacy Bootstrap/AdminLTE layouts.
6. **Zero Hardcoded Credentials**: Never commit passwords or CI encryption keys in code, tests, docs, or memory. Local test helpers (`tests/_local_auth_helper.py`) resolve credentials dynamically from local MySQL.

## Mandatory 3-Layer Verification Commands
Run after every change (with XAMPP MySQL + Apache running):
1. **PHP Syntax Lint**: `D:\xampp\php\php.exe -l <file.php>`
2. **Layer 1 (Unit + Asset/Token Integrity)**:
   - `D:\xampp\php\php.exe tests\unit\test_cc_scoring_helper.php`
   - `python -m pytest tests\unit\test_figma_assets_and_tokens.py -v`
3. **Layer 2 (Live CI3 + MySQL Integration)**:
   - `python -m pytest tests\integration\test_live_ci_integration.py -v`
4. **Layer 3 (Headless Mobile Playwright E2E + H.264 Video + PNG Visual Audit)**:
   - `$env:TEMP = 'D:\xampp\tmp'; $env:TMP = 'D:\xampp\tmp'; python -m pytest tests\e2e\test_figma_mobile_e2e_video.py -v -s`
   - Visually inspect generated PNGs in `tests/artifacts/screenshots/` against `design-figma/` PNGs.
