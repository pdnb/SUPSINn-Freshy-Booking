<?php

// Mock data for manual screenshots (PDPA: fictitious names only). Run against the COPY db only.
use App\Enums\FulfillmentMethod;
use App\Enums\OrderStatus;
use App\Enums\PaymentMode;
use App\Models\BookingRound;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentSlip;
use App\Models\Product;
use App\Models\User;

if (! str_contains((string) config('database.connections.sqlite.database'), 'manual.sqlite')) {
    throw new RuntimeException('Refusing to seed: not the manual copy DB');
}

$img = imagecreatetruecolor(360, 640);
imagefill($img, 0, 0, imagecolorallocate($img, 245, 247, 250));
imagefilledrectangle($img, 0, 0, 360, 90, imagecolorallocate($img, 22, 163, 74));
imagestring($img, 5, 110, 38, 'TRANSFER SLIP', imagecolorallocate($img, 255, 255, 255));
imagestring($img, 4, 40, 140, 'Amount: THB 350.00', imagecolorallocate($img, 30, 30, 30));
imagestring($img, 3, 40, 180, 'Ref: SAMPLE-ONLY (mock)', imagecolorallocate($img, 90, 90, 90));
@mkdir(storage_path('app/private/slips/manual'), 0777, true);
imagejpeg($img, storage_path('app/private/slips/manual/slip.jpg'));

$round = BookingRound::query()->first();
$shirt = Product::query()->where('slug', 'freshy-69-shirt')->first() ?? Product::query()->first();
$combo = Product::query()->where('slug', 'sru-combo-70')->first() ?? $shirt;

User::factory()->create(['name' => 'สมหญิง ตัวอย่าง', 'email' => 'pending@example.test', 'password' => 'password', 'is_admin' => false]);
User::factory()->create(['name' => 'ผู้ดูแล ตัวอย่าง', 'email' => 'staff@example.test', 'password' => 'password', 'is_admin' => true]);

$names = ['สมชาย ใจดี', 'สมหญิง รักเรียน', 'วิชัย มั่นคง', 'มานี มีสุข', 'ปิติ สุขสันต์', 'ชูใจ เรียนดี', 'ธนา ก้าวหน้า', 'นภา ฟ้าใส', 'กมล ศรีสุข', 'อรุณ แสงทอง', 'พิมพ์ใจ งามดี', 'สุรชัย พากเพียร'];
$plan = [
    [OrderStatus::PendingReview, FulfillmentMethod::Bookstore, false, true],
    [OrderStatus::PendingReview, FulfillmentMethod::Post, false, true],
    [OrderStatus::PendingReview, FulfillmentMethod::Bookstore, true, true],
    [OrderStatus::NeedReslip, FulfillmentMethod::Bookstore, false, true],
    [OrderStatus::Confirmed, FulfillmentMethod::Post, false, true],
    [OrderStatus::Confirmed, FulfillmentMethod::Post, false, true],
    [OrderStatus::Confirmed, FulfillmentMethod::Bookstore, true, true],
    [OrderStatus::ReadyForPickup, FulfillmentMethod::Bookstore, false, true],
    [OrderStatus::Shipped, FulfillmentMethod::Post, false, true],
    [OrderStatus::Completed, FulfillmentMethod::Bookstore, false, true],
    [OrderStatus::Cancelled, FulfillmentMethod::Bookstore, false, false],
    [OrderStatus::Confirmed, FulfillmentMethod::Hall, false, true],
];

foreach ($plan as $i => [$status, $method, $deposit, $slip]) {
    $post = $method === FulfillmentMethod::Post;
    $ship = $post ? 50 : 0;
    $sub = 350;
    $attrs = [
        'number' => sprintf('FB-69-%04d', $i + 1),
        'full_name' => $names[$i],
        'student_id' => sprintf('690112%05d', 100 + $i),
        'phone' => sprintf('08123%05d', 4000 + $i),
        'fulfillment' => $method,
        'address' => $post ? '99/9 ถนนตัวอย่าง ตำบลตัวอย่าง อำเภอเมือง จังหวัดสุราษฎร์ธานี 84000' : null,
        'shipping_amount' => number_format($ship, 2, '.', ''),
        'subtotal' => number_format($sub, 2, '.', ''),
        'total' => number_format($sub + $ship, 2, '.', ''),
        'amount_due_now' => number_format($deposit ? 100 : $sub + $ship, 2, '.', ''),
        'amount_remaining' => number_format($deposit ? $sub + $ship - 100 : 0, 2, '.', ''),
        'payment_mode' => $deposit ? PaymentMode::Deposit : PaymentMode::Full,
        'status' => $status,
        'booking_round_id' => $round?->id,
    ];
    if ($status === OrderStatus::Shipped) {
        $attrs['parcel_number'] = 'TH0123456789';
    }
    $order = Order::factory()->create($attrs);
    OrderItem::query()->create(['order_id' => $order->id, 'product_id' => $shirt->id, 'name' => $shirt->name, 'price' => '350.00', 'qty' => 1, 'choices' => [['label' => 'ไซส์เสื้อ', 'value' => 'M']]]);
    if ($slip) {
        PaymentSlip::factory()->create(['order_id' => $order->id, 'path' => 'slips/manual/slip.jpg']);
    }
}
echo Order::count()." orders seeded\n";
