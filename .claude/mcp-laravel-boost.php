<?php

/**
 * Lance le serveur MCP Laravel Boost d'un projet dont le chemin change selon le PC.
 *
 * Usage (dans .mcp.json) : php .claude/mcp-laravel-boost.php NOUSSATO_BACKEND_PATH
 *
 * Le chemin du projet est lu, dans cet ordre :
 *   1. la variable d'environnement système de ce nom (setx) ;
 *   2. le fichier .env à la racine du Jarvis (modèle : .env.example).
 */

$variable = $argv[1] ?? null;

if ($variable === null) {
    fwrite(STDERR, "Usage : php .claude/mcp-laravel-boost.php <NOM_DE_VARIABLE>\n");
    exit(1);
}

$path = getenv($variable) ?: readJarvisEnv(dirname(__DIR__).'/.env', $variable);

if ($path === null || $path === '') {
    fwrite(STDERR, "$variable n'est défini ni dans l'environnement ni dans le .env du Jarvis (voir .env.example).\n");
    exit(1);
}

$path = rtrim($path, '/\\');

// « ~ » (macOS, Linux) : dossier personnel de l'utilisateur.
if (str_starts_with($path, '~')) {
    $home = getenv('HOME') ?: getenv('USERPROFILE');
    $path = $home.substr($path, 1);
}

if (! is_file($path.'/artisan')) {
    fwrite(STDERR, "$variable pointe vers « $path », qui ne contient pas de fichier artisan.\n");
    exit(1);
}

// Le serveur MCP parle sur l'entrée et la sortie standard : on les lui transmet telles quelles.
$process = proc_open([PHP_BINARY, $path.'/artisan', 'boost:mcp'], [STDIN, STDOUT, STDERR], $pipes, $path);

if (! is_resource($process)) {
    fwrite(STDERR, "Impossible de lancer Laravel Boost dans « $path ».\n");
    exit(1);
}

exit(proc_close($process));

function readJarvisEnv(string $file, string $variable): ?string
{
    if (! is_file($file)) {
        return null;
    }

    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = array_map('trim', explode('=', $line, 2));

        if ($key === $variable) {
            return trim($value, "\"'");
        }
    }

    return null;
}
