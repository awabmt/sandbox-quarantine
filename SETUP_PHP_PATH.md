# PHP and Composer Path Setup Guide

## Quick Fix (Current Session Only)

Run this in your PowerShell terminal:

```powershell
$env:PATH += ";C:\xampp\php"
$env:PATH += ";C:\ProgramData\ComposerSetup\bin"
```

Or use the provided script:
```powershell
.\setup-php-path.ps1
```

## Permanent Solution

To make PHP and Composer available in all PowerShell sessions:

### Option 1: Add to System PATH (Recommended)

1. Press `Win + X` and select "System"
2. Click "Advanced system settings"
3. Click "Environment Variables"
4. Under "System variables", find and select "Path", then click "Edit"
5. Click "New" and add: `C:\xampp\php`
6. Click "New" again and add: `C:\ProgramData\ComposerSetup\bin`
7. Click "OK" on all dialogs
8. **Restart your terminal/PowerShell** for changes to take effect

### Option 2: Add to PowerShell Profile (User-Specific)

1. Check if you have a PowerShell profile:
   ```powershell
   Test-Path $PROFILE
   ```

2. If it doesn't exist, create it:
   ```powershell
   New-Item -Path $PROFILE -Type File -Force
   ```

3. Add PHP and Composer to PATH in your profile:
   ```powershell
   Add-Content $PROFILE "`n`$env:PATH += `";C:\xampp\php`""
   Add-Content $PROFILE "`$env:PATH += `";C:\ProgramData\ComposerSetup\bin`""
   ```

4. Reload your profile:
   ```powershell
   . $PROFILE
   ```

### Option 3: Use Full Path (No Setup Required)

You can always use the full path:
```powershell
C:\xampp\php\php.exe artisan serve
C:\ProgramData\ComposerSetup\bin\composer.bat update
```

Or create aliases in your PowerShell profile:
```powershell
Set-Alias php C:\xampp\php\php.exe
Set-Alias composer C:\ProgramData\ComposerSetup\bin\composer.bat
```

## Verify Installation

After setup, verify both PHP and Composer are accessible:
```powershell
php --version
composer --version
```

You should see:
```
PHP 8.2.12 (cli) ...
Composer version 2.x.x ...
```
