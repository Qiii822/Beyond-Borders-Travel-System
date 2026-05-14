#!/usr/bin/env bash

set -e

LOCK_FILE="config/Migrations/schema-dump-default.lock"

# Regenerate the dump in place
bin/cake migrations dump

# Check if it changed compared to what's committed
if ! git diff --exit-code "$LOCK_FILE" > /dev/null 2>&1; then
    # Restore the committed version so we don't dirty the working tree
    git checkout "$LOCK_FILE"

    echo ""
    echo "  SCHEMA DRIFT DETECTED"
    echo "   Your database doesn't match the committed migrations."
    echo "   Someone may have changed the DB directly via phpMyAdmin."
    echo ""
    echo "   If YOU made a schema change via phpMyAdmin"
    echo "   Create a migration for your changes, then commit the lock file:"
    echo ""
    echo "     bin/cake bake migration YourChangeName"
    echo "     bin/cake migrations migrate"
    echo "     bin/cake migrations dump"
    echo "     git add config/Migrations/schema-dump-default.lock"
    echo ""
    echo "   If YOU did NOT make any schema changes"
    echo "   Someone else changed the DB on this machine. Undo it by"
    echo "   rolling back to the last committed migration:"
    echo ""
    echo "     bin/cake migrations rollback"
    echo "     bin/cake migrations migrate"
    echo ""
    echo "   Or if your local DB is badly out of sync, reset it entirely:"
    echo ""
    echo "     bin/cake migrations rollback -t 0"
    echo "     bin/cake migrations migrate"
    echo "     bin/cake migrations seed --seed AllSeeder"
    echo ""
    exit 1
fi

echo "✅ Schema matches migrations."