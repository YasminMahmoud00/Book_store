<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // عرض الكارت
    public function index()
    {
        $cartItems = Cart::with('book')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(fn($item) => $item->book->price * $item->quantity);

        return view('carts.cart', compact('cartItems', 'total'));
    }

    // إضافة كتاب للكارت
    public function add(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $quantity = $request->quantity ?? 1;

        $cartItem = Cart::where('user_id', Auth::id())
            ->where('book_id', $request->book_id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'book_id' => $request->book_id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Book added to cart.');
    }

    // تحديث الكمية
  public function update(Request $request, $id)
{
    $cartItem = Cart::with('book')->findOrFail($id);

    if ($request->action === 'increase') {
        $cartItem->quantity += 1;
    } elseif ($request->action === 'decrease' && $cartItem->quantity > 1) {
        $cartItem->quantity -= 1;
    }

    $cartItem->save();

    $cartTotal = Cart::with('book')
        ->where('user_id', Auth::id())
        ->get()
        ->sum(fn($item) => $item->book->price * $item->quantity);

    return response()->json([
        'quantity' => $cartItem->quantity,
        'item_total' => number_format($cartItem->book->price * $cartItem->quantity, 2),
        'cart_total' => number_format($cartTotal, 2),
    ]);
}



    // حذف عنصر
    public function remove(Cart $item)
    {
        $item->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed.');
    }
}
