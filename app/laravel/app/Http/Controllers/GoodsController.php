<?php

namespace App\Http\Controllers;

use App\Models\Goods;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class GoodsController extends Controller
{
    /**
     * A paginated list of goods, optionally filtered by a name substring.
     */
    public function index(Request $request): LengthAwarePaginator
    {
        $query = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        return Goods::query()
            ->when($query['search'] ?? null, function ($goods, string $search) {
                // Treat % and _ in the search text literally.
                $goods->whereLike('name', '%'.addcslashes($search, '%_\\').'%');
            })
            ->orderBy('id')
            ->paginate($query['per_page'] ?? 15)
            ->withQueryString();
    }

    /**
     * A single item. Unknown IDs return 404.
     */
    public function show(Goods $goods): Goods
    {
        return $goods;
    }
}
