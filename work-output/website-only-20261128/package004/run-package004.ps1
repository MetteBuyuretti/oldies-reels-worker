$ErrorActionPreference='Stop'
$qa='C:\Users\METE\AppData\Local\Temp\oldies-web-qa-20261128-0b6ohlym'
$php=Join-Path $qa 'runtime\php.exe'
& $php -n -v
& $php -n -l (Join-Path $qa 'Scheduler-package004.php')
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
& $php -n -l (Join-Path $qa 'test-package004.php')
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
& $php -n (Join-Path $qa 'test-package004.php')
$result=$LASTEXITCODE
Get-FileHash -Algorithm SHA256 (Join-Path $qa 'Scheduler-package004.php'),(Join-Path $qa 'test-package004.php') | Select-Object Path,Hash | ConvertTo-Json
exit $result
