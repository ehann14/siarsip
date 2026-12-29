<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArchiveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->isMethod('post') || $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'letter_number' => ['required', 'string', 'max:100', Rule::unique('archives')
                ->where('registration_number', $this->input('registration_number'))
                ->ignore($this->route('archive'))],
            'registration_number' => 'required|string|max:100',
            'letter_type_id' => 'required|exists:letter_types,id',
            'applicant_name' => 'required|string|max:255',
            'letter_date' => 'required|date',
            'description' => 'required|string|max:2000',
            'file' => [$this->isMethod('post') ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'letter_number.unique' => 'Nomor surat dan nomor registrasi ini sudah pernah dipakai (termasuk arsip yang dihapus).',
            'file.mimes' => 'File harus PDF, JPG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'file.uploaded' => 'File gagal diunggah. Periksa batas upload di php.ini.',
        ];
    }

    public function attributes(): array
    {
        return ['letter_number' => 'Nomor surat', 'registration_number' => 'Nomor registrasi', 'letter_type_id' => 'Jenis surat',
            'applicant_name' => 'Nama pemohon', 'letter_date' => 'Tanggal surat', 'description' => 'Perihal', 'file' => 'File dokumen'];
    }
}