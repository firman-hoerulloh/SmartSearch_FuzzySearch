<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SearchController extends Controller
{
    private $apiUrl = 'http://localhost:5000/api';
    
    public function index()
    {
        $response = Http::get($this->apiUrl . '/filters');
        
        $areas = [];
        if ($response->successful()) {
            $data = $response->json();
            $areas = $data['areas'] ?? [];
        }
        
        return view('search', compact('areas'));
    }
    
    public function search(Request $request)
    {
        $request->validate([
            'area' => 'required|string',
            'mesin' => 'required|string',
            'failure' => 'required|string',
            'query' => 'required|string',
        ]);
        
        $response = Http::post($this->apiUrl . '/search', [
            'area' => $request->area,
            'mesin' => $request->mesin,
            'failure' => $request->failure,
            'query' => $request->query
        ]);
        
        if ($response->successful()) {
            return response()->json($response->json());
        }
        
        return response()->json([
            'status' => 'error',
            'message' => 'API Error'
        ], 500);
    }
    
    public function getFilterOptions(Request $request)
    {
        $area = $request->get('area', '');
        $mesin = $request->get('mesin', '');
        
        $response = Http::get($this->apiUrl . '/filter-options', [
            'area' => $area,
            'mesin' => $mesin
        ]);
        
        if ($response->successful()) {
            return response()->json($response->json());
        }
        
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to load filter options'
        ], 500);
    }
    
    public function getSuggestions(Request $request)
    {
        $query = $request->get('q', '');
        $area = $request->get('area', '');
        $mesin = $request->get('mesin', '');
        $failure = $request->get('failure', '');
        
        if (empty($query)) {
            return response()->json(['suggestions' => []]);
        }
        
        $response = Http::get($this->apiUrl . '/suggestions', [
            'q' => $query,
            'area' => $area,
            'mesin' => $mesin,
            'failure' => $failure
        ]);
        
        if ($response->successful()) {
            $data = $response->json();
            return response()->json($data);
        }
        
        return response()->json(['suggestions' => []]);
    }
    
    // HALAMAN DUMMY
    public function dummy()
    {
        return view('dummy');
    }
}