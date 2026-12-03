<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\FotoProfilService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Data Nasabah pada sisi Administrasi.
 *
 * Data TIDAK disimpan terpisah: seluruh isian diambil langsung dari akun
 * Nasabah (tabel `pengguna`), sehingga tidak ada data ganda yang harus
 * disinkronkan. Administrasi hanya boleh melihat dan melengkapi data.
 */
class NasabahController extends Controller
{
    public function __construct(private readonly FotoProfilService $foto) {}

    public function index(Request $request): View|RedirectResponse
    {
        $query = User::with('role')
            ->whereHas('role', fn (Builder $r) => $r->where('nama_role', 'nasabah'))
            ->latest();

        if ($search = $request->input('search')) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('no_rekening', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $nasabahs = $query->paginate(15)->withQueryString();

        // Cegah halaman kosong saat page yang diminta melebihi halaman tersedia.
        if ($nasabahs->currentPage() > $nasabahs->lastPage()) {
            return redirect()->to($nasabahs->url(1));
        }

        return view('admin.nasabah.index', compact('nasabahs'));
    }

    public function show(User $user): View
    {
        $this->pastikanNasabah($user);

        return view('admin.nasabah.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $this->pastikanNasabah($user);

        return view('admin.nasabah.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->pastikanNasabah($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'bail', 'required', 'string', 'email:filter', 'max:255',
                Rule::unique('pengguna', 'email')->ignore($user->id),
            ],
            'nik' => [
                'nullable', 'string', 'max:16',
                Rule::unique('pengguna', 'nik')->ignore($user->id),
                'regex:/^[0-9]{16}$/',
            ],
            'no_hp' => ['nullable', 'string', 'max:255'],

            'jenis_kelamin' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],

            'alamat' => ['nullable', 'string', 'max:1000'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
            'kelurahan' => ['nullable', 'string', 'max:255'],
            'kecamatan' => ['nullable', 'string', 'max:255'],
            'kota_kab' => ['nullable', 'string', 'max:255'],
            'provinsi' => ['nullable', 'string', 'max:255'],

            'no_rekening' => ['nullable', 'string', 'max:50', 'regex:/^[0-9\-\s]+$/'],
            'atas_nama_rekening' => ['nullable', 'string', 'max:255'],
            'bank_pemb_cair' => ['nullable', 'string', 'max:255'],

            'nama_pasangan' => ['nullable', 'string', 'max:255'],
            'no_ktp_pasangan' => ['nullable', 'string', 'max:16', 'regex:/^[0-9]{16}$/'],
            'pekerjaan' => ['nullable', 'string', 'max:255'],
            'penghasilan_bulanan' => ['nullable', 'numeric', 'min:0', 'max:99999999999999.99'],

            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'nik.regex' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar pada akun lain.',
            'no_rekening.regex' => __('profile.rekeningFormat'),
            'no_ktp_pasangan.regex' => __('profile.noKtpPasanganFormat'),
            'foto.image' => 'Foto profil berupa gambar (jpg, jpeg, png, atau webp).',
            'foto.max' => 'Ukuran foto profil maksimal 4096 KB.',
        ]);

        if ($request->boolean('hapus_foto')) {
            $this->foto->hapus($user);
        }

        unset($validated['foto'], $validated['hapus_foto']);

        $user->update($validated);

        if ($request->hasFile('foto')) {
            $this->foto->simpan($request->file('foto'), $user);
        }

        return redirect()->route('admin.nasabah.show', $user)
            ->with('success', 'Data nasabah berhasil diperbarui.');
    }

    private function pastikanNasabah(User $user): void
    {
        abort_unless($user->isNasabah(), 404);
    }
}
