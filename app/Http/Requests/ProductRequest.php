<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'decription'  => 'nullable|string|max:1000',
            'image'       => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
            'stock'       => 'nullable|numeric|min:0|max:999',
            'price'       => 'required|numeric|min:0|max:9999999',
            'category_id' => 'required|exists:categories,id',
            'status'      => 'nullable|integer|in:0,1,2',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Tên sản phẩm không được để trống.',
            'name.string'   => 'Tên sản phẩm phải là chuỗi ký tự.',
            'name.max'      => 'Tên sản phẩm không được vượt quá 255 ký tự.',

            'decription.string' => 'Mô tả phải là chuỗi ký tự.',
            'decription.max'    => 'Mô tả không được vượt quá 1000 ký tự.',

            'image.required' => 'Bạn phải chọn một hình ảnh cho sản phẩm.',
            'image.image'    => 'Tệp tải lên phải là hình ảnh.',
            'image.mimes'    => 'Hình ảnh chỉ chấp nhận các định dạng: jpg, jpeg, png, gif, webp.',
            'image.max'      => 'Dung lượng ảnh tối đa là 4MB.',

            'stock.numeric' => 'Số lượng phải là số.',
            'stock.min'     => 'Số lượng không được nhỏ hơn 0.',
            'stock.max'     => 'Số lượng không được quá hơn 999.',

            'price.required' => 'Giá sản phẩm không được để trống.',
            'price.numeric'  => 'Giá sản phẩm phải là số.',
            'price.min'      => 'Giá không được nhỏ hơn 0.',
            'price.max'      => 'Giá không được lớn hơn 9999999.',

            'category_id.required' => 'Bạn phải chọn danh mục.',
            'category_id.exists'   => 'Danh mục được chọn không hợp lệ.',

            'status.in' => 'Trạng thái không hợp lệ.',
        ];
    }
}
