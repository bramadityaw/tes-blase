<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\GenLeadingNumber;
use App\Models\Asset;

class PurchaseService
{
    use GenLeadingNumber;
    const CODE_LEADER = 'IN';
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected FileStorage $files,
    ) {
        //
    }

    public function generateCode(): string
    {
        $now = now('Asia/Jakarta')->format('my');
        $code = static::CODE_LEADER . $now . $this->leadingNumber(Purchase::class, 4);
        return $code;
    }

    public function store(UploadedFile $proofFile, array $purchasedAssets): Purchase
    {
        $fileUri = $this->files->put($proofFile);
        $code = $this->generateCode();
        try {
            return DB::transaction(function () use ($purchasedAssets, $fileUri, $code) {
                $purchase = new Purchase();
                $purchase->proof_doc = $fileUri;
                $purchase->code = $code;
                $purchase->save();
                foreach ($purchasedAssets as $purchasedAsset) {
                    $purchaseItem = new PurchaseItem();
                    $purchaseItem->asset_id = $purchasedAsset->id;
                    $purchaseItem->amount = $purchasedAsset->asset->amount;
                    $purchaseItem->price_per_unit = $purchasedAsset->asset->price;
                    $purchaseItem->unit_id = $purchasedAsset->asset->unit_id;
                    $purchase->items()->save($purchaseItem);

                    $asset = Asset::find($purchaseItem->asset_id);
                    $asset->addStock($purchaseItem->amount, $purchaseItem->unit_id);
                }
                return $purchase;
            });
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan pembelian', [$e->getMessage()]);
            if (config('app.debug')) {
                throw $e;
            }
            abort(500);
        }
    }
}
