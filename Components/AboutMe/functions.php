<?php

namespace Flynt\Components\AboutMe;

use Timber\Timber;

function getACFLayout(): array
{
    return [
        'name' => 'AboutMe',
        'label' => __('Block: About Me', 'flynt'),
        'sub_fields' => [
            [
                'label' => __('Heading', 'flynt'),
                'name' => 'aboutMe_heading',
                'type' => 'text',
                'required' => 1,
            ],
            [
                'label' => __('Content', 'flynt'),
                'name' => 'aboutMe_content',
                'type' => 'wysiwyg',
                'media_upload' => 0,
                'delay' => 0,
            ],
            [
                'label' => __('Image', 'flynt'),
                'instructions' => __('Image-Format: JPG, PNG, SVG, WebP.', 'flynt'),
                'name' => 'aboutMe_image',
                'type' => 'image',
                'preview_size' => 'medium',
                'required' => 1,
                'mime_types' => 'jpg,jpeg,png,svg,webp',
            ],
        ],
    ];
}
