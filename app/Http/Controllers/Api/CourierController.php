<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Models\Courier;

class CourierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Courier::query();

        // 1. Search multi-token (contoh: ?search=budi+agung -> match "Budiono Hadi Agung")
        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $tokens = preg_split('/[\s+]+/', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            foreach ($tokens as $token) {
                $escaped = addcslashes($token, '%_\\');
                $query->where('name', 'like', "%{$escaped}%");
            }
        }

        // 2. Filter level CSV (contoh: ?level=2,3)
        $levelParam = trim((string) $request->query('level', ''));
        if ($levelParam !== '') {
            $levels = collect(explode(',', $levelParam))
                ->map(fn (string $v) => trim($v))
                ->filter(fn (string $v) => ctype_digit($v))
                ->map(fn (string $v) => (int) $v)
                ->filter(fn (int $v) => $v >= 1 && $v <= 5)
                ->unique()
                ->values();

            if ($levels->isNotEmpty()) {
                $query->whereIn('level', $levels->all());
            }
        }

        // 3. Sorting: default name asc, override ke registered_at
        $sort = $request->query('sort', 'name');
        $direction = strtolower((string) $request->query('direction', 'asc'));
        $direction = in_array($direction, ['asc', 'desc'], true) ? $direction : 'asc';

        if ($sort === 'registered_at') {
            $query->orderBy('registered_at', $direction)->orderBy('id', 'asc');
        } else {
            $query->orderBy('name', $direction)->orderBy('id', 'asc');
        }

        // 4. Pagination
        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min(100, $perPage));

        return response()->json($query->paginate($perPage));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourierRequest $request)
    {
        $data = $request->validated();
        $data['registered_at'] ??= now();
        $courier = Courier::create($data);
        return response()->json([
            'data' => $courier->fresh(),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Courier $courier)
    {
        return response()->json([
            'data' => $courier,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourierRequest $request, Courier $courier)
    {
        $courier->update($request->validated());
        return response()->json([
            'data' => $courier->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Courier $courier)
    {
        $courier->delete();
        return response()->json(null, 204);
    }
}
