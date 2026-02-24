<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::latest()->paginate(24);
        return view('admin.menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.menu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = fileUpload($request->file('image'), "uploads/food-menu/");
        }

        Menu::create($data);

        return redirect()->route('admin.manage-menu.index')
            ->with('success', 'Menu created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $manage_menu)
    {
        return view('admin.menu.edit', ['menu' => $manage_menu]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $manage_menu)
    {
        // return $manage_menu;
        return view('admin.menu.edit', ['menu' => $manage_menu]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $manage_menu)
    {
        // return $request;
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'days_available' => 'nullable|array',
            'days_available.*' => 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'
        ]);

        // return $data;

        if ($request->hasFile('image')) {
            if ($manage_menu->image && file_exists($manage_menu->image)) deleteFile($manage_menu->image);
            $data['image'] = fileUpload($request->file('image'), "uploads/food-menu/");
        }

        $manage_menu->update($data);

        return redirect()->route('admin.manage-menu.index')
            ->with('success', 'Menu updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $manage_menu)
    {
        if ($manage_menu->image) Storage::disk('public')->delete($manage_menu->image);
        $manage_menu->delete();

        return back()->with('success', 'Menu deleted.');
    }
}
