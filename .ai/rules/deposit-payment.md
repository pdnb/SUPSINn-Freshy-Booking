---
paths:
  - 'app/Services/Checkout/**'
  - 'app/Services/Order/**'
  - 'resources/views/pages/storefront/checkout.blade.php'
  - 'resources/views/pages/storefront/payment.blade.php'
---

# Deposit payment

Optional fixed-baht deposit for pickup only (`bookstore` / `hall`). Admin sets `deposit_amount` via `DepositSettingService` (settings tab มัดจำ); `0` hides the choice. The `deposit_enabled` switch (missing = on) also hides it without losing the amount; `CheckoutService::depositEligible()` checks it first. Guests pick full vs deposit when `total > deposit`. Post always pays full. PromptPay/slip uses `amount_due_now`; `amount_remaining` is collected cash/transfer at pickup via `OrderService::collectBalance()`. Block `Completed` / `markPickedUp` while `hasOutstandingBalance()`.

## PromptPay QR
Prefer `booking.promptpay_qr_payload` (`PROMPTPAY_QR_PAYLOAD`): static Bill Payment EMV (Tag 30). `PromptPayQrService` regenerates with Tag 54 = `amount_due_now`. Without payload, falls back to AnyID from `promptpay_id`.
