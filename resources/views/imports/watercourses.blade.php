<div class="container">
    <h3>Import Watercourses CSV</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('imports.upload') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="file" class="form-label">Select CSV File</label>
            <input type="file" name="file" class="form-control" required accept=".csv,.txt">
        </div>

        <button type="submit" class="btn btn-primary">Upload & Import</button>
    </form>
</div>

@if(session('output'))
    <div class="mt-3">
        <h5>Import Log</h5>
        <div class="border bg-light p-3" style="white-space: pre-wrap;">
            {!! session('output') !!}
        </div>
    </div>
@endif
