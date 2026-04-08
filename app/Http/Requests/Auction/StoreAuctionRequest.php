<?php

namespace App\Http\Requests\Auction;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuctionRequest extends FormRequest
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
            'title'=>'required|string',
            'description'=>'nullable|string',
            'start_price'=>'required|numeric|min:1',
            'image'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'start_time'=>'required|date',
            'end_time'=>'required|date|after:start_time',
            
        ];
    }
}