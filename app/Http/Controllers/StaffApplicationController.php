<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ProductType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StaffApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'product' => ['nullable', Rule::enum(ProductType::class)],
            'number' => ['nullable', 'integer', 'min:1'],
            'status' => ['nullable', Rule::in(Application::STATUSES)],
        ]);
        $type = ProductType::from($filters['product'] ?? 'deposit');
        $applications = $type->applications()
            ->with(['user', 'terms.product', 'latestEvent'])
            ->when($filters['number'] ?? null, fn ($query, $number) => $query->whereKey($number))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query
                ->whereRelation('latestEvent', 'status', $status))
            ->latest('id')->simplePaginate(15)->withQueryString();

        return view('staff.applications', compact('type', 'applications', 'filters'));
    }

    public function show(Request $request, ProductType $type, int $application): View
    {
        $record = $type->applications()->with(['user', 'terms.product', 'latestEvent', 'events.actor'])->findOrFail($application);
        $history = $record->events->sortBy('id');
        $status = $record->latestEvent?->status;
        $canDecide = $status === 'IN_WORK' && $record->latestEvent->actor_user_id === $request->user()->id;

        return view('staff.application', compact('type', 'record', 'history', 'status', 'canDecide'));
    }

    public function update(Request $request, ProductType $type, int $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['IN_WORK', 'APPROVED', 'REJECTED'])],
            'reason' => ['required_if:status,REJECTED', 'nullable', 'string', 'max:500'],
        ], ['reason.required_if' => 'Укажите причину отказа.']);

        DB::transaction(function () use ($request, $data, $type, $application) {
            $record = $type->applications()->lockForUpdate()->findOrFail($application);
            $last = $record->latestEvent;
            $employee = $request->user();

            if ($data['status'] === 'IN_WORK') {
                if ($last?->status !== 'NEW') {
                    throw ValidationException::withMessages(['status' => 'В работу можно взять только новую заявку.']);
                }
            } else {
                if ($last?->status !== 'IN_WORK') {
                    throw ValidationException::withMessages(['status' => 'Решение доступно только по заявке в работе.']);
                }
                abort_unless($last->actor_user_id === $employee->id, 403);
            }

            $record->events()->create([
                'actor_user_id' => $employee->id,
                'status' => $data['status'],
                'reason' => $data['status'] === 'REJECTED' ? $data['reason'] : null,
            ]);
        }, 3);

        return to_route('staff.applications.show', [$type->value, $application])
            ->with('application_notice', 'Статус заявки обновлён.');
    }
}
