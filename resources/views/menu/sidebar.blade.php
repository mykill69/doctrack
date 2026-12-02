@php
    $current_route = request()->route()->getName();
    $user_role = auth()->user()->role;
    use App\Models\Log;
@endphp

<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-home"></i>
                <p>Home</p>
            </a>
        </li>

        <li class="nav-item">
            @if (auth()->check() &&
                    auth()->user()->id != 1235 &&
                    (auth()->user()->hasRole('Administrator') ||
                        auth()->user()->hasRole('super_user') ||
                        auth()->user()->hasRole('records_officer')))
                <a href="{{ route('viewSlip') }}"
                    class="nav-link {{ request()->routeIs('viewSlip') || request()->routeIs('editDest') || request()->routeIs('editSlip') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-exclamation-circle"></i>
                    <p>Documents for Action
                        @php
                            $user = auth()->user();
                            $userRole = $user->role;
                            $userId = $user->id;

                            if ($userRole === 'super_user') {
                                $userCount = \App\Models\RoutingSlip::where('route_status', 1)->count();
                            } elseif ($userRole === 'records_officer') {
                                $userCount = \App\Models\RoutingSlip::where('route_status', 2)
                                    ->where('user_id', $userId)
                                    ->count();
                            } else {
                                $userCount = \App\Models\RoutingSlip::where('user_id', $userId)->count();
                            }
                        @endphp
                        <span class="badge badge-info ml-2">{{ $userCount }}</span>
                    </p>
                </a>
            @endif
        </li>

        {{-- Pending --}}
        @php
            $user = auth()->user();
            $userId = $user->id;
            $userFullName = $user->fname . ' ' . $user->lname;
            $userRole = $user->role;

            $pendingLogs = Log::leftJoin('documents', 'logs.doc_id', '=', 'documents.id')
                ->leftJoin('routing_slip', function ($join) {
                    $join
                        ->on('logs.route_id', '=', 'routing_slip.rslip_id')
                        ->on('logs.user_id', '=', 'routing_slip.user_id');
                })
                ->where('logs.status_update', 2)
                ->where(function ($q) {
                    $q->whereNull('logs.new_user')->orWhereNull('logs.assigned_to');
                });

            if ($userRole === 'records_officer') {
                $pendingLogs->where('routing_slip.user_id', $userId);
            } else {
                $pendingLogs->where(function ($q) use ($userId, $userFullName) {
                    $q->where('logs.new_destination', $userFullName)->orWhere('logs.user_id', $userId);
                });
            }

            $logs = $pendingLogs->select('logs.*', 'documents.id as doc_id')->orderByDesc('logs.created_at')->get();
            $statusUpdateCount1 = $logs->whereNotNull('doc_id')->unique('doc_id')->count();
        @endphp

        <li class="nav-item">
            <a href="{{ route('pending') }}" class="nav-link {{ request()->routeIs('pending') ? 'active' : '' }}">
                <i class="nav-icon fas fa-hourglass"></i>
                <p>Pending
                    <span class="badge badge-warning ml-2">{{ $statusUpdateCount1 }}</span>
                </p>
            </a>
        </li>

        {{-- Completed - Only show if user is NOT 1235 --}}
        @if (auth()->user()->id != 1235)
            <li class="nav-item">
                <a href="{{ route('served') }}" class="nav-link {{ request()->routeIs('served') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-check"></i>
                    <p>Completed
                        @php
                            $user = auth()->user();
                            $userId = $user->id;
                            $userFullName = trim($user->fname . ' ' . $user->lname);
                            $userRole = $user->role;

                            // Same scope as PagesController::getServedData (only the person it was routed to)
                            $servedQuery = Log::whereNotNull('new_user');

                            if ($userRole !== 'records_officer') {
                                $servedQuery->where(function ($q) use ($userId, $userFullName) {
                                    $q->where('new_user', $userId)
                                        ->orWhere('user_id', $userId)
                                        ->orWhere('new_destination', $userFullName);
                                });
                            }

                            $statusUpdateCount = $servedQuery->distinct()->count('route_id');
                        @endphp
                        <span class="badge badge-success ml-2">{{ $statusUpdateCount }}</span>
                    </p>
                </a>
            </li>
        @endif

        @php
            $trackingActive = request()->routeIs('doctrackSlip', 'incoming');
        @endphp

        <li class="nav-item">
            <a href="{{ route('doctrackSlip') }}"
                class="nav-link {{ request()->routeIs('doctrackSlip') ? 'active' : '' }}">
                <i class="nav-icon fas fa-route"></i>
                <p>Tracking Document
                    <span class="right badge badge-primary">{{ $doctrackCount ?? 0 }}</span>
                </p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('turnaround') }}"
                class="nav-link {{ request()->routeIs('turnaround') ? 'active' : '' }}">
                <i class="nav-icon fas fa-clock"></i>
                <p>Turnaround Time</p>
            </a>
        </li>

        {{-- ✅ Slip Turnaround (records officers only) --}}
        @if ($user_role === 'records_officer')
            @php $slipTurnaroundActive = request()->routeIs('slipTurnaround.*'); @endphp
            <li class="nav-item {{ $slipTurnaroundActive ? 'menu-is-opening menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-stopwatch"></i>
                    <p>Slip Turnaround<i class="right fas fa-angle-left"></i></p>
                </a>
                <ul class="nav nav-treeview" style="{{ $slipTurnaroundActive ? 'display: block;' : 'display: none;' }}">
                    <li class="nav-item">
                        <a href="{{ route('slipTurnaround.president') }}"
                            class="nav-link {{ request()->routeIs('slipTurnaround.president') ? 'active' : '' }}">
                            <i class="fas fa-landmark nav-icon text-primary"></i>
                            <p>Records ⇄ President</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('slipTurnaround.personnel') }}"
                            class="nav-link {{ request()->routeIs('slipTurnaround.personnel') ? 'active' : '' }}">
                            <i class="fas fa-user-check nav-icon text-success"></i>
                            <p>President → Personnel</p>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- @if ($user_role == 'Administrator' || $user_role == 'records_officer')
            @php $distributionActive = request()->routeIs('distributionList', 'trackingDistributionList'); @endphp
            <li class="nav-item {{ $distributionActive ? 'menu-open menu-is-opening' : '' }}">
                <a href="#" class="nav-link">
                    <i class="fas fa-list nav-icon"></i>
                    <p>Distribution List<i class="right fas fa-angle-left"></i></p>
                </a>
                <ul class="nav nav-treeview" style="{{ $distributionActive ? 'display: block;' : 'display: none;' }}">
                    <li class="nav-item">
                        <a href="{{ route('distributionList') }}" class="nav-link {{ request()->routeIs('distributionList') ? 'active' : '' }}">
                            <i class="fas fa-share nav-icon"></i>
                            <p>Routed Distribution List</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('trackingDistributionList') }}" class="nav-link {{ request()->routeIs('trackingDistributionList') ? 'active' : '' }}">
                            <i class="fas fa-map nav-icon"></i>
                            <p>Tracking Distribution List</p>
                        </a>
                    </li>
                </ul>
            </li>
        @endif --}}

        @if ($user_role == 'Administrator' || $user_role == 'records_officer')
            <li class="nav-item">
                <a href="{{ route('distributionList') }}"
                    class="nav-link {{ request()->routeIs('distributionList') ? 'active' : '' }}">
                    <i class="fas fa-list nav-icon"></i>
                    <p>Distribution List</p>
                </a>
            </li>
        @endif

        @php
            $showPrintLogbook =
                in_array($user_role, ['Administrator', 'records_officer', 'president']) || auth()->user()->id == 38;
        @endphp

        @if ($showPrintLogbook)
            <li class="nav-item">
                <a href="{{ route('printLogbook') }}"
                    class="nav-link {{ request()->routeIs('printLogbook') ? 'active' : '' }}">
                    <i class="fas fa-print nav-icon"></i>
                    <p>Print Logbook</p>
                </a>
            </li>
        @endif

        @if ($user_role == 'Administrator' || $user_role == 'records_officer')
            <li class="nav-item">
                <a href="{{ route('userView') }}"
                    class="nav-link {{ request()->routeIs('userView') ? 'active' : '' }}">
                    <i class="fas fa-users-cog nav-icon"></i>
                    <p>User Management
                        @php $userCount = \App\Models\User::count(); @endphp
                        <span class="badge badge-danger ml-2">{{ $userCount ?? 0 }}</span>
                    </p>
                </a>
            </li>
        @endif

        @if (($user_role == 'Administrator' || $user_role == 'records_officer') && auth()->user()->id != 1235)
            <li class="nav-item">
                <a href="{{ route('offices') }}" class="nav-link {{ request()->routeIs('offices') ? 'active' : '' }}">
                    <i class="fas fa-building nav-icon"></i>
                    <p>Office List</p>
                </a>
            </li>
        @endif

        @if (($user_role == 'Administrator' || $user_role == 'records_officer') && auth()->user()->id != 1235)
            <li class="nav-item">
                <a href="{{ route('userGroups') }}"
                    class="nav-link {{ request()->routeIs('userGroups') ? 'active' : '' }}">
                    <i class="fas fa-users nav-icon"></i>
                    <p>Group List</p>
                </a>
            </li>
        @endif

        @if ($user_role == 'Administrator')
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-archive"></i>
                    <p>Routed Files Archive</p>
                </a>
            </li>
        @endif

        <li
            class="nav-item {{ request()->routeIs('viewLogs', 'viewLogs-Tracking') ? 'menu-is-opening menu-open' : '' }}">
            <a href="#" class="nav-link">
                <i class="fa fa-history nav-icon"></i>
                <p>Logs<i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview"
                style="{{ request()->routeIs('viewLogs', 'viewLogs-Tracking') ? 'display: block;' : 'display: none;' }}">
                <li class="nav-item">
                    <a href="{{ route('viewLogs-Tracking') }}"
                        class="nav-link {{ request()->routeIs('viewLogs-Tracking') ? 'active' : '' }}">
                        <i class="fas fa-file-alt nav-icon text-primary"></i>
                        <p>Tracking Logs</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('viewLogs') }}"
                        class="nav-link {{ request()->routeIs('viewLogs') ? 'active' : '' }}">
                        <i class="fas fa-route nav-icon text-success"></i>
                        <p>Route Logs</p>
                    </a>
                </li>
            </ul>
        </li>

        @if (auth()->check() && auth()->user()->id == 56 && $user_role === 'records_officer')
            @php
                $archiveActive = request()->routeIs('archive.*');
            @endphp
            <li class="nav-item {{ $archiveActive ? 'menu-is-opening menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="fas fa-archive nav-icon"></i>
                    <p>ARCHIVED LOGBOOK<i class="right fas fa-angle-left"></i></p>
                </a>
                <ul class="nav nav-treeview" style="{{ $archiveActive ? 'display: block;' : 'display: none;' }}">
                    <li class="nav-item">
                        <a href="{{ route('archive.index') }}"
                            class="nav-link {{ request()->routeIs('archive.index') ? 'active' : '' }}">
                            <i class="fas fa-archive nav-icon text-primary"></i>
                            <p>Archive Logbook</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('archive.history') }}"
                            class="nav-link {{ request()->routeIs('archive.history*') ? 'active' : '' }}">
                            <i class="fas fa-history nav-icon text-success"></i>
                            <p>Archived History Logbook</p>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
    </ul>
</nav>
