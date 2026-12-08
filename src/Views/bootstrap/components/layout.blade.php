@php
    $layoutName = config('govuk-activity-log.layout.name');
    $layoutSection = config('govuk-activity-log.layout.section');
@endphp

@if($layoutName !== null)
    @extends($layoutName)
@endif

@if($layoutSection !== null)
    @section($layoutSection)
@endif

<div class="card">
    <div class="card-body px-5 py-4">
        {{ $slot }}
    </div>
</div>

@if($layoutSection !== null)
    @endsection
@endif
