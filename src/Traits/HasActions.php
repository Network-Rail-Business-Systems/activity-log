<?php

namespace NetworkRailBusinessSystems\ActivityLog\Traits;

use Illuminate\Contracts\View\View;
use NetworkRailBusinessSystems\ActivityLog\ActivityCollection;
use NetworkRailBusinessSystems\ActivityLog\Interfaces\Actioner;

/**
 * @mixin Actioner
 */
trait HasActions
{
    public function viewActions(): View
    {
        $actions = ActivityCollection::make(
            $this
                ->actions()
                ->with(['causer', 'subject'])
                ->paginate(10),
        )->showSubject();

        return view('govuk-activity-log::activity', [
            'title' => "Activities performed by {$this->label()}",
            'back' => $this->backRoute(),
            'activities' => $actions->toArray(request()),
            'pagination' => $actions->resource->toArray(),
            'showSubject' => true,
            'subject' => $this,
        ]);
    }
}
