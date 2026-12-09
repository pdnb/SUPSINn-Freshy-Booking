<?php

use App\Enums\FulfillmentMethod;
use App\Services\Checkout\FulfillmentSettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

function fulfillmentConfig(array $enabled, array $overrides = []): array
{
    $config = [];

    foreach (FulfillmentMethod::cases() as $method) {
        $config[$method->value] = [
            'enabled' => in_array($method, $enabled, true),
            'label' => '',
            'caption' => '',
            ...($overrides[$method->value] ?? []),
        ];
    }

    return $config;
}

it('enables every method by default', function () {
    expect(app(FulfillmentSettingService::class)->enabledMethods())->toBe(FulfillmentMethod::cases());
});

it('hides disabled methods and picks the first enabled as default', function () {
    $service = app(FulfillmentSettingService::class);
    $service->update(fulfillmentConfig([FulfillmentMethod::Hall, FulfillmentMethod::Post]));

    expect($service->enabledMethods())->toBe([FulfillmentMethod::Hall, FulfillmentMethod::Post])
        ->and($service->defaultMethod())->toBe(FulfillmentMethod::Hall)
        ->and($service->isEnabled(FulfillmentMethod::Bookstore))->toBeFalse();
});

it('rejects disabling every method', function () {
    app(FulfillmentSettingService::class)->update(fulfillmentConfig([]));
})->throws(ValidationException::class);

it('uses custom label and caption with enum fallback', function () {
    $service = app(FulfillmentSettingService::class);
    $service->update(fulfillmentConfig(FulfillmentMethod::cases(), [
        'hall' => ['label' => 'รับที่อาคาร A', 'caption' => ''],
    ]));

    expect($service->label(FulfillmentMethod::Hall))->toBe('รับที่อาคาร A')
        ->and($service->caption(FulfillmentMethod::Hall))->toBe(FulfillmentMethod::Hall->caption())
        ->and($service->label(FulfillmentMethod::Post))->toBe(FulfillmentMethod::Post->label());
});
