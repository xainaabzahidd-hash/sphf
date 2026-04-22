@extends('layouts.app')

@section('dashboard-title')
<h3 style="margin-top: 26px;">PROGRESS DASHBOARD</h3>
@endsection

@section('content')



<!-- Container -->
{{-- <div class="kt-container-fluid" style="margin-top: 32px"> --}}
  <iframe 
    width="100%" 
    height="800" 
    src="https://lookerstudio.google.com/embed/reporting/1d16ccb8-0280-47f3-ab17-12fb59736616/page/EK9RF" 
    frameborder="0" 
    style="border:0" 
    allowfullscreen>
</iframe>


{{-- </div> --}}


@endsection

@section('scripts')

@endsection

