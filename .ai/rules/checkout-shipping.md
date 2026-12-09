---
paths:
  - 'app/Services/Checkout/**'
  - 'resources/views/pages/storefront/checkout.blade.php'
---

# Checkout shipping

Guests do not pick a shipping rate. When fulfillment is post, `CheckoutService::quote()` applies the first active rate by `sort_order`, then `ShippingRateService::amountForQty()` using `CartService::count()` (sum of every line qty). Matching is the last tier whose `min_qty <= cartQty` — overflow and gaps use that previous/last tier. `max_qty` is stored for staff editing later; the storefront ignores it. Show the calculated amount in the summary only — no rate `<select>` on the storefront.

## Fulfillment methods are toggled via FulfillmentSettingService
Admin can enable/disable each FulfillmentMethod and override its customer-facing label/caption (settings keys `fulfillment.{value}.enabled|label|caption`; missing = enabled, enum text as fallback). Checkout lists only enabled methods, defaults to the first enabled, and CheckoutService rejects disabled ones on save. Never list FulfillmentMethod::cases() on the storefront; use enabledMethods(). Orders keep storing the enum value, so old orders with a now-disabled method must still render. Admin-internal views keep the enum ->label().
