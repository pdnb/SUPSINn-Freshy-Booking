import { as, go, shot, click } from '../lib.mjs';
export default async function () {
  const p = await as('staff');
  await go(p, '/admin/orders');
  await shot(p, '3-1', { caption: 'หน้าคิวออเดอร์', marks: [
    { n: 1, loc: p.locator('input[type=search]').first() },
    { n: 2, loc: p.locator('select').first() },
    { n: 3, loc: p.getByRole('button', { name: 'เคลียร์' }) },
    { n: 4, loc: p.getByRole('link', { name: 'FB-69-0001' }) }] });
  await click(p.getByRole('link', { name: 'FB-69-0001' }));
  await shot(p, '3-2', { caption: 'หน้ารายละเอียดออเดอร์และสลิป', marks: [
    { n: 1, loc: p.getByText('สลิป PromptPay').first() },
    { n: 2, loc: p.getByRole('button', { name: 'ยืนยันสลิป' }) },
    { n: 3, loc: p.getByRole('button', { name: 'ขอสลิปใหม่' }) },
    { n: 4, loc: p.getByRole('button', { name: 'ยกเลิก' }).first() }] });
  await p.getByRole('button', { name: 'ขอสลิปใหม่' }).click();
  await p.waitForTimeout(600);
  await shot(p, '3-3', { caption: 'ขั้นตอนขอสลิปใหม่' });
  await go(p, '/admin/orders/FB-69-0002');
  await click(p.getByRole('button', { name: 'ยืนยันสลิป' }));
  await shot(p, '3-4', { caption: 'ออเดอร์หลังยืนยันสลิป สถานะเปลี่ยนเป็นยืนยันการชำระแล้ว' });
  await go(p, '/admin/orders/FB-69-0003');
  await p.getByRole('button', { name: 'ยกเลิก' }).first().click();
  await p.waitForTimeout(500);
  await shot(p, '3-5', { caption: 'กล่องยืนยันการยกเลิกออเดอร์', marks: [{ n: 1, loc: p.getByRole('button', { name: 'ยืนยันยกเลิก' }) }, { n: 2, loc: p.getByRole('button', { name: 'ไม่ใช่' }) }] });
  await p.getByRole('button', { name: 'ไม่ใช่' }).click();
  await go(p, '/admin/production');
  await shot(p, '3-6', { caption: 'หน้าสรุปยอดผลิต', marks: [
    { n: 1, loc: p.locator('select').nth(0) }, { n: 2, loc: p.locator('select').nth(1) },
    { n: 3, loc: p.getByRole('link', { name: 'CSV' }) }, { n: 4, loc: p.getByRole('link', { name: 'Excel' }) }] });
}
