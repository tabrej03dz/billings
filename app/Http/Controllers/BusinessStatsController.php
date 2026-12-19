<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Item;
use App\Models\UserActivity;
use Illuminate\View\View;

class BusinessStatsController extends Controller
{
    public function index(): View
    {
        abort_if(session()->has('impersonator_id'), 403);

        $superAdminRole = fn ($query) => $query->whereIn('roles.name', [
            'super admin',
            'super_admin',
            'superadmin',
        ]);

        $businesses = Business::query()
            ->select('businesses.id', 'businesses.name')
            ->with([
                'loginUsers' => fn ($query) => $query
                    ->select('users.id', 'users.name')
                    ->limit(1),
            ])
            ->selectSub(
                Invoice::withoutBusinessScope()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('invoices.business_id', 'businesses.id')
                    ->where('invoices.invoice_type', 'tax'),
                'invoices_count'
            )
            ->selectSub(
                Invoice::withoutBusinessScope()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('invoices.business_id', 'businesses.id')
                    ->where('invoices.invoice_type', 'quotation'),
                'quotations_count'
            )
            ->selectSub(
                Invoice::withoutBusinessScope()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('invoices.business_id', 'businesses.id')
                    ->where('invoices.invoice_type', 'proforma'),
                'proformas_count'
            )
            ->selectSub(
                Item::withoutBusinessScope()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('items.business_id', 'businesses.id'),
                'items_count'
            )
            ->selectSub(
                Client::withoutBusinessScope()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('clients.business_id', 'businesses.id')
                    ->where('clients.is_save', true)
                    ->whereIn('clients.party_type', ['client', 'both']),
                'clients_count'
            )
            ->selectSub(
                UserActivity::query()
                    ->selectRaw('MAX(user_activities.last_seen_at)')
                    ->whereColumn('user_activities.business_id', 'businesses.id')
                    ->whereHas('user', fn ($query) => $query
                        ->whereDoesntHave('roles', $superAdminRole)),
                'last_active_at'
            )
            ->withCasts(['last_active_at' => 'datetime'])
                ->orderByDesc('invoices_count')
                ->orderByDesc('items_count')
                ->orderByDesc('clients_count')
                ->orderByDesc('last_active_at')
                ->orderBy('businesses.name')
                ->orderBy('businesses.id')
                ->paginate(25);

        return view('business-stats.index', compact('businesses'));
    }
}