Set-Location $PSScriptRoot
docker compose build
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
docker compose run --rm app composer install --no-interaction --prefer-dist --optimize-autoloader
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
docker compose up -d
Write-Host "http://localhost:8080/run.php" -ForegroundColor Green