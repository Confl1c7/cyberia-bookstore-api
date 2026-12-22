<?php

return [
    'auth' => [
        'code_sent' => 'Verification code has been sent.',
        'logged_out' => 'You have been successfully logged out.',
        'contact_required' => 'Please provide an email address or phone number.',
        'contact_invalid' => 'Please provide a valid email address or phone number.',
        'contact_invalid_with_example' => 'Please provide a valid email address or phone number in international format (e.g., +79991234567).',
        'code_required' => 'Please enter the verification code.',
        'code_digits' => 'The verification code must be 4 digits.',
        'cooldown' => 'You can request a new code no more than once per minute.',
        'code_expired' => 'The code was not found or has expired. Please request a new code.',
        'too_many_attempts' => 'Too many invalid attempts. Please request a new code.',
        'too_many_attempts_cancelled' => 'Too many invalid attempts. The code has been cancelled, please request a new one.',
        'code_incorrect' => 'Invalid verification code.',
        'social_failed' => 'Failed to authenticate via external provider. Please check the code and try again.',
    ],
    'profile' => [
        'contact_code_sent' => 'Verification code has been sent to the new contact.',
        'contact_required' => 'Please provide a new email address or phone number.',
        'contact_taken' => 'This email address or phone number is already in use by another user.',
    ],
    'favorites' => [
        'added' => 'Book has been added to favorites.',
        'removed' => 'Book has been removed from favorites.',
        'cleared' => 'Favorites list has been cleared.',
    ],
    'reviews' => [
        'already_exists' => 'You have already submitted a review for this book.',
        'self_vote_forbidden' => 'You cannot vote on your own review.',
        'anonymous_user' => 'User #:id',
    ],
];
