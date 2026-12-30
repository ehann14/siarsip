<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isSuperAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users')->ignore($this->route('user'))],
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'required|boolean',
            'password' => [$this->isMethod('post') ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'username.unique' => 'Nama pengguna sudah dipakai.',
            'username.alpha_dash' => 'Nama pengguna hanya boleh huruf, angka, - dan _.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'Nama', 'username' => 'Nama pengguna', 'role_id' => 'Peran', 'is_active' => 'Status', 'password' => 'Kata sandi'];
    }
}