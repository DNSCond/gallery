param(
    [Parameter(Mandatory = $true, ValueFromRemainingArguments = $true)]
    [string[]]$Message
)

# .\gitpush.ps1 Fixed login bug

$separator = "---"

$commitMessage = $Message -join " "

git add .

if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

git commit -m $commitMessage

if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

Write-Output $separator

git push

if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

# end
