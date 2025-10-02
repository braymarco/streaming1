import re
from playwright.sync_api import Page, expect

def test_app_navigation_and_crud_pages(page: Page):
    # Login
    page.goto("http://localhost:5173/login")
    page.get_by_label("Email").fill("superadmin@example.com")
    page.get_by_label("Password").fill("password")
    page.get_by_role("button", name="Log in").click()
    expect(page).to_have_url("http://localhost:5173/dashboard")
    page.screenshot(path="jules-scratch/verification/01_dashboard.png")

    # Navigate to Services
    page.get_by_role("link", name="Servicios").click()
    expect(page).to_have_url("http://localhost:5173/services")
    expect(page.get_by_role("heading", name="Gestión de Servicios")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/02_services.png")

    # Navigate to Providers
    page.get_by_role("link", name="Proveedores").click()
    expect(page).to_have_url("http://localhost:5173/providers")
    expect(page.get_by_role("heading", name="Gestión de Proveedores")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/03_providers.png")

    # Navigate to Clients
    page.get_by_role("link", name="Clientes").click()
    expect(page).to_have_url("http://localhost:5173/clients")
    expect(page.get_by_role("heading", name="Gestión de Clientes")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/04_clients.png")

    # Navigate to Accounts
    page.get_by_role("link", name="Cuentas").click()
    expect(page).to_have_url("http://localhost:5173/accounts")
    expect(page.get_by_role("heading", name="Gestión de Cuentas")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/05_accounts.png")

    # Navigate to Quick Sale
    page.get_by_role("link", name="Venta Rápida").click()
    expect(page).to_have_url(re.compile(r".*/sales/create"))
    expect(page.get_by_role("heading", name=re.compile(r"Realizar Venta Rápida"))).to_be_visible()
    page.screenshot(path="jules-scratch/verification/06_quick_sale.png")

    # Navigate to Renew Profile
    page.get_by_role("link", name="Renovar Perfil").click()
    expect(page).to_have_url(re.compile(r".*/renewals/create"))
    expect(page.get_by_role("heading", name="Renovar Perfil")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/07_renew_profile.png")