<?php
namespace App\Http\Controllers;

use App\Models\LetterType;
use Illuminate\Http\Request;

class LetterTypeController extends Controller
{
    public function index()
    {
        return view('types.index', ['types' => LetterType::withCount(['archives' => fn ($q) => $q->withTrashed()])->orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        LetterType::create($r->validate(['name' => 'required|string|max:100|unique:letter_types']));
        return back()->with('success', 'Jenis surat ditambahkan.');
    }

    public function update(Request $r, LetterType $type)
    {
        $type->update($r->validate(['name' => 'required|string|max:100|unique:letter_types,name,'.$type->id]));
        return back()->with('success', 'Jenis surat diubah.');
    }

    public function destroy(LetterType $type)
    {
        if ($type->archives()->withTrashed()->exists()) {
            return back()->withErrors(['name' => 'Jenis surat masih dipakai arsip.']);
        }
        $type->delete();
        return back()->with('success', 'Jenis surat dihapus.');
    }
}