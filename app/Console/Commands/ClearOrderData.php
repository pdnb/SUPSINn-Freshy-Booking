<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusChange;
use App\Models\PaymentSlip;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

#[Signature('orders:clear')]
#[Description('ลบออเดอร์ สลิป และประวัติสถานะทั้งหมด (ใช้ล้างข้อมูลทดสอบก่อนเปิดจองจริง)')]
class ClearOrderData extends Command
{
    /**
     * There is deliberately no --force option: without an interactive "yes" nothing is deleted.
     */
    public function handle(): int
    {
        $orderCount = Order::query()->count();

        if ($orderCount === 0) {
            $this->info('ไม่มีข้อมูลการจองให้ลบ');

            return self::SUCCESS;
        }

        $this->warn('Environment: '.app()->environment());
        $this->table(['ข้อมูล', 'จำนวน'], [
            ['ออเดอร์', $orderCount],
            ['รายการสินค้าในออเดอร์', OrderItem::query()->count()],
            ['สลิป', PaymentSlip::query()->count()],
            ['ประวัติสถานะ', OrderStatusChange::query()->count()],
        ]);
        $this->line('ออเดอร์แรก: '.Order::query()->min('created_at'));
        $this->line('ออเดอร์ล่าสุด: '.Order::query()->max('created_at'));

        if (! $this->confirm('ลบข้อมูลการจองทั้งหมดอย่างถาวรใช่ไหม')) {
            $this->info('ยกเลิก ไม่มีข้อมูลถูกลบ');

            return self::FAILURE;
        }

        // Items, slips and status changes go with their order through cascading foreign keys.
        DB::transaction(fn () => Order::query()->delete());

        Storage::disk('local')->deleteDirectory('slips');

        $this->info("ลบ {$orderCount} ออเดอร์และไฟล์สลิปแล้ว");

        return self::SUCCESS;
    }
}
