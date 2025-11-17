<?php

use ACFComposer\ACFComposer;

add_action('Flynt/afterRegisterComponents', function () {

    ACFComposer::registerFieldGroup([
        'name' => 'projectFields',
        'title' => 'Project Information',
        'style' => 'seamless',
        'fields' => [

            [
                'label' => __('Client Name', 'flynt'),
                'name' => 'project_client_name',
                'type' => 'text',
                'required' => 1,
            ],

            [
                'label' => __('Contract Type', 'flynt'),
                'name' => 'project_contract_type',
                'type' => 'text',
                'instructions' => 'Example: Contract via Education Dynamics, Freelance Project – Shopify',
            ],

            [
                'label' => __('Project URL', 'flynt'),
                'name' => 'project_url',
                'type' => 'url',
                'instructions' => 'Link to the live project website.',
            ],

            [
                'label' => __('Tech Stack', 'flynt'),
                'name' => 'project_stack',
                'type' => 'repeater',
                'min' => 1,
                'layout' => 'table',
                'button_label' => 'Add Technology',
                'sub_fields' => [
                    [
                        'label' => __('Technology', 'flynt'),
                        'name' => 'tech_item',
                        'type' => 'text',
                        'required' => 1,
                    ]
                ]
            ],

            [
                'label' => __('Project Summary', 'flynt'),
                'name' => 'project_summary',
                'type' => 'wysiwyg',
                'media_upload' => 0,
                'tabs' => 'all',
                'instructions' => 'Brief bullet list describing what was built and achieved.',
                'required' => 1,
            ],

        ],

        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'project'
                ]
            ]
        ]
    ]);
});
