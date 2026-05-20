try {
    $r = Invoke-WebRequest -Uri 'http://localhost/bash' -UseBasicParsing -TimeoutSec 5
    Write-Host "HTTP_STATUS:$($r.StatusCode)"
} catch {
    Write-Host "HTTP_ERROR:$($_.Exception.Message)"
}

$c = Get-NetTCPConnection -LocalPort 3306 -ErrorAction SilentlyContinue | Select-Object -First 1
if ($null -ne $c) {
    Write-Host "MYSQL_PORT_OPEN"
} else {
    Write-Host "MYSQL_NOT_OPEN"
}
