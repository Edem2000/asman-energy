<?php

return [
    // Несколько напоминаний до срока, будут отправляться один раз каждое
    // (например: за 48ч, 24ч, 6ч, 1ч, 15мин до scheduled_at)
    'pre_reminders' => [
        '48 hours',
        '24 hours',
        '6 hours',
        '1 hour',
        '15 minutes',
    ],

    // Когда наступил срок (статус due), повторять напоминания:
    'due_reminder_every' => '30 minutes',
    'due_reminder_max'   => 4, // максимум повторов в due

    // Когда просрочено (статус overdue), повторять напоминания:
    'overdue_reminder_every' => '24 hours',
    'overdue_reminder_max'   => 7, // максимум повторов в overdue

    // Окна состояний
    'due_window'     => '2 hours',   // окно вокруг scheduled_at, когда считаем due
    'overdue_after'  => '24 hours',  // по истечении — overdue
];
