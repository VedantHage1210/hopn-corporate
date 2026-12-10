<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $items = Service::with('category')->latest()->paginate(config('hopn.pagination.default', 15));
        return view('admin.services.index', compact('items'));
    }

    public function create()
    {
        $item = new Service();
        return view('admin.services.form', compact('item'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'name_de'             => ['nullable', 'string', 'max:255'],
            'name_ar'             => ['nullable', 'string', 'max:255'],
            'slug'                => ['nullable', 'string', 'max:255', 'unique:services,slug'],
            'summary'             => ['nullable', 'string'],
            'summary_de'          => ['nullable', 'string'],
            'summary_ar'          => ['nullable', 'string'],
            'body'                => ['nullable', 'string'],
            'body_de'             => ['nullable', 'string'],
            'body_ar'             => ['nullable', 'string'],
            'service_category_id' => ['nullable', 'exists:service_categories,id'],
            'menu_group'          => ['nullable', 'in:services,technology,talent'],
            'menu_order'          => ['nullable', 'integer', 'min:0', 'max:999'],
            'meta_title'          => ['nullable', 'string', 'max:255'],
            'meta_title_de'       => ['nullable', 'string', 'max:255'],
            'meta_title_ar'       => ['nullable', 'string', 'max:255'],
            'meta_description'    => ['nullable', 'string', 'max:1000'],
            'meta_description_de' => ['nullable', 'string', 'max:1000'],
            'meta_description_ar' => ['nullable', 'string', 'max:1000'],
            'hero_image'          => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $data['slug']         = $data['slug'] ?: Str::slug($data['name']);
        if (\Illuminate\Support\Facades\Schema::hasColumn('services', 'menu_group')) {
            $data['menu_group'] = $data['menu_group'] ?? null;
            $data['menu_order'] = (int) ($data['menu_order'] ?? 0);
        } else {
            unset($data['menu_group'], $data['menu_order']);   // menu migration not run yet
        }
        $data['is_published'] = $request->boolean('is_published');
        $data['is_active']    = $request->boolean('is_active', true);

      if ($request->filled('hero_image_url')) {
    $data['hero_image'] = $request->hero_image_url;
}

        Service::create($data);
        return redirect()->route('admin.services.index')->with('status', 'Service created.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.services.edit', $id);
    }

    public function edit(string $id)
    {
        $item = Service::findOrFail($id);
        return view('admin.services.form', compact('item'));
    }

    public function update(Request $request, string $id)
    {
        $service = Service::findOrFail($id);
        $data = $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'name_de'             => ['nullable', 'string', 'max:255'],
            'name_ar'             => ['nullable', 'string', 'max:255'],
            'slug'                => ['nullable', 'string', 'max:255', 'unique:services,slug,'.$service->id],
            'summary'             => ['nullable', 'string'],
            'summary_de'          => ['nullable', 'string'],
            'summary_ar'          => ['nullable', 'string'],
            'body'                => ['nullable', 'string'],
            'body_de'             => ['nullable', 'string'],
            'body_ar'             => ['nullable', 'string'],
            'service_category_id' => ['nullable', 'exists:service_categories,id'],
            'menu_group'          => ['nullable', 'in:services,technology,talent'],
            'menu_order'          => ['nullable', 'integer', 'min:0', 'max:999'],
            'meta_title'          => ['nullable', 'string', 'max:255'],
            'meta_title_de'       => ['nullable', 'string', 'max:255'],
            'meta_title_ar'       => ['nullable', 'string', 'max:255'],
            'meta_description'    => ['nullable', 'string', 'max:1000'],
            'meta_description_de' => ['nullable', 'string', 'max:1000'],
            'meta_description_ar' => ['nullable', 'string', 'max:1000'],
          'hero_image_url' => ['nullable', 'url', 'max:500'],
        ]);

        $data['slug']         = $data['slug'] ?: Str::slug($data['name']);
        if (\Illuminate\Support\Facades\Schema::hasColumn('services', 'menu_group')) {
            $data['menu_group'] = $data['menu_group'] ?? null;
            $data['menu_order'] = (int) ($data['menu_order'] ?? 0);
        } else {
            unset($data['menu_group'], $data['menu_order']);   // menu migration not run yet
        }
        $data['is_published'] = $request->boolean('is_published');
        $data['is_active']    = $request->boolean('is_active', true);

    if ($request->filled('hero_image_url')) {
    $data['hero_image'] = $request->hero_image_url;
}

        $service->update($data);
        return redirect()->route('admin.services.index')->with('status', 'Service updated.');
    }

    public function destroy(string $id)
    {
        Service::findOrFail($id)->delete();
        return redirect()->route('admin.services.index')->with('status', 'Service deleted.');
    }
}