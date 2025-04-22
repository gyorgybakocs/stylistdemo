#!/bin/bash
set -e

MODE=$1

echo "Patching Laravel .env settings... ($MODE)"

LARAVEL_ENV_FILE=".env"

if [ ! -f "$LARAVEL_ENV_FILE" ]; then
    echo "Error: Laravel .env file not found in $(pwd)"
    exit 1
fi

if [ -f "../.env" ]; then
    echo "Loading external .env variables from ../.env"
    set -o allexport
    source ../.env
    set +o allexport
else
    echo "Error: external ../.env not found"
    exit 1
fi

quote_if_needed() {
    local value="$1"
    if [[ "$value" =~ [[:space:]\'] ]]; then
        value="${value//\"/\\\"}"
        echo "\"$value\""
    else
        echo "$value"
    fi
}

patch_main() {
    echo "Patching Main variables in .env..."
    sed -i '/^APP_NAME=/d;/^APP_ENV=/d;/^APP_URL=/d' "$LARAVEL_ENV_FILE"
    {
        echo "APP_NAME=$(quote_if_needed "$APP_NAME")"
        echo "APP_ENV=$APP_ENV"
        echo "APP_URL=$APP_URL"
        echo ""
    } >> "$LARAVEL_ENV_FILE"
}

patch_log() {
    echo "Patching Log settings in .env..."
    sed -i '/^LOG_/d' "$LARAVEL_ENV_FILE"
    {
        echo "LOG_CHANNEL=$LOG_CHANNEL"
        echo "LOG_STACK=$LOG_STACK"
        echo "LOG_DEPRECATIONS_CHANNEL=$LOG_DEPRECATIONS_CHANNEL"
        echo "LOG_LEVEL=$LOG_LEVEL"
        echo ""
    } >> "$LARAVEL_ENV_FILE"
}

patch_db() {
    echo "Patching DB settings in .env..."
    sed -i '/^DB_/d' "$LARAVEL_ENV_FILE"
    {
        echo "DB_CONNECTION=$DB_CONNECTION"
        echo "DB_HOST=$DB_HOST"
        echo "DB_PORT=$DB_PORT"
        echo "DB_DATABASE=$DB_DATABASE"
        echo "DB_USERNAME=$DB_USERNAME"
        echo "DB_PASSWORD=$DB_PASSWORD"
        echo ""
    } >> "$LARAVEL_ENV_FILE"
}

patch_test_user() {
    echo "Patching Test User settings in .env..."
    {
        echo "TEST_USER_NAME=$(quote_if_needed "$TEST_USER_NAME")"
        echo "TEST_USER_EMAIL=$TEST_USER_EMAIL"
        echo "TEST_USER_PASSWORD=$TEST_USER_PASSWORD"
        echo ""
    } >> "$LARAVEL_ENV_FILE"
}

case "$MODE" in
    main)
        patch_main
        ;;
    log)
        patch_log
        ;;
    db)
        patch_db
        ;;
    user)
        patch_test_user
        ;;
    all)
        patch_main
        patch_log
        patch_db
        patch_test_user
        ;;
    *)
        echo "Usage: $0 [main|log|db|user|all]"
        exit 1
        ;;
esac

echo ".env patching complete ($MODE)"
