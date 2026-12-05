<?php
namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;

class SecurityController extends Controller {
    public function index(Request $request) {
        $keyword =$request->input('search');
        $mahasiswas = Mahasiswa::when($keyword, function ($q,$keyword) {
            return $q->where('nim', 'like', '\%' .$keyword . '%')
                     ->orWhere('nama', 'like', '%' . $keyword . '%');
        })->orderBy('id', 'desc')->get();
        return view('dashboard', compact('mahasiswas', 'keyword'));
    }
    public function store(Request $request) {
        $val =$request->validate([
            'nim' => 'required|numeric|digits_between:8,15|unique:mahasiswas,nim',
            'nama' => 'required|string|min:3|max:100',
            'komentar' => 'required|string|min:5|max:255',
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.numeric' => 'NIM harus berupa angka.',
            'nim.digits_between' => 'NIM harus 8-15 digit.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nama.required' => 'Nama wajib diisi.',
            'nama.min' => 'Nama minimal 3 karakter.',
            'komentar.required' => 'Catatan wajib diisi.',
            'komentar.min' => 'Catatan minimal 5 karakter.',
        ]);
        Mahasiswa::create($val);
        return redirect('/dashboard')->with('success', 'Data berhasil divalidasi dan disimpan aman!');
    }
    public function destroy($id) {
        Mahasiswa::findOrFail($id)->delete();
        return redirect('/dashboard')->with('success', 'Data berhasil dihapus oleh Admin.');
    }
    public function adminPanel() {
        return view('admin', ['users' => User::all()]);
    }
}