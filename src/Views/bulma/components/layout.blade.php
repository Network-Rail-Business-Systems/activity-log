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

{{ $slot }}

@if($layoutSection !== null)
    @endsection
@endif
