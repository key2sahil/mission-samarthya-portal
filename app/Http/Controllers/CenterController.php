<?php

namespace App\Http\Controllers;

use App\Http\Requests\CenterRequest;
use App\Models\Center;
use App\Models\User;
use App\Services\CenterService;
use Illuminate\Http\Request;

class CenterController extends Controller
{
    public function __construct(protected CenterService $centerService) {}

    public function index(Request $request)
    {
        $query = Center::with('coordinator')
            ->where('is_deleted', 0)
            ->orderBy('center_name');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('center_name', 'like', "%{$request->search}%")
                  ->orWhere('center_code', 'like', "%{$request->search}%")
                  ->orWhere('village', 'like', "%{$request->search}%")
                  ->orWhere('block', 'like', "%{$request->search}%");
            });
        }

        $centers = $query->paginate(20)->withQueryString();

        return view('centers.index', compact('centers'));
    }

    public function create()
    {
        return view('centers.create');
    }

    public function store(CenterRequest $request)
    {
        $center = $this->centerService->create($request->validated());

        return redirect()->route('centers.show', $center)
            ->with('success', "Samarthya Center '{$center->center_name}' created successfully.");
    }

    public function show(Center $center)
    {
        $center->load('coordinator', 'batches.course');
        return view('centers.show', compact('center'));
    }

    public function edit(Center $center)
    {
        return view('centers.edit', compact('center'));
    }

    public function update(CenterRequest $request, Center $center)
    {
        $this->centerService->update($center, $request->validated());

        return redirect()->route('centers.show', $center)
            ->with('success', 'Center updated successfully.');
    }

    public function activate(Center $center)
    {
        $this->centerService->activate($center);
        return back()->with('success', "Center '{$center->center_name}' has been activated.");
    }

    public function deactivate(Center $center)
    {
        $this->centerService->deactivate($center);
        return back()->with('success', "Center '{$center->center_name}' has been deactivated.");
    }

    public function assignCoordinator(Center $center, Request $request)
    {
        $request->validate([
            'coordinator_id' => ['required', 'exists:users,id'],
        ]);

        $coordinator = User::findOrFail($request->coordinator_id);

        if (! $coordinator->isCenterCoordinator() || $coordinator->status !== 'active') {
            return back()->with('error', 'Invalid coordinator selected.');
        }

        // Remove from previous center
        if ($coordinator->center_id && $coordinator->center_id != $center->id) {
            Center::where('id', $coordinator->center_id)->update(['coordinator_id' => null]);
        }

        $center->update(['coordinator_id' => $coordinator->id]);
        $coordinator->update(['center_id' => $center->id]);

        return back()->with('success', "Coordinator assigned to '{$center->center_name}' successfully.");
    }
}
