---
paths:
  - 'app/Services/Booking/**'
---

# Booking

## Products sell without a round by default
`products.requires_booking` defaults to false: an active product is sellable any time. Only `requires_booking = true` products must be in an open round (admin switch `ต้องจองตามรอบ`). `BookingRoundService::storefrontProducts` is the single gate for storefront, cart and checkout. Orders still take `booking_round_id` from the first open round, or null when none is open. Do not gate availability on `openRounds()` alone. Test fixtures that need round gating must pass `'requires_booking' => true` (the factory default is true; `CatalogService::create` defaults to false).
