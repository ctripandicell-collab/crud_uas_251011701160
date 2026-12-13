<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    protected $table = 'hewan';
    protected $primaryKey = 'id_hewan';

    protected $fillable = [
        'gambar', 'nama_hewan', 'jenis', 'usia', 'pemilik', 'ras_spesies',
    ];

    public const JENIS = ['Kucing', 'Anjing', 'Burung', 'Kelinci', 'Reptil', 'Ikan', 'Lainnya'];

    /** URL gambar; jika kosong tampilkan placeholder SVG bertema sesuai jenis (tanpa internet). */
    public function getGambarUrlAttribute(): string
    {
        $gambar = $this->gambar;

        if ($gambar) {
            if (
                str_starts_with($gambar, 'data:') ||
                str_starts_with($gambar, 'http://') ||
                str_starts_with($gambar, 'https://')
            ) {
                return $gambar;
            }

            if (str_starts_with($gambar, 'uploads/')) {
                return asset($gambar);
            }

            return asset('storage/' . ltrim($gambar, '/'));
        }

        $themes = [
            'Kucing' => ['#fce4ec', '#d81b60', 'CAT'],
            'Anjing' => ['#e3f2fd', '#1565c0', 'DOG'],
            'Burung' => ['#fff8e1', '#ef6c00', 'BIRD'],
            'Kelinci' => ['#f3e5f5', '#7b1fa2', 'RABBIT'],
            'Reptil' => ['#e8f5e9', '#2e7d32', 'REPTILE'],
            'Ikan' => ['#e0f7fa', '#00838f', 'FISH'],
        ];
        [$bg, $fg, $label] = $themes[$this->jenis] ?? ['#eceff1', '#455a64', 'PET'];
        $name = htmlspecialchars(mb_strtoupper(mb_substr($this->nama_hewan ?? $label, 0, 12)), ENT_QUOTES, 'UTF-8');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300">'
            . '<rect width="400" height="300" fill="' . $bg . '"/>'
            . '<circle cx="200" cy="122" r="52" fill="' . $fg . '" fill-opacity="0.14"/>'
            . '<text x="200" y="132" font-family="Arial,sans-serif" font-size="28" font-weight="bold" fill="' . $fg . '" text-anchor="middle">' . $label . '</text>'
            . '<text x="200" y="218" font-family="Arial,sans-serif" font-size="22" font-weight="bold" fill="' . $fg . '" text-anchor="middle">' . $name . '</text>'
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}