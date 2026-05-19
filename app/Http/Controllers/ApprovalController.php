<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\User;
use App\Services\ApprovalService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ApprovalController extends Controller
{
    public function __construct(
        protected ApprovalService $service
    ) {}

    public function index()
    {
        Gate::authorize('viewAny', Approval::class);
        return view('approvals.index', [
            'approvals' => Auth::user()->into()
                ->approvals()
                ->paginate(10),
        ]);
    }

    public function search(Request $request)
    {
        Gate::authorize('viewAny', Approval::class);

        $q = $request->query('q');
        $like = "%$q%";
        $userSearcher = function (Builder $query) use ($like) {
            return User::searchFrom([
                'full_name',
                'user_name',
                'role',
                'email',
            ], $like, $query);
        };

        return view('approvals.index', [
            'approvals' => Auth::user()->into()
                ->approvals()
                ->whereHas('request', function (Builder $query) use ($like, $userSearcher) {
                    $query->whereAny([
                        'status',
                        'description',
                        'code',
                    ], 'like', $like);
                    $query->orWhereHas('requester', $userSearcher);
                    $query->orWhereHas('currentApprover', $userSearcher);
                })
                ->orWhereAny([
                    'status',
                    'comment',
                ], 'like', $like)
                ->paginate(10),
        ]);
    }

    public function show(Approval $approval)
    {
        Gate::authorize('view', $approval);
        return view('approvals.show', [
            'approval' => $approval,
            'hasStock' => $approval->request->items->contains(function ($item) {
                return ($item->asset->stock - $item->convertedAmount()) >= 0;
            })
        ]);
    }

    public function act(Request $request, Approval $approval)
    {
        Gate::authorize('update', $approval);

        $validator = Validator::make($request->all(), [
            'action' => ['required', Rule::in(['approve', 'reject'])],
            'comment' => ['string', 'nullable'],
        ]);

        $validator->after(function ($validator) use ($approval) {
            $hasStock = $approval->request->items->contains(function ($item) {
                return ($item->asset->stock - $item->convertedAmount()) >= 0;
            });

            if (!$hasStock) {
                $validator->errors()->add('stock', 'Stok barang tidak cukup!');
            }
        });

        $validated = $validator->validate();

        $this->service->act($approval, $validated['action'], $validated['comment']);

        return redirect()->route('approvals.index');
    }
}
