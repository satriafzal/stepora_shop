<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_item_id' => ['required', 'integer', 'exists:order_items,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'fit_feedback' => ['required', 'string', 'in:too_small,true_to_size,too_large'],
            'comment' => ['required', 'string', 'min:3', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'comment.required' => 'Ulasan wajib diisi.',
            'comment.min' => 'Ulasan minimal 3 karakter.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        $user = $request->user();
        $orderItem = OrderItem::with(['order', 'review'])->find($validated['order_item_id']);

        if (! $orderItem || ! $orderItem->order || $orderItem->order->user_id !== $user->id) {
            return response()->json([
                'message' => 'Item pesanan tidak ditemukan.',
            ], 403);
        }

        if ($orderItem->order->status !== 'completed') {
            return response()->json([
                'message' => 'Ulasan hanya dapat ditulis setelah pesanan berstatus Selesai.',
            ], 422);
        }

        if ($orderItem->review || Review::where('order_item_id', $orderItem->id)->exists()) {
            return response()->json([
                'message' => 'Kamu sudah memberikan ulasan untuk item pesanan ini.',
            ], 422);
        }

        if (! $orderItem->product_id) {
            return response()->json([
                'message' => 'Produk untuk item pesanan ini sudah tidak tersedia.',
            ], 422);
        }

        $photoUrl = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('reviews', 'public');
            $photoUrl = Storage::url($path);
        }

        $review = Review::create([
            'user_id' => $user->id,
            'product_id' => $orderItem->product_id,
            'order_item_id' => $orderItem->id,
            'rating' => (int) $validated['rating'],
            'fit_feedback' => $validated['fit_feedback'],
            'comment' => trim($validated['comment']),
            'photo_url' => $photoUrl,
            'is_visible' => true,
        ]);

        return response()->json([
            'message' => 'Ulasan kamu berhasil disimpan dan tampil di halaman produk!',
            'review' => [
                'id' => $review->id,
                'order_item_id' => $review->order_item_id,
                'product_id' => $review->product_id,
                'rating' => (int) $review->rating,
                'fit_feedback' => $review->fit_feedback,
                'comment' => $review->comment,
                'photo_url' => $review->photo_url,
                'is_visible' => (bool) $review->is_visible,
                'created_at' => $review->created_at?->toISOString(),
            ],
        ], 201);
    }
}
