"""Reusable Human-Like Mobile QA Driver for Playwright Continuous Video Recording.

Simulates authentic human interaction on a mobile viewport (402x874):
- Translucent fingertip pointer that glides along smooth quadratic curves
- Expanding tap ripple on every click/tap
- Realistic character-by-character typing (configurable ms/char)
- Smooth incremental human scrolling (no jarring teleport jumps)
- Compact, non-blocking top QA Step HUD pill (temporarily hidden for clean PNGs)
"""
from __future__ import annotations

import math
from pathlib import Path
from typing import Union

from playwright.sync_api import Locator, Page

OVERLAY_JS = """
(() => {
  if (!document.body) return;

  if (!document.getElementById('cc-human-style')) {
    const st = document.createElement('style');
    st.id = 'cc-human-style';
    st.textContent = `
      @keyframes ccHumanRipple {
        0% { transform: translate(-50%, -50%) scale(0.35); opacity: 0.92; }
        100% { transform: translate(-50%, -50%) scale(2.15); opacity: 0; }
      }
      #cc-human-hud {
        position: fixed;
        top: 6px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 2147483646;
        background: rgba(15, 23, 42, 0.86);
        color: #FFFFFF;
        font: 600 9.5px/1.25 'Montserrat', -apple-system, sans-serif;
        padding: 4px 11px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        pointer-events: none;
        white-space: nowrap;
        max-width: 92vw;
        overflow: hidden;
        text-overflow: ellipsis;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.28);
        letter-spacing: 0.1px;
      }
      #cc-human-finger {
        position: fixed;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: 2.5px solid #E22528;
        background: rgba(226, 37, 40, 0.20);
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.55), 0 3px 10px rgba(189, 3, 6, 0.35);
        pointer-events: none;
        z-index: 2147483647;
        transform: translate(-50%, -50%);
        left: -60px;
        top: -60px;
        transition: transform 80ms ease;
      }
      #cc-human-finger::after {
        content: '';
        position: absolute;
        left: 50%;
        top: 50%;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #BD0306;
        transform: translate(-50%, -50%);
      }
      #cc-human-finger.pressing {
        transform: translate(-50%, -50%) scale(0.82);
        background: rgba(226, 37, 40, 0.38);
      }
      .cc-human-ripple {
        position: fixed;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 2.5px solid #E22528;
        background: rgba(226, 37, 40, 0.24);
        pointer-events: none;
        z-index: 2147483645;
        animation: ccHumanRipple 420ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
      }
    `;
    document.head.appendChild(st);
  }

  if (!document.getElementById('cc-human-hud')) {
    const hud = document.createElement('div');
    hud.id = 'cc-human-hud';
    hud.textContent = window.__ccHudText || 'Human QA Walkthrough';
    document.body.appendChild(hud);
  } else if (window.__ccHudText) {
    document.getElementById('cc-human-hud').textContent = window.__ccHudText;
  }

  if (!document.getElementById('cc-human-finger')) {
    const f = document.createElement('div');
    f.id = 'cc-human-finger';
    if (typeof window.__ccFx === 'number' && typeof window.__ccFy === 'number') {
      f.style.left = window.__ccFx + 'px';
      f.style.top = window.__ccFy + 'px';
    }
    document.body.appendChild(f);
  }
})();
"""


class HumanQADriver:
    """Drives Playwright like an attentive human QA tester for crystal-clear continuous video."""

    def __init__(self, page: Page, shot_dir: Path) -> None:
        self.page = page
        self.shot_dir = shot_dir
        self.shot_dir.mkdir(parents=True, exist_ok=True)
        self.cursor_x: float = 201.0
        self.cursor_y: float = 420.0
        self.hud_text: str = "Human QA Walkthrough"
        self.page.add_init_script("window.__ccHudText = 'Human QA Walkthrough';")

    def ensure_overlay(self) -> None:
        self.page.evaluate(OVERLAY_JS)
        self.page.evaluate(
            """([txt, x, y]) => {
                window.__ccHudText = txt;
                window.__ccFx = x;
                window.__ccFy = y;
                const hud = document.getElementById('cc-human-hud');
                if (hud) { hud.textContent = txt; hud.style.display = 'block'; }
                const f = document.getElementById('cc-human-finger');
                if (f) { f.style.left = x + 'px'; f.style.top = y + 'px'; f.style.display = 'block'; }
            }""",
            [self.hud_text, self.cursor_x, self.cursor_y],
        )

    def set_hud(self, text: str) -> None:
        self.hud_text = text
        self.ensure_overlay()

    def pause(self, ms: int = 420, label: str | None = None) -> None:
        if label:
            self.set_hud(label)
        self.page.wait_for_timeout(ms)

    def move_to(self, target_x: float, target_y: float, steps: int = 12, step_ms: int = 14) -> None:
        self.ensure_overlay()
        x0, y0 = self.cursor_x, self.cursor_y
        dx = target_x - x0
        dy = target_y - y0
        dist = math.hypot(dx, dy)
        if dist < 2:
            return
        # Gentle quadratic curve control point for organic hand trajectory
        ctrl_x = (x0 + target_x) / 2.0 + (-dy * 0.08)
        ctrl_y = (y0 + target_y) / 2.0 + (dx * 0.04)
        n = max(6, min(steps, int(dist / 22) + 6))
        for i in range(1, n + 1):
            t = i / n
            # Ease-out cubic
            e = 1 - pow(1 - t, 3)
            u = 1 - e
            cx = u * u * x0 + 2 * u * e * ctrl_x + e * e * target_x
            cy = u * u * y0 + 2 * u * e * ctrl_y + e * e * target_y
            self.page.evaluate(
                """([x, y]) => {
                    window.__ccFx = x; window.__ccFy = y;
                    const f = document.getElementById('cc-human-finger');
                    if (f) { f.style.left = x + 'px'; f.style.top = y + 'px'; }
                }""",
                [cx, cy],
            )
            self.page.wait_for_timeout(step_ms)
        self.cursor_x = target_x
        self.cursor_y = target_y

    def _ripple_press(self, x: float, y: float) -> None:
        self.page.evaluate(
            """([x, y]) => {
                const f = document.getElementById('cc-human-finger');
                if (f) f.classList.add('pressing');
                const r = document.createElement('div');
                r.className = 'cc-human-ripple';
                r.style.left = x + 'px';
                r.style.top = y + 'px';
                document.body.appendChild(r);
                setTimeout(() => {
                    if (f) f.classList.remove('pressing');
                    r.remove();
                }, 430);
            }""",
            [x, y],
        )
        self.page.wait_for_timeout(90)

    def _resolve(self, target: Union[str, Locator]) -> Locator:
        return self.page.locator(target).first if isinstance(target, str) else target

    def scroll_human(self, delta_y: int, steps: int = 8, step_ms: int = 40) -> None:
        self.ensure_overlay()
        inc = delta_y / max(1, steps)
        for _ in range(max(1, steps)):
            self.page.evaluate("(d) => window.scrollBy(0, d)", inc)
            self.page.wait_for_timeout(step_ms)
        self.page.wait_for_timeout(160)

    def scroll_to_top(self, steps: int = 7) -> None:
        cur = self.page.evaluate("() => window.scrollY || 0")
        if cur > 10:
            self.scroll_human(-int(cur), steps=steps, step_ms=30)

    def scroll_into_view_smooth(self, loc: Locator) -> None:
        loc.wait_for(state="visible", timeout=8000)
        box = loc.bounding_box()
        if not box:
            loc.scroll_into_view_if_needed()
            return
        vh = self.page.viewport_size["height"] if self.page.viewport_size else 874
        if box["y"] < 70 or (box["y"] + box["height"]) > (vh - 110):
            target_delta = int((box["y"] + box["height"] / 2) - (vh * 0.45))
            self.scroll_human(target_delta, steps=7, step_ms=32)

    def tap(
        self,
        target: Union[str, Locator],
        label: str | None = None,
        pause_after_ms: int = 340,
        wait_nav: bool = False,
    ) -> None:
        if label:
            self.set_hud(label)
        loc = self._resolve(target)
        self.scroll_into_view_smooth(loc)
        box = loc.bounding_box()
        if box:
            tx = box["x"] + box["width"] / 2.0
            ty = box["y"] + box["height"] / 2.0
            self.move_to(tx, ty)
            self._ripple_press(tx, ty)
        if wait_nav:
            with self.page.expect_navigation(wait_until="networkidle", timeout=15000):
                loc.click()
            self.ensure_overlay()
        else:
            loc.click()
        self.page.wait_for_timeout(pause_after_ms)

    def type_human(
        self,
        target: Union[str, Locator],
        text: str,
        label: str | None = None,
        clear_first: bool = True,
        delay_ms: int = 28,
        mask_hud: bool = False,
    ) -> None:
        if label:
            self.set_hud(label)
        loc = self._resolve(target)
        self.scroll_into_view_smooth(loc)
        box = loc.bounding_box()
        if box:
            tx = box["x"] + min(box["width"] * 0.4, 90.0)
            ty = box["y"] + box["height"] / 2.0
            self.move_to(tx, ty)
            self._ripple_press(tx, ty)
        loc.click()
        if clear_first:
            loc.fill("")
        loc.type(text, delay=delay_ms)
        self.page.wait_for_timeout(200)

    def select_human(
        self,
        target: Union[str, Locator],
        value: str,
        label: str | None = None,
        pause_after_ms: int = 360,
        wait_nav: bool = False,
    ) -> None:
        if label:
            self.set_hud(label)
        loc = self._resolve(target)
        self.scroll_into_view_smooth(loc)
        box = loc.bounding_box()
        if box:
            tx = box["x"] + box["width"] / 2.0
            ty = box["y"] + box["height"] / 2.0
            self.move_to(tx, ty)
            self._ripple_press(tx, ty)
        if wait_nav:
            with self.page.expect_navigation(wait_until="networkidle", timeout=15000):
                loc.select_option(value=value)
            self.ensure_overlay()
        else:
            loc.select_option(value=value)
        self.page.wait_for_timeout(pause_after_ms)

    def goto(self, url: str, label: str, pause_ms: int = 420) -> None:
        self.hud_text = label
        self.page.goto(url, wait_until="networkidle")
        self.ensure_overlay()
        self.page.wait_for_timeout(pause_ms)

    def reload(self, label: str, pause_ms: int = 450) -> None:
        self.hud_text = label
        self.page.reload(wait_until="networkidle")
        self.ensure_overlay()
        self.page.wait_for_timeout(pause_ms)

    def assert_clean_screen(self, screen_name: str) -> None:
        body_text = self.page.evaluate("() => document.body ? document.body.innerText : ''")
        for needle in ("Fatal error", "Parse error", "Uncaught Error", "A PHP Error was encountered"):
            assert needle not in body_text, f"[{screen_name}] PHP runtime error detected: {needle}"

        health = self.page.evaluate(
            """() => {
                const imgs = Array.from(document.querySelectorAll('img')).filter(img => {
                    const st = window.getComputedStyle(img);
                    const r = img.getBoundingClientRect();
                    return st.display !== 'none' && st.visibility !== 'hidden' && r.width > 0 && r.height > 0;
                });
                const broken = imgs
                    .filter(img => !img.complete || img.naturalWidth === 0)
                    .map(img => img.getAttribute('src'));
                const overflow = document.documentElement.scrollWidth - window.innerWidth;
                return { broken, overflow };
            }"""
        )
        assert not health["broken"], f"[{screen_name}] Broken images: {health['broken']}"
        assert health["overflow"] <= 1, f"[{screen_name}] Horizontal overflow {health['overflow']}px"

    def checkpoint(self, filename: str, full_page: bool = False) -> Path:
        self.page.evaluate(
            """() => {
                const h = document.getElementById('cc-human-hud');
                const f = document.getElementById('cc-human-finger');
                if (h) h.style.display = 'none';
                if (f) f.style.display = 'none';
            }"""
        )
        out = self.shot_dir / filename
        self.page.screenshot(path=str(out), full_page=full_page)
        self.page.evaluate(
            """() => {
                const h = document.getElementById('cc-human-hud');
                const f = document.getElementById('cc-human-finger');
                if (h) h.style.display = 'block';
                if (f) f.style.display = 'block';
            }"""
        )
        return out
