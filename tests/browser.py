"""Read-only layout and menu checks. Usage: python tests/browser.py BASE_URL [chrome|msedge|firefox|webkit]."""
import sys
from playwright.sync_api import expect, sync_playwright

base = sys.argv[1].rstrip('/')
engine = sys.argv[2] if len(sys.argv) > 2 else 'chrome'
widths = (320, 360, 375, 390, 414, 430, 768, 820, 1024, 1280, 1366, 1440, 1920, 2560)

with sync_playwright() as playwright:
    if engine in ('chrome', 'msedge'):
        browser = playwright.chromium.launch(channel=engine)
    else:
        browser = getattr(playwright, engine).launch()
    page = browser.new_page(has_touch=True, reduced_motion='reduce')
    errors = []
    page.on('pageerror', lambda exc: errors.append(str(exc)))
    for route in ('index.php', 'menu.php', 'drink.php?id=1', 'events.php', 'login.php', 'register.php'):
        assert page.goto(f'{base}/{route}').ok, route
        for width in widths:
            page.set_viewport_size({'width': width, 'height': 844})
            assert page.evaluate('document.documentElement.scrollWidth <= innerWidth + 1'), (route, width)

    page.set_viewport_size({'width': 390, 'height': 844})
    page.goto(f'{base}/menu.php?category=Tea&q=Matcha')
    expect(page.locator('.drink-card')).to_have_count(1)
    expect(page.locator('.menu-motion')).to_have_count(0)
    assert not page.locator('video').evaluate('v => v.currentSrc')
    card = page.locator('.drink-card')
    card.tap()
    expect(card.locator('.flip-toggle')).to_have_attribute('aria-expanded', 'true')
    card.get_by_role('link', name='Customize drink').tap()
    expect(page.locator('h1')).to_have_text('Matcha Latte')
    assert not errors, errors
    browser.close()
    print(f'PASS {engine}: six public pages, {len(widths)} widths, reduced motion and tap-to-customize')
