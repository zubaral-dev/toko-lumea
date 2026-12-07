<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiveShopping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LiveShoppingController extends Controller
{
    public function index()
    {
        $lives = LiveShopping::orderBy('schedule_time', 'desc')->paginate(15);
        return view('admin.live-shoppings.index', compact('lives'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'host_name' => 'required|string|max:100',
            'schedule_time' => 'required|date',
            'description' => 'nullable|string',
            'stream_url' => 'required|url|max:500',
            'status' => 'required|in:upcoming,live,ended',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('live_thumbnails', 'public');
        }

        LiveShopping::create($data);

        return redirect()->route('admin.live-shoppings.index')
            ->with('success', 'Jadwal Live Shopping berhasil ditambahkan.');
    }

    public function update(Request $request, LiveShopping $liveShopping)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'host_name' => 'required|string|max:100',
            'schedule_time' => 'required|date',
            'description' => 'nullable|string',
            'stream_url' => 'required|url|max:500',
            'status' => 'required|in:upcoming,live,ended',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($liveShopping->thumbnail && Storage::disk('public')->exists($liveShopping->thumbnail)) {
                Storage::disk('public')->delete($liveShopping->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('live_thumbnails', 'public');
        }

        $liveShopping->update($data);

        return redirect()->route('admin.live-shoppings.index')
            ->with('success', 'Jadwal Live Shopping berhasil diperbarui.');
    }

    public function destroy(LiveShopping $liveShopping)
    {
        if ($liveShopping->thumbnail && Storage::disk('public')->exists($liveShopping->thumbnail)) {
            Storage::disk('public')->delete($liveShopping->thumbnail);
        }

        $liveShopping->delete();

        return redirect()->route('admin.live-shoppings.index')
            ->with('success', 'Jadwal Live Shopping berhasil dihapus.');
    }
}
