---
paths:
  - 'resources/views/{pages,components}/storefront/**'
---

# Storefront

## Storefront desktop layout starts at lg
Below `lg` the storefront is the mobile layout (`max-w-lg`, tabbar, fixed bottom bar). Desktop is added only with `lg:` classes on the same markup.
Navigation: `x-storefront.tabbar` is `lg:hidden`; both headers render `x-storefront.desktop-nav` (muted links, current page in `text-brand` with a `bg-highlight` underline).
Primary CTA: render `x-storefront.bottom-bar` once, inside the summary column (payment and reslip keep it under the slip dropzone). It is fixed on mobile and falls into the column on desktop (`docked` keeps it stuck to the bottom of a long panel). Do not add a second desktop button, and do not put a transform or filter on its ancestors, since that breaks the fixed bar on mobile.

## Storefront desktop shell (lg)
At lg both headers become a light sticky bar (`lg:bg-none lg:bg-surface`, brand name in `text-brand`, labeled cart pill); the gradient is mobile-only. Home order is the same at every width: banner, products, then the booking-steps card (purple panel on desktop, no `lg:order-first`). The panel holds only the steps: no shop headline or round-status badge. All flow pages open with `x-storefront.page-title` (step bar in its slot). Cart, checkout, payment and order-confirmation use `lg:max-w-6xl` with a `minmax(0,1fr)_22rem` content + sticky summary grid. Order-track keeps a narrow `lg:max-w-3xl` lookup. On payment the confirm CTA stays under the slip dropzone so tab order follows QR → slip → confirm.
