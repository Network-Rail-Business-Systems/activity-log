<?php

namespace NetworkRailBusinessSystems\ActivityLog\Traits;

use AnthonyEdmonds\GovukLaravel\Helpers\GovukPage;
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

        $template = config('govuk-activity-log.template');
        $title = "Activities performed by {$this->label()}";

        if ($template === 'govuk') {
            return GovukPage::custom(
                $title,
                'govuk-activity-log::activity',
                [],
            )
                ->setBack($this->backRoute())
                ->with('activities', $actions->toArray(request()))
                ->with('pagination', $actions->resource->toArray())
                ->with('showSubject', true)
                ->with('subject', $this);
        }

        return view('govuk-activity-log::activity', [
            'title' => $title,
            'back' => $this->backRoute(),
            'activities' => $actions->toArray(request()),
            'pagination' => $actions->resource->toArray(),
            'showSubject' => true,
            'subject' => $this,
        ]);
    }
}
