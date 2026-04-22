<!-- Header -->
<!-- Container -->
<div class="kt-container-fluid flex justify-between items-stretch px-5 lg:ps-0 lg:gap-4" id="header_container">

    <!-- Topbar -->
    <div class="flex items-center lg:gap-3.5 mainNav">
        <!-- Menu Container -->
        <div class="kt-container-fluid flex justify-between items-stretch gap-5">
            <div class="grid items-stretch">
                <div class="kt-scrollable-x-auto flex items-stretch">
                    <div class="kt-menu gap-5 lg:gap-2.5" data-kt-menu="true">

                        @php
                        function menuActive($routePattern) {
                        return request()->routeIs($routePattern) ? 'kt-menu-item-active kt-menu-item-here border-b-mono custom-menu-active' : '';
                        }

                        function menuTextActive($routePattern) {
                        return request()->routeIs($routePattern) ? 'text-mono font-medium' : '';
                        }
                        @endphp

                        {{-- Zone --}}
                        @can('zone view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('zone.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5" href="{{ route('zone.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('zone.*') }}">
                                    Zone
                                </span>
                            </a>
                        </div>
                        @endcan

                        {{-- Division --}}
                        @can('division view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('division.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5" href="{{ route('division.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('division.*') }}">
                                    Division
                                </span>
                            </a>
                        </div>
                        @endcan

                        {{-- District --}}
                        @can('district view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('district.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5" href="{{ route('district.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('district.*') }}">
                                    District
                                </span>
                            </a>
                        </div>
                        @endcan

                        {{-- Tehsil --}}
                        @can('tehsil view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('tehsil.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5" href="{{ route('tehsil.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('tehsil.*') }}">
                                    Tehsil
                                </span>
                            </a>
                        </div>
                        @endcan

                        {{-- Type of Lining --}}
                        @can('Type of lining view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('lining-type.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5" href="{{ route('lining-type.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('lining-type.*') }}">
                                    Type of Lining
                                </span>
                            </a>
                        </div>
                        @endcan

                        {{-- Type of Irrigation Source --}}
                        @can('Irrigation source view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('irrigation-source.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5" href="{{ route('irrigation-source.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('irrigation-source.*') }}">
                                    Type of Irrigation Source
                                </span>
                            </a>
                        </div>
                        @endcan
                        {{-- Watercourses --}}
                        @can('watercourse view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('watercourse.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5" href="{{ route('watercourse.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('watercourse.*') }}">
                                    Watercourses
                                </span>
                            </a>
                        </div>
                        @endcan

                        {{-- WST --}}
                        @can('wst view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('admin.wst.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5" href="{{ route('admin.wst.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('admin.wst.*') }}">
                                    WST
                                </span>
                            </a>
                        </div>
                        @endcan

                        {{-- PLL --}}
                        @can('pll view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('admin.pll.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5" href="{{ route('admin.pll.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('admin.pll.*') }}">
                                    PLL
                                </span>
                            </a>
                        </div>
                        @endcan


                        <!-- Import -->
                        @can('import view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('admin.import.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5" href="{{ route('admin.import.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('admin.import.*') }}">
                                    Import
                                </span>
                            </a>
                        </div>
                        @endcan

                        @canany(['user view', 'role view'])
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ Request::routeIs('users.*','roles.*') ? 'kt-menu-item-active kt-menu-item-here border-b-mono custom-menu-active' : '' }}"
                            data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">

                            <div class="kt-menu-link top-kt-menu-link gap-1.5">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ Request::routeIs('users.*','roles.*') ? 'text-mono font-medium' : '' }}">
                                    User Manage
                                </span>
                                <span class="kt-menu-arrow">
                                    <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
                                </span>
                            </div>

                            <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
                                @can('role view')
                                <div class="kt-menu-item">
                                    <a class="kt-menu-link" href="{{ route('roles.index') }}">
                                        <span class="kt-menu-title">Role</span>
                                    </a>
                                </div>
                                @endcan

                                @can('user view')
                                <div class="kt-menu-item">
                                    <a class="kt-menu-link" href="{{ route('users.index') }}">
                                        <span class="kt-menu-title">User</span>
                                    </a>
                                </div>
                                @endcan

                            </div>
                        </div>
                        @endcanany


                        @can('report view')
                        <div class="kt-menu-item border-b-2 border-b-transparent {{ menuActive('AdminReports.*') }}">
                            <a class="kt-menu-link top-kt-menu-form-link gap-2.5"
                                href="{{ route('AdminReports.index') }}">
                                <span class="filter-title kt-menu-title text-nowrap text-sm {{ menuTextActive('AdminReports.*') }}">
                                    Report
                                </span>
                            </a>
                        </div>
                        @endcan



                    </div>
                </div>
            </div>
        </div>
        <!-- End of Menu Container -->
    </div>
    <!-- End of Topbar -->
</div>
<!-- End of Container -->
<!-- End of Header -->