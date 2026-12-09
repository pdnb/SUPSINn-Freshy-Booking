import { as, go, shot, click } from '../lib.mjs';
export default async function () {
  const p = await as('staff');
  await go(p, '/admin/products');
  await shot(p, '5-1', { caption: 'หน้ารายการสินค้า', marks: [
    { n: 1, loc: p.getByRole('link', { name: 'เพิ่มสินค้า' }) }, { n: 2, loc: p.locator('input[type=search]').first() },
    { n: 3, loc: p.locator('select').nth(0) }, { n: 4, loc: p.getByRole('button', { name: 'คัดลอก' }).first() }] });
  await go(p, '/admin/products/create');
  await p.locator('#product-name').fill('เสื้อตัวอย่าง (ทดลอง)');
  await p.locator('#product-price').fill('299');
  await shot(p, '5-2', { caption: 'หน้าเพิ่มสินค้า', marks: [
    { n: 1, loc: p.locator('#product-name') }, { n: 2, loc: p.getByText('ชิ้นเดียว').first() }, { n: 3, loc: p.locator('#product-price') },
    { n: 4, loc: p.getByRole('button', { name: 'เพิ่มกลุ่ม' }) }, { n: 5, loc: p.getByRole('button', { name: 'บันทึกฉบับร่าง' }) }, { n: 6, loc: p.getByRole('button', { name: 'เผยแพร่' }) }] });
  await go(p, '/admin/inventory');
  await shot(p, '5-3', { caption: 'หน้าสต็อก', marks: [{ n: 1, loc: p.getByPlaceholder(/ค้นหา/) }, { n: 2, loc: p.locator('select').first() }, { n: 3, loc: p.getByRole('button', { name: 'ปรับยอด' }).first() }] });
  await p.getByRole('button', { name: 'ปรับยอด' }).first().click();
  await p.waitForTimeout(600);
  await shot(p, '5-4', { caption: 'กล่องปรับยอดสต็อก' });
  await go(p, '/admin/rounds');
  await shot(p, '5-5', { caption: 'หน้ารอบจอง', marks: [{ n: 1, loc: p.getByRole('link', { name: 'สร้างรอบ' }) }, { n: 2, loc: p.getByRole('link', { name: /รอบเปิดจอง/ }) }] });
  await click(p.getByRole('link', { name: /รอบเปิดจอง/ }).first());
  await shot(p, '5-6', { caption: 'หน้าแก้ไขรอบจอง' });
}
