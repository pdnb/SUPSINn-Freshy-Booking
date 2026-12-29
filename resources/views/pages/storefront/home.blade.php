<?php

use App\Services\Ads\AdsBannerService;
use App\Services\Booking\BookingRoundService;
use App\Services\Cart\CartService;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('SRU Shop')] class extends Component
{
    public string $search = '';

    public function render(BookingRoundService $booking, CartService $cart, AdsBannerService $ads)
    {
        return $this->view([
            'isOpen' => $booking->openRounds()->isNotEmpty(),
            'products' => $booking->storefrontProducts(),
            'searchResults' => $booking->searchStorefrontProducts($this->search),
            'cartCount' => $cart->count(),
            'banners' => $ads->activeForStorefront(),
        ]);
    }
};
?>

<div class="min-h-dvh bg-bg pb-20 text-fg lg:flex lg:flex-col lg:pb-0">
    {{-- <x-storefront.header :cart-count="$cartCount" /> --}}
    <x-storefront.header-v2
        :cart-count="$cartCount"
        :query="$search"
        :results="$searchResults"
        searchable
    />

    @php
        $isClosed = ! $isOpen && $products->isEmpty();
    @endphp
    <main
        id="content"
        @class([
            'mx-auto max-w-lg px-4 py-6 lg:flex lg:w-full lg:max-w-6xl lg:flex-1 lg:flex-col lg:gap-10 lg:py-8',
        ])
    >
        @if ($banners->isNotEmpty())
            <section
                class="mb-6 touch-pan-y overflow-hidden rounded-brand lg:mb-0"
                data-od-id="home-banner"
                aria-roledescription="carousel"
                aria-label="แบนเนอร์"
                @if ($banners->count() > 1) tabindex="0" @endif
                x-data="{
                    index: 0,
                    count: {{ $banners->count() }},
                    startX: null,
                    swiped: false,
                    next() { this.index = (this.index + 1) % this.count },
                    prev() { this.index = (this.index - 1 + this.count) % this.count },
                    onPointerDown(event) {
                        this.startX = event.clientX;
                        this.swiped = false;
                    },
                    onPointerUp(event) {
                        if (this.startX === null || this.count < 2) {
                            return;
                        }

                        const deltaX = event.clientX - this.startX;
                        this.startX = null;

                        if (Math.abs(deltaX) < 40) {
                            return;
                        }

                        this.swiped = true;
                        deltaX < 0 ? this.next() : this.prev();
                    },
                    onClick(event) {
                        if (! this.swiped) {
                            return;
                        }

                        event.preventDefault();
                        event.stopPropagation();
                        this.swiped = false;
                    },
                }"
                @if ($banners->count() > 1)
                    x-init="setInterval(() => next(), 5000)"
                    x-on:pointerdown="onPointerDown($event)"
                    x-on:pointerup="onPointerUp($event)"
                    x-on:pointercancel="startX = null"
                    x-on:click.capture="onClick($event)"
                    x-on:keydown.left.prevent="prev()"
                    x-on:keydown.right.prevent="next()"
                @endif
            >
                <div class="relative aspect-[2/1] lg:aspect-[3/1]">
                    @foreach ($banners as $index => $banner)
                        @if (filled($banner->url))
                            <a
                                href="{{ $banner->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                wire:key="home-banner-{{ $banner->id }}"
                                x-show="index === {{ $index }}"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                x-cloak
                                class="absolute inset-0 block"
                            >
                                <img
                                    src="{{ $banner->imageUrl() }}"
                                    alt=""
                                    class="h-full w-full object-cover"
                                    draggable="false"
                                >
                            </a>
                        @else
                            <div
                                wire:key="home-banner-{{ $banner->id }}"
                                x-show="index === {{ $index }}"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                x-cloak
                                class="absolute inset-0 block"
                            >
                                <img
                                    src="{{ $banner->imageUrl() }}"
                                    alt=""
                                    class="h-full w-full object-cover"
                                    draggable="false"
                                >
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        <div class="min-w-0">
            {{-- <x-storefront.card as="section" padding="5">
                <h1 class="inline-block bg-linear-to-br from-brand to-highlight bg-clip-text text-xl font-semibold text-transparent">
                    ระบบจองชุดเฟรชชี่
                </h1>
                <p class="mt-2 text-sm text-highlight-fg">สำนักจัดการทรัพย์สิน มหาวิทยาลัยราชภัฏสุราษฎร์ธานี</p>
            </x-storefront.card> --}}

            @if ($isClosed)
                <x-storefront.card as="section" padding="5" class="mt-6" role="status">
                    <h2 class="text-lg font-semibold">ยังไม่เปิดรับจอง</h2>
                    <p class="mt-2 text-sm text-muted">ขณะนี้ไม่มีรอบที่เปิดอยู่ ใส่ตะกร้าหรือสั่งซื้อยังไม่ได้ กรุณากลับมาใหม่เมื่อถึงรอบจอง</p>
                </x-storefront.card>
            @else
                <section id="products" class="mt-6 lg:mt-0 lg:scroll-mt-24">
                    <div class="flex items-baseline justify-between gap-3">
                        <h2 class="text-base font-semibold lg:text-xl">สินค้าทั้งหมด</h2>
                        @if ($products->isNotEmpty())
                            <p class="text-sm text-muted">{{ $products->count() }} รายการ</p>
                        @endif
                    </div>

                    @if ($products->isEmpty())
                        <p class="mt-3 text-sm text-muted">รอบเปิดอยู่ แต่ยังไม่มีสินค้าในรอบนี้</p>
                    @else
                        <ul class="mt-3 grid grid-cols-2 gap-3 lg:mt-5 lg:grid-cols-4 lg:gap-5">
                            @foreach ($products as $product)
                                <li wire:key="product-{{ $product->id }}">
                                    <x-storefront.card
                                        as="a"
                                        href="{{ route('products.show', $product) }}"
                                        wire:navigate
                                        padding="0"
                                        class="relative flex h-full min-h-11 flex-col overflow-hidden transition-[border-color,box-shadow] duration-200 hover:border-accent lg:hover:shadow-md"
                                    >
                                        <span class="absolute left-2 top-2 z-10 hidden lg:block">
                                            <x-storefront.badge class="bg-surface/90 shadow-sm">{{ $product->type === \App\Enums\ProductType::Bundle ? 'ชุด' : 'สินค้า' }}</x-storefront.badge>
                                        </span>
                                        @if ($product->coverImage)
                                            <img
                                                src="{{ $product->coverImage->url() }}"
                                                alt="{{ $product->name }}"
                                                class="aspect-[4/3] w-full rounded-t-[calc(var(--radius-brand)-1px)] object-cover"
                                            >
                                        @else
                                            <div class="flex aspect-[4/3] items-center justify-center overflow-hidden rounded-t-[calc(var(--radius-brand)-1px)] bg-border/40 text-sm text-muted" aria-hidden="true">
                                                {{ $product->type === \App\Enums\ProductType::Bundle ? 'ชุด' : 'สินค้า' }}
                                            </div>
                                        @endif
                                        <div class="flex flex-1 flex-col gap-1 p-3 lg:gap-2 lg:p-4">
                                            <span class="font-medium lg:line-clamp-2">{{ $product->name }}</span>
                                            <x-storefront.price :amount="$product->price" size="sm" class="mt-auto lg:text-base lg:font-semibold" />
                                        </div>
                                    </x-storefront.card>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endif
        </div>

        @if (! $isClosed)
            <x-storefront.card as="section" padding="5" class="mt-8 lg:mt-0 lg:border-0 lg:bg-brand lg:p-8 lg:text-brand-fg" aria-labelledby="home-steps-heading">
                <h2 id="home-steps-heading" class="text-base font-semibold">ขั้นตอนการจอง</h2>
                <p class="mt-1 text-sm text-muted lg:text-brand-fg/80">จองครบใน 4 ขั้น ไม่ต้องสมัครบัญชี</p>

                <ol class="mt-5 lg:grid lg:grid-cols-4 lg:gap-6">
                    @foreach ([
                        'เลือกสินค้าและไซส์' => 'เลือกชุดหรือสินค้าแยก แล้วใส่ตะกร้า',
                        'กรอกรายละเอียดนักศึกษา' => 'ชื่อ รหัส และข้อมูลติดต่อสำหรับรับของ',
                        'เลือกรับเองหรือไปรษณีย์' => 'รับที่ศูนย์หนังสือฯ / หอประชุมฯ หรือจัดส่ง',
                        'สแกนชำระเงินและแนบสลิป' => 'ชำระตามยอด แล้วอัปโหลดสลิปเพื่อยืนยัน',
                    ] as $stepTitle => $stepDetail)
                        <li @class(['flex gap-3 lg:rounded-brand lg:bg-brand-fg/10 lg:p-4 lg:pb-4', 'pb-5' => ! $loop->last])>
                            <div class="flex w-9 shrink-0 flex-col items-center" aria-hidden="true">
                                <span class="inline-flex size-9 items-center justify-center rounded-full bg-accent text-sm font-semibold text-brand-fg lg:bg-surface lg:text-brand">{{ $loop->iteration }}</span>
                                @if (! $loop->last)
                                    <span class="mt-2 w-px flex-1 bg-border lg:hidden"></span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1 pt-1">
                                <p class="font-medium leading-snug">{{ $stepTitle }}</p>
                                <p class="mt-1 text-sm leading-relaxed text-muted lg:text-brand-fg/80">{{ $stepDetail }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </x-storefront.card>
        @endif
    </main>

    <x-storefront.footer />
    <x-storefront.tabbar />
</div>
