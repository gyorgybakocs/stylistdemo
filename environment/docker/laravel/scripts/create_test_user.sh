#!/bin/bash
set -e

echo "Creating test user from Laravel .env..."

source .env

if [ -z "$TEST_USER_EMAIL" ] || [ -z "$TEST_USER_PASSWORD" ]; then
    echo "TEST_USER_EMAIL or TEST_USER_PASSWORD missing from .env. Skipping."
    exit 0
fi

php artisan migrate --force --no-interaction

php artisan tinker --execute="
    if (!\App\Models\User::where('email', '$TEST_USER_EMAIL')->exists()) {
        \App\Models\User::create([
            'name' => '$TEST_USER_NAME',
            'email' => '$TEST_USER_EMAIL',
            'password' => bcrypt('$TEST_USER_PASSWORD')
        ]);
        echo 'Test user created.\n';
    } else {
        echo 'Test user already exists.\n';
    }
"
