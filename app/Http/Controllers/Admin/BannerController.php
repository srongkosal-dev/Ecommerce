<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        return view('admin.banners.index', ['banners' => Banner::orderBy('sort_order')->get()]);
    }

    public function create(): View
    {
        return view('admin.banners.form', ['banner' => new Banner(['is_active' => true, 'theme' => 'dark', 'sort_order' => Banner::max('sort_order') + 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Banner::create($this->validated($request, true));

        return redirect()->route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', ['banner' => $banner]);
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $banner->update($this->validated($request, false));

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();

        return back()->with('success', 'Banner deleted.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:40'],
            'link' => ['nullable', 'string', 'max:255'],
            'theme' => ['required', 'in:dark,light'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'image_upload' => [$creating ? 'required' : 'nullable', 'image', 'max:6144'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image_upload')) {
            $data['image'] = 'storage/'.$request->file('image_upload')->store('banners', 'public');
        }
        unset($data['image_upload']);

        return $data;
    }
}
