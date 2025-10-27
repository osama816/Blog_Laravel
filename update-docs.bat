@echo off
echo Regenerating Swagger documentation...
php artisan l5-swagger:generate

echo Copying documentation to public directory...
copy storage\api-docs\api-docs.json public\api-docs.json

echo Documentation updated successfully!
echo Access it at: http://localhost:8000/api/documentation
pause
