$viteTag = @'
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>*:focus-visible{outline:2px solid #7c3aed;outline-offset:2px;border-radius:6px} a,button{transition:background-color .15s ease,color .15s ease,border-color .15s ease}</style>
'@

$files = @(
    'resources\views\auth\login.blade.php',
    'resources\views\auth\forgot-password.blade.php',
    'resources\views\auth\reset-password.blade.php'
)

foreach ($f in $files) {
    $t = [System.IO.File]::ReadAllText($f)
    # Remove old CDN + script block
    $t = [regex]::Replace($t,
        '(?s)\s*<link rel="preconnect".*?</script>(\s*<style>.*?</style>)?',
        "`n$viteTag",
        'IgnoreCase'
    )
    [System.IO.File]::WriteAllText($f, $t)
    php -l $f
}
Write-Host "done"
