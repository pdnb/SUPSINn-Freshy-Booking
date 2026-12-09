// Setup for SRU Shop admin manual (isolated server on :8081, copy DB, mock data).
import { configure } from './lib.mjs';
export const BASE = 'http://127.0.0.1:8081';
configure({
  base: BASE,
  out: new URL('../../docs/manuals/images', import.meta.url).pathname.replace(/^\/([A-Za-z]:)/, '$1'),
  login: async (page, user) => {
    await page.goto(BASE + '/admin/login');
    await page.locator('#email').fill(`${user}@example.test`);
    await page.locator('#password').fill('password');
    await page.getByRole('button', { name: 'เข้าสู่ระบบ' }).click();
    await page.waitForURL((u) => !u.pathname.endsWith('/admin/login'), { timeout: 20000 });
  },
});
