<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\BinanceAccount;
use App\Models\BinancePastPosition;
use App\Models\BinancePosition;
use App\Models\SystemConfig;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $now = Carbon::now();

        $totalFunds = (string) (BinanceAccount::whereNull('deleted_at')->sum('balance') ?? 0);
        $totalRealized = (string) (BinancePastPosition::sum('realized_pnl') ?? 0);
        $totalUnrealized = (string) (BinancePosition::sum('unrealized_profit') ?? 0);

        $usersCount = User::count();
        $brokerAccountsConnected = BinanceAccount::whereNull('deleted_at')
            ->where('enabled', 1)
            ->count();
        $positionsOpen = BinancePosition::whereRaw('ABS(position_amt) > ?', [0.00000001])->count();
        $tradesDone = BinancePastPosition::count();

        $startDay = $now->copy()->startOfDay();
        $startWeek = $now->copy()->subDays(6)->startOfDay();
        $startMonth = $now->copy()->startOfMonth();

        $pnlDaily = (string) (BinancePastPosition::query()
            ->whereNotNull('closed_at')
            ->where('closed_at', '>=', $startDay)
            ->sum('realized_pnl') ?? 0);
        $pnlWeekly = (string) (BinancePastPosition::query()
            ->whereNotNull('closed_at')
            ->where('closed_at', '>=', $startWeek)
            ->sum('realized_pnl') ?? 0);
        $pnlMonthly = (string) (BinancePastPosition::query()
            ->whereNotNull('closed_at')
            ->where('closed_at', '>=', $startMonth)
            ->sum('realized_pnl') ?? 0);

        $recentRows = DB::table('binance_pastpositions as pp')
            ->leftJoin('users as u', 'pp.uni_id', '=', 'u.uni_id')
            ->leftJoin('binance_accounts as ba', 'pp.api_key', '=', 'ba.api_key')
            ->orderByDesc('pp.closed_at')
            ->limit(10)
            ->select([
                'pp.id',
                'pp.symbol',
                'pp.position_side',
                'pp.realized_pnl',
                'pp.closed_at',
                'pp.strategy',
                'u.name as user_name',
                'ba.name as account_name',
            ])
            ->get();

        $recentTrades = $recentRows->map(function ($row) {
            return [
                'id'             => (int) $row->id,
                'symbol'         => $row->symbol,
                'position_side'  => $row->position_side,
                'realized_pnl'   => (string) $row->realized_pnl,
                'closed_at'      => $row->closed_at
                    ? Carbon::parse($row->closed_at)->toIso8601String()
                    : null,
                'strategy'       => $row->strategy,
                'user_name'      => $row->user_name,
                'account_name'   => $row->account_name,
            ];
        });

        return response()->json([
            'success' => true,
            'stats'   => [
                'total_funds'                 => $totalFunds,
                'total_realized'              => $totalRealized,
                'total_unrealized'            => $totalUnrealized,
                'users_count'                 => $usersCount,
                'broker_accounts_connected'   => $brokerAccountsConnected,
                'positions_open'              => $positionsOpen,
                'trades_done'                 => $tradesDone,
                'pnl_daily'                   => $pnlDaily,
                'pnl_weekly'                  => $pnlWeekly,
                'pnl_monthly'                 => $pnlMonthly,
            ],
            'recent_trades' => $recentTrades,
        ]);
    }

    public function analytics(Request $request)
    {
        $validated = $request->validate([
            'equity_range' => 'sometimes|in:7D,30D,90D,All',
            'cal_year'     => 'sometimes|integer|min:2000|max:2100',
            'cal_month'    => 'sometimes|integer|min:1|max:12',
        ]);

        $range = $validated['equity_range'] ?? 'All';
        $year  = (int) ($validated['cal_year'] ?? Carbon::now()->year);
        $month = (int) ($validated['cal_month'] ?? Carbon::now()->month);

        $equityQuery = BinancePastPosition::query()
            ->whereNotNull('closed_at')
            ->orderBy('closed_at');

        if (in_array($range, ['7D', '30D', '90D'], true)) {
            $days = ['7D' => 7, '30D' => 30, '90D' => 90][$range];
            $equityQuery->where('closed_at', '>=', Carbon::now()->subDays($days));
        }

        $equityRows = $equityQuery->get(['closed_at', 'realized_pnl']);
        $cum          = 0.0;
        $equityPoints = [['date' => 'Start', 'value' => 0.0]];
        foreach ($equityRows as $r) {
            $cum += (float) $r->realized_pnl;
            $equityPoints[] = [
                'date'  => Carbon::parse($r->closed_at)->format('M j'),
                'value' => round($cum, 8),
            ];
        }

        $calRows = BinancePastPosition::query()
            ->whereNotNull('closed_at')
            ->whereYear('closed_at', $year)
            ->whereMonth('closed_at', $month)
            ->selectRaw('DATE(closed_at) as d, SUM(realized_pnl) as pnl')
            ->groupBy('d')
            ->get();

        $calendarPnl = [];
        foreach ($calRows as $row) {
            $calendarPnl[Carbon::parse($row->d)->toDateString()] = (string) $row->pnl;
        }

        $tradeMetrics = $this->computePlatformTradeMetrics();

        $openPreview = DB::table('binance_positions as bp')
            ->leftJoin('users as u', 'bp.uni_id', '=', 'u.uni_id')
            ->leftJoin('binance_accounts as ba', 'bp.api_key', '=', 'ba.api_key')
            ->orderByDesc('bp.update_time')
            ->limit(5)
            ->select([
                'bp.id',
                'bp.symbol',
                'bp.position_side',
                'bp.position_amt',
                'bp.entry_price',
                'bp.mark_price',
                'bp.unrealized_profit',
                'bp.update_time',
                'u.name as user_name',
                'ba.name as account_name',
            ])
            ->get()
            ->map(function ($row) {
                return [
                    'id'                 => (int) $row->id,
                    'symbol'             => $row->symbol,
                    'position_side'      => $row->position_side,
                    'position_amt'       => (string) $row->position_amt,
                    'entry_price'        => (string) $row->entry_price,
                    'mark_price'         => (string) $row->mark_price,
                    'unrealized_profit'  => (string) $row->unrealized_profit,
                    'update_time'        => (int) $row->update_time,
                    'user_name'          => $row->user_name,
                    'account_name'       => $row->account_name,
                ];
            });

        return response()->json([
            'success' => true,
            'equity_points'       => $equityPoints,
            'equity_trade_count'  => $equityRows->count(),
            'calendar_pnl'      => $calendarPnl,
            'trade_metrics'       => $tradeMetrics,
            'open_positions_preview' => $openPreview,
        ]);
    }

    /**
     * @return array<string, float|int|string>
     */
    private function computePlatformTradeMetrics(): array
    {
        $pnls = BinancePastPosition::query()
            ->whereNotNull('closed_at')
            ->orderBy('closed_at')
            ->pluck('realized_pnl')
            ->map(fn ($v) => (float) $v)
            ->all();

        $wins    = array_filter($pnls, fn ($x) => $x > 0);
        $losses  = array_filter($pnls, fn ($x) => $x < 0);
        $nonzero = array_filter($pnls, fn ($x) => $x !== 0.0);

        $realized = array_sum($pnls);
        $grossProfit = array_sum($wins);
        $grossLoss   = abs(array_sum($losses));
        $winRate = count($nonzero) > 0 ? (count($wins) / count($nonzero)) * 100 : 0.0;
        $profitFactor = $grossLoss === 0.0 ? ($grossProfit > 0 ? 999999.0 : 0.0) : $grossProfit / $grossLoss;

        $peak         = 0.0;
        $cum          = 0.0;
        $maxDrawdown  = 0.0;
        foreach ($pnls as $p) {
            $cum += $p;
            $peak = max($peak, $cum);
            $maxDrawdown = max($maxDrawdown, $peak - $cum);
        }

        $unrealized = (float) (BinancePosition::sum('unrealized_profit') ?? 0);

        return [
            'total_trades'    => count($pnls),
            'wins'            => count($wins),
            'losses'          => count($losses),
            'win_rate'        => round($winRate, 4),
            'profit_factor'   => round(min($profitFactor, 999999.0), 4),
            'max_drawdown'    => round($maxDrawdown, 8),
            'realized_total'  => round($realized, 8),
            'unrealized_total'=> round($unrealized, 8),
        ];
    }

    public function positionsClosed(Request $request)
    {
        $perPage = min(max((int) $request->input('per_page', 10), 1), 50);
        $page    = max((int) $request->input('page', 1), 1);

        $paginator = DB::table('binance_pastpositions as pp')
            ->leftJoin('users as u', 'pp.uni_id', '=', 'u.uni_id')
            ->leftJoin('binance_accounts as ba', 'pp.api_key', '=', 'ba.api_key')
            ->orderByDesc('pp.closed_at')
            ->select([
                'pp.id',
                'pp.api_key',
                'pp.symbol',
                'pp.position_side',
                'pp.position_amt',
                'pp.entry_price',
                'pp.exit_price',
                'pp.realized_pnl',
                'pp.closed_at',
                'pp.strategy',
                'u.name as user_name',
                'ba.name as account_name',
            ])
            ->paginate($perPage, ['*'], 'page', $page);

        $data = collect($paginator->items())->map(function ($row) {
            return [
                'id'             => (int) $row->id,
                'api_key'        => $row->api_key,
                'symbol'         => $row->symbol,
                'position_side'  => $row->position_side,
                'position_amt'   => (string) $row->position_amt,
                'entry_price'    => (string) $row->entry_price,
                'exit_price'     => (string) $row->exit_price,
                'realized_pnl'   => (string) $row->realized_pnl,
                'closed_at'      => $row->closed_at
                    ? Carbon::parse($row->closed_at)->toIso8601String()
                    : null,
                'strategy'       => $row->strategy,
                'user_name'      => $row->user_name,
                'account_name'   => $row->account_name,
            ];
        });

        return response()->json([
            'success'       => true,
            'data'          => $data,
            'total'         => $paginator->total(),
            'current_page'  => $paginator->currentPage(),
            'last_page'     => $paginator->lastPage(),
        ]);
    }

    public function positionsOpen(Request $request)
    {
        $perPage = min(max((int) $request->input('per_page', 10), 1), 50);
        $page    = max((int) $request->input('page', 1), 1);

        $paginator = DB::table('binance_positions as bp')
            ->leftJoin('users as u', 'bp.uni_id', '=', 'u.uni_id')
            ->leftJoin('binance_accounts as ba', 'bp.api_key', '=', 'ba.api_key')
            ->orderByDesc('bp.update_time')
            ->select([
                'bp.id',
                'bp.api_key',
                'bp.symbol',
                'bp.position_side',
                'bp.position_amt',
                'bp.entry_price',
                'bp.mark_price',
                'bp.unrealized_profit',
                'bp.notional',
                'bp.update_time',
                'u.name as user_name',
                'ba.name as account_name',
            ])
            ->paginate($perPage, ['*'], 'page', $page);

        $data = collect($paginator->items())->map(function ($row) {
            return [
                'id'                => (int) $row->id,
                'api_key'           => $row->api_key,
                'symbol'            => $row->symbol,
                'position_side'     => $row->position_side,
                'position_amt'      => (string) $row->position_amt,
                'entry_price'       => (string) $row->entry_price,
                'mark_price'        => (string) $row->mark_price,
                'unrealized_profit' => (string) $row->unrealized_profit,
                'notional'          => (string) $row->notional,
                'update_time'       => (int) $row->update_time,
                'user_name'         => $row->user_name,
                'account_name'      => $row->account_name,
            ];
        });

        return response()->json([
            'success'       => true,
            'data'          => $data,
            'total'         => $paginator->total(),
            'current_page'  => $paginator->currentPage(),
            'last_page'     => $paginator->lastPage(),
        ]);
    }

    public function assets(Request $request)
    {
        $query = Asset::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('ticker', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('broker', 'like', "%{$search}%");
            });
        }

        if ($request->has('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->has('broker')) {
            $query->where('broker', $request->input('broker'));
        }

        $assets = $query->orderBy('broker')->orderBy('ticker')->get();

        return response()->json([
            'success' => true,
            'assets'  => $assets,
        ]);
    }

    public function updateAssetStatus(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $data = $request->validate([
            'enabled' => 'required|boolean',
        ]);

        $asset->update(['enabled' => $data['enabled'] ? 1 : 0]);

        return response()->json([
            'success' => true,
            'message' => $data['enabled'] ? 'Asset enabled' : 'Asset disabled',
            'asset'   => $asset->fresh(),
        ]);
    }

    public function createAsset(Request $request)
    {
        $data = $request->validate([
            'ticker'         => 'required|string|max:30',
            'type'           => 'required|string|max:50',
            'broker'         => 'required|string|max:50',
            'max_increments' => 'required|integer|min:1',
            'base_size'      => 'required|numeric|min:0',
            'enabled'        => 'boolean',
        ]);

        $asset = Asset::create([
            'ticker'         => strtoupper($data['ticker']),
            'type'           => $data['type'],
            'broker'         => $data['broker'],
            'max_increments' => $data['max_increments'],
            'base_size'      => $data['base_size'],
            'enabled'        => isset($data['enabled']) ? ($data['enabled'] ? 1 : 0) : 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Asset created',
            'asset'   => $asset,
        ], 201);
    }

    public function updateAsset(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $data = $request->validate([
            'ticker'         => 'required|string|max:30',
            'type'           => 'required|string|max:50',
            'broker'         => 'required|string|max:50',
            'max_increments' => 'required|integer|min:1',
            'base_size'      => 'required|numeric|min:0',
            'enabled'        => 'boolean',
        ]);

        $asset->update([
            'ticker'         => strtoupper($data['ticker']),
            'type'           => $data['type'],
            'broker'         => $data['broker'],
            'max_increments' => $data['max_increments'],
            'base_size'      => $data['base_size'],
            'enabled'        => isset($data['enabled']) ? ($data['enabled'] ? 1 : 0) : $asset->enabled,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Asset updated',
            'asset'   => $asset->fresh(),
        ]);
    }

    public function deleteAsset($id)
    {
        $asset = Asset::findOrFail($id);
        $ticker = $asset->ticker;
        $asset->delete();

        return response()->json([
            'success' => true,
            'message' => "{$ticker} deleted",
        ]);
    }

    public function users(Request $request)
    {
        $latestAffiliateSub = DB::table('affiliate_verifications as av')
            ->select('av.uni_id', 'av.status', 'av.exchange', 'av.created_at')
            ->whereRaw('av.id = (
                select max(av2.id) from affiliate_verifications av2 where av2.uni_id = av.uni_id
            )');

        $query = User::query()
            ->from('users')
            ->select([
                'users.id',
                'users.uni_id',
                'users.name',
                'users.email',
                'users.status',
                'users.referral_code',
                'users.email_verified_at',
                'users.created_at',
                'users.updated_at',
                'av.status as affiliate_status',
                'av.exchange as affiliate_exchange',
            ])
            ->leftJoinSub($latestAffiliateSub, 'av', function ($join) {
                $join->on('av.uni_id', '=', 'users.uni_id');
            });

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%")
                  ->orWhere('users.uni_id', 'like', "%{$search}%")
                  ->orWhere('users.referral_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('users.status', $request->input('status'));
        }

        if ($request->filled('affiliate_status')) {
            $af = $request->input('affiliate_status');
            if ($af === 'none') {
                $query->whereNull('av.status');
            } else {
                $query->where('av.status', $af);
            }
        }

        $perPage = (int) $request->input('per_page', 25);
        $users = $query->orderByDesc('users.created_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $users->items(),
            'total' => $users->total(),
            'current_page' => $users->currentPage(),
            'last_page' => $users->lastPage(),
        ]);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name'     => 'sometimes|string|max:255',
            'email'    => ['sometimes', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'sometimes|nullable|string|min:6',
            'status'   => 'sometimes|in:active,suspended',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'User updated',
            'data'    => $user->fresh(),
        ]);
    }

    public function updateUserStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:active,suspended',
        ]);

        $user->update(['status' => $data['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated',
            'data'    => $user->fresh(),
        ]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted',
        ]);
    }

    public function getConfig()
    {
        $config = SystemConfig::query()->orderBy('id')->first();

        if (!$config) {
            $config = SystemConfig::create([]);
        }

        return response()->json([
            'success' => true,
            'data'    => $config,
        ]);
    }

    public function updateConfig(Request $request)
    {
        $data = $request->validate([
            'telegram_token'        => 'sometimes|nullable|string|max:255',
            'telegram_chat_id'      => 'sometimes|nullable|string|max:64',
            'authorized_user_id'    => 'sometimes|nullable|string|max:64',
            'binance_affiliatelink' => 'sometimes|nullable|string',
            'mexc_affiliatelink'    => 'sometimes|nullable|string',
            'bybit_affiliate_link'  => 'sometimes|nullable|string',
            'binance_referral_code' => 'sometimes|nullable|string|max:64',
            'mexc_referral_code'    => 'sometimes|nullable|string|max:64',
            'bybit_referral_code'   => 'sometimes|nullable|string|max:64',
            'binance_webhook'       => 'sometimes|nullable|string',
            'mexc_webhook'          => 'sometimes|nullable|string',
            'bybit_webhook'         => 'sometimes|nullable|string',
            'is_maintenance'        => 'sometimes|boolean',
        ]);

        $config = SystemConfig::query()->orderBy('id')->first();
        if (!$config) {
            $config = SystemConfig::create($data);
        } else {
            $config->update($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Configuration updated',
            'data'    => $config->fresh(),
        ]);
    }
}
