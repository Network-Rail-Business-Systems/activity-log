<x-govuk-activity-log::layout>
    <div class="col-12">
        <h1 class="mb-3">{{ $title }}</h1>
    </div>

    <div class="col-12">
        @empty($activities)
            <p>No activities to display.</p>
        @else
            @foreach($activities as $activity)
                <details class="card mb-3">
                    <summary class="card-header">
                        <strong>{{ $activity['label'] }}</strong>
                        <p class="text-muted mb-0">
                            {{ $activity['summary'] }}
                        </p>
                    </summary>

                    <div class="card-body">
                        @empty($activity['details'])
                            <p>No further information is available.</p>
                        @else
                            <ul>
                                @foreach($activity['details'] as $detail)
                                    <li>{{ $detail }}</li>
                                @endforeach
                            </ul>
                        @endempty
                    </div>
                </details>
            @endforeach
        @endempty

        <div class="mt-5">
            @if($pagination['last_page'] > 1)
                <nav
                    class="pagination is-centered mt-5"
                    role="navigation"
                    aria-label="Activities pagination"
                >
                    <ul class="pagination justify-content-center">
                        @foreach($pagination['links'] as $link)
                            @if($link['url'] === null)
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        {!! $link['label'] !!}
                                    </span>
                                </li>
                            @else
                                <li class="page-item {{ $link['active'] === true ? 'active' : '' }}">
                                    <a
                                        href="{{ $link['url'] }}"
                                        class="page-link"
                                        @if($link['active'] === true)
                                            aria-current="page"
                                        @endif
                                    >{!! $link['label'] !!}</a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </nav>
            @endif
        </div>
    </div>
</x-govuk-activity-log::layout>
