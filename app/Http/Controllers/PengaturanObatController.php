<?php

namespace App\Http\Controllers;

use App\Models\ObatReference;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengaturanObatController extends Controller
{
    public function index(Request $request)
    {
        $configs = [
            [
                'type' => 'kategori',
                'title' => 'Kategori Obat',
                'singular' => 'Kategori',
                'icon' => 'ti ti-tag',
                'iconBg' => 'bg-warning-500/10 text-warning-500',
            ],
            [
                'type' => 'satuan',
                'title' => 'Satuan Obat',
                'singular' => 'Satuan',
                'icon' => 'ti ti-package',
                'iconBg' => 'bg-primary-500/10 text-primary-500',
            ],
            [
                'type' => 'golongan',
                'title' => 'Golongan Obat',
                'singular' => 'Golongan',
                'icon' => 'ti ti-shield-check',
                'iconBg' => 'bg-info-500/10 text-info-500',
            ],
        ];

        $sections = collect($configs)->map(function ($config) use ($request) {
            $type = $config['type'];
            $searchKey = "search_{$type}";
            $pageKey = "page_{$type}";

            $query = ObatReference::where('type', $type)->orderBy('name');

            if ($request->filled($searchKey)) {
                $search = $request->input($searchKey);
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            $config['searchKey'] = $searchKey;
            $config['pageKey'] = $pageKey;
            $config['items'] = $query->paginate(5, ['*'], $pageKey, (int) $request->input($pageKey, 1))->withQueryString();

            return $config;
        })->all();

        return view('master-data.pengaturan-obat', compact('sections'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:kategori,satuan,golongan',
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('obat_references', 'name')->where('type', $request->input('type')),
            ],
            'description' => 'nullable|string|max:255',
        ]);

        ObatReference::create($validated);

        return redirect()->route('master-pengaturan-obat.index')
            ->with('success', ucfirst($validated['type']) . ' obat berhasil ditambahkan');
    }

    public function update(Request $request, ObatReference $obatReference)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('obat_references', 'name')
                    ->where('type', $obatReference->type)
                    ->ignore($obatReference->id),
            ],
            'description' => 'nullable|string|max:255',
        ]);

        $obatReference->update($validated);

        return redirect()->route('master-pengaturan-obat.index')
            ->with('success', ucfirst($obatReference->type) . ' obat berhasil diperbarui');
    }

    public function destroy(ObatReference $obatReference)
    {
        $type = $obatReference->type;
        $obatReference->delete();

        return redirect()->route('master-pengaturan-obat.index')
            ->with('success', ucfirst($type) . ' obat berhasil dihapus');
    }
}
