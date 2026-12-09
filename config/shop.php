<?php

// Shop contact details shown in the footer and the help page.
// Sample values for the course project: replace them with the real ones (or set them in .env).
return [
    'name' => 'SnackZone',
    'tagline' => 'Đồ ăn vặt đóng gói theo gram, ghi rõ vị, độ cay, thành phần và hạn dùng.',
    'hotline' => env('SHOP_HOTLINE', '0900 000 000'),
    'email' => env('SHOP_EMAIL', 'hotro@snackzone.vn'),
    'address' => env('SHOP_ADDRESS', '12 Nguyễn Văn Bảo, Phường 4, Gò Vấp, TP. Hồ Chí Minh'),
    'hours' => env('SHOP_HOURS', '8:00 – 21:00, tất cả các ngày'),
    // Leave a link empty to hide its icon.
    'social' => [
        'facebook' => env('SHOP_FACEBOOK', ''),
        'instagram' => env('SHOP_INSTAGRAM', ''),
        'tiktok' => env('SHOP_TIKTOK', ''),
    ],
];
