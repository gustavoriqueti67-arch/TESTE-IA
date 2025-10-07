import asyncio
from playwright.async_api import async_playwright

async def main():
    async with async_playwright() as p:
        browser = await p.chromium.launch()
        page = await browser.new_page()

        base_path = 'file:///app/'

        # Home page
        await page.goto(f'{base_path}index.php')
        await page.screenshot(path='jules-scratch/verification/01-homepage.png')

        # Pets list page
        await page.goto(f'{base_path}pets.php')
        await page.screenshot(path='jules-scratch/verification/02-pets-list.png')

        # Pet profile page
        await page.goto(f'{base_path}pet_profile.php?id=1')
        await page.screenshot(path='jules-scratch/verification/03-pet-profile.png')

        # Adoption form page
        await page.goto(f'{base_path}adoption_form.php?pet_id=1')
        await page.screenshot(path='jules-scratch/verification/04-adoption-form.png')

        # Admin dashboard
        await page.goto(f'{base_path}admin/index.php')
        await page.screenshot(path='jules-scratch/verification/05-admin-dashboard.png')

        # Admin manage pets
        await page.goto(f'{base_path}admin/manage_pets.php')
        await page.screenshot(path='jules-scratch/verification/06-admin-manage-pets.png')

        # Admin manage applications
        await page.goto(f'{base_path}admin/manage_applications.php')
        await page.screenshot(path='jules-scratch/verification/07-admin-manage-applications.png')

        await browser.close()

asyncio.run(main())