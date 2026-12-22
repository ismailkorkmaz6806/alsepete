<?php

namespace App\Observers;

use App\Mail\PriceDropNotificationMail;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Mail;

class ProductVariantObserver
{
    public function updated(ProductVariant $variant): void
    {
        if (! $variant->wasChanged(['price', 'discount_price'])) {
            return;
        }

        $oldPrice = (float) ($variant->getOriginal('discount_price') ?? $variant->getOriginal('price'));
        $newPrice = (float) ($variant->discount_price ?? $variant->price);

        if ($newPrice >= $oldPrice || $newPrice <= 0) {
            return;
        }

        $product = $variant->product()->with('favoritedBy')->first();
        if (! $product || $product->favoritedBy->isEmpty()) {
            return;
        }

        foreach ($product->favoritedBy as $user) {
            if ($user->email) {
                Mail::to($user->email)->queue(
                    new PriceDropNotificationMail($product, $variant, $oldPrice, $newPrice)
                );
            }
        }
    }
}
