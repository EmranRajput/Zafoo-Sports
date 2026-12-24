<?php

// Each view contains the upper and lower crop in source pixels.
// Produce the same background geometry for Blade and subsequent browser renders.
$frame = static function (string $sheet, int $x, int $y, int $w, int $h, ?string $alt = null): array {
    [$width, $height] = match ($sheet) {
        'football', 'backs' => [1254, 1254],
        'collection', 'bottoms', 'venom' => [1536, 1024],
    };

    $part = [
        'sheet' => $sheet,
        'w' => $w,
        'h' => $h,
        'style' => sprintf(
            '--ratio:%d/%d;--zoom:%.5F%% %.5F%%;--position:%.5F%% %.5F%%',
            $w, $h, 100 * $width / $w, 100 * $height / $h,
            100 * $x / ($width - $w), 100 * $y / ($height - $h),
        ),
    ];

    // Give the opening pair real, discoverable images before Alpine starts.
    if ($alt !== null) {
        $part['image'] = [
            'alt' => $alt,
            'width' => $width,
            'height' => $height,
            'style' => sprintf('width:%.5F%%;height:%.5F%%;left:%.5F%%;top:%.5F%%',
                100 * $width / $w, 100 * $height / $h, -100 * $x / $w, -100 * $y / $h),
        ];
    }

    return $part;
};

return [
    [
        'category' => 'Football',
        'light' => '#93919a',
        'name' => 'JR Cubs Football Kit', 'label' => 'Football Kit', 'fit' => 'football', 'team' => 'JR Cubs', 'num' => '24',
        'pieces' => 'Football jersey and padded pants',
        'desc' => 'A black number 24 football jersey with striped sleeves, paired with padded pants and matching side stripes.',
        'views' => [
            'front' => [
                $frame('football', 55, 3, 1154, 1246, 'Black JR Cubs number 24 football jersey with red lettering and striped sleeves'),
                $frame('bottoms', 72, 14, 277, 439, 'Matching black padded football pants with a red paw crest and side stripes'),
            ],
            'back' => [$frame('backs', 62, 10, 518, 582), $frame('bottoms', 67, 523, 291, 450)],
        ],
        'print' => ['y' => 158, 'size' => 1.92, 'width' => 247, 'stroke' => '#fff', 'fill' => '#ed2722'],
    ],
    [
        'category' => 'Basketball',
        'light' => '#ff841d',
        'name' => 'Aztecs Basketball Kit', 'label' => 'Basketball Kit', 'fit' => 'court', 'team' => 'Aztecs', 'num' => '20',
        'pieces' => 'Basketball jersey and shorts',
        'desc' => 'An orange number 20 jersey with contrast trim and matching shorts. The chevron pattern continues from the jersey onto both legs.',
        'views' => [
            'front' => [$frame('collection', 59, 175, 386, 720), $frame('bottoms', 409, 15, 378, 456)],
            'back' => [$frame('backs', 762, 12, 341, 584), $frame('bottoms', 408, 526, 381, 460)],
        ],
        'print' => ['y' => 152, 'size' => 1.73, 'width' => 220, 'stroke' => '#171313'],
    ],
    [
        'category' => 'Hoodies',
        'light' => '#edeaf6',
        'name' => 'FBU Warmup Set', 'label' => 'Hoodie & Joggers', 'fit' => 'hoodie', 'team' => 'FBU', 'num' => '14',
        'pieces' => 'Pullover hoodie and joggers',
        'desc' => 'A white number 14 hoodie with a printed hood lining and cuffed joggers. The sleeve graphics repeat down the legs.',
        'views' => [
            'front' => [$frame('collection', 472, 117, 512, 772), $frame('bottoms', 856, 5, 223, 489)],
            'back' => [$frame('backs', 77, 630, 490, 606), $frame('bottoms', 863, 519, 224, 493)],
        ],
        'print' => ['y' => 226, 'size' => 1.67, 'width' => 236, 'stroke' => '#121214', 'fill' => '#ed2722'],
    ],
    [
        'category' => 'Jackets',
        'light' => '#ff192c',
        'name' => 'Steinbeck Varsity Set', 'label' => 'Varsity Set', 'fit' => 'varsity', 'team' => 'Steinbeck', 'num' => '',
        'pieces' => 'Varsity jacket and track pants',
        'desc' => 'A snap-front varsity jacket with a ribbed collar and cuffs, paired with black track pants that pick up the stripes on the jacket.',
        'views' => [
            'front' => [$frame('collection', 991, 166, 533, 727), $frame('bottoms', 1204, 3, 231, 495)],
            'back' => [$frame('backs', 671, 629, 516, 609), $frame('bottoms', 1208, 518, 241, 495)],
        ],
        'print' => ['y' => 173, 'size' => 1.87, 'width' => 260, 'stroke' => '#141414'],
    ],
    [
        'category' => 'Venom',
        'light' => '#dc1040',
        'name' => 'Venom Football Kit', 'label' => 'Venom Football Kit', 'fit' => 'venom', 'team' => 'Venom', 'num' => '10',
        'pieces' => 'Football jersey and padded pants',
        'desc' => 'A red number 10 jersey with matching belted football pants. See the side view for the team crest and leg stripes.',
        'views' => [
            'front' => [$frame('venom', 109, 10, 429, 481), $frame('venom', 160, 513, 324, 484)],
            'side' => [$frame('venom', 615, 8, 328, 482), $frame('venom', 600, 507, 293, 495)],
            'back' => [$frame('venom', 1005, 9, 428, 481), $frame('venom', 1055, 508, 329, 491)],
        ],
        'print' => null, // The Venom artwork already includes its number.
    ],
];
