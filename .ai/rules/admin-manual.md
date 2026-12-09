---
paths:
  - 'resources/views/pages/admin/manual*'
  - 'public/images/manual/**'
  - 'tools/manual-screenshots/**'
---

# Admin manual

`/admin/manual` (`admin.manual`, sidebar item คู่มือ) renders `resources/views/pages/admin/manual-content.blade.php`, which is **generated** by `tools/manual-screenshots/build-html.mjs` from `tools/manual-screenshots/content.mjs` (the same source as the .docx). Never edit the Blade partial by hand: change `content.mjs`, then run `build-html.mjs` (and `build-docx.mjs`). Images live in `public/images/manual/` (copied from `docs/manuals/images`). Manual CSS is the `.manual-*` block at the end of `admin.css`. Screenshots use mock data only (PDPA).
