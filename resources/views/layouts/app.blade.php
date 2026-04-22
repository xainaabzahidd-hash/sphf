<!DOCTYPE html>
<html class="h-full" data-kt-theme="true" data-kt-theme-mode="light" dir="ltr" lang="en">
<head>
    @include('layouts.partials.head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    {{-- <div id="loading-overlay">
        <div class="spinner"></div>
    </div> --}}
    <div class="antialiased flex h-full text-base text-foreground bg-background [--header-height:58px] [--sidebar-width:58px] [--navbar-height:56px] lg:overflow-hidden bg-muted">

        <!-- Page -->
        <!-- Base -->
        <div class="flex grow">
            @include('includes.navbar')

            <!-- Wrapper -->
            <div class="flex flex-col lg:flex-row grow pt-(--header-height)">

            <div class="dashboard-title">
                    @yield('dashboard-title')
                </div>
                <!-- Main -->
                {{-- @include('includes.navbar') --}}

                <div class="main-section flex grow rounded-b-xl bg-background border-x border-b border-input lg:mt-(--navbar-height) mx-5 lg:ms-(--sidebar-width) mb-5" style="margin-left:0 !important; margin-right:0 !important">
                    <div class="flex flex-col grow kt-scrollable-y lg:[scrollbar-width:auto] lg:[&_.kt-container-fluid]:" id="scrollable_content">
                        <!-- Content -->
                        <main class="grow" role="content">
                            @yield('content')
                        </main>
                        <!-- End of Content -->

                    </div>
                </div>
                <!-- End of Main -->
            </div>
            <!-- End of Wrapper -->
        </div>
        <!-- End of Base -->
        <!-- End of Page -->
    </div>
    @include('includes.footer')


    @include('layouts.partials.scripts')

    @yield('scripts')
</body>

</html>