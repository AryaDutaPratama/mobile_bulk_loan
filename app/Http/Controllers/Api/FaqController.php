<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('q', ''));

        $query = Faq::with('category');

        // Jika user mengetikkan kata kunci pencarian (menggunakan Regex aman)
        if (!empty($search)) {
            $escapedSearch = preg_quote($search, '/');
            
            $query->where(function ($q) use ($escapedSearch) {
                $q->where('question', 'REGEXP', '(?i)' . $escapedSearch)
                  ->orWhere('answer', 'REGEXP', '(?i)' . $escapedSearch)
                  ->orWhereHas('category', function ($catQuery) use ($escapedSearch) {
                      $catQuery->where('name', 'REGEXP', '(?i)' . $escapedSearch);
                  });
            });
        }

        $faqs = $query->get();

        return response()->json([
            'status' => 'success',
            'total_results' => $faqs->count(),
            'data' => $faqs
        ], 200);
    }
}