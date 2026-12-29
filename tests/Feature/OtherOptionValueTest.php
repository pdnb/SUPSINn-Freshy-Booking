<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductOptionGroup;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\Catalog\CatalogService;
use App\Services\Production\ProductionSummaryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

uses(RefreshDatabase::class);

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function otherSizeGroup(array $overrides = []): array
{
    return [
        'key' => 'size',
        'label' => 'ไซส์',
        'values' => ['S', 'M', 'XL'],
        'allows_other' => true,
        ...$overrides,
    ];
}

/**
 * @param  list<array<string, mixed>>  $groups
 */
function otherSizeProduct(array $groups): Product
{
    $product = app(CatalogService::class)->create([
        'name' => 'เสื้อกิจกรรม',
        'type' => 'simple',
        'price' => '250',
        'option_groups' => $groups,
    ]);
    openBookingRound([$product]);

    return $product;
}

function otherSizeBundle(): Product
{
    $product = app(CatalogService::class)->create([
        'name' => 'ชุดเฟรชชี่',
        'type' => 'bundle',
        'price' => '590',
        'components' => [
            ['name' => 'เสื้อ', 'option_groups' => [otherSizeGroup()]],
        ],
    ]);
    openBookingRound([$product]);

    return $product;
}

/**
 * @return list<array<string, mixed>>
 */
function styleThenOtherSizeGroups(): array
{
    return [
        ['key' => 'style', 'label' => 'ทรง', 'values' => ['ชาย', 'หญิง']],
        otherSizeGroup([
            'depends_on_key' => 'style',
            'depends_on_values' => ['ชาย' => ['M', 'XL'], 'หญิง' => ['S', 'M']],
        ]),
    ];
}

/**
 * @param  array<string, mixed>  $selections
 */
function cartErrorFor(Product $product, array $selections): ?string
{
    try {
        app(CartService::class)->add($product, $selections);
    } catch (ValidationException $exception) {
        return $exception->validator->errors()->first();
    }

    return null;
}

test('cart stores a typed size with a normalized other prefix', function (string $typed, string $stored) {
    $item = app(CartService::class)->add(otherSizeProduct([otherSizeGroup()]), [
        'options' => ['size' => ProductOptionGroup::OTHER_VALUE],
        'other_options' => ['size' => $typed],
    ]);

    expect($item['choices'])->toBe([['label' => 'ไซส์', 'value' => $stored]]);
})->with([
    'as typed' => ['5XL', 'อื่นๆ: 5XL'],
    'case and spaces' => ['  อก  48   cm ', 'อื่นๆ: อก 48 CM'],
    'a listed size' => [' xl ', 'XL'],
]);

test('cart stores a typed size inside a bundle component', function () {
    $product = otherSizeBundle();
    $componentId = $product->components->first()->id;

    $item = app(CartService::class)->add($product, [
        'components' => [$componentId => ['size' => ProductOptionGroup::OTHER_VALUE]],
        'other_components' => [$componentId => ['size' => '5xl']],
    ]);

    expect($item['choices'])->toBe([['label' => 'เสื้อ · ไซส์', 'value' => 'อื่นๆ: 5XL']]);
});

test('cart rejects a missing or too long typed size', function (mixed $typed, string $message) {
    expect(cartErrorFor(otherSizeProduct([otherSizeGroup()]), [
        'options' => ['size' => ProductOptionGroup::OTHER_VALUE],
        'other_options' => ['size' => $typed],
    ]))->toBe($message);
})->with([
    'missing' => [null, 'กรุณาระบุไซส์ที่ต้องการ'],
    'blank' => ['   ', 'กรุณาระบุไซส์ที่ต้องการ'],
    'not text' => [['5XL'], 'กรุณาระบุไซส์ที่ต้องการ'],
    'too long' => [str_repeat('ก', 51), 'ไซส์ที่ระบุต้องไม่เกิน 50 ตัวอักษร'],
]);

test('cart rejects a typed size when the group does not allow it', function () {
    expect(cartErrorFor(otherSizeProduct([otherSizeGroup(['allows_other' => false])]), [
        'options' => ['size' => ProductOptionGroup::OTHER_VALUE],
        'other_options' => ['size' => '5XL'],
    ]))->toBe('กรุณาเลือกตัวเลือกให้ครบ');
});

test('a typed listed size must still match the chosen parent', function (string $typed, ?string $error) {
    expect(cartErrorFor(otherSizeProduct(styleThenOtherSizeGroups()), [
        'options' => ['style' => 'หญิง', 'size' => ProductOptionGroup::OTHER_VALUE],
        'other_options' => ['size' => $typed],
    ]))->toBe($error);
})->with([
    'listed but not allowed' => ['xl', 'ตัวเลือกที่เลือกไม่เข้ากัน กรุณาเลือกใหม่'],
    'not listed' => ['5XL', null],
]);

test('product page offers the other chip only on groups that allow it', function () {
    $product = otherSizeProduct([
        ['key' => 'color', 'label' => 'สี', 'values' => ['ขาว']],
        otherSizeGroup(),
    ]);

    Livewire::test('pages::storefront.product-show', ['product' => $product])
        ->assertSeeHtml("wire:click=\"selectOption('size', '__other__')\"")
        ->assertDontSeeHtml("wire:click=\"selectOption('color', '__other__')\"");
});

test('shopper types a size on the product page and adds it to the cart', function () {
    $product = otherSizeProduct([otherSizeGroup()]);

    Livewire::test('pages::storefront.product-show', ['product' => $product])
        ->assertDontSee('ระบุไซส์ที่ต้องการ')
        ->call('selectOption', 'size', ProductOptionGroup::OTHER_VALUE)
        ->assertSee('ระบุไซส์ที่ต้องการ')
        ->set('otherOptions.size', '5xl')
        ->call('addToCart')
        ->assertRedirect(route('cart'));

    expect(app(CartService::class)->items()->first()['choices'])
        ->toBe([['label' => 'ไซส์', 'value' => 'อื่นๆ: 5XL']]);
});

test('shopper types a size for a bundle component', function () {
    $product = otherSizeBundle();
    $componentId = $product->components->first()->id;

    Livewire::test('pages::storefront.product-show', ['product' => $product])
        ->assertDontSee('ระบุไซส์ที่ต้องการ')
        ->call('selectComponentOption', $componentId, 'size', ProductOptionGroup::OTHER_VALUE)
        ->assertSee('ระบุไซส์ที่ต้องการ')
        ->set("componentOtherOptions.{$componentId}.size", '5xl')
        ->call('addToCart')
        ->assertRedirect(route('cart'));

    expect(app(CartService::class)->items()->first()['choices'])
        ->toBe([['label' => 'เสื้อ · ไซส์', 'value' => 'อื่นๆ: 5XL']]);
});

test('a dependent group offers the other chip after its parent and keeps it when the parent changes', function () {
    $product = otherSizeProduct(styleThenOtherSizeGroups());

    Livewire::test('pages::storefront.product-show', ['product' => $product])
        ->assertDontSeeHtml("wire:click=\"selectOption('size', '__other__')\"")
        ->call('selectOption', 'style', 'ชาย')
        ->assertSeeHtml("wire:click=\"selectOption('size', '__other__')\"")
        ->call('selectOption', 'size', ProductOptionGroup::OTHER_VALUE)
        ->call('selectOption', 'style', 'หญิง')
        ->assertSet('options.size', ProductOptionGroup::OTHER_VALUE);
});

test('admin turns on typed values for a simple product and for a bundle component', function () {
    $staff = User::factory()->create();
    $simple = otherSizeProduct([otherSizeGroup(['allows_other' => false])]);
    $bundle = otherSizeBundle();

    Livewire::actingAs($staff)
        ->test('pages::admin.product-edit', ['product' => $simple])
        ->assertSee('ให้ลูกค้าระบุค่าอื่นเองได้')
        ->assertSet('optionGroups.0.allows_other', false)
        ->set('optionGroups.0.allows_other', true)
        ->call('saveDraft')
        ->assertRedirect(route('admin.products'));

    Livewire::actingAs($staff)
        ->test('pages::admin.product-edit', ['product' => $bundle])
        ->assertSee('ให้ลูกค้าระบุค่าอื่นเองได้')
        ->assertSet('components.0.option_groups.0.allows_other', true)
        ->set('components.0.option_groups.0.allows_other', false)
        ->call('saveDraft')
        ->assertRedirect(route('admin.products'));

    expect($simple->fresh()->optionGroups->first()->allows_other)->toBeTrue()
        ->and($bundle->fresh()->components->first()->optionGroups->first()->allows_other)->toBeFalse();
});

test('duplicate keeps the typed value setting', function () {
    $copy = app(CatalogService::class)->duplicate(otherSizeProduct([otherSizeGroup()]));

    expect($copy->optionGroups->first()->allows_other)->toBeTrue();
});

test('admin cannot allow typed values on a group that others depend on', function () {
    $product = otherSizeProduct(styleThenOtherSizeGroups());

    Livewire::actingAs(User::factory()->create())
        ->test('pages::admin.product-edit', ['product' => $product])
        ->set('optionGroups.0.allows_other', true)
        ->call('saveDraft')
        ->assertNoRedirect()
        ->assertSee('กลุ่มที่มีกลุ่มอื่นขึ้นกับ เปิดให้ลูกค้าระบุค่าอื่นไม่ได้');

    expect($product->fresh()->optionGroups->first()->allows_other)->toBeFalse();
});

test('production summary totals typed sizes after the listed sizes', function () {
    $product = otherSizeProduct([otherSizeGroup()]);

    foreach ([['อื่นๆ: 5XL', 2], ['XL', 1], ['อื่นๆ: 5XL', 3]] as [$value, $qty]) {
        Order::factory()->create(['status' => OrderStatus::Confirmed])->items()->create([
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => '250.00',
            'qty' => $qty,
            'choices' => [['label' => 'ไซส์', 'value' => $value]],
        ]);
    }

    $rows = app(ProductionSummaryService::class)->summarize();

    expect(array_column($rows, 'qty', 'choice_value'))->toBe(['XL' => 1, 'อื่นๆ: 5XL' => 5]);
});
