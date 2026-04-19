<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return redirect()->route('forum.index');
        }
        
        $topics = Topic::where('title', 'like', "%{$query}%")
            ->orWhereHas('posts', function($q) use ($query) {
                $q->where('content', 'like', "%{$query}%");
            })
            ->with(['user', 'category'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('forum.search.results', compact('topics', 'query'));
    }
}