<?php

use App\Enums\FulfillmentMethod;
use App\Models\AdsBanner;
use App\Models\Product;
use App\Services\Cart\CartService;
use App\Services\Catalog\CatalogService;
use App\Services\Checkout\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function desktopLayoutProduct(): Product
{
    $shirt = app(CatalogService::class)->create([
        'name' => 'เสื้อ ปี 69',
        'type' => 'simple',
        'price' => '350',
        'option_groups' => [
            ['key' => 'size', 'label' => 'ไซส์เสื้อ', 'values' => ['S', 'M', 'L']],
        ],
    ]);
    openBookingRound([$shirt]);

    return $shirt;
}

function desktopLayoutCheckoutDraft(): void
{
    app(CartService::class)->add(desktopLayoutProduct(), ['options' => ['size' => 'M']]);
    app(CheckoutService::class)->save([
        'student_id' => '67011234567',
        'full_name' => 'สมชาย ใจดี',
        'faculty' => 'คณะวิทยาศาสตร์และเทคโนโลยี',
        'major' => 'วิทยาการคอมพิวเตอร์',
        'phone' => '0812345678',
        'fulfillment' => FulfillmentMethod::Bookstore->value,
    ]);
}

test('both storefront headers offer the desktop menu and mark the current page', function (string $route, string $label) {
    $html = $this->get(route($route))->assertOk()->getContent();

    preg_match('/<header.*?<\/header>/s', $html, $header);

    expect($header[0])
        ->toContain('aria-label="เมนูหลัก"')
        ->toContain('href="'.route('orders.index').'"')
        ->toMatch('/aria-current="page"\s*>\s*'.$label.'/u');
})->with([
    'home' => ['home', 'หน้าหลัก'],
    'orders' => ['orders.index', 'คำสั่งซื้อ'],
]);

test('each page renders its primary action once for mobile and desktop', function () {
    $count = fn (string $page, string $needle, array $parameters = []): int => substr_count(
        Livewire::test($page, $parameters)->html(),
        $needle,
    );

    desktopLayoutCheckoutDraft();

    expect($count('pages::storefront.product-show', 'wire:click="addToCart"', ['product' => Product::first()]))->toBe(1)
        ->and($count('pages::storefront.cart', 'ดำเนินการจอง'))->toBe(1)
        ->and($count('pages::storefront.checkout', 'wire:click="save"'))->toBe(1)
        ->and($count('pages::storefront.payment', 'wire:click="confirm"'))->toBe(1);
});

test('the home page lists every booking step only while booking is available', function () {
    Livewire::test('pages::storefront.home')
        ->assertSee('ยังไม่เปิดรับจอง')
        ->assertDontSee('ขั้นตอนการจอง');

    desktopLayoutProduct();

    Livewire::test('pages::storefront.home')
        ->assertSeeInOrder([
            'ขั้นตอนการจอง',
            'เลือกสินค้าและไซส์',
            'กรอกรายละเอียดนักศึกษา',
            'เลือกรับเองหรือไปรษณีย์',
            'สแกนชำระเงินและแนบสลิป',
        ]);
});

test('the header cart link carries a visible label and the item count', function () {
    app(CartService::class)->add(desktopLayoutProduct(), ['options' => ['size' => 'M']]);

    $html = $this->get(route('cart'))->assertOk()->getContent();

    preg_match('/<header.*?<\/header>/s', $html, $header);

    expect($header[0])
        ->toContain('aria-label="ตะกร้า มี 1 รายการ"')
        ->toMatch('/>\s*ตะกร้า\s*<\/span>/u');
});

test('purchase flow pages share one title row with a back link', function () {
    desktopLayoutCheckoutDraft();

    expect(Livewire::test('pages::storefront.checkout')->html())
        ->toMatch('/<h1[^>]*>\s*ข้อมูลการจอง\s*<\/h1>/u')
        ->toContain('aria-label="กลับตะกร้า"')
        ->toContain('aria-current="step"');

    expect(Livewire::test('pages::storefront.payment')->html())
        ->toMatch('/<h1[^>]*>\s*ชำระเงิน\s*<\/h1>/u')
        ->toContain('aria-label="กลับข้อมูลการจอง"');
});

test('the booking steps panel shows only the steps, with no shop headline or status badge', function () {
    desktopLayoutProduct();

    Livewire::test('pages::storefront.home')
        ->assertSee('ขั้นตอนการจอง')
        ->assertDontSee('เปิดรับจองแล้ว')
        ->assertDontSee('ยังไม่เปิดรับจอง');
});

test('the home page shows the banner first, then the products, then the booking steps', function () {
    desktopLayoutProduct();
    AdsBanner::factory()->create(['is_active' => true]);

    Livewire::test('pages::storefront.home')
        ->assertSeeHtmlInOrder(['data-od-id="home-banner"', 'id="products"', 'id="home-steps-heading"'])
        ->assertDontSeeHtml('lg:order-first');
});
