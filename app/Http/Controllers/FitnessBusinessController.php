<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FitnessBusinessController extends Controller
{
    private function getBusinesses(): array
    {
        $jsonPath = database_path('data/fitness_businesses.json');
        return json_decode(file_get_contents($jsonPath), true);
    }

    public function index(Request $request): JsonResponse
    {
        $businesses = $this->getBusinesses();

        if ($request->has('category') && $request->category !== 'all') {
            $businesses = array_filter($businesses, function($business) use ($request) {
                return $business['category'] === $request->category;
            });
        }

        if ($request->has('vibe') && $request->vibe !== 'all') {
            $businesses = array_filter($businesses, function($business) use ($request) {
                return $business['vibe'] === $request->vibe;
            });
        }

        if ($request->has('min_price')) {
            $businesses = array_filter($businesses, function($business) use ($request) {
                return $business['price'] >= $request->min_price;
            });
        }

        if ($request->has('max_price')) {
            $businesses = array_filter($businesses, function($business) use ($request) {
                return $business['price'] <= $request->max_price;
            });
        }

        return response()->json(array_values($businesses));
    }

    public function getFilters(): JsonResponse
    {
        $businesses = $this->getBusinesses();

        $categories = array_unique(array_column($businesses, 'category'));
        $vibes = array_unique(array_column($businesses, 'vibe'));

        return response()->json([
            'categories' => array_values($categories),
            'vibes' => array_values($vibes)
        ]);
    }

    public function naturalLanguageSearch(Request $request): JsonResponse
    {
        $query = strtolower($request->input('query', ''));
        $businesses = $this->getBusinesses();

        $keywords = explode(' ', $query);
        $matchedBusinesses = [];

        foreach ($businesses as $business) {
            $score = 0;
            $businessText = strtolower($business['name'] . ' ' . $business['category'] . ' ' .
                                     $business['location'] . ' ' . $business['description'] . ' ' .
                                     implode(' ', $business['services']));

            foreach ($keywords as $keyword) {
                if (str_contains($businessText, $keyword)) {
                    $score++;
                }
            }

            if ($score > 0) {
                $matchedBusinesses[] = [
                    'business' => $business,
                    'score' => $score
                ];
            }
        }

        usort($matchedBusinesses, function($a, $b) {
            return $b['score'] - $a['score'];
        });

        $results = array_map(function($item) {
            return $item['business'];
        }, $matchedBusinesses);

        return response()->json($results);
    }
}
