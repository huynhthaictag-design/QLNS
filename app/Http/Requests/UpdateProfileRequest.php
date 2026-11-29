<?php

namespace App\Http\Requests;

use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        foreach (['linkedin_url', 'website_url'] as $urlField) {
            $val = trim((string) $this->input($urlField, ''));
            if ($val !== '' && !preg_match('/^https?:\/\//i', $val)) {
                $this->merge([$urlField => 'https://' . $val]);
            }
        }
    }

    public function rules(): array
    {
        if (
            $this->boolean('remove_avatar') ||
            $this->boolean('remove_cv') ||
            $this->input('form_action') === 'password' ||
            $this->filled('current_password') ||
            $this->filled('new_password')
        ) {
            return [];
        }

        $user = $this->user();
        $tenantId = app(TenantContext::class)->id() ?: $user->doanhnghiep_id;

        $rules = [
            'ho_ten' => ['required', 'string', 'max:100'],
            'so_dien_thoai' => ['nullable', 'string', 'max:15'],
            'ngay_sinh' => ['nullable', 'date', 'before_or_equal:today'],
            'gioi_tinh' => ['nullable', 'in:Nam,Nu,Khac'],
            'dia_chi' => ['nullable', 'string', 'max:255'],
            'quoc_gia' => ['nullable', 'string', 'max:80'],
            'gioi_thieu' => ['nullable', 'string', 'max:2000'],
            'ky_nang' => ['nullable', 'string', 'max:500'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'anh_dai_dien' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,png,jpg,jpeg', 'max:10240'],
        ];

        if ($user && $user->isAdmin()) {
            $rules['email'] = ['nullable', 'email', 'max:100', Rule::unique('nhanvien', 'email')->ignore($user->id)];
            $rules['phongban_id'] = [
                'nullable',
                Rule::exists('phongban', 'id')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId);
                }),
            ];
            $rules['chucvu_id'] = [
                'nullable',
                Rule::exists('chucvu', 'id')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId);
                }),
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'ho_ten.required' => 'Vui lòng nhập họ và tên.',
            'ngay_sinh.before_or_equal' => 'Ngày sinh không được lớn hơn ngày hiện tại.',
            'linkedin_url.url' => 'Liên kết LinkedIn không đúng định dạng URL.',
            'website_url.url' => 'Liên kết Website cá nhân không đúng định dạng URL.',
            'anh_dai_dien.image' => 'File ảnh đại diện phải là định dạng hình ảnh.',
            'anh_dai_dien.max' => 'Ảnh đại diện tối đa 4MB.',
            'cv_file.mimes' => 'File CV chỉ hỗ trợ PDF, DOC, DOCX, JPG, PNG.',
            'cv_file.max' => 'File CV tối đa 10MB.',
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác.',
        ];
    }
}
