<x-govuk-activity-log::layout>
    <div class="column is-full">
        <h1 class="title mb-3">{{ $title }}</h1>
    </div>

    <div class="column is-full">
        @empty($activities)
            <p>No activities to display.</p>
        @else
            @foreach($activities as $activity)
                <details class="box mb-3">
                    <summary>
                        <strong>{{ $activity['label'] }}</strong>
                        <p class="has-text-grey">
                            {{ $activity['summary'] }}
                        </p>
                    </summary>

                    <div class="content mt-4">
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
                    <ul class="pagination-list">
                        @foreach($pagination['links'] as $link)
                            @if($link['url'] === null)
                                <li>
                                    <span class="pagination-ellipsis">
                                        {!! $link['label'] !!}
                                    </span>
                                </li>
                            @else
                                <li>
                                    <a
                                        href="{{ $link['url'] }}"
                                        class="pagination-link {{ $link['active'] === true ? 'is-current' : '' }}"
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
