<?php

namespace App\Http\Requests;

use App\Models\Request;
use App\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class RequestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Request::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'assets' => ['required', 'json'],
            'description' => ['string', 'nullable'],
            'isDraft' => ['required', 'boolean'],
        ];
    }

    public function after(): array
    {
        $assets = json_decode($this->assets);
        return [
            function (Validator $validator) use ($assets) {
                if (count($assets) === 0) {
                    $validator
                        ->errors()
                        ->add('assets', 'Setidaknya harus mengajukan satu permintaan barang');
                }
            },
            function (Validator $validator) use ($assets) {
                foreach ($assets as $asset) {
                    if (! DB::table('assets')->where('id', $asset->id)->exists()) {
                        $assetName = $asset->asset->name;
                        $validator
                            ->errors()
                            ->add('assets', "Tidak ada barang dengan nama $assetName di database.");
                    }
                }
            },
        ];
    }
}
