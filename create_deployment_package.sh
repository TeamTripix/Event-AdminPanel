#!/bin/bash

# Hostinger Deployment Package Creator
# This script creates a deployment-ready package for Hostinger

echo "🚀 Creating Hostinger Deployment Package..."
echo ""

# Create deployment directory
DEPLOY_DIR="hostinger_deployment_$(date +%Y%m%d_%H%M%S)"
mkdir -p "$DEPLOY_DIR"

# Create project_core directory structure
echo "📦 Creating project_core package..."
mkdir -p "$DEPLOY_DIR/project_core"

# Copy core files to project_core
cp -r src "$DEPLOY_DIR/project_core/"
cp -r views "$DEPLOY_DIR/project_core/"
cp -r vendor "$DEPLOY_DIR/project_core/"
cp composer.json "$DEPLOY_DIR/project_core/"
cp composer.lock "$DEPLOY_DIR/project_core/"

# Copy .env template (user will need to configure this)
cp env.production.example "$DEPLOY_DIR/project_core/.env"

echo "✓ project_core package created"

# Create public_html directory structure
echo "📦 Creating public_html package..."
mkdir -p "$DEPLOY_DIR/public_html"

# Copy public files
cp public_html/index.php "$DEPLOY_DIR/public_html/"
cp public_html/.htaccess "$DEPLOY_DIR/public_html/"
cp -r public_html/assets "$DEPLOY_DIR/public_html/" 2>/dev/null || true
cp -r public_html/css "$DEPLOY_DIR/public_html/" 2>/dev/null || true
cp -r public_html/js "$DEPLOY_DIR/public_html/" 2>/dev/null || true

# Create uploads directory with security .htaccess
mkdir -p "$DEPLOY_DIR/public_html/uploads"
cp public_html/uploads/.htaccess "$DEPLOY_DIR/public_html/uploads/"

echo "✓ public_html package created"

# Copy database schema
echo "📦 Adding database schema..."
mkdir -p "$DEPLOY_DIR/database"
cp database/schema.sql "$DEPLOY_DIR/database/"
echo "✓ Database schema added"

# Create README for deployment
cat > "$DEPLOY_DIR/README.txt" << 'EOF'
HOSTINGER DEPLOYMENT PACKAGE
============================

This package contains all files needed to deploy your PHP Admin Panel to Hostinger.

DIRECTORY STRUCTURE:
-------------------
project_core/  -> Upload to /domains/yourdomain.com/project_core/
public_html/   -> Upload to /domains/yourdomain.com/public_html/
database/      -> Import schema.sql via phpMyAdmin

CRITICAL STEPS:
--------------
1. Create MySQL database in Hostinger hPanel
2. Import database/schema.sql via phpMyAdmin
3. Upload project_core/ folder to server
4. Upload public_html/ contents to server
5. Edit project_core/.env with your database credentials
6. Set PHP version to 8.0+ in hPanel
7. Set uploads/ folder permissions to 755

CONFIGURATION:
-------------
Edit project_core/.env and update:
- DB_NAME=u123456789_yourdbname
- DB_USER=u123456789_yourusername
- DB_PASS=your_password
- BASE_URL=https://yourdomain.com

DEFAULT ADMIN LOGIN:
-------------------
Email: admin@example.com
Password: password
⚠️ CHANGE IMMEDIATELY AFTER FIRST LOGIN!

For detailed instructions, see the deployment documentation.
EOF

echo "✓ README created"

# Create archive
echo ""
echo "📦 Creating ZIP archive..."
zip -r "${DEPLOY_DIR}.zip" "$DEPLOY_DIR" > /dev/null 2>&1

echo ""
echo "✅ Deployment package created successfully!"
echo ""
echo "📁 Package location: ${DEPLOY_DIR}.zip"
echo "📁 Extracted folder: ${DEPLOY_DIR}/"
echo ""
echo "Next steps:"
echo "1. Extract ${DEPLOY_DIR}.zip or use the folder directly"
echo "2. Follow the instructions in ${DEPLOY_DIR}/README.txt"
echo "3. Upload files to Hostinger via File Manager or FTP"
echo ""
