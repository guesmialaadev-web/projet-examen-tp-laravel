<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide');
        }

        // Rediriger vers la connexion si l'utilisateur n'est pas connecté
        if (!auth()->check()) {
            return redirect()->route('login')->with('info', 'Veuillez vous connecter pour passer une commande');
        }

        $products = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product) {
                $products[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity
                ];
                $total += $product->price * $quantity;
            }
        }

        return view('orders.create', compact('products', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
            'email' => 'nullable|email',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide');
        }

        return DB::transaction(function () use ($request, $cart) {
            $total = 0;
            $orderItems = [];

            foreach ($cart as $productId => $quantity) {
                $product = Product::findOrFail($productId);

                if ($product->stock < $quantity) {
                    return redirect()->back()->with('error', "Stock insuffisant pour {$product->name}");
                }

                $itemTotal = $product->price * $quantity;
                $total += $itemTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                ];

                $product->decrement('stock', $quantity);
            }

            $order = Order::create([
                'user_id' => auth()->id(), // Utiliser l'utilisateur connecté
                'total' => $total,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
                'email' => $request->email ?? auth()->user()->email,
            ]);

            foreach ($orderItems as $item) {
                $order->orderItems()->create($item);
            }

            session()->forget('cart');

            return redirect()->route('orders.show', $order)->with('success', 'Commande créée avec succès');
        });
    }

    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Vérifier que l'utilisateur peut voir cette commande
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Vous n\'avez pas accès à cette commande');
        }

        $order->load(['orderItems.product', 'user']);
        return view('orders.show', compact('order'));
    }
}
