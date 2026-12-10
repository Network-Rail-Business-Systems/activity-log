<?php

return [
    'user_model' => App\Models\User::class,

    /**
     * Optional parent layout used by the Bulma and Bootstrap templates.
     *
     * name: Blade view to extend.
     * section: Layout section to render content into.
     */
    'layout' => [
        'name' => null,
        'section' => null,
    ],

    'template' => 'govuk',
];
