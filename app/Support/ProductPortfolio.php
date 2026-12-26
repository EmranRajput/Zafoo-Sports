<?php

namespace App\Support;

class ProductPortfolio
{
    public static function forCategory(string $slug): array
    {
        $designs = [];
        foreach (config('teamwear') as $kit) {
            if ($kit['catalog'] !== $slug) {
                continue;
            }

            if (isset($kit['sidePreview'])) {
                $kit['views']['side'] = $kit['sidePreview'];
                unset($kit['sidePreview']);
                $kit['illustratedSide'] = true;
            }
            $kit['image'] = 'media/products/portfolio/'.$kit['slug'].'.webp';
            $designs[$kit['slug']] = $kit;
        }

        $sample = config('product-samples')[$slug] ?? null;
        if ($sample) {
            $sample['image'] = 'media/products/'.$slug.'.webp';
            $sample['views'] = [
                'front' => asset($sample['image']),
                'side' => asset('media/products/angles/'.$slug.'-side.webp'),
                'back' => asset('media/products/angles/'.$slug.'-back.webp'),
            ];
            $designs[$sample['slug']] = $sample;
        }

        return $designs;
    }
}
