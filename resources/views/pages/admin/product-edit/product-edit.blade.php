<div>
    <div class="page-head">
        <div>
            <p class="meta"><a href="{{ route('admin.products') }}">สินค้า</a> / แก้ไข</p>
            <h1 style="margin-top: 6px;">{{ $name !== '' ? $name : ($productId ? 'แก้สินค้า' : 'เพิ่มสินค้า') }}</h1>
            <p class="sub">ชื่อและราคาจำเป็น — ไม่มี SKU หรือราคาต่อไซส์</p>
        </div>
        <div class="row">
            <button type="button" class="btn btn-secondary" wire:click="saveDraft">บันทึกฉบับร่าง</button>
            <button type="button" class="btn btn-primary" wire:click="publish">เผยแพร่</button>
        </div>
    </div>

    <form class="grid-2-1" wire:submit="publish">
        <div class="stack">
            <section class="panel">
                <div class="panel-head"><h2>ข้อมูลพื้นฐาน</h2></div>
                <div class="panel-body stack">
                    <div class="field">
                        <label for="product-name">ชื่อสินค้า *</label>
                        <input
                            id="product-name"
                            class="input @error('name') is-invalid @enderror"
                            type="text"
                            wire:model.live.debounce.300ms="name"
                        >
                        @error('name') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="product-description">คำอธิบาย</label>
                        <textarea
                            id="product-description"
                            class="textarea"
                            wire:model="description"
                            placeholder="คำอธิบายสั้นๆ สำหรับหน้าร้าน"
                        ></textarea>
                    </div>
                    <div class="field">
                        <span class="field-caption">ชนิด</span>
                        <div class="radio-list" role="radiogroup" aria-label="ชนิด">
                            <label class="radio-card">
                                <input type="radio" wire:model.live="type" value="simple">
                                <span><strong>ชิ้นเดียว</strong></span>
                            </label>
                            <label class="radio-card">
                                <input type="radio" wire:model.live="type" value="bundle">
                                <span><strong>ชุดคอมโบ</strong></span>
                            </label>
                        </div>
                    </div>
                    <div class="field">
                        <x-admin.switch wire:model="requires_booking">ต้องจองตามรอบ</x-admin.switch>
                        <span class="hint">ปิดไว้ = ขายได้ตลอดทันทีที่เผยแพร่ / เปิด = ขายได้เฉพาะช่วงรอบจองที่มีสินค้านี้</span>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head"><h2>ราคาและตัวเลือก</h2></div>
                <div class="panel-body stack">
                    <div class="field">
                        <label for="product-price">ราคา (บาท) *</label>
                        <input
                            id="product-price"
                            class="input @error('price') is-invalid @enderror"
                            type="number"
                            min="0"
                            step="0.01"
                            wire:model="price"
                        >
                        @error('price') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    @if ($type === 'simple')
                        <div class="stack">
                            <div class="row-between">
                                <h3>ตัวเลือก</h3>
                                <button type="button" class="btn btn-ghost btn-sm" wire:click="addOptionGroup">เพิ่มกลุ่ม</button>
                            </div>
                            @foreach ($optionGroups as $index => $optionGroupRow)
                                <div class="option-group-block" wire:key="og-{{ $index }}-{{ $optionGroupRow['key'] }}">
                                    @if (count($optionGroups) > 1)
                                        <x-admin.sort-controls
                                            label="กลุ่มที่ {{ $index + 1 }}"
                                            method="moveOptionGroup"
                                            :index="$index"
                                            :count="count($optionGroups)"
                                        />
                                    @endif
                                    <div class="field-row option-group-row">
                                        <div class="field">
                                            <label>Label</label>
                                            <input class="input" type="text" wire:model="optionGroups.{{ $index }}.label">
                                        </div>
                                        <div class="field">
                                            <label>Values</label>
                                            <x-admin.tag-input
                                                :tags="$optionGroupRow['values']"
                                                add-method="pushOptionGroupValues"
                                                :add-args="[$index]"
                                                remove-method="removeOptionGroupValue"
                                                :remove-args="[$index]"
                                                reorder-method="sortOptionValues"
                                                reorder-id="{{ $index }}"
                                            />
                                        </div>
                                        <button type="button" class="icon-btn" wire:click="askRemoveOptionGroup({{ $index }})" aria-label="ลบกลุ่ม">
                                            <x-icon name="trash" size="sm" />
                                        </button>
                                    </div>
                                    <x-admin.switch wire:model="optionGroups.{{ $index }}.allows_other">ให้ลูกค้าระบุค่าอื่นเองได้</x-admin.switch>
                                    @if ($index > 0)
                                        <x-admin.option-group-dependency
                                            :option-group="$optionGroups[$index]"
                                            :earlier-groups="array_slice($optionGroups, 0, $index)"
                                            set-parent-method="setOptionGroupParent"
                                            :set-parent-args="[$index]"
                                            toggle-method="toggleOptionGroupAllowedValue"
                                            :toggle-args="[$index]"
                                        />
                                    @endif
                                </div>
                            @endforeach
                            @error('option_groups') <span class="error">{{ $message }}</span> @enderror
                        </div>
                        <div class="field">
                            <span class="field-caption">ตารางไซส์ (รูปภาพ)</span>
                            @if ($sizeChartUpload?->isPreviewable())
                                <img class="media-thumb lg size-chart-preview" src="{{ $sizeChartUpload->temporaryUrl() }}" alt="">
                            @elseif ($sizeChartPath)
                                <img class="media-thumb lg size-chart-preview" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($sizeChartPath) }}" alt="">
                            @endif
                            <x-admin.dropzone id="size-chart-upload" model="sizeChartUpload" :multiple="false" title="ลากรูปตารางไซส์มาวางที่นี่" />
                            @if ($sizeChartPath || $sizeChartUpload)
                                <button type="button" class="btn btn-ghost btn-sm" wire:click="removeSizeChart">ลบรูปตารางไซส์</button>
                            @endif
                            @error('size_chart') <span class="error">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <div class="stack">
                            <div class="row-between">
                                <h3>ส่วนประกอบชุด</h3>
                                <button type="button" class="btn btn-ghost btn-sm" wire:click="addComponent">เพิ่มสินค้า</button>
                            </div>
                            @error('components') <span class="error">{{ $message }}</span> @enderror
                            @foreach ($components as $index => $component)
                                <div class="card stack" wire:key="comp-{{ $index }}-{{ $component['uid'] ?? '' }}">
                                    @if (count($components) > 1)
                                        <x-admin.sort-controls
                                            label="สินค้าชิ้นที่ {{ $index + 1 }}"
                                            method="moveComponent"
                                            :index="$index"
                                            :count="count($components)"
                                        />
                                    @endif
                                    <div class="field">
                                        <label>ชื่อสินค้า</label>
                                        <input class="input" type="text" wire:model="components.{{ $index }}.name">
                                    </div>
                                    <div class="field">
                                        <span class="field-caption">ตารางไซส์ (รูปภาพ)</span>
                                        @if (($componentSizeChartUploads[$index] ?? null)?->isPreviewable())
                                            <img class="media-thumb lg size-chart-preview" src="{{ ($componentSizeChartUploads[$index] ?? null)->temporaryUrl() }}" alt="">
                                        @elseif (($components[$index]['size_chart_path'] ?? null))
                                            <img class="media-thumb lg size-chart-preview" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(($components[$index]['size_chart_path'] ?? null)) }}" alt="">
                                        @endif
                                        <x-admin.dropzone id="size-chart-upload-{{ $index }}" model="componentSizeChartUploads.{{ $index }}" :multiple="false" title="ลากรูปตารางไซส์มาวางที่นี่" />
                                        @if (($components[$index]['size_chart_path'] ?? null) || ($componentSizeChartUploads[$index] ?? null))
                                            <button type="button" class="btn btn-ghost btn-sm" wire:click="removeComponentSizeChart({{ $index }})">ลบรูปตารางไซส์</button>
                                        @endif
                                        @error('size_chart') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="row-between">
                                        <span class="field-caption">ตัวเลือก</span>
                                        <button type="button" class="btn btn-ghost btn-sm" wire:click="addComponentOptionGroup({{ $index }})">เพิ่มตัวเลือก</button>
                                    </div>
                                    @foreach ($component['option_groups'] as $groupIndex => $optionGroupRow)
                                        <div class="option-group-block" wire:key="comp-{{ $index }}-og-{{ $groupIndex }}-{{ $optionGroupRow['key'] }}">
                                            @if (count($components[$index]['option_groups']) > 1)
                                                <x-admin.sort-controls
                                                    label="ตัวเลือกที่ {{ $groupIndex + 1 }} ของสินค้าชิ้นที่ {{ $index + 1 }}"
                                                    method="moveComponentOptionGroup"
                                                    :args="[$index]"
                                                    :index="$groupIndex"
                                                    :count="count($components[$index]['option_groups'])"
                                                />
                                            @endif
                                            <div class="field-row option-group-row">
                                                <div class="field">
                                                    <label>Label</label>
                                                    <input class="input" type="text" wire:model="components.{{ $index }}.option_groups.{{ $groupIndex }}.label">
                                                </div>
                                                <div class="field">
                                                    <label>Values</label>
                                                    <x-admin.tag-input
                                                        :tags="$optionGroupRow['values']"
                                                        add-method="pushComponentOptionGroupValues"
                                                        :add-args="[$index, $groupIndex]"
                                                        remove-method="removeComponentOptionGroupValue"
                                                        :remove-args="[$index, $groupIndex]"
                                                        reorder-method="sortOptionValues"
                                                        reorder-id="{{ $index }}.{{ $groupIndex }}"
                                                    />
                                                </div>
                                                <button type="button" class="icon-btn" wire:click="askRemoveComponentOptionGroup({{ $index }}, {{ $groupIndex }})" aria-label="ลบกลุ่ม">
                                                    <x-icon name="trash" size="sm" />
                                                </button>
                                            </div>
                                            <x-admin.switch wire:model="components.{{ $index }}.option_groups.{{ $groupIndex }}.allows_other">ให้ลูกค้าระบุค่าอื่นเองได้</x-admin.switch>
                                            @if ($groupIndex > 0)
                                                <x-admin.option-group-dependency
                                                    :option-group="$components[$index]['option_groups'][$groupIndex]"
                                                    :earlier-groups="array_slice($components[$index]['option_groups'], 0, $groupIndex)"
                                                    set-parent-method="setComponentOptionGroupParent"
                                                    :set-parent-args="[$index, $groupIndex]"
                                                    toggle-method="toggleComponentOptionGroupAllowedValue"
                                                    :toggle-args="[$index, $groupIndex]"
                                                />
                                            @endif
                                        </div>
                                    @endforeach
                                    @error("components.{$index}.option_groups") <span class="error">{{ $message }}</span> @enderror
                                    <button type="button" class="btn btn-ghost btn-sm" wire:click="askRemoveComponent({{ $index }})">ลบสินค้า</button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <section class="panel">
            <div class="panel-head">
                <h2>รูปภาพ</h2>
                <span class="pill {{ $is_active ? 'pill-active' : 'pill-draft' }}">
                    {{ $is_active ? 'เผยแพร่' : 'ฉบับร่าง' }}
                </span>
            </div>
            <div class="panel-body stack">
                @if ($product?->images?->isNotEmpty())
                    <div class="media-grid" wire:sort="reorderImages">
                        @foreach ($product->images as $image)
                            <div
                                class="media-item media-card is-sortable"
                                wire:key="img-{{ $image->id }}"
                                wire:sort:item="{{ $image->id }}"
                            >
                                <div class="media-card-head">
                                    @if ($product->coverImage?->is($image))
                                        <span class="pill pill-active">ปก</span>
                                    @else
                                        <span class="pill pill-neutral">รูป</span>
                                    @endif
                                    <button type="button" class="icon-btn" wire:sort:handle aria-label="ลากเพื่อเรียงรูป">
                                        <x-icon name="bars-3" size="sm" />
                                    </button>
                                </div>
                                <img class="media-thumb lg" src="{{ $image->url() }}" alt="">
                                <div class="media-actions" wire:sort:ignore>
                                    @unless ($product->coverImage?->is($image))
                                        <button type="button" class="btn btn-ghost btn-sm" wire:click="setCover({{ $image->id }})">ตั้งเป็นปก</button>
                                    @endunless
                                    <button type="button" class="btn btn-danger btn-sm" wire:click="askDeleteImage({{ $image->id }})">ลบ</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($uploads !== [])
                    <div class="media-grid">
                        @foreach ($uploads as $index => $file)
                            <div class="media-item media-card" wire:key="upload-{{ $index }}">
                                <div class="media-card-head">
                                    <span class="pill pill-neutral">รออัปโหลด</span>
                                </div>
                                @if ($file->isPreviewable())
                                    <img class="media-thumb lg" src="{{ $file->temporaryUrl() }}" alt="">
                                @else
                                    <div class="ph-img">{{ $file->getClientOriginalName() }}</div>
                                @endif
                                <div class="media-actions">
                                    <button type="button" class="btn btn-ghost btn-sm" wire:click="removePendingUpload({{ $index }})">เอาออก</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="field">
                    <x-admin.dropzone id="product-uploads" model="uploads" />
                    @error('images') <span class="error">{{ $message }}</span> @enderror
                    @error('images.*') <span class="error">{{ $message }}</span> @enderror
                    @error('uploads') <span class="error">{{ $message }}</span> @enderror
                    @error('uploads.*') <span class="error">{{ $message }}</span> @enderror
                </div>
                <p class="meta">สต็อกมีของจัดการที่หน้าสต็อก — ไม่ใส่ในแคตตาล็อก</p>
            </div>
        </section>
    </form>

    <x-admin.confirm-dialog
        :open="$showDeleteConfirm"
        :title="$deleteConfirmTitle"
        title-id="product-delete-title"
        close="closeDeleteConfirm"
        confirm="confirmDelete"
    >
        {{ $deleteConfirmMessage }}
    </x-admin.confirm-dialog>
</div>
