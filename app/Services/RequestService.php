<?php

namespace App\Services;

use App\Events\RequestSent;
use App\GenLeadingNumber;
use App\Models\Admin;
use App\Models\Request;
use App\Models\RequestItem;
use App\RequestStatus;
use App\UserRole;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RequestService
{
    use GenLeadingNumber;

    const CODE_LEADER = 'P';

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function updateDraft(Request $request, array $assets, string|null $desc)
    {
        $request->description = $desc;
        // TODO: diff assets and only save what changed
        $request->items()->delete();
        $request->items()->saveMany(collect($assets)->map(
            function ($asset) {
                $item = new RequestItem();
                $item->asset_id = $asset->id;
                $item->amount = $asset->asset->amount;
                $item->unit_id = $asset->asset->unit_id;
                return $item;
            }
        ));
        $request->save();
    }

    public function storeDraft(array $assets, string|null $desc)
    {
        return $this->store($assets, $desc, RequestStatus::Draft);
    }

    public function sendForApproval(Request $request)
    {
        $request->status = RequestStatus::Sent;
        $request->save();
        RequestSent::dispatch($request);
        return $request;
    }

    public function send(array $assets, string|null $desc = null)
    {
        $request = $this->store($assets, $desc, RequestStatus::Sent);
        return $this->sendForApproval($request);
    }

    public function generateCode(): string
    {
        $departments = Auth::user()->into()->departments;
        if (count($departments) !== 1) throw new Exception("Proposer must belong to a department");
        $dep = $departments[0]->code;
        $now = now('Asia/Jakarta')->format('my');
        $code = static::CODE_LEADER
            . $dep . $now
            . $this->leadingNumber(Request::class, 3);
        return $code;
    }

    protected function store(
        array $assets,
        string|null $desc,
        RequestStatus $status
    ): Request {
        $code = $this->generateCode();
        $requester = Auth::user();
        try {
            return DB::transaction(function ()
            use ($code, $requester, $status, $desc, $assets) {
                $request = new Request();
                $request->code = $code;
                $request->requester_id = $requester->id;
                $request->current_approver_id = Admin::first()->id;
                $request->status = $status->value;
                $request->description = $desc;
                $request->save();
                $request->items()->saveMany(collect($assets)->map(
                    function ($asset) {
                        $item = new RequestItem();
                        $item->asset_id = $asset->id;
                        $item->amount = $asset->asset->amount;
                        $item->unit_id = $asset->asset->unit_id;
                        return $item;
                    }
                ));
                return $request;
            });
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan request', [$e->getMessage()]);
            if (config('app.debug')) {
                throw $e;
            }
            abort(500);
        }
    }
}
