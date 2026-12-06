$cleanHead = @'
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
'@

$files = @(
    'resources\views\auth\login.blade.php',
    'resources\views\auth\forgot-password.blade.php',
    'resources\views\auth\reset-password.blade.php'
)

foreach ($f in $files) {
    $t = [System.IO.File]::ReadAllText($f)
    # Remove everything between <head> content start and </head> that is font/CDN/script/style
    # Strategy: replace from first <link rel="preconnect" to end of last </style> before </head>
    $pattern = '(?s)(\s+<link rel="preconnect" href="https://fonts\.googleapis\.com">).*?(<style>[^<]*</style>\s*)?(?=\s*</head>)'
    $t = [regex]::Replace($t, $pattern, "`n$cleanHead`n", 'IgnoreCase')
    [System.IO.File]::WriteAllText($f, $t)
    php -l $f
}
Write-Host "done"
