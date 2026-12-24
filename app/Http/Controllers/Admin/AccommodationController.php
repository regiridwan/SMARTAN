<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccommodationController extends Controller
{
    /**
     * Tampilkan daftar akomodasi/armada dengan filter dan ringkasan.
     */
    public function index(Request $request)
    {
        $status = $request->get('condition_status', 'all');
        $search = $request->get('search');

        $query = Accommodation::with('verifier');

        if ($status && $status !== 'all') {
            $query->where('condition_status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%")
                  ->orWhere('vehicle_type', 'like', "%{$search}%");
            });
        }

        // Urutkan pending di atas, lalu terbaru
        $accommodations = $query->orderByRaw("FIELD(condition_status, 'pending', 'verified', 'maintenance')")
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        // Hitung ringkasan
        $summary = [
            'total' => Accommodation::count(),
            'verified' => Accommodation::where('condition_status', 'verified')->count(),
            'pending' => Accommodation::where('condition_status', 'pending')->count(),
            'maintenance' => Accommodation::where('condition_status', 'maintenance')->count(),
        ];

        return view('admin.accommodations.index', compact('accommodations', 'summary', 'status', 'search'));
    }

    /**
     * Simpan akomodasi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'vehicle_type' => 'required|string|max:100',
            'plate_number' => 'required|string|max:30|unique:accommodations,plate_number',
            'capacity_kg' => 'required|numeric|min:1',
            'condition_notes' => 'nullable|string|max:500',
        ], [
            'plate_number.unique' => 'Nomor plat kendaraan sudah terdaftar dalam sistem.',
            'capacity_kg.min' => 'Kapasitas minimal adalah 1 Kg.',
        ]);

        Accommodation::create([
            'name' => $validated['name'],
            'vehicle_type' => $validated['vehicle_type'],
            'plate_number' => strtoupper(trim($validated['plate_number'])),
            'capacity_kg' => $validated['capacity_kg'],
            'condition_status' => 'pending',
            'condition_notes' => $validated['condition_notes'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('admin.accommodations.index')
            ->with('success', 'Akomodasi / armada baru berhasil ditambahkan dengan status Pending.');
    }

    /**
     * Update data akomodasi.
     */
    public function update(Request $request, Accommodation $accommodation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'vehicle_type' => 'required|string|max:100',
            'plate_number' => 'required|string|max:30|unique:accommodations,plate_number,' . $accommodation->id,
            'capacity_kg' => 'required|numeric|min:1',
            'condition_notes' => 'nullable|string|max:500',
        ], [
            'plate_number.unique' => 'Nomor plat kendaraan sudah terdaftar dalam sistem.',
        ]);

        $accommodation->update([
            'name' => $validated['name'],
            'vehicle_type' => $validated['vehicle_type'],
            'plate_number' => strtoupper(trim($validated['plate_number'])),
            'capacity_kg' => $validated['capacity_kg'],
            'condition_notes' => $validated['condition_notes'] ?? $accommodation->condition_notes,
        ]);

        return redirect()->route('admin.accommodations.index')
            ->with('success', "Data akomodasi {$accommodation->name} berhasil diperbarui.");
    }

    /**
     * Verifikasi kondisi akomodasi oleh Admin.
     */
    public function verify(Request $request, Accommodation $accommodation)
    {
        $validated = $request->validate([
            'condition_status' => 'required|in:verified,maintenance,pending',
            'condition_notes' => 'nullable|string|max:500',
        ]);

        $status = $validated['condition_status'];

        $accommodation->update([
            'condition_status' => $status,
            'condition_notes' => $validated['condition_notes'] ?? $accommodation->condition_notes,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'is_active' => ($status === 'verified'),
        ]);

        $statusLabel = match($status) {
            'verified' => 'Layak Jalan (Verified)',
            'maintenance' => 'Dalam Perbaikan (Maintenance)',
            default => 'Perlu Cek (Pending)'
        };

        return redirect()->route('admin.accommodations.index')
            ->with('success', "Status kondisi akomodasi {$accommodation->name} berhasil diubah menjadi: {$statusLabel}.");
    }

    /**
     * Hapus data akomodasi.
     */
    public function destroy(Accommodation $accommodation)
    {
        $name = $accommodation->name;
        $accommodation->delete();

        return redirect()->route('admin.accommodations.index')
            ->with('success', "Akomodasi {$name} berhasil dihapus dari sistem.");
    }
}
