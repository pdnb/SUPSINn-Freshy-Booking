import { as, go, explore, shot } from '../lib.mjs';
export default async function () {
  const p = await as('staff');
  for (const u of ['/admin','/admin/orders','/admin/orders/FB-69-0001','/admin/packing-checklist','/admin/fulfillment','/admin/pickup','/admin/products','/admin/products/create','/admin/rounds','/admin/production','/admin/inventory','/admin/users','/admin/settings']) {
    await go(p, u);
    await explore(p, u);
    await shot(p, 'x-' + u.replace(/\W+/g, '_'), { fullPage: false });
  }
}
