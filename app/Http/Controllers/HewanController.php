<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HewanController extends Controller
{
    private function rules(bool $isCreate): array
    {
        return [
            'gambar' => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_hewan' => 'required|string|max:100',
            'jenis' => ['required', Rule::in(Hewan::JENIS)],
            'usia' => 'required|integer|min:0|max:100',
            'pemilik' => 'required|string|max:100',
            'ras_spesies' => 'required|string|max:100',
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'max.file' => ':attribute maksimal 2 MB.',
            'max.string' => ':attribute maksimal :max karakter.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min.numeric' => ':attribute minimal :min.',
            'in' => ':attribute tidak valid.',
        ];
    }

    private function attributes(): array
    {
        return [
            'gambar' => 'Gambar',
            'nama_hewan' => 'Nama Hewan',
            'jenis' => 'Jenis',
            'usia' => 'Usia',
            'pemilik' => 'Pemilik',
            'ras_spesies' => 'Ras/Spesies',
        ];
    }

    private function uploadToPublic(Request $request): string
    {
        $folder = public_path('uploads/hewan');
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $file = $request->file('gambar');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($folder, $filename);

        return 'uploads/hewan/' . $filename;
    }

    private function deleteOldImage(?string $path): void
    {
        if (!$path) {
            return;
        }

        if (str_starts_with($path, 'uploads/')) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        } else {
            Storage::disk('public')->delete($path);
        }
    }

    public function index()
    {
        $hewans = Hewan::orderBy('id_hewan', 'desc')->get();
        return view('hewan.index', compact('hewans'));
    }

    public function create()
    {
        return view('hewan.create', ['jenisList' => Hewan::JENIS]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages(), $this->attributes());
        $data['gambar'] = $this->uploadToPublic($request);

        Hewan::create($data);

        return redirect()->route('hewan.index')->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function show(Hewan $hewan)
    {
        return view('hewan.show', compact('hewan'));
    }

    public function edit(Hewan $hewan)
    {
        return view('hewan.edit', ['hewan' => $hewan, 'jenisList' => Hewan::JENIS]);
    }

    public function update(Request $request, Hewan $hewan)
    {
        $data = $request->validate($this->rules(false), $this->messages(), $this->attributes());

        if ($request->hasFile('gambar')) {
            $this->deleteOldImage($hewan->gambar);
            $data['gambar'] = $this->uploadToPublic($request);
        } else {
            unset($data['gambar']);
        }

        $hewan->update($data);

        return redirect()->route('hewan.index')->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Hewan $hewan)
    {
        $this->deleteOldImage($hewan->gambar);
        $hewan->delete();

        return redirect()->route('hewan.index')->with('success', 'Data hewan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $hewans = Hewan::orderBy('id_hewan')->get();
        $pdf = Pdf::loadView('hewan.pdf', compact('hewans'))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-hewan-peliharaan.pdf');
    }
}