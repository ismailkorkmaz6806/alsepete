<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $cart = $this->cartService->current($request->user()->id);

        return response()->json([
            'success' => true,
            'data' => $this->formatCart($cart),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'variant_id' => 'required|integer|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $cart = $this->cartService->current($request->user()->id);
        $result = $this->cartService->addItem((int) $validated['variant_id'], (int) $validated['quantity'], $cart);

        if (! $result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'errors' => null,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data' => $this->formatCart($cart->fresh()),
        ], 201);
    }

    public function update(Request $request, CartItem $cartItem): JsonResponse
    {
        $cart = $this->cartService->current($request->user()->id);
        if ((int) $cartItem->cart_id !== (int) $cart->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bu sepet kalemine erişim yetkiniz bulunmamaktadır.',
                'errors' => null,
            ], 403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $result = $this->cartService->updateItemQuantity($cartItem->id, (int) $validated['quantity'], $cart);

        if (! $result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'errors' => null,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data' => $this->formatCart($cart->fresh()),
        ]);
    }

    public function destroy(Request $request, CartItem $cartItem): JsonResponse
    {
        $cart = $this->cartService->current($request->user()->id);
        if ((int) $cartItem->cart_id !== (int) $cart->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bu sepet kalemine erişim yetkiniz bulunmamaktadır.',
                'errors' => null,
            ], 403);
        }

        $this->cartService->removeItem($cartItem->id, $cart);

        return response()->json([
            'success' => true,
            'message' => 'Ürün sepetten kaldırıldı.',
            'data' => $this->formatCart($cart->fresh()),
        ]);
    }

    protected function formatCart($cart): array
    {
        $data = $this->cartService->getCartData($cart);

        return [
            'count' => $data['count'],
            'totals' => [
                'subtotal' => (float) ($data['totals']['subtotal'] ?? 0),
                'discount' => (float) ($data['totals']['discount'] ?? 0),
                'total_shipping' => (float) ($data['totals']['total_shipping'] ?? 0),
                'grand_total' => (float) ($data['totals']['grand_total'] ?? 0),
            ],
            'groups' => collect($data['groups'])->map(fn ($group) => [
                'seller' => $group['seller'],
                'shipping' => (float) ($group['shipping'] ?? 0),
                'subtotal' => (float) ($group['subtotal'] ?? 0),
                'items' => collect($group['items'])->map(fn ($item) => [
                    'id' => $item->id,
                    'variant_id' => $item->variant_id,
                    'product_name' => $item->variant?->product?->name,
                    'color' => $item->variant?->color,
                    'size' => $item->variant?->size,
                    'unit_price' => (float) ($item->variant?->final_price ?? 0),
                    'quantity' => (int) $item->quantity,
                ])->values(),
            ])->values(),
        ];
    }
}
