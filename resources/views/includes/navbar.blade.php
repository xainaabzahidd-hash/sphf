<!-- Header -->
<header class="flex items-center fixed z-10 top-0 left-0 right-0 shrink-0 h-[var(--header-height)] bg-muted" id="header">
    <!-- Container -->
    <div class="kt-container-fluid flex justify-between items-stretch px-5 lg:ps-0 lg:gap-4" id="header_container">
        <div class="flex items-center me-1 ps-4">
            <div class="flex items-center logo-container gap-1 shrink-0 p-3">
                <button class="kt-btn kt-btn-icon kt-btn-ghost -ms-2 lg:hidden" data-kt-drawer-toggle="#sidebar">
                    <i class="ki-filled ki-menu"></i>
                </button>
                <a class="mx-1" style="display: flex; gap:35px" href="{{ url('/RBMF') }}">
                    <img class="dark:hidden min-h-[24px]" style="max-height: 95px" src="{{ asset('assets/media/images/Header-logo.png') }}" />
                    <!-- <img class="dark:hidden min-h-[24px]" style="max-height: 95px" src="{{ asset('assets/media/images/logo-1.png') }}" /> -->
                    <img class="hidden dark:block min-h-[24px]" src="{{ asset('assets/media/images/logo.png') }}" />
                </a>
            </div>
        </div>
        <!-- End of Logo -->
        <!-- Topbar -->
        <div class="flex items-center lg:gap-3.5 mainNav">
            <!-- Menu Container -->
            <div class="kt-container-fluid flex justify-between items-stretch gap-5">
                <div class="grid items-stretch">
                    <div class="kt-scrollable-x-auto flex items-stretch">
                        <div class="kt-menu gap-2" data-kt-menu="true">

                            {{-- Dashboard --}}
                            {{-- @php
                            $isDashboardActive = Request::is('dashboard*');
                            @endphp
                            <div class="kt-menu-item border-b-2 border-b-transparent {{ $isDashboardActive ? 'kt-menu-item-active kt-menu-item-here border-b-mono bg-primary' : '' }}"
                            data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">
                            @can('dashboard')
                            <a class="kt-menu-link" href="{{ route('dashboard.index') }}">
                                <div class="kt-menu-link top-kt-menu-link gap-1.5">
                                    <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ $isDashboardActive ? 'text-mono font-medium' : '' }}">
                                        Dashboard
                                    </span>
                                    <span class="kt-menu-arrow">
                                        <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
                                    </span>
                                </div>

                            </a>
                            @endcan
                            @can('financial progress')
                            <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
                                <div class="kt-menu-item">
                                    <a class="kt-menu-link {{ Request::is('dashboard/financial') ? 'kt-menu-item-active kt-menu-item-here' : '' }}" href="{{ route('dashboard.financial') }}">
                                        <span class="kt-menu-title top-navbar-drop-title">Financial Progress</span>
                                    </a>
                                </div>
                            </div>
                            @endcan
                        </div> --}}

                        {{-- GIS Dashboard --}}
                        {{-- @php
                            $isGisActive = Request::is('gis*');
                            @endphp
                            <div class="kt-menu-item border-b-2 border-b-transparent {{ $isGisActive ? 'kt-menu-item-active kt-menu-item-here border-b-mono bg-primary' : '' }}"
                        data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">
                        @can('wc gis dashboard')
                        <a class="kt-menu-link" href="{{ route('gis.index') }}">
                            <div class="kt-menu-link top-kt-menu-link gap-1.5">
                                <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ $isGisActive ? 'text-mono font-medium' : '' }}">
                                    GIS Dashboard
                                </span>
                                <!-- <span class="kt-menu-arrow">
                                            <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
                                        </span> -->
                            </div>
                        </a>
                        @endcan

                        <!-- <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[150px] max-w-[200px]">
                                    @can('wc gis dashboard')
                                    <div class="kt-menu-item">
                                        <a class="kt-menu-link {{ Request::is('gis') ? 'kt-menu-item-active kt-menu-item-here' : '' }}" href="{{ route('gis.index') }}">
                                            <span class="kt-menu-title top-navbar-drop-title">GIS Dashboard - Roof</span>
                                        </a>
                                    </div>
                                    @endcan
                                    @can('wst gis dashboard')
                                    <div class="kt-menu-item">
                                        <a class="kt-menu-link {{ Request::is('gis/waterStorageTank') ? 'kt-menu-item-active kt-menu-item-here' : '' }}" href="{{ route('gis.waterStorageTank') }}">
                                            <span class="kt-menu-title top-navbar-drop-title">GIS Dashboard - Water Storage Tank</span>
                                        </a>
                                    </div>
                                    @endcan
                                </div> -->
                    </div>
                </div>
            </div> --}}


            {{-- Watercourses --}}
            {{-- @php
                            $isWatercoursesActive = Request::is('watercourses*');
                            @endphp
                            <div class="kt-menu-item border-b-2 border-b-transparent {{ $isWatercoursesActive ? 'kt-menu-item-active kt-menu-item-here border-b-mono bg-primary' : '' }}"
            data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">
            @can('watercourse')
            <a class="kt-menu-link" href="{{ route('watercourses.index') }}">
                <div class="kt-menu-link top-kt-menu-link gap-1.5">
                    <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ $isWatercoursesActive ? 'text-mono font-medium' : '' }}">
                        Watercourses
                    </span>
                    <span class="kt-menu-arrow">
                        <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
                    </span>
                </div>
            </a>
            @endcan
            <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
                @can('watercourse stuckups')
                <div class="kt-menu-item">
                    <a class="kt-menu-link {{ Request::is('watercourses/stuckUps') ? 'kt-menu-item-active kt-menu-item-here' : '' }}" href="{{ route('watercourses.stuckUps') }}">
                        <span class="kt-menu-title top-navbar-drop-title">Suspected Stuck Ups</span>
                    </a>
                </div>
                @endcan
                @can('watercourse dataset')
                <div class="kt-menu-item">
                    <a class="kt-menu-link {{ Request::is('watercourses/dataset') ? 'kt-menu-item-active kt-menu-item-here' : '' }}" href="{{ route('watercourses.dataset') }}">
                        <span class="kt-menu-title top-navbar-drop-title">Watercourses - Dataset</span>
                    </a>
                </div>
                @endcan
            </div>
        </div> --}}

        {{-- WST --}}
        {{-- @php
                            $isWstActive = Request::is('wst*');
                            @endphp
                            <div class="kt-menu-item border-b-2 border-b-transparent {{ $isWstActive ? 'kt-menu-item-active kt-menu-item-here border-b-mono bg-primary' : '' }}"
        data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">
        @can('wst')
        <a class="kt-menu-link" href="{{ route('wst.index') }}">
            <div class="kt-menu-link top-kt-menu-link gap-1.5">
                <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ $isWstActive ? 'text-mono font-medium' : '' }}">
                    WST
                </span>
                <span class="kt-menu-arrow">
                    <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
                </span>
            </div>
        </a>
        @endcan
        @can('wst dataset')
        <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
            <div class="kt-menu-item">
                <a class="kt-menu-link {{ Request::is('wst/dataset') ? 'kt-menu-item-active kt-menu-item-here' : '' }}" href="{{ route('wst.dataset') }}">
                    <span class="kt-menu-title top-navbar-drop-title">WST - Dataset</span>
                </a>
            </div>
        </div>
        @endcan
    </div> --}}

    {{-- PLL --}}
    <!-- @can('pll')
                            <div class="kt-menu-item border-b-2 border-b-transparent {{ Request::is('ppl*') ? 'kt-menu-item-active kt-menu-item-here border-b-mono' : '' }}">
                                <a class="kt-menu-link top-kt-menu-link gap-2.5" href="{{ route('pll.index') }}">
                                    <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ Request::is('ppl*') ? 'text-mono font-medium' : '' }}">
                                        PLL
                                    </span>
                                </a>
                            </div>
                            @endcan -->
    {{-- @php
                            $isPllActive = Request::is('pll*');
                            @endphp

                            <div class="kt-menu-item border-b-2 border-b-transparent {{ $isPllActive ? 'kt-menu-item-active kt-menu-item-here border-b-mono bg-primary' : '' }}"
    data-kt-menu-item-placement="bottom-start"
    data-kt-menu-item-toggle="dropdown"
    data-kt-menu-item-trigger="click|lg:hover">

    @can('pll')
    <a class="kt-menu-link top-kt-menu-link gap-1.5" href="{{ route('pll.index') }}">
        <span class="top-navbar-title kt-menu-title text-nowrap text-sm {{ $isPllActive ? 'text-mono font-medium' : '' }}">
            PLL
        </span>
        <span class="kt-menu-arrow">
            <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
        </span>
    </a>
    @endcan

    @can('pll dataset')
    <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
        <div class="kt-menu-item">
            <a class="kt-menu-link {{ Request::is('pll/dataset') ? 'kt-menu-item-active kt-menu-item-here' : '' }}"
                href="{{ route('pll.dataset') }}">
                <span class="kt-menu-title top-navbar-drop-title">
                    PLL – Dataset
                </span>
            </a>
        </div>
    </div>
    @endcan

    </div> --}}



    {{-- ME&IE --}}
    {{-- @php
                            $isMeieActive = Request::is('meie*');
                            @endphp
                            <div class="kt-menu-item border-b-2 border-b-transparent {{ $isMeieActive ? 'kt-menu-item-active kt-menu-item-here border-b-mono bg-primary' : '' }}"
    data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">
    @can('meie')
    <a class="kt-menu-link top-kt-menu-link gap-2.5" href="{{ route('meie.index') }}">
        <div class="kt-menu-link top-kt-menu-link gap-1.5">
            <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ $isMeieActive ? 'text-mono font-medium' : '' }}">
                ME&IE
            </span>
            <span class="kt-menu-arrow">
                <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
            </span>
        </div>
    </a>
    @endcan
    @can('meie dataset')
    <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
        <div class="kt-menu-item">
            <a class="kt-menu-link {{ Request::is('meie/dataset') ? 'kt-menu-item-active kt-menu-item-here' : '' }}" href="{{ route('meie.dataset') }}">
                <span class="top-navbar-drop-title kt-menu-title">ME&IE Dataset</span>
            </a>
        </div>
    </div>
    @endcan
    </div> --}}

    {{-- NWMC --}}
    {{-- @can('nwmc')
                            <div class="kt-menu-item border-b-2 border-b-transparent {{ Request::is('nwmc*') ? 'kt-menu-item-active kt-menu-item-here border-b-mono bg-primary' : '' }}">
    <a class="kt-menu-link top-kt-menu-link gap-2.5" href="{{ route('nwmc.index') }}">
        <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ Request::is('nwmc*') ? 'text-mono font-medium' : '' }}">
            NWMC
        </span>
    </a>
    </div>
    @endcan --}}
    {{-- @can('reports')
                            <div class="kt-menu-item border-b-2 border-b-transparent {{ Request::is('report*') ? 'kt-menu-item-active kt-menu-item-here border-b-mono bg-primary' : '' }}">
    <a class="kt-menu-link top-kt-menu-link gap-2.5" href="{{ route('report.index') }}">
        <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ Request::is('report*') ? 'text-mono font-medium' : '' }}">
            Reports
        </span>
    </a>
    </div>
    @endcan --}}

    <div class="kt-menu-item border-b-2 border-b-transparent "
        data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown">

        <a class="kt-menu-link" href="">
            <div class="kt-menu-link top-kt-menu-link gap-1.5">
                <span class="top-navbar-title kt-menu-title text-nowrap text-sm ">
                    Progress
                </span>
                <span class="kt-menu-arrow">
                    <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
                </span>
            </div>

        </a>
        <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
            <div class="kt-menu-item">
                <a class="kt-menu-link " href="">
                    <span class="kt-menu-title top-navbar-drop-title">Physical Progress</span>
                </a>
            </div>
        </div>

        <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
            <div class="kt-menu-item">
                <a class="kt-menu-link " href="">
                    <span class="kt-menu-title top-navbar-drop-title">Financial Progress</span>
                </a>
            </div>
        </div>

    </div>
    <div class="kt-menu-item border-b-2 border-b-transparent {{ Request::is('RBMF*') ? 'kt-menu-item-active kt-menu-item-here border-b-mono' : '' }}">
        <a class="kt-menu-link top-kt-menu-link gap-2.5" href="{{ route('RBMF.index') }}">
            <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ Request::is('RBMF*') ? 'text-mono font-medium' : '' }}">
                RBMF
            </span>
        </a>
    </div>

    <div class="kt-menu-item border-b-2 border-b-transparent "
        data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">

        <a class="kt-menu-link" href="">
            <div class="kt-menu-link top-kt-menu-link gap-1.5">
                <span class="top-navbar-title kt-menu-title text-nowrap text-sm">
                    Comp-I
                </span>
                <span class="kt-menu-arrow">
                    <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
                </span>
            </div>

        </a>

        <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
            <div class="kt-menu-item">
                <a class="kt-menu-link" href="">
                    <span class="kt-menu-title top-navbar-drop-title">Comp-I Progress</span>
                </a>
            </div>
        </div>

    </div>

    <div class="kt-menu-item border-b-2 border-b-transparent "
        data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">

        <a class="kt-menu-link" href="">
            <div class="kt-menu-link top-kt-menu-link gap-1.5">
                <span class="top-navbar-title kt-menu-title text-nowrap text-sm">
                    Comp-II
                </span>
                <span class="kt-menu-arrow">
                    <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
                </span>
            </div>

        </a>

        <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
            <div class="kt-menu-item">
                <a class="kt-menu-link" href="">
                    <span class="kt-menu-title top-navbar-drop-title">Comp-II Progress</span>
                </a>
            </div>
        </div>

    </div>
    <div class="kt-menu-item border-b-2 border-b-transparent "
        data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">

        <a class="kt-menu-link" href="">
            <div class="kt-menu-link top-kt-menu-link gap-1.5">
                <span class="top-navbar-title kt-menu-title text-nowrap text-sm">
                    Comp-III
                </span>
                <span class="kt-menu-arrow">
                    <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
                </span>
            </div>

        </a>

        <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
            <div class="kt-menu-item">
                <a class="kt-menu-link" href="">
                    <span class="kt-menu-title top-navbar-drop-title">Comp-III Progress</span>
                </a>
            </div>
        </div>

    </div>
        <div class="kt-menu-item border-b-2 border-b-transparent "
        data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">
       
        <a class="kt-menu-link" href="">
            <div class="kt-menu-link top-kt-menu-link gap-1.5">
                <span class="top-navbar-title kt-menu-title text-nowrap text-sm">
                    Comp-IV
                </span>
                <span class="kt-menu-arrow">
                    <i class="ki-filled ki-down text-xs text-muted-foreground"></i>
                </span>
            </div>

        </a>
       
        <div class="kt-menu-dropdown kt-menu-default py-2 min-w-[200px]">
            <div class="kt-menu-item">
                <a class="kt-menu-link" href="">
                    <span class="kt-menu-title top-navbar-drop-title">Comp-IV Progress</span>
                </a>
            </div>
        </div>
        
    </div>
    
    <!-- <div class="kt-menu-item border-b-2 border-b-transparent {{ Request::is('progress-dashboard*') ? 'kt-menu-item-active kt-menu-item-here border-b-mono' : '' }}">
        <a class="kt-menu-link top-kt-menu-link gap-2.5" href="{{ route('progress-dashboard.index') }}">
            <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ Request::is('progress-dashboard*') ? 'text-mono font-medium' : '' }}">
                Progress Dashboard
            </span>
        </a>
    </div> -->


    <div class="kt-menu-item border-b-2 border-b-transparent {{ Request::is('meie-dashboard*') ? 'kt-menu-item-active kt-menu-item-here border-b-mono' : '' }}">
        <a class="kt-menu-link top-kt-menu-link gap-2.5" href="{{ route('meie-dashboard.index') }}">
            <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ Request::is('meie-dashboard*') ? 'text-mono font-medium' : '' }}">
                M&E
            </span>
        </a>
    </div>





    <div class="kt-menu-item border-b-2 border-b-transparent {{ Request::is('GRM*') ? 'kt-menu-item-active kt-menu-item-here border-b-mono' : '' }}">
        <a class="kt-menu-link top-kt-menu-link gap-2.5" href="{{ route('GRM.index') }}">
            <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ Request::is('GRM*') ? 'text-mono font-medium' : '' }}">
                GRM
            </span>
        </a>
    </div>

    <!-- <div class="kt-menu-item border-b-2 border-b-transparent {{ Request::is('gis*') ? 'kt-menu-item-active kt-menu-item-here border-b-mono' : '' }}">
        <a class="kt-menu-link top-kt-menu-link gap-2.5" href="{{ route('gis.index') }}">
            <span class="top-navbar-title kt-menu-title text-nowrap text-sm  {{ Request::is('gis*') ? 'text-mono font-medium' : '' }}">
                GIS Dashboard
            </span>
        </a>
    </div> -->


    </div>
    </div>
    </div>
    </div>
    <!-- End of Menu Container -->

   
    </div>
    <!-- End of Topbar -->
    </div>
    <!-- End of Container -->

</header>
<!-- End of Header -->