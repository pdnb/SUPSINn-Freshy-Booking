import { as, go, shot } from '../lib.mjs';
import { chromium } from 'playwright';
import { BASE } from '../setup.mjs';
export default async function () {
  // login page (anonymous)
  const anon = await as(null);
  await go(anon, '/admin/login');
  await anon.locator('#email').fill('staff@example.test');
  await shot(anon, '1-1', { caption: 'หน้าเข้าสู่ระบบแอดมิน', marks: [{ n: 1, loc: anon.locator('#email') }, { n: 2, loc: anon.locator('#password') }, { n: 3, loc: anon.locator('#admin-login-form button[type=submit]') }] });
  const p = await as('staff');
  await go(p, '/admin');
  await shot(p, '1-2', { caption: 'ส่วนประกอบของหน้าจอแอดมิน (หน้าภาพรวม)', marks: [
    { n: 1, loc: p.locator('aside, nav').first() },
    { n: 2, loc: p.getByRole('link', { name: /^ออเดอร์/ }).first() },
    { n: 3, loc: p.getByRole('button', { name: 'ออกจากระบบ' }) },
    { n: 4, loc: p.locator('h1') }] });
  // pending user
  const q = await as('pending');
  await go(q, '/admin/pending');
  await shot(q, '7-1', { caption: 'หน้ารออนุญาต สำหรับผู้ใช้ที่ยังไม่ได้รับสิทธิ์', marks: [{ n: 1, loc: q.locator('h1') }, { n: 2, loc: q.getByRole('button', { name: /ออกจากระบบ/ }).first() }] });
}
