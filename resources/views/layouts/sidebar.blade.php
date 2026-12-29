<div class="offcanvas-md offcanvas-start app-sidebar" tabindex="-1" id="sidebarCollapse"
    aria-labelledby="sidebarCollapseLabel">
    <div class="offcanvas-header d-md-none">
        <h5 class="offcanvas-title" id="sidebarCollapseLabel">Navigation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close navigation"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="list-group list-group-flush">
            @if(auth()->check())
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('admin.dashboard') ? 'active text-white' : '' }}">
                       <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.lawyers') }}"
                       class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('admin.lawyers*') ? 'active text-white' : '' }}">
                       <i class="bi bi-person-badge me-2"></i> Lawyers
                    </a>
                @endif

                @if(auth()->user()->isLawyer() || auth()->user()->isStaff())
                    <a href="{{ route('dashboard') }}"
                       class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('dashboard') ? 'active text-white' : '' }}">
                       <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('cases.index') }}"
                       class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('cases.index') ? 'active text-white' : '' }}">
                       <i class="bi bi-journal-text me-2"></i> Case Diaries
                    </a>
                    <a href="{{ route('cases.set-next-date') }}"
                       class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('cases.set-next-date') ? 'active text-white' : '' }}">
                       <i class="bi bi-calendar-plus me-2"></i> Set Next Date
                    </a>
                    <a href="{{ route('cases.create') }}"
                       class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('cases.create') ? 'active text-white' : '' }}">
                       <i class="bi bi-plus-square me-2"></i> Create New Case
                    </a>
                @endif

                @if(auth()->user()->isLawyer())
                    <a href="{{ route('staff.index') }}"
                       class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('staff.index') ? 'active text-white' : '' }}">
                       <i class="bi bi-people me-2"></i> Staff List
                    </a>
                    <a href="{{ route('staff.create') }}"
                       class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('staff.create') ? 'active text-white' : '' }}">
                       <i class="bi bi-person-plus me-2"></i> Add Staff
                    </a>
                    <a href="{{ route('courts.index') }}"
                       class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('courts.index') ? 'active text-white' : '' }}">
                       <i class="bi bi-building me-2"></i> Courts
                    </a>
                    <a href="{{ route('courts.create') }}"
                       class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('courts.create') ? 'active text-white' : '' }}">
                       <i class="bi bi-plus-square me-2"></i> Add Court
                    </a>
                @endif

                <a href="{{ route('messages') }}"
                   class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('messages') ? 'active text-white' : '' }}">
                   <i class="bi bi-chat-dots-fill me-2"></i> Messages
                </a>
                <a href="{{ route('user.profile') }}"
                   class="list-group-item list-group-item-action d-flex align-items-center {{ request()->routeIs('profile') ? 'active text-white' : '' }}">
                   <i class="bi bi-person-circle me-2"></i> Profile
                </a>
            @endif
        </div>
    </div>
</div>
