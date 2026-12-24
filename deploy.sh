#!/usr/bin/env bash
set -euo pipefail

APP_NAME="safaat-marka-group"
OUTPUT_ZIP="deploy.zip"

cd "$(dirname "$0")"

# 1. Warn about uncommitted changes — the build uses committed state (HEAD)
if [[ -n "$(git status --porcelain)" ]]; then
    echo "⚠️  You have uncommitted changes. deploy.sh builds from committed state (HEAD)."
    git status --porcelain
    read -rp "Continue anyway? [y/N] " answer
    [[ "${answer:-}" =~ ^[Yy]$ ]] || exit 1
fi

# 2. Build in a temp dir, clean up afterwards
TMP_DIR="$(mktemp -d)"
trap 'rm -rf "$TMP_DIR"' EXIT

# 3. Export only tracked files (no .git, no local .env/vendor/storage junk)
git archive --format=tar HEAD | tar -x -C "$TMP_DIR"

# 4. Install production vendor (no dev tools like scssphp/bootstrap/boost)
composer install --no-dev --optimize-autoloader --no-interaction --working-dir="$TMP_DIR"

# 5. Prepare .env from .env.example and generate a fresh APP_KEY
cp "$TMP_DIR/.env.example" "$TMP_DIR/.env"
(cd "$TMP_DIR" && php artisan key:generate --force --no-interaction >/dev/null)

# Override with production settings
(cd "$TMP_DIR" && php -r '
    $path = ".env";
    $env = file_get_contents($path);

    $replacements = [
        "APP_ENV=local" => "APP_ENV=production",
        "APP_DEBUG=true" => "APP_DEBUG=false",
        "DB_HOST=127.0.0.1" => "DB_HOST=localhost",
        "DB_DATABASE=safaatmarkagroup" => "DB_DATABASE=safp3723_main",
        "DB_USERNAME=root" => "DB_USERNAME=safp3723_root",
        "DB_PASSWORD=" => "DB_PASSWORD=\"123!@#qweasdZXC\"",
    ];

    foreach ($replacements as $from => $to) {
        if (str_contains($env, $from)) {
            $env = str_replace($from, $to, $env);
        } else {
            fwrite(STDERR, "Pattern not found: $from\n");
        }
    }

    file_put_contents($path, $env);
')

# 5b. Prefill Natanetwork S3 credentials from the local .env (kept out of git)
if [[ -f .env ]]; then
    php -r '
        $keys = [
            "NATANETWORK_ACCESS_KEY_ID",
            "NATANETWORK_SECRET_ACCESS_KEY",
            "NATANETWORK_DEFAULT_REGION",
            "NATANETWORK_BUCKET",
            "NATANETWORK_ENDPOINT",
            "NATANETWORK_USE_PATH_STYLE_ENDPOINT",
        ];

        $local = file_get_contents($argv[1]);
        $env = file_get_contents($argv[2]);

        foreach ($keys as $key) {
            if (! preg_match("/^".preg_quote($key, "/")."=(.*)$/m", $local, $match)) {
                fwrite(STDERR, "Missing $key in local .env\n");
                continue;
            }

            $value = trim($match[1], " \t\r\n\"");
            if ($value === "") {
                fwrite(STDERR, "Empty $key in local .env\n");
                continue;
            }

            $line = $key."=\"".addcslashes($value, "\"\\\$")."\"";
            $env = preg_replace("/^".preg_quote($key, "/")."=.*$/m", $line, $env);
        }

        file_put_contents($argv[2], $env);
    ' "$(pwd)/.env" "$TMP_DIR/.env"
else
    echo "⚠️  Local .env not found — Natanetwork credentials will be blank in the build."
fi

# 6. Restructure for FIXED document root (shared hosting can'\''t change it to .../public).
#    Move public/ contents to the app root, delete public/, and fix index.php paths
#    so the zip extracts READY for public_html/.
if [[ -d "$TMP_DIR/public" ]]; then
    (
        cd "$TMP_DIR/public"
        for entry in * .[!.]*; do
            [[ -e "$entry" ]] && mv "$entry" ../"$entry"
        done
    )
    rmdir "$TMP_DIR/public"

    sed -i "s|__DIR__\.'/\.\./|__DIR__.'/|g" "$TMP_DIR/index.php"
fi

# 7. Zip the build (zip holds dotfiles, e.g. .htaccess)
rm -f "$OUTPUT_ZIP"
(cd "$TMP_DIR" && zip -r -q "$OLDPWD/$OUTPUT_ZIP" .)
chmod 644 "$OUTPUT_ZIP"

echo ""
echo "✅ Deploy package created: $(pwd)/$OUTPUT_ZIP"
echo ""
echo "This host has a FIXED document root (public_html/), so the zip is ALREADY"
echo "restructured: public/ contents are at the root and index.php paths are fixed."
echo ""
echo "cPanel steps:"
echo "  1. Delete everything in public_html/ (show hidden files too)"
echo "  2. Upload $OUTPUT_ZIP, extract inside public_html/ (delete the zip after)"
echo "  3. Confirm .env: APP_URL, DB_* and NATANETWORK_* are set to your production values"
echo "  4. Run /do-migrations once in the browser to apply pending migrations"
echo "  5. chmod 755 (or 775) storage/ and bootstrap/cache/ via File Manager"
echo "  6. Import the .sql dump in phpMyAdmin if the DB is empty"
