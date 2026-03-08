<?php

declare(strict_types=1);

return [
    'default_timezone' => 'Europe/Moscow',
    'policies' => [
        'default' => [
            [
                'metric' => 'first_response',
                'channels' => ['whatsapp', 'telegram', 'phone', 'webform'],
                'start_on' => ['lead.created', 'message.in', 'call.missed'],
                'stop_on' => ['message.out', 'call.connected'],
                'target_seconds' => 300,
                'breach_actions' => [
                    ['type' => 'notify_manager'],
                    ['type' => 'notify_head_if_minutes_over', 'minutes' => 10],
                ],
            ],
            [
                'metric' => 'qualification',
                'channels' => ['*'],
                'start_on' => ['lead.created'],
                'stop_on' => ['lead.qualified'],
                'target_seconds' => 1800,
                'breach_actions' => [
                    ['type' => 'create_task'],
                    ['type' => 'notify_head'],
                ],
            ],
            [
                'metric' => 'follow_up',
                'channels' => ['*'],
                'start_on' => ['lead.status.waiting_customer'],
                'stop_on' => ['message.in', 'call.connected'],
                'target_seconds' => 86400,
                'breach_actions' => [
                    ['type' => 'send_follow_up_template'],
                    ['type' => 'create_task'],
                ],
            ],
        ],
    ],
];
