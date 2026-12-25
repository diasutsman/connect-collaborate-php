# Connect Collaborate — Technical Context (`CONTEXT.md`)

## Architecture Overview
- **Framework**: CodeIgniter 3 (`application/controllers`, `application/models`, `application/views`, `application/helpers`) served via local XAMPP Apache (`http://127.0.0.1/connect-collaborate`) and MySQL (`advisor_portal_db`, 70 tables/views + 3 idempotent GrowthHub/TryMe tables).
- **Authentication**: `Login::advisor()` (`login/advisor`) authenticates Advisors against `user_web` using CodeIgniter `CI_Encryption` (`$this->encryption->decrypt(...)`), sets session `userID`, `position="Advisor"`, `username`, `name`, `agent_code`, and redirects to `Home::index()` -> `Home_connect_ai.php`.

## Redesigned Figma Modules (6 Modules, 54 Frames)
| Module | Controllers / Models / Helpers | Views | Routes |
|---|---|---|---|
| **1. Beranda & Connect AI** (`CATALYST-adept man`, `CATALYST-adept man-1`) | `Home.php`, `Connect_ai.php` | `Home_connect_ai.php` (Desktop `>=769px` preserved; Mobile `<=768px` Figma 1:1) | `/home`, `/connect-ai/dashboard`, `/connect-ai/insights`, `/connect-ai/ask` |
| **2. Financial Snapshot** (`3`, `1A..1P`) | `Polis.php`, `cc_scoring_helper.php` | `Polis_view.php`, `Reviewpolsendiri_view.php`, `Reviewpolsendiri2_view.php`, `Polisresult_view.php` | `/polis`, `/polis/reviewpolsendiri`, `/polis/answer`, `/polis/polisresult` |
| **3. Financial Health Check** (`4`, `2A..2M`) | `Checkfin.php`, `cc_scoring_helper.php` | `Has_checkfin_view.php`, `Checkfin_view.php`, `Checkfinresult_view.php` | `/checkfin`, `/checkfin/quiz`, `/checkfin/answer`, `/checkfin/result` |
| **4. GrowthHub, Town Hall & Stats** (`5`, `6A-6B`, `7A-7C`, `9A-9C`) | `Growthhub.php`, `Leaderboard.php`, `Growthhub_model.php` | `Growthhub_view.php`, `Growthhub_job_view.php`, `Growthhub_evolution_view.php`, `Growthhub_townhall_view.php`, `Growthhub_stats_view.php`, `Leaderboard_view.php`, `includes/cc_townhall_body.php` | `/growthhub`, `/growthhub/job`, `/growthhub/evolution`, `/growthhub/townhall`, `/growthhub/stats`, `/leaderboard` |
| **5. World Boss & Quests** (`8A..8D`) | `Quest.php`, `Growthhub_model.php` | `Quest_view.php` | `/quest`, `/quest?tab=daily|weekly|lifetime` |
| **6. Project 100 & Try Me** (`10A`, `11A..11C-2`) | `Productivity.php`, `Tryme.php`, `Growthhub_model.php` | `includes/cc_project100_mobile.php`, `Productivity_mobile_view.php`, `Productivity_view.php`, `Tryme_view.php` | `/productivity/mobile`, `/productivity`, `/tryme`, `/tryme/save_run` |

## Shared Design System Files
- `dist/css/cc-figma-tokens.css` — Canonical Figma tokens (`#BD0306`, `#A00003`, `#E75456`, `#F4F4F4`, gradients, radii, elevation, typography, shared bottom nav, action button rows).
- `dist/img/figma/*.png` — 65 extracted 2x Retina PNG assets decoded directly from Figma `.fig` Kiwi v110 document.
- `application/views/includes/cc_figma_head.php` — Shared `<meta viewport>`, Google Fonts (`Montserrat`, `Inter`), and `cc-figma-tokens.css`.
- `application/views/includes/cc_bottom_nav.php` — 5-tab floating bottom nav with elevated `#B20000` Connect AI infinity FAB.
- `application/helpers/cc_scoring_helper.php` — Pure PHP scoring, clamping, Indonesian Rupiah formatting, and tier classification for Financial Snapshot (`Polis`) and Financial Health Check (`Checkfin`).
- `application/models/Growthhub_model.php` — Idempotent schema creator (`CREATE TABLE IF NOT EXISTS`) & persistence layer for `cc_growthhub_habits`, `cc_growthhub_profile`, and `cc_tryme_history`.
