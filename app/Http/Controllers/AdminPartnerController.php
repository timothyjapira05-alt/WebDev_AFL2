<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\PartnerLogo;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminPartnerController extends Controller
{
    /**
     * READ: Menampilkan daftar logo partner kolaborasi dan pendaftar "Become a Partner".
     */
    public function index()
    {
        $partnerLogos = PartnerLogo::orderBy('id', 'asc')->get();
        $submissions = Partner::orderByDesc('created_at')->get();

        return view('admin.partners.index', compact('partnerLogos', 'submissions'));
    }

    /**
     * CREATE (Form): Form tambah partner kolaborasi baru (khusus Admin).
     */
    public function create()
    {
        return view('admin.partners.create');
    }

    /**
     * CREATE (Store): Simpan partner kolaborasi baru beserta upload logo perusahaan.
     */
    public function store(Request $request)
    {
        $validated = $this->validatePartnerLogo($request, true);
        $logoPath = $this->uploadLogo($request->file('logo'), $validated['company_name']);

        PartnerLogo::create([
            'company_name' => $validated['company_name'],
            'category'     => $validated['category'] ?? null,
            'website_url'  => $validated['website_url'] ?? null,
            'logo'         => $logoPath,
        ]);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Partner kolaborasi "' . $validated['company_name'] . '" berhasil ditambahkan!');
    }

    /**
     * UPDATE (Form): Form edit partner kolaborasi.
     */
    public function edit(PartnerLogo $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    /**
     * UPDATE (Save): Perbarui data partner kolaborasi & ganti logo bila ada unggahan baru.
     */
    public function update(Request $request, PartnerLogo $partner)
    {
        $validated = $this->validatePartnerLogo($request, false);
        $logoPath = $partner->logo;

        if ($request->hasFile('logo')) {
            $this->deleteLogoFile($partner->logo);
            $logoPath = $this->uploadLogo($request->file('logo'), $validated['company_name']);
        }

        $partner->update([
            'company_name' => $validated['company_name'],
            'category'     => $validated['category'] ?? null,
            'website_url'  => $validated['website_url'] ?? null,
            'logo'         => $logoPath,
        ]);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Data partner "' . $partner->company_name . '" berhasil diperbarui!');
    }

    /**
     * DELETE: Hapus partner kolaborasi dan file logonya dari server.
     */
    public function destroy(PartnerLogo $partner)
    {
        $companyName = $partner->company_name;
        $this->deleteLogoFile($partner->logo);
        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('success', 'Partner kolaborasi "' . $companyName . '" berhasil dihapus!');
    }

    /**
     * Ubah status pendaftar "Become a Partner" (baru / dihubungi / diterima).
     */
    public function updateSubmissionStatus(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'status' => 'required|in:baru,dihubungi,diterima',
        ]);

        $partner->status = $validated['status'];
        $partner->save();

        return redirect()->route('admin.partners.index')
            ->with('success', 'Status pendaftar "' . $partner->business_name . '" diperbarui menjadi "' . $validated['status'] . '".');
    }

    /**
     * Hapus data pendaftar "Become a Partner".
     */
    public function destroySubmission(Partner $partner)
    {
        $businessName = $partner->business_name;
        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('success', 'Data pendaftar "' . $businessName . '" berhasil dihapus.');
    }

    /**
     * Validasi input form partner kolaborasi secara seragam untuk store & update.
     */
    private function validatePartnerLogo(Request $request, bool $isCreate): array
    {
        $logoRule = $isCreate
            ? 'required|image|mimes:jpeg,png,jpg,webp,svg|max:2048'
            : 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048';

        return $request->validate([
            'company_name' => 'required|string|max:150',
            'category'     => 'nullable|string|max:100',
            'website_url'  => 'nullable|url|max:255',
            'logo'         => $logoRule,
        ], [
            'company_name.required' => 'Nama perusahaan / partner wajib diisi.',
            'website_url.url'       => 'Format URL tidak valid (contoh: https://instagram.com/partner).',
            'logo.required'         => 'Logo perusahaan wajib diunggah.',
            'logo.image'            => 'File logo harus berupa gambar.',
            'logo.mimes'            => 'Format logo harus JPEG, PNG, JPG, WebP, atau SVG.',
            'logo.max'              => 'Ukuran file logo maksimal 2MB.',
        ]);
    }

    /**
     * Simpan file logo ke public/uploads/partners dan kembalikan path relatifnya.
     */
    private function uploadLogo(UploadedFile $file, string $companyName): string
    {
        $uploadDir = public_path('uploads/partners');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $filename = time() . '_' . Str::slug($companyName) . '.' . $file->getClientOriginalExtension();
        $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;

        // Hindari $file->move() yang gagal jika is_writable() mengembalikan false pada folder OneDrive Windows.
        if (!File::copy($file->getRealPath(), $targetPath)) {
            File::put($targetPath, $file->getContent());
        }

        return 'uploads/partners/' . $filename;
    }

    /**
     * Hapus file logo lama dari folder public/uploads/partners jika ada.
     */
    private function deleteLogoFile(?string $logoPath): void
    {
        if ($logoPath && Str::startsWith($logoPath, 'uploads/partners/')) {
            $fullPath = public_path($logoPath);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
