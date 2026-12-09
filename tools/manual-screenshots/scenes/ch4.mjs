import { as, go, shot, click } from '../lib.mjs';
export default async function () {
  const p = await as('staff');
  await go(p, '/admin/packing-checklist');
  await shot(p, '4-1', { caption: 'หน้าแพ็คของ แท็บสแกน', marks: [
    { n: 1, loc: p.getByRole('tab', { name: 'สแกน' }) }, { n: 2, loc: p.getByRole('tab', { name: 'พิมพ์' }) },
    { n: 3, loc: p.getByPlaceholder('รหัสออเดอร์') }, { n: 4, loc: p.getByRole('button', { name: 'แพ็คแล้ว', exact: true }) }] });
  await p.getByPlaceholder('รหัสออเดอร์').fill('FB-69-0005');
  await p.getByRole('button', { name: 'แพ็คแล้ว', exact: true }).click();
  await p.waitForTimeout(800);
  await shot(p, '4-2', { caption: 'ผลลัพธ์หลังบันทึกว่าแพ็คแล้ว' });
  await p.getByRole('tab', { name: 'พิมพ์' }).click();
  await p.waitForTimeout(800);
  await shot(p, '4-3', { caption: 'หน้าแพ็คของ แท็บพิมพ์ พร้อมตัวกรอง', fullPage: false });
  await go(p, '/admin/fulfillment');
  await shot(p, '4-4', { caption: 'หน้าจัดส่ง', marks: [
    { n: 1, loc: p.locator('select').first() }, { n: 2, loc: p.getByPlaceholder(/รหัสออเดอร์/) }, { n: 3, loc: p.getByText('FB-69-0006').first() }] });
  await p.getByText('FB-69-0006').first().click();
  await p.waitForTimeout(800);
  await p.getByPlaceholder('เลขพัสดุ').fill('TH9876543210');
  await shot(p, '4-5', { caption: 'กรอกเลขพัสดุและบันทึกว่าจัดส่งแล้ว', marks: [{ n: 1, loc: p.getByPlaceholder('เลขพัสดุ') }, { n: 2, loc: p.getByRole('button', { name: 'จัดส่งแล้ว' }) }] });
  await p.getByRole('button', { name: 'จัดส่งแล้ว' }).click();
  await p.waitForTimeout(800);
  await shot(p, '4-6', { caption: 'ผลลัพธ์หลังบันทึกการจัดส่ง' });
  await go(p, '/admin/pickup');
  await shot(p, '4-7', { caption: 'หน้ารับของหน้างาน', marks: [{ n: 1, loc: p.getByPlaceholder(/รหัสออเดอร์/) }, { n: 2, loc: p.getByRole('button', { name: 'เคลียร์' }) }] });
  await p.getByPlaceholder(/รหัสออเดอร์/).fill('FB-69-0008');
  await p.waitForTimeout(1200);
  await p.getByText('FB-69-0008').first().click();
  await p.waitForTimeout(800);
  await shot(p, '4-8', { caption: 'รายละเอียดออเดอร์ที่ค้นพบและปุ่มบันทึกว่ารับของแล้ว' });
}
