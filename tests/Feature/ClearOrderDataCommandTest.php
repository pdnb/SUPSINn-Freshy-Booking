<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusChange;
use App\Models\PaymentSlip;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');
});

function orderWithBookingData(): Order
{
    $product = Product::factory()->create();
    $order = Order::factory()->create();

    $order->items()->create([
        'product_id' => $product->id,
        'name' => $product->name,
        'price' => '350.00',
        'qty' => 1,
        'choices' => [],
    ]);
    $order->statusChanges()->create([
        'from_status' => OrderStatus::PendingReview,
        'to_status' => OrderStatus::Confirmed,
    ]);

    $path = "slips/{$order->id}/slip.jpg";
    Storage::disk('local')->put($path, 'slip');
    PaymentSlip::factory()->create(['order_id' => $order->id, 'path' => $path]);

    return $order;
}

test('confirming deletes orders, their records and slip files but keeps products', function () {
    orderWithBookingData();

    $this->artisan('orders:clear')
        ->expectsConfirmation('ลบข้อมูลการจองทั้งหมดอย่างถาวรใช่ไหม', 'yes')
        ->assertSuccessful();

    expect(Order::count())->toBe(0)
        ->and(OrderItem::count())->toBe(0)
        ->and(OrderStatusChange::count())->toBe(0)
        ->and(PaymentSlip::count())->toBe(0)
        ->and(Product::count())->toBe(1)
        ->and(Storage::disk('local')->allFiles('slips'))->toBeEmpty();
});

test('declining the confirmation deletes nothing', function () {
    $order = orderWithBookingData();

    $this->artisan('orders:clear')
        ->expectsConfirmation('ลบข้อมูลการจองทั้งหมดอย่างถาวรใช่ไหม', 'no')
        ->assertFailed();

    expect(Order::count())->toBe(1)
        ->and(PaymentSlip::count())->toBe(1);
    Storage::disk('local')->assertExists("slips/{$order->id}/slip.jpg");
});

test('it finishes without asking when there are no orders', function () {
    $this->artisan('orders:clear')
        ->expectsOutputToContain('ไม่มีข้อมูลการจอง')
        ->assertSuccessful();
});
