<?php

namespace App\Http\Requests;

use App\Models\PhongBan;
use App\Services\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePhongBanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $pb = PhongBan::find($this->route('id'));

        return $pb && $this->user() && $this->user()->can('update', $pb);
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('ma_phongban')) {
            $this->merge([
                'ma_phongban' => mb_strtoupper(trim((string) $this->input('ma_phongban'))),
            ]);
        }
    }

    public function rules(): array
    {
        $tenantId = app(TenantContext::class)->id();
        $pbId = $this->route('id');

        return [
            'ma_phongban' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('phongban', 'ma_phongban')
                    ->where(function ($q) use ($tenantId) {
                        return $q->where('doanhnghiep_id', $tenantId);
                    })
                    ->ignore($pbId),
            ],
            'ten_phongban' => ['required', 'string', 'max:100'],
            'mo_ta' => ['nullable', 'string', 'max:255'],
            'truong_phong_id' => [
                'nullable',
                Rule::exists('nhanvien', 'id')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId)->where('trang_thai', '!=', 2);
                }),
            ],
            'trang_thai' => ['required', 'in:0,1'],
        ];
    }

    public function messages(): array
    {
        return [
            'ma_phongban.required' => 'Vui lòng nhập mã phòng ban.',
            'ma_phongban.regex' => 'Mã phòng ban chỉ gồm chữ in hoa không dấu, số, gạch ngang hoặc gạch dưới.',
            'ma_phongban.unique' => 'Mã phòng ban này đã được sử dụng.',
            'ten_phongban.required' => 'Vui lòng nhập tên phòng ban.',
        ];
    }
}
