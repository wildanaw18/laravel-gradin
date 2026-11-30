import { test, expect } from '@playwright/test';

test.describe('Master Data Kurir - E2E Flow', () => {
    test('1. Pagination & default sort by courier name (ASC)', async ({ page }) => {
        const resPromise = page.waitForResponse(
            (res) => res.url().includes('/api/couriers') && res.request().method() === 'GET' && res.status() === 200
        );
        await page.goto('/');
        const res = await resPromise;
        const json = await res.json();

        expect(json.data.length).toBeGreaterThan(0);
        expect(json.meta.per_page).toBe(15);

        const names = json.data.map((c) => c.name);
        const sortedNames = [...names].sort((a, b) => a.localeCompare(b));
        expect(names).toEqual(sortedNames);

        await expect(page.locator('#paginationInfo')).toContainText('Menampilkan');
    });

    test('2. Override default sort to registered_at', async ({ page }) => {
        await page.goto('/');
        await page.waitForResponse((res) => res.url().includes('/api/couriers') && res.status() === 200);

        const sortPromise = page.waitForResponse(
            (res) => res.url().includes('sort=registered_at') && res.url().includes('direction=desc') && res.status() === 200
        );
        await page.selectOption('#sortSelect', 'registered_at:desc');
        const res = await sortPromise;
        const json = await res.json();

        const dates = json.data.map((c) => new Date(c.registered_at).getTime());
        const sortedDesc = [...dates].sort((a, b) => b - a);
        expect(dates).toEqual(sortedDesc);
    });

    test('3. Multi-word search (?search=budi+agung matches Budiono Hadi Agung)', async ({ page }) => {
        await page.goto('/');
        await page.waitForResponse((res) => res.url().includes('/api/couriers') && res.status() === 200);

        const searchPromise = page.waitForResponse(
            (res) => res.url().includes('search=budi+agung') && res.status() === 200
        );
        await page.fill('#searchInput', 'budi agung');
        await searchPromise;

        await expect(page.locator('#courierTableBody')).toContainText('Budiono Hadi Agung');
    });

    test('4. Filter level 2 and 3 only (?level=2,3)', async ({ page }) => {
        await page.goto('/');
        await page.waitForResponse((res) => res.url().includes('/api/couriers') && res.status() === 200);

        await page.locator('.level-checkbox[value="2"]').check();
        const levelPromise = page.waitForResponse(
            (res) => res.url().includes('level=2%2C3') && res.status() === 200
        );
        await page.locator('.level-checkbox[value="3"]').check();
        const res = await levelPromise;
        const json = await res.json();

        expect(json.data.length).toBeGreaterThan(0);
        for (const courier of json.data) {
            expect([2, 3]).toContain(courier.level);
        }
    });

    test('5. Show detail returns all courier fields', async ({ page }) => {
        await page.goto('/');
        await page.waitForResponse((res) => res.url().includes('/api/couriers') && res.status() === 200);

        await page.locator('#courierTableBody tr').first().getByRole('button', { name: 'Detail' }).click();
        await expect(page.locator('#detailModal')).toBeVisible();
        await expect(page.locator('#detailContent')).toContainText('Kode');
        await expect(page.locator('#detailContent')).toContainText('Email');
        await expect(page.locator('#detailContent')).toContainText('Tgl Didaftarkan');
        await page.locator('#detailModal').getByRole('button', { name: 'Tutup' }).click();
        await expect(page.locator('#detailModal')).toBeHidden();
    });

    test('6. Store (with validation), Update, and Destroy courier', async ({ page }) => {
        await page.goto('/');
        await page.waitForResponse((res) => res.url().includes('/api/couriers') && res.status() === 200);

        const uniqueSuffix = Date.now();
        const createdName = `Playwright Kurir ${uniqueSuffix}`;
        const createdEmail = `pw.${uniqueSuffix}@example.com`;
        const createdPhone = `0819${String(uniqueSuffix).slice(-8)}`;

        // Open modal & trigger 422 validation
        await page.getByRole('button', { name: '+ Tambah Kurir' }).click();
        await expect(page.locator('#formModal')).toBeVisible();

        await page.fill('#fieldName', createdName);
        await page.fill('#fieldEmail', createdEmail);
        await page.fill('#fieldPhone', 'abc');
        await page.selectOption('#fieldLevel', '4');
        await page.selectOption('#fieldVehicleType', 'car');
        await page.click('#submitBtn');
        await expect(page.locator('.field-error[data-field="phone"]')).toBeVisible();

        // Fix phone & store
        await page.fill('#fieldPhone', createdPhone);
        await page.fill('#fieldLicensePlate', 'B 8888 PW');
        await page.fill('#fieldArea', 'Jakarta Barat');

        const storePromise = page.waitForResponse(
            (res) => res.url().endsWith('/api/couriers') && res.request().method() === 'POST' && res.status() === 201
        );
        await page.click('#submitBtn');
        await storePromise;
        await expect(page.locator('#toast')).toContainText('Kurir baru berhasil ditambahkan.');

        // Search created courier
        await page.fill('#searchInput', createdName);
        await page.waitForResponse((res) => res.url().includes('search=') && res.status() === 200);
        await expect(page.locator('#courierTableBody')).toContainText(createdName);

        // Update courier
        await page.locator('#courierTableBody tr').first().getByRole('button', { name: 'Edit' }).click();
        await expect(page.locator('#formModal')).toBeVisible();

        const updatedName = `${createdName} Edited`;
        await page.fill('#fieldName', updatedName);
        await page.selectOption('#fieldLevel', '5');

        const updatePromise = page.waitForResponse(
            (res) => res.url().includes('/api/couriers/') && res.request().method() === 'PUT' && res.status() === 200
        );
        await page.click('#submitBtn');
        await updatePromise;
        await expect(page.locator('#toast')).toContainText('Data kurir berhasil diperbarui.');

        await page.fill('#searchInput', updatedName);
        await page.waitForResponse((res) => res.url().includes('search=') && res.status() === 200);
        await expect(page.locator('#courierTableBody')).toContainText(updatedName);
        await expect(page.locator('#courierTableBody')).toContainText('Level 5');

        // Destroy courier
        page.once('dialog', (dialog) => dialog.accept());
        const deletePromise = page.waitForResponse(
            (res) => res.url().includes('/api/couriers/') && res.request().method() === 'DELETE' && res.status() === 200
        );
        await page.locator('#courierTableBody tr').first().getByRole('button', { name: 'Hapus' }).click();
        await deletePromise;
        await expect(page.locator('#toast')).toContainText('berhasil dihapus.');
        await expect(page.locator('#courierTableBody')).toContainText('Tidak ada data kurir yang cocok.');
    });
});
