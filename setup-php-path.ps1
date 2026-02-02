# Add PHP and Composer to PATH for current PowerShell session
$env:PATH += ";C:\xampp\php"
$env:PATH += ";C:\ProgramData\ComposerSetup\bin"

# Verify PHP is accessible
Write-Host "PHP and Composer have been added to PATH for this session." -ForegroundColor Green
Write-Host "`nTesting PHP..." -ForegroundColor Yellow
php --version

Write-Host "`nTesting Composer..." -ForegroundColor Yellow
composer --version

Write-Host "`nYou can now run 'php artisan serve' and 'composer update' commands." -ForegroundColor Green
Write-Host "Note: This only affects the current PowerShell session." -ForegroundColor Yellow
Write-Host "To make it permanent, add the following to your system PATH:" -ForegroundColor Yellow
Write-Host "  - C:\xampp\php" -ForegroundColor Cyan
Write-Host "  - C:\ProgramData\ComposerSetup\bin" -ForegroundColor Cyan
