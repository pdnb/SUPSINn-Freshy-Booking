// Render the process diagram (figure 2-1) to PNG.
import { chromium } from 'playwright';
import fs from 'node:fs';
const steps = [
  ['1', 'นักศึกษาจอง', 'จองและแนบสลิป<br>ผ่านหน้าร้าน', '#e5e7eb'],
  ['2', 'ตรวจสลิป', 'ยืนยันสลิป / ขอสลิปใหม่<br>(เมนูออเดอร์)', '#fde68a'],
  ['3', 'แพ็คของ', 'สแกนรหัสออเดอร์<br>(เมนูแพ็คของ)', '#bbf7d0'],
  ['4', 'ส่งมอบ', 'จัดส่งพัสดุ (เมนูจัดส่ง)<br>หรือรับของหน้างาน (เมนูรับของ)', '#bfdbfe'],
];
const html = `<body style="margin:0;background:#fff;font-family:'TH Sarabun New','Anuphan',sans-serif"><div style="display:flex;align-items:center;gap:10px;padding:24px;width:1200px">` +
  steps.map((s, i) => `<div style="flex:1;border:2px solid #374151;border-radius:12px;background:${s[3]};padding:16px;text-align:center"><div style="font-size:30px;font-weight:700">${s[0]}. ${s[1]}</div><div style="font-size:22px;margin-top:8px">${s[2]}</div></div>` + (i < steps.length - 1 ? '<div style="font-size:40px">➜</div>' : '')).join('') + '</div></body>';
const b = await chromium.launch({ channel: 'chrome' });
const p = await b.newPage({ deviceScaleFactor: 2, viewport: { width: 1250, height: 220 } });
await p.setContent(html);
await p.locator('body > div').screenshot({ path: '../../docs/manuals/images/2-1.png' });
await b.close();
const mf = '../../docs/manuals/images/manifest.json';
const m = JSON.parse(fs.readFileSync(mf, 'utf8')); m['2-1'] = 'ภาพรวมขั้นตอนการทำงานของระบบ'; fs.writeFileSync(mf, JSON.stringify(m, null, 1));
