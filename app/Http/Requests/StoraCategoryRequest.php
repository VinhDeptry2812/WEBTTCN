<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoraCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:categories,name',
            'decription' => 'nullable|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
        ];
    }

    /**
     * Custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Tên danh mục không được để trống.',
            'name.string' => 'Tên danh mục phải là chuỗi ký tự hợp lệ.',
            'name.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
            'name.unique' => 'Tên danh mục này đã tồn tại trong hệ thống.',

            'decription.max' => 'Mô tả không được vượt quá 1000 ký tự.',

            'image.image' => 'Tệp tải lên phải là hình ảnh.',
            'image.mimes' => 'Ảnh phải có định dạng jpg, jpeg, png hoặc gif.',
            'image.max' => 'Ảnh tải lên không được vượt quá 5MB.',
            'image.uploaded' => 'Upload ảnh thất bại, vui lòng thử lại',
        ];
    }
}
