#!/bin/bash
# Script to regenerate Swagger documentation and copy to public directory

echo "Regenerating Swagger documentation..."
php artisan l5-swagger:generate

echo "Copying documentation to public directory..."
cp storage/api-docs/api-docs.json public/api-docs.json

echo "Documentation updated successfully!"
echo "Access it at: http://localhost:8000/api/documentation"
