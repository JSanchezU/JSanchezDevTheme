<?php

namespace Flynt\Components\Hero;

use Flynt\FieldVariables;

function getACFLayout(): array
{
    return [
        'name' => 'hero',
        'label' => __('Block: Hero', 'flynt'),
        'sub_fields' => [
            [
                'label' => __('Content', 'flynt'),
                'name' => 'contentTab',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            [
                'label' => __('Title', 'flynt'),
                'name' => 'title',
                'type' => 'text',
                'required' => 1,
                'wrapper' => ['width' => '50'],
            ],
            [
                'label' => __('Subtitle', 'flynt'),
                'name' => 'subtitle',
                'type' => 'textarea',
                'rows' => 2,
                'wrapper' => ['width' => '50'],
            ],
            [
                'label' => __('Highlights', 'flynt'),
                'name' => 'highlights',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => __('Add Highlight', 'flynt'),
                'sub_fields' => [
                    [
                        'label' => __('Text', 'flynt'),
                        'name' => 'text',
                        'type' => 'text',
                        'required' => 1,
                    ],
                ],
            ],
            [
                'label' => __('Buttons', 'flynt'),
                'name' => 'buttons',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => __('Add Button', 'flynt'),
                'sub_fields' => [
                    [
                        'label' => __('Label', 'flynt'),
                        'name' => 'label',
                        'type' => 'text',
                        'required' => 1,
                    ],
                    [
                        'label' => __('URL', 'flynt'),
                        'name' => 'url',
                        'type' => 'url',
                        'required' => 1,
                    ],
                    [
                        'label' => __('Style', 'flynt'),
                        'name' => 'modifier',
                        'type' => 'select',
                        'choices' => [
                            'primary' => __('Primary', 'flynt'),
                            'secondary' => __('Secondary', 'flynt'),
                        ],
                        'default_value' => 'primary',
                    ],
                ],
            ],
            [
                'label' => __('Social Links', 'flynt'),
                'name' => 'socials',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => __('Add Social Link', 'flynt'),
                'sub_fields' => [
                    [
                        'label' => __('Label', 'flynt'),
                        'name' => 'label',
                        'type' => 'text',
                        'required' => 1,
                    ],
                    [
                        'label' => __('URL', 'flynt'),
                        'name' => 'url',
                        'type' => 'url',
                        'required' => 1,
                    ],
                    [
                        'label' => __('Icon Image', 'flynt'),
                        'name' => 'icon',
                        'type' => 'image',
                        'instructions' => __('Upload the icon (SVG or PNG preferred).', 'flynt'),
                        'preview_size' => 'thumbnail',
                        'mime_types' => 'svg,png,jpg,jpeg,webp',
                        'required' => 1,
                    ],
                ],
            ],
            [
                'label' => __('Options', 'flynt'),
                'name' => 'optionsTab',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            [
                'label' => '',
                'name' => 'options',
                'type' => 'group',
                'layout' => 'row',
                'sub_fields' => [
                    FieldVariables\getTheme(),
                ],
            ],
        ],
    ];
}
