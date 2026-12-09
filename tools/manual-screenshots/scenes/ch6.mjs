import { as, go, shot } from '../lib.mjs';
export default async function () {
  const p = await as('staff');
  await go(p, '/admin/users');
  await shot(p, '6-1', { caption: 'หน้าผู้ใช้ สำหรับให้และถอนสิทธิ์', marks: [{ n: 1, loc: p.locator('table').first() }, { n: 2, loc: p.locator('tbody tr').first() }] });
  await go(p, '/admin/settings');
  const tabs = [['banners','แบนเนอร์'],['shipping','ค่าส่ง'],['fulfillment','วิธีรับสินค้า'],['deposit','มัดจำ'],['academic','ปีการศึกษา'],['logo','โลโก้']];
  let i = 2;
  for (const [, label] of tabs) {
    await p.locator('button.tab', { hasText: label }).first().click();
    await p.waitForTimeout(700);
    await shot(p, `6-${i++}`, { caption: `หน้าตั้งค่า แท็บ${label}`, marks: [{ n: 1, loc: p.locator('button.tab', { hasText: label }).first() }] });
  }
}
