<?php

return [
    'ttl_seconds' => (int) env('VERIFICATION_CODE_TTL_SECONDS', 300),
    'cooldown_seconds' => (int) env('VERIFICATION_CODE_COOLDOWN_SECONDS', 60),
    'max_attempts' => (int) env('VERIFICATION_CODE_MAX_ATTEMPTS', 5),
];
