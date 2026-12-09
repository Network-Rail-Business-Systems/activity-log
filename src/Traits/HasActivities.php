<?php

namespace NetworkRailBusinessSystems\ActivityLog\Traits;

use Illuminate\Contracts\View\View;
use NetworkRailBusinessSystems\ActivityLog\ActivityCollection;
use NetworkRailBusinessSystems\ActivityLog\Interfaces\Actioned;

/**
 * @mixin Actioned
 */
trait HasActivities
{
    public function viewActivities(): View
    {
        $activities = ActivityCollection::make(
            $this
                ->activities()
                ->with(['causer', 'subject'])
                ->paginate(10),
        );

        return view('govuk-activity-log::activity', [
            'title' => "Activity log of {$this->label()}",
            'back' => $this->backRoute(),
            'activities' => $activities->toArray(request()),
            'pagination' => $activities->resource->toArray(),
            'showSubject' => false,
            'subject' => $this,
        ]);
    }
}
