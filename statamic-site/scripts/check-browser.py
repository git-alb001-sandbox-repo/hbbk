#!/usr/bin/env python3
"""Browser interaction checks for TICKET-003 (Playwright, no external actions)."""

from pathlib import Path
from urllib.parse import parse_qs, urlsplit
import json
import os
from playwright.sync_api import sync_playwright

PROJECT = Path(__file__).resolve().parents[2]
BASE = os.environ.get("HBBK_BASE", "http://127.0.0.1:8899")
EXPECTED_NAV = [
    ("Events", "/events"),
    ("Leitbild", "/#a-leitbild"),
    ("Angebot", "/#a-angebot"),
    ("Themen", "/themen"),
    ("Touren", "/touren"),
    ("Team", "/team"),
    ("Bibliothek", "/bibliothek"),
    ("Stellen", "/stellen"),
    ("Kontakt", "/#a-kontakt"),
]


def goto(page, path):
    page.goto(BASE + path, wait_until="domcontentloaded", timeout=45000)
    page.wait_for_timeout(1500)


def nav(page, selector):
    links = page.locator(selector).evaluate_all(
        "links => links.map(link => [link.textContent.trim(), link.getAttribute('href')])"
    )
    return [tuple(link) for link in links]


def main():
    report = {}
    with sync_playwright() as playwright:
        browser = playwright.chromium.launch(headless=True, args=["--no-sandbox"])
        context = browser.new_context(viewport={"width": 1440, "height": 1000})
        context.route("https://cdn.matomo.cloud/**", lambda route: route.abort())
        context.route("https://hbbk.matomo.cloud/**", lambda route: route.abort())
        context.route("https://challenges.cloudflare.com/**", lambda route: route.abort())
        page = context.new_page()
        errors = []
        page.on("pageerror", lambda error: errors.append(str(error)))

        goto(page, "/events")
        desktop_nav = nav(page, "header nav a")
        mobile_nav = nav(page, "#mobile-menu nav a")
        assert desktop_nav == EXPECTED_NAV, desktop_nav
        assert mobile_nav == EXPECTED_NAV, mobile_nav
        report["navigation"] = {"desktop": desktop_nav, "mobile": mobile_nav}

        card = page.locator(".event-card").first
        button = card.locator(".more-less-btn")
        description = card.locator(".event-description")
        button.click()
        page.wait_for_timeout(350)
        assert "expanded" in (description.get_attribute("class") or "")
        assert "Weniger" in button.inner_text()
        assert description.evaluate("el => el.style.maxHeight") != "0px"
        button.click()
        page.wait_for_timeout(350)
        assert "expanded" not in (description.get_attribute("class") or "")
        report["event_expand"] = "open and close passed"

        mailtos = page.evaluate("""() => {
            window.__testMailtos = [];
            HTMLAnchorElement.prototype.click = function () {
                if (this.href.startsWith('mailto:')) window.__testMailtos.push(this.href);
            };
            sendMail('Reservierung', 'Test Reservierung', 'TESTCODE', 'test-anchor');
            sendMail('Voranmeldung', 'Test Voranmeldung', 'TESTCODE', 'test-anchor');
            return window.__testMailtos;
        }""")
        assert len(mailtos) == 2
        parsed = [urlsplit(mailto) for mailto in mailtos]
        for item in parsed:
            assert item.scheme == "mailto"
            assert item.path == "info@hbbk-bodensee.org"
        reservation = parse_qs(parsed[0].query)
        pre_registration = parse_qs(parsed[1].query)
        assert reservation["subject"] == ["Test Reservierung"]
        assert "TESTCODE" in reservation["body"][0]
        assert "https://hbbk-bodensee.org/events#test-anchor" in reservation["body"][0]
        assert "DE12 6906 1800 0047 2737 06" in reservation["body"][0]
        assert pre_registration["subject"] == ["Test Voranmeldung"]
        assert "kostenfrei" in pre_registration["body"][0]
        assert "https://hbbk-bodensee.org/events#test-anchor" in pre_registration["body"][0]
        report["send_mail"] = "reservation and pre-registration mailto bodies passed"

        goto(page, "/touren")
        thumbnail = page.locator(".gallery-item img").first
        onclick = thumbnail.get_attribute("onclick")
        thumbnail.click()
        assert "hidden" not in (page.locator("#lightbox").get_attribute("class") or "")
        assert "flex" in (page.locator("#lightbox").get_attribute("class") or "")
        assert page.locator("#lightbox-img").get_attribute("src").startswith("/img/tours/")
        assert onclick and "openFullImage" in onclick
        page.keyboard.press("Escape")
        assert "hidden" in (page.locator("#lightbox").get_attribute("class") or "")
        report["tour_lightbox"] = "open and Escape close passed"
        report["desktop_js_errors"] = errors
        assert not errors, errors
        context.close()

        mobile = browser.new_context(viewport={"width": 390, "height": 844})
        mobile.route("https://cdn.matomo.cloud/**", lambda route: route.abort())
        mobile.route("https://hbbk.matomo.cloud/**", lambda route: route.abort())
        mobile.route("https://challenges.cloudflare.com/**", lambda route: route.abort())
        page = mobile.new_page()
        errors = []
        page.on("pageerror", lambda error: errors.append(str(error)))
        goto(page, "/begegnung")
        assert page.evaluate("window.innerWidth") == 390
        assert nav(page, "#mobile-menu nav a") == EXPECTED_NAV
        page.locator("#hamburger-btn").click()
        assert "menu-open" in (page.locator("#mobile-menu").get_attribute("class") or "")
        page.locator("#close-icon").click()
        assert "menu-closed" in (page.locator("#mobile-menu").get_attribute("class") or "")
        report["mobile_menu"] = "390px viewport, open and close passed"
        report["mobile_js_errors"] = errors
        assert not errors, errors
        mobile.close()
        browser.close()

    target = PROJECT / "docs" / "t03-browser-check.json"
    target.write_text(json.dumps(report, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print(json.dumps(report, ensure_ascii=False, indent=2))
    print(f"Report: {target}")


if __name__ == "__main__":
    main()
