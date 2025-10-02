import re
from playwright.sync_api import Page, expect

def test_login_and_dashboard(page: Page):
    # Login
    page.goto("http://localhost:5173/login")
    page.get_by_label("Email").fill("superadmin@example.com")
    page.get_by_label("Password").fill("password")
    page.get_by_role("button", name="Log in").click()

    # Verify navigation to dashboard
    expect(page).to_have_url("http://localhost:5173/dashboard")

    # Verify dashboard content
    expect(page.get_by_role("heading", name="Dashboard")).to_be_visible()

    # Take a screenshot of the dashboard
    page.screenshot(path="jules-scratch/verification/01_dashboard_after_nav_fix.png")