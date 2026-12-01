<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\PromoCode;
use App\Models\Rider;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SoftDeleteController extends Controller
{
    private const MODEL_MAP = [
        'users' => User::class,
        'menu-items' => MenuItem::class,
        'orders' => Order::class,
        'riders' => Rider::class,
        'promos' => PromoCode::class,
        'customers' => Customer::class,
    ];

    public function destroy(string $type, int $id): RedirectResponse
    {
        $model = $this->resolveModel($type);
        $record = $model::findOrFail($id);
        $record->delete();

        return redirect()->back()->with('success', ucfirst($type).' moved to trash successfully.');
    }

    public function trash(string $type = 'users'): View
    {
        $model = $this->resolveModel($type);
        $records = $model::onlyTrashed()->latest('deleted_at')->get();

        return view('admin.pages.trash', [
            'type' => $type,
            'records' => $records,
            'types' => array_keys(self::MODEL_MAP),
        ]);
    }

    public function restore(string $type, int $id): RedirectResponse
    {
        $model = $this->resolveModel($type);
        $record = $model::onlyTrashed()->findOrFail($id);
        $record->restore();

        return redirect()->back()->with('success', ucfirst($type).' restored successfully.');
    }

    public function permanentDelete(string $type, int $id): RedirectResponse
    {
        $model = $this->resolveModel($type);
        $record = $model::onlyTrashed()->findOrFail($id);
        $record->forceDelete();

        return redirect()->back()->with('success', ucfirst($type).' permanently deleted.');
    }

    private function resolveModel(string $type): string
    {
        abort_unless(isset(self::MODEL_MAP[$type]), 404);

        return self::MODEL_MAP[$type];
    }
}
