<?php

return [
    'pending_hours' => (int) env('RESERVATION_PENDING_HOURS', 24),
    'minimum_advance_hours' => (int) env('RESERVATION_MINIMUM_ADVANCE_HOURS', 0),
    'maximum_advance_days' => (int) env('RESERVATION_MAXIMUM_ADVANCE_DAYS', 365),
];
