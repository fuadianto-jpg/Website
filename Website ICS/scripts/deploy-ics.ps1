param(
    [ValidateSet('status', 'push', 'package')]
    [string]$Action = 'status',
    [string]$DeployedCommit
)

$ErrorActionPreference = 'Stop'
Set-Location (Split-Path $PSScriptRoot -Parent)
$expectedRemote = 'https://github.com/fuadianto-jpg/Website-ICS.git'

function Invoke-Git {
    param([string[]]$GitArgs)
    & git @GitArgs
    if ($LASTEXITCODE -ne 0) { throw "Git gagal: $($GitArgs -join ' ')" }
}

try {
    $remote = (& git remote get-url origin).Trim()
    if ($LASTEXITCODE -ne 0 -or $remote -ne $expectedRemote) {
        throw "Remote origin harus $expectedRemote. Periksa remote sebelum melanjutkan."
    }
    $branch = (& git branch --show-current).Trim()
    if ($branch -ne 'main') { throw "Gunakan cabang main. Cabang saat ini: $branch" }

    if ($Action -eq 'status') {
        Invoke-Git @('status', '--short', '--branch')
        Write-Host "`nGitHub: $expectedRemote"
        Write-Host 'Hosting: https://icsinergi.web.id/ (cPanel: /home/saranaqt/icsinergi.web.id/release)'
        Write-Host 'Perintah: deploy-ics.cmd push | deploy-ics.cmd package <commit-hosting>'
        exit 0
    }

    $trackedChanges = @( & git status --porcelain --untracked-files=no )
    if ($LASTEXITCODE -ne 0 -or $trackedChanges.Count -gt 0) {
        throw 'Ada perubahan tracked yang belum dikomit. Tinjau dan commit sebelum melanjutkan.'
    }
    $untracked = @( & git ls-files --others --exclude-standard )
    if ($untracked.Count -gt 0) {
        Write-Host 'Perhatian: file untracked tidak ikut. Tinjau git status sebelum melanjutkan.' -ForegroundColor Yellow
    }

    Invoke-Git @('fetch', 'origin', 'main')
    if ($Action -eq 'push') {
        & git merge-base --is-ancestor origin/main HEAD
        if ($LASTEXITCODE -ne 0) { throw 'main GitHub memiliki perubahan yang belum digabungkan. Jangan force push; selesaikan penggabungan dahulu.' }
        Invoke-Git @('push', 'origin', 'main')
        Write-Host 'Push Website-ICS selesai.'
        exit 0
    }

    if (-not $DeployedCommit) { throw 'Masukkan commit yang benar-benar terpasang di hosting: deploy-ics.cmd package <commit-hosting>' }
    $head = (& git rev-parse HEAD).Trim()
    $remoteHead = (& git rev-parse origin/main).Trim()
    if ($head -ne $remoteHead) { throw 'HEAD belum sama dengan main GitHub. Push dahulu dan pastikan berhasil.' }
    & git rev-parse --verify "$DeployedCommit^{commit}" *> $null
    if ($LASTEXITCODE -ne 0) { throw 'Commit hosting tidak ditemukan.' }
    & git merge-base --is-ancestor $DeployedCommit HEAD
    if ($LASTEXITCODE -ne 0) { throw 'Commit hosting bukan leluhur HEAD. Periksa ulang versi hosting.' }
    $deleted = @( & git diff --name-only --diff-filter=D $DeployedCommit HEAD )
    if ($deleted.Count -gt 0) { throw 'Ada file yang dihapus. Paket ZIP tidak menghapus file hosting; tinjau deployment secara manual.' }
    $files = @( & git diff --name-only --diff-filter=ACMRT $DeployedCommit HEAD )
    if ($LASTEXITCODE -ne 0) { throw 'Tidak dapat membaca perubahan Git.' }
    $unsupported = @($files | Where-Object { $_ -notmatch '^(app|bootstrap|config|database|public|resources|routes)/' -and $_ -notmatch '^(DEPLOY-ICS\.md|deploy-ics\.cmd|scripts/deploy-ics\.ps1)$' })
    if ($unsupported.Count -gt 0) { throw "Ada perubahan di luar direktori aplikasi yang perlu ditinjau manual: $($unsupported -join ', ')" }
    $files = @($files | Where-Object { $_ -match '^(app|bootstrap|config|database|public|resources|routes)/' })
    if ($files.Count -eq 0) { throw 'Tidak ada perubahan file aplikasi untuk dikemas.' }
    if ($files | Where-Object { $_ -match '[^\x20-\x7e]' }) { throw 'Nama file non-ASCII perlu dikemas secara manual agar tidak rusak.' }
    if ($files | Where-Object { $_ -match '^(app|bootstrap|config|database|routes)/' }) {
        Write-Warning 'Paket berisi perubahan backend. Tinjau dependensi, migrasi, cache, dan kompatibilitas server sebelum deploy.'
    }
    Write-Host 'Membangun aset frontend...'
    & npm.cmd run build
    if ($LASTEXITCODE -ne 0) { throw 'Build gagal. Paket tidak dibuat.' }
    $outputDir = Join-Path (Get-Location) 'scratch'
    New-Item -ItemType Directory -Force -Path $outputDir | Out-Null
    $stamp = Get-Date -Format 'yyyyMMdd-HHmmss'
    $archive = Join-Path $outputDir "ics-deploy-$stamp.zip"
    $listFile = Join-Path $outputDir "ics-deploy-$stamp-files.txt"
    @($files + 'public/build') | Set-Content -LiteralPath $listFile -Encoding ascii
    & tar.exe -a -cf $archive -T $listFile
    if ($LASTEXITCODE -ne 0) { throw 'Pembuatan ZIP gagal.' }
    Write-Host "Paket: $archive"
    Write-Host "Daftar file: $listFile"
    Write-Host "Commit tujuan: $head"
    Write-Host 'Unggah dan ekstrak di release melalui cPanel setelah membuat cadangan. Lihat DEPLOY-ICS.md.'
} catch {
    Write-Error $_
    exit 1
}
