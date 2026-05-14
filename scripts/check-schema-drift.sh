# scripts/check-schema-drift.sh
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
    echo "❌ SCHEMA DRIFT DETECTED"
    echo "   Your database doesn't match the committed migrations."
    echo "   Someone may have changed the DB directly via phpMyAdmin."
    echo ""
    echo "   To fix, create a migration for your changes:"
    echo "   bin/cake bake migration YourChangeName"
    echo "   bin/cake migrations migrate"
    echo "   bin/cake migrations dump"
    echo "   git add config/Migrations/schema-dump-default.lock"
    echo ""
    exit 1
fi

echo "✅ Schema matches migrations."