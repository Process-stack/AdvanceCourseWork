<?php

return [
    // How many days a member can keep a book.
    'loan_days' => (int) env('LOAN_DAYS', 14),

    // Password given to the sample accounts. Set it in .env, never in code.
    'seed_password' => env('SEED_PASSWORD'),
];
