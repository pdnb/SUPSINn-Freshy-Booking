<?php

namespace App\Services\Catalog;

use App\Models\Product;

/**
 * Orders report rows the way the product editor lists groups and values.
 */
class ChoiceOrder
{
    /**
     * Rows sort by product, then group, then value. Choices the product no longer has go last, alphabetically.
     *
     * @template TRow of array{product_id: int|null, product_name: string, choice_label: string, choice_value: string}
     *
     * @param  list<TRow>  $rows
     * @return list<TRow>
     */
    public function sort(array $rows): array
    {
        $positions = $this->positions(array_values(array_unique(array_filter(array_column($rows, 'product_id')))));

        $sortKey = function (array $row) use ($positions): array {
            $group = $positions[$row['product_id']][$row['choice_label']] ?? null;

            return [
                $row['product_name'],
                $row['product_id'],
                $group['position'] ?? PHP_INT_MAX,
                $row['choice_label'],
                $group['values'][$row['choice_value']] ?? PHP_INT_MAX,
                $row['choice_value'],
            ];
        };

        usort($rows, fn (array $left, array $right): int => $sortKey($left) <=> $sortKey($right));

        return $rows;
    }

    /**
     * Bundle choices are known by both "component · group" (order snapshots) and "group" (stock rows).
     *
     * @param  list<int>  $productIds
     * @return array<int, array<string, array{position: int, values: array<string, int>}>>
     */
    private function positions(array $productIds): array
    {
        $positions = [];
        $products = Product::query()
            ->with(['optionGroups.values', 'components.optionGroups.values'])
            ->findMany($productIds);

        foreach ($products as $product) {
            $labelledGroups = $product->optionGroups->map(fn ($group) => [[$group->label], $group]);

            foreach ($product->components as $component) {
                foreach ($component->optionGroups as $group) {
                    $labelledGroups->push([[$component->name.' · '.$group->label, $group->label], $group]);
                }
            }

            foreach ($labelledGroups as $position => [$labels, $group]) {
                foreach ($labels as $label) {
                    $positions[$product->id][$label] ??= ['position' => $position, 'values' => []];

                    foreach ($group->values as $value) {
                        $positions[$product->id][$label]['values'][$value->value] ??= count($positions[$product->id][$label]['values']);
                    }
                }
            }
        }

        return $positions;
    }
}
