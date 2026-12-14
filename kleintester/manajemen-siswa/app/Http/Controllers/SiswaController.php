<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $siswas = Siswa::query()
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nomor_induk', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('siswas.index', compact('siswas'));
    }

    public function dashboard(): View
    {
        $jumlahSiswa = Siswa::count();
        $jumlahLaki = Siswa::where('jenis_kelamin', 'Laki-laki')->count();
        $jumlahPerempuan = Siswa::where('jenis_kelamin', 'Perempuan')->count();
        $siswaTerbaru = Siswa::latest()->take(5)->get();

        return view('dashboard', compact('jumlahSiswa', 'jumlahLaki', 'jumlahPerempuan', 'siswaTerbaru'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('siswas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        Siswa::create($this->validateSiswa($request));

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa): View
    {
        return view('siswas.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa): View
    {
        return view('siswas.edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($this->validateSiswa($request, $siswa));

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSiswa(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate([
            'nomor_induk' => ['required', 'string', 'max:30', Rule::unique('siswas', 'nomor_induk')->ignore($siswa)],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'alamat' => ['required', 'string'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100'],
        ]);
    }
}
