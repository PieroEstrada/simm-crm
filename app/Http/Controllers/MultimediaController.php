<?php

namespace App\Http\Controllers;

use App\Models\Multimedia;
use App\Models\MultimediaCategory;
use App\Models\Product;
use App\Models\HealthCondition;
use App\Models\Protocol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MultimediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Multimedia::with(['category', 'uploader'])->where('active', true)->orderByDesc('created_at');
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }
        $items = $query->paginate(24)->withQueryString();
        $categories = MultimediaCategory::where('active', true)->orderBy('sort_order')->get();
        return view('multimedia.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = MultimediaCategory::where('active', true)->orderBy('sort_order')->get();
        $products = Product::active()->orderBy('name')->get(['id', 'name']);
        $conditions = HealthCondition::where('active', true)->orderBy('name')->get(['id', 'name']);
        $protocols = Protocol::where('is_template', true)->where('active', true)->orderBy('name')->get(['id', 'name']);
        return view('multimedia.form', compact('categories', 'products', 'conditions', 'protocols'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'category_id' => 'nullable|exists:multimedia_categories,id',
            'type'        => 'required|in:image,pdf,video_link,testimony_link,other',
            'description' => 'nullable|string|max:2000',
            'share_text'  => 'nullable|string|max:2000',
            'file'        => 'nullable|file|max:10240', // 10MB max
            'external_url'=> 'nullable|url|max:500',
        ]);

        $data = $request->only(['title', 'category_id', 'type', 'description', 'share_text', 'external_url', 'product_id', 'health_condition_id', 'protocol_id']);
        $data['uploaded_by'] = Auth::id();
        $data['active'] = true;

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('multimedia', 'public');
            $data['file_path'] = $path;
        }

        Multimedia::create($data);
        return redirect()->route('multimedia.index')
            ->with('success', 'Material subido exitosamente.');
    }

    public function show(Multimedia $multimedia)
    {
        $multimedia->increment('view_count');
        $multimedia->load(['category', 'product', 'healthCondition', 'protocol']);
        return view('multimedia.show', compact('multimedia'));
    }

    public function edit(Multimedia $multimedia)
    {
        $categories = MultimediaCategory::where('active', true)->orderBy('sort_order')->get();
        $products = Product::active()->orderBy('name')->get(['id', 'name']);
        $conditions = HealthCondition::where('active', true)->orderBy('name')->get(['id', 'name']);
        $protocols = Protocol::where('is_template', true)->where('active', true)->orderBy('name')->get(['id', 'name']);
        return view('multimedia.form', compact('multimedia', 'categories', 'products', 'conditions', 'protocols'));
    }

    public function update(Request $request, Multimedia $multimedia)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'category_id' => 'nullable|exists:multimedia_categories,id',
            'description' => 'nullable|string|max:2000',
            'share_text'  => 'nullable|string|max:2000',
            'file'        => 'nullable|file|max:10240',
            'external_url'=> 'nullable|url|max:500',
        ]);

        $data = $request->only(['title', 'category_id', 'description', 'share_text', 'external_url', 'product_id', 'health_condition_id', 'protocol_id']);

        if ($request->hasFile('file')) {
            if ($multimedia->file_path) Storage::disk('public')->delete($multimedia->file_path);
            $data['file_path'] = $request->file('file')->store('multimedia', 'public');
        }

        $multimedia->update($data);
        return redirect()->route('multimedia.index')
            ->with('success', 'Material actualizado.');
    }

    public function destroy(Multimedia $multimedia)
    {
        if ($multimedia->file_path) Storage::disk('public')->delete($multimedia->file_path);
        $multimedia->delete();
        return redirect()->route('multimedia.index')->with('success', 'Material eliminado.');
    }
}
