<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vinyl;
use App\Models\Listing;
use App\Models\Cart;
use App\Models\CartItem;

class MainController extends Controller
{
    public function home()
    {
        $topReleases = Vinyl::whereNotNull('cover')
            ->where('cover', '!=', '')
            ->orderBy('year', 'desc')
            ->take(5)
            ->get();

        return view('home', compact('topReleases'));
    }

    public function explore(Request $request)
    {
        $query = Vinyl::query();

        if ($request->filled('genre'))  { $query->where('genre',  $request->genre); }
        if ($request->filled('artist')) { $query->where('artist', $request->artist); }
        if ($request->filled('year'))   { $query->where('year',   $request->year); }

        $sort = $request->input('sort');
        if ($sort === 'title')  { $query->orderBy('title',  'asc'); }
        elseif ($sort === 'artist') { $query->orderBy('artist', 'asc'); }
        elseif ($sort === 'year')   { $query->orderBy('year',   'desc'); }

        $vinyls  = $query->paginate(10)->withQueryString();
        $genres  = Vinyl::select('genre')->distinct()->pluck('genre');
        $artists = Vinyl::select('artist')->distinct()->pluck('artist');
        $years   = Vinyl::select('year')->distinct()->pluck('year');

        return view('explore', compact('vinyls', 'sort', 'genres', 'artists', 'years'));
    }

    public function vinylrelease($vinyl_id)
    {
        $vinyl = Vinyl::with('tracks')->findOrFail($vinyl_id);
        return view('release', compact('vinyl'));
    }

    public function artist()
    {
        return view('artist');
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'listing_id' => 'required|exists:listings,listing_id',
        ]);

        $listing = Listing::findOrFail($request->listing_id);

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $existing = CartItem::where('cart_id', $cart->cart_id)
            ->where('listing_id', $listing->listing_id)
            ->first();

        if ($existing) {
            return back()->with('warning', 'This item is already in your cart.');
        }

        CartItem::create([
            'cart_id' => $cart->cart_id,
            'listing_id' => $listing->listing_id,
            'price' => $listing->price,
        ]);

        return back()->with('success', 'Item added to your cart.');
    }

    public function addVinylToCart(Request $request)
    {
        $request->validate([
            'vinyl_id' => 'required|exists:vinyls,vinyl_id',
        ]);

        $vinyl = Vinyl::findOrFail($request->vinyl_id);

        $price = round(9.99 + (($vinyl->vinyl_id * 7 + 13) % 3001) / 100, 2);

        $listing = Listing::firstOrCreate(
            ['vinyl_id' => $vinyl->vinyl_id, 'user_id' => Auth::id()],
            [
                'price' => $price,
                'vinyl_condition' => 'Near Mint',
                'cover_condition' => 'Near Mint',
                'status' => Listing::STATUS_LISTED,
            ]
        );

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $existing = CartItem::where('cart_id', $cart->cart_id)
            ->where('listing_id', $listing->listing_id)
            ->first();

        if ($existing) {
            return back()->with('warning', 'This item is already in your cart.');
        }

        CartItem::create([
            'cart_id' => $cart->cart_id,
            'listing_id' => $listing->listing_id,
            'price' => $listing->price,
        ]);

        return back()->with('success', 'Item added to your cart.');
    }

    public function cart()
    {
        $cart = Cart::where('user_id', Auth::id())
            ->with(['items.listing.vinyl', 'items.listing.user'])
            ->first();

        $itemsBySellerMap = collect();

        if ($cart && $cart->items->count() > 0) {
            $itemsBySellerMap = $cart->items
                ->groupBy(fn ($item) => $item->listing->user_id)
                ->map(function ($items) {
                    $first = $items->first();
                    return [
                        'seller' => $first->listing->user,
                        'items' => $items,
                        'subtotal' => $items->sum('price'),
                        'shipping' => 10.00,
                    ];
                });
        }

        return view('cart', [
            'cart' => $cart,
            'itemsBySeller' => $itemsBySellerMap,
            'totalAmount' => $itemsBySellerMap->sum('subtotal') + $itemsBySellerMap->sum('shipping'),
        ]);
    }
}
