#!/bin/bash

# Database Export Script for Hostinger Deployment
# This script exports your local database to a SQL file

echo "🗄️  Database Export for Hostinger Deployment"
echo "=============================================="
echo ""

# Load environment variables
if [ -f .env ]; then
    export $(cat .env | grep -v '^#' | xargs)
else
    echo "❌ Error: .env file not found"
    exit 1
fi

# Set output filename
OUTPUT_FILE="database/export_$(date +%Y%m%d_%H%M%S).sql"

echo "Database: $DB_NAME"
echo "Host: $DB_HOST"
echo "User: $DB_USER"
echo ""

# Ensure output directory exists
mkdir -p "database"

# Check if mysqldump is available
if ! command -v mysqldump &> /dev/null; then
    echo "❌ Error: mysqldump not found. Please install MySQL client tools."
    exit 1
fi

echo "📦 Exporting database..."

# Export database
if [ -z "$DB_PASS" ]; then
    # No password
    mysqldump -h "$DB_HOST" -u "$DB_USER" "$DB_NAME" > "$OUTPUT_FILE"
else
    # With password
    mysqldump -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" > "$OUTPUT_FILE"
fi

# Check if export was successful
if [ $? -eq 0 ]; then
    FILE_SIZE=$(du -h "$OUTPUT_FILE" | cut -f1)
    echo ""
    echo "✅ Database exported successfully!"
    echo "📁 File: $OUTPUT_FILE"
    echo "📊 Size: $FILE_SIZE"
    echo ""
    echo "Next steps:"
    echo "1. Upload this file to Hostinger"
    echo "2. Import via phpMyAdmin in Hostinger hPanel"
else
    echo ""
    echo "❌ Export failed. Potential reasons:"
    echo "   - Database credentials in .env are incorrect"
    echo "   - MySQL server is not running"
    echo "   - Database '$DB_NAME' does not exist"
    rm -f "$OUTPUT_FILE"
    exit 1
fi
