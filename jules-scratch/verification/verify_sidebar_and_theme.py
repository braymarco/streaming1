import re
from playwright.sync_api import Page, expect

def test_sidebar_and_theme_toggle(page: Page):
    # Login
    page.goto("http://localhost:5173/login")
    page.get_by_label("Email").fill("superadmin@example.com")
    page.get_by_label("Password").fill("password")
    page.get_by_role("button", name="Log in").click()

    # Verify dashboard with sidebar (default dark theme)
    expect(page).to_have_url("http://localhost:5173/dashboard")
    expect(page.get_by_role("heading", name="Dashboard")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/01_dashboard_sidebar_dark.png")

    # Find and click the theme toggle button
    theme_toggle_button = page.locator('button[x-data*="theme"]')
    expect(theme_toggle_button).to_be_visible()

    # Click to switch to light theme
    theme_toggle_button.click()

    # Verify light theme is applied
    html = page.locator("html")
    expect(html).not_to_have_class("dark")
    page.screenshot(path="jules-scratch/verification/02_dashboard_sidebar_light.png")

    # Click to switch back to dark theme
    theme_toggle_button.click()

    # Verify dark theme is applied again
    expect(html).to_have_class("dark")
    page.screenshot(path="jules-scratch/verification/03_dashboard_sidebar_dark_again.png")