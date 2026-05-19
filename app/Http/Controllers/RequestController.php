<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestRequest;
use App\Models\Asset;
use App\Models\Approval;
use App\Models\Request;
use App\Services\ApprovalService;
use App\Services\RequestService;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Gate;

class RequestController extends Controller
{
    public function __construct(
        protected RequestService $request,
        protected ApprovalService $approval
    ) {}

    public function index(HttpRequest $request)
    {
        Gate::authorize('viewAny', Request::class);

        $requests = $request->user()->into()->requests;
        return view('requests.index', [
            'requests' => $requests,
        ]);
    }

    public function show(Request $request)
    {
        Gate::authorize('view', $request);
        $approval = Approval::query()->where('request_id', $request->id)->first();
        return view('requests.show', [
            'request' => $request,
            'items' => $request->items,
            'approval' => $approval,
        ]);
    }

    public function edit(Request $request)
    {
        Gate::authorize('update', $request);

        $items = $request->items->map(fn($item) => (object) [
            'id' => $item->asset_id,
            'asset' => (object) [
                'name' => $item->asset->name,
                'amount' => $item->amount,
                'unit_id' => $item->unit_id,
            ],
        ]);

        return view('requests.edit', [
            'request' => $request,
            'assets' => Asset::all(),
            'items' => $items,
        ]);
    }

    public function update(RequestRequest $httpRequest, Request $request)
    {
        Gate::authorize('update', $request);
        $assets = json_decode($httpRequest->input('assets'));
        $desc = $httpRequest->input('description');
        $this->request->updateDraft($request, $assets, $desc);

        return response()->json([
            'route' => route('requests.index')
        ], status: 302);
    }

    public function create()
    {
        Gate::authorize('create', Request::class);
        return view('requests.create', [
            'assets' => Asset::all(),
        ]);
    }

    public function store(RequestRequest $request)
    {
        Gate::authorize('create', Request::class);
        $assets = json_decode($request->input('assets'));
        $desc = $request->input('description');
        $isDraft = (bool)$request->input('isDraft');
        if ($isDraft) {
            $this->request->storeDraft($assets, $desc);
        } else {
            $this->request->send($assets, $desc);
        };
        return response()->json([
            'route' => route('requests.index')
        ], status: 302);
    }

    public function destroy(Request $request)
    {
        $request->delete();
        return redirect()->back();
    }

    public function send(Request $request)
    {
        $this->request->sendForApproval($request);
        return redirect()->back();
    }
}
