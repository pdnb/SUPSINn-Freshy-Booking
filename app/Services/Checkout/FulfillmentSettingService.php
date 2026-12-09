<?php

namespace App\Services\Checkout;

use App\Enums\FulfillmentMethod;
use App\Models\Setting;
use Illuminate\Validation\ValidationException;

class FulfillmentSettingService
{
    /**
     * @return list<FulfillmentMethod>
     */
    public function enabledMethods(): array
    {
        $enabled = array_values(array_filter(
            FulfillmentMethod::cases(),
            fn (FulfillmentMethod $method): bool => $this->isEnabled($method),
        ));

        return $enabled === [] ? FulfillmentMethod::cases() : $enabled;
    }

    public function defaultMethod(): FulfillmentMethod
    {
        return $this->enabledMethods()[0];
    }

    public function isEnabled(FulfillmentMethod $method): bool
    {
        $value = $this->get($method, 'enabled');

        return $value === null || $value === '' || $value === '1';
    }

    public function label(FulfillmentMethod $method): string
    {
        return $this->get($method, 'label') ?: $method->label();
    }

    public function caption(FulfillmentMethod $method): string
    {
        return $this->get($method, 'caption') ?: $method->caption();
    }

    /**
     * @param  array<string, array{enabled: bool, label: string, caption: string}>  $config  keyed by FulfillmentMethod value
     */
    public function update(array $config): void
    {
        $anyEnabled = false;

        foreach (FulfillmentMethod::cases() as $method) {
            $anyEnabled = $anyEnabled || (bool) ($config[$method->value]['enabled'] ?? false);
        }

        if (! $anyEnabled) {
            throw ValidationException::withMessages([
                'fulfillment' => 'ต้องเปิดอย่างน้อย 1 วิธีรับสินค้า',
            ]);
        }

        foreach (FulfillmentMethod::cases() as $method) {
            $row = $config[$method->value] ?? [];

            $this->put($method, 'enabled', ($row['enabled'] ?? false) ? '1' : '0');
            $this->put($method, 'label', trim((string) ($row['label'] ?? '')));
            $this->put($method, 'caption', trim((string) ($row['caption'] ?? '')));
        }
    }

    private function key(FulfillmentMethod $method, string $field): string
    {
        return "fulfillment.{$method->value}.{$field}";
    }

    private function get(FulfillmentMethod $method, string $field): ?string
    {
        return Setting::query()->where('key', $this->key($method, $field))->value('value');
    }

    private function put(FulfillmentMethod $method, string $field, string $value): void
    {
        Setting::query()->updateOrCreate(['key' => $this->key($method, $field)], ['value' => $value]);
    }
}
