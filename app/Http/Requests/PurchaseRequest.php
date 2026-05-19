<?php

namespace App\Http\Requests;

use App\UserRole;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PurchaseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return match ($this->user()->role) {
            UserRole::Admin, 'admin',
            UserRole::SuperAdmin, 'superadmin' => true,
            default => false,
        };
    }

    protected $mimes = [
        'jpg',
        'png',
        'pdf',
    ];

    protected function validMimes(): string
    {
        return 'mimes:' . implode(',', $this->mimes);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'purchases' => ['required', 'json'],
            'proof' => ['required', $this->validMimes()],
        ];
    }

    /**
     * @return array<int,Closure(Validator): <missing>>
     */
    public function after(): array
    {
        $purchases = json_decode($this->purchases);
        return [
            function (Validator $validator) use ($purchases) {
                if (count($purchases) === 0) {
                     $validator
                         ->errors()
                         ->add('purchases', 'Setidaknya harus mencatat satu pembelian asset');
                }
            },
            function (Validator $validator) use ($purchases) {
                foreach ($purchases as $purchase) {
                    if (! DB::table('assets')->where('id', $purchase->id)->exists()) {
                        $assetName = $purchase->asset->name;
                        $validator
                            ->errors()
                            ->add('purchases', "Tidak ada asset dengan nama $assetName di database.");
                    }
                }
            },
        ];
    }
}
