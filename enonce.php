<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/Parsedown.php';

$enoncesDir = realpath(__DIR__ . '/Enonces');
$requested = (string) ($_GET['file'] ?? '');
$filename = basename($requested);

// Carte des points d'entrée de solution pour le bouton "Ouvrir la solution"
$solutionEntries = [
    'TIC2008_08h.md' => 'TIC2008_08h/index.html',
    'TIC2008_11h.md' => 'TIC2008_11h/index.html',
    'TIC2008_14h.md' => 'TIC2008_14h/index.html',
    'TIC2009_08h.md' => 'TIC2009_08h/index.html',
    'TIC2009_11h.md' => 'TIC2009_11h/index.html',
    'TIC2009_14h.md' => 'TIC2009_14h/index.html',
    'TIC2010_08h.md' => 'TIC2010_08h/index.html',
    'TIC2010_11h.md' => 'TIC2010_11h/index.html',
    'TIC2010_14h.md' => 'TIC2010_14h/index.html',
    'TIC2011_08h.md' => 'TIC2011_08h/index.html',
    'TIC2011_11h.md' => 'TIC2011_11h/index.html',
    'TIC2011_14h.md' => 'TIC2011_14h/index.html',
    'TIC2012_08h.md' => 'TIC2012_08h/index.html',
    'TIC2012_11h.md' => 'TIC2012_11h/index.html',
    'TIC2012_14h.md' => 'TIC2012_14h/index.htm',
    'TIC2013_08h.md' => 'TIC2013_08h/index.html',
    'TIC2013_10h.md' => 'TIC2013_10h/index.html',
    'TIC2013_14h.md' => 'TIC2013_14h/index.html',
    'TIC2014_08h.md' => 'TIC2014_08h/index.html',
    'TIC2014_10h.md' => 'TIC2014_10h/index.html',
    'TIC2014_14h.md' => 'TIC2014_14h/index.html',
    'TIC2015.md'     => 'TIC2015/index.html',
    'TIC2016.md'     => 'TIC2016/index.html',
    'TIC2017.md'     => 'TIC2017/ajout.html',
    'TIC2018.md'     => 'TIC2018/evaluation.html',
    'TIC2019.md'     => 'TIC2019/sondage.html',
    'TIC2020.md'     => 'TIC2020/index.html',
    'TIC2021_8h30.md' => 'TIC2021_8h30/index.html',
    'STI2022_8h30.md' => 'STI2022_8h30/index.html',
    'STI2023_8h30.md' => 'STI2023_8h30/index.html',
    'STI2023_rattrapage.md' => 'STI2023_rattrapage/index.html',
    'STI2024_8h30.md' => 'STI2024_8h30/index.html',
    'STI2024_rattrapage.md' => 'STI2024_rattrapage/index.html',
    'STI2025_8h30.md' => 'STI2025_8h30/index.html',
    'STI2025_rattrapage.md' => 'STI2025_rattrapage/index.html',
    'STI2026_8h30.md' => 'STI2026_8h30/index.html',
    'STI2026_11h30.md' => 'STI2026_11h30/index.html',
    'STI2026_rattrapage.md' => 'STI2026_rattrapage/index.html',
];

// Lister les fichiers Markdown disponibles dans Enonces/
$availableFiles = [];
$examFiles = [];
if ($enoncesDir !== false) {
    $entries = scandir($enoncesDir) ?: [];
    foreach ($entries as $entry) {
        if (str_ends_with(strtolower($entry), '.md') && is_file($enoncesDir . DIRECTORY_SEPARATOR . $entry)) {
            $availableFiles[] = $entry;
            if (str_starts_with(strtoupper($entry), 'TIC')) {
                $examFiles[] = $entry;
            }
        }
    }
    natcasesort($availableFiles);
    natcasesort($examFiles);
    $availableFiles = array_values($availableFiles);
    $examFiles = array_values($examFiles);
}

// Sélection du fichier cible (liste blanche stricte)
$targetPath = null;
$displayName = $filename;
$isValid = false;
$rawLink = null;

if ($filename === 'readme.md' && is_file(__DIR__ . '/readme.md')) {
    $targetPath = __DIR__ . '/readme.md';
    $displayName = 'readme.md';
    $rawLink = 'readme.md';
    $isValid = true;
} elseif ($filename !== '' && in_array($filename, $availableFiles, true) && $enoncesDir !== false) {
    $candidate = realpath($enoncesDir . DIRECTORY_SEPARATOR . $filename);
    if ($candidate !== false && str_starts_with($candidate, $enoncesDir . DIRECTORY_SEPARATOR)) {
        $targetPath = $candidate;
        $rawLink = 'Enonces/' . $filename;
        $isValid = true;
    }
}

// Navigation Précédent / Suivant pour les énoncés TIC*
$prevFile = null;
$nextFile = null;
$idx = array_search($displayName, $examFiles, true);
if ($idx !== false) {
    if ($idx > 0) {
        $prevFile = $examFiles[$idx - 1];
    }
    if ($idx < count($examFiles) - 1) {
        $nextFile = $examFiles[$idx + 1];
    }
}

$solutionUrl = null;
if (isset($solutionEntries[$displayName]) && is_file(__DIR__ . '/' . $solutionEntries[$displayName])) {
    $solutionUrl = $solutionEntries[$displayName];
}

if (!$isValid) {
    http_response_code($filename === '' ? 400 : 404);
    $renderedHtml = '<p>Fichier Markdown introuvable ou non autorisé.</p>';
    $pageTitle = 'Énoncé introuvable';
} else {
    $markdown = file_get_contents($targetPath);
    if ($markdown === false) {
        http_response_code(500);
        $renderedHtml = '<p>Impossible de lire le fichier demandé.</p>';
        $pageTitle = 'Erreur de lecture';
    } else {
        $markdown = preg_replace('/^\xEF\xBB\xBF/', '', $markdown) ?? $markdown;
        $parsedown = new Parsedown();
        $parsedown->setSafeMode(false);
        $parsedown->setBreaksEnabled(false);
        $renderedHtml = $parsedown->text($markdown);
        // Résoudre les chemins d'images relatifs (images/...) vers Enonces/images/...
        if ($displayName !== 'readme.md') {
            $renderedHtml = preg_replace('/(<img\b[^>]*\bsrc=")(images\/[^"]+)(")/i', '$1Enonces/$2$3', $renderedHtml) ?? $renderedHtml;
        }
        // Routage des liens internes vers des fichiers .md via enonce.php?file=...
        $renderedHtml = preg_replace_callback(
            '/(<a\b[^>]*\bhref=")((?:\.\.\/|Enonces\/)?[A-Za-z0-9_.-]+\.md)(")/i',
            static function (array $m): string {
                $target = basename($m[2]);
                return $m[1] . 'enonce.php?file=' . rawurlencode($target) . $m[3];
            },
            $renderedHtml
        ) ?? $renderedHtml;
        $pageTitle = pathinfo($displayName, PATHINFO_FILENAME);
    }
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> — Énoncé BAC TIC</title>
    <style>
        :root {
            --bg: #f4f6f9;
            --surface: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #d0d7de;
            --border-light: #e5e7eb;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --code-bg: #f6f8fa;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.65;
        }

        .toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(6px);
            border-bottom: 1px solid var(--border-light);
            padding: 10px 16px;
        }

        .toolbar-inner {
            max-width: 980px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .toolbar select {
            flex: 1 1 200px;
            max-width: 280px;
            padding: 6px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 0.86rem;
            background: #fff;
            color: var(--text);
        }

        .spacer { flex: 1 1 auto; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 11px;
            border-radius: 6px;
            font-size: 0.83rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            transition: background 0.12s ease, border-color 0.12s ease;
        }

        .btn:hover { background: #f3f4f6; border-color: #9ca3af; }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .btn-primary:hover { background: var(--primary-hover); border-color: var(--primary-hover); }

        .btn-success {
            background: #15803d;
            border-color: #15803d;
            color: #fff;
        }

        .btn-success:hover { background: #166534; border-color: #166534; }

        .container {
            max-width: 980px;
            margin: 24px auto 48px;
            padding: 0 16px;
        }

        .markdown-body {
            background: var(--surface);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 36px 40px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            overflow-wrap: break-word;
        }

        .markdown-body h1,
        .markdown-body h2,
        .markdown-body h3,
        .markdown-body h4 {
            margin-top: 1.5em;
            margin-bottom: 0.6em;
            font-weight: 700;
            line-height: 1.3;
            color: #111827;
        }

        .markdown-body h1 {
            margin-top: 0;
            font-size: 1.85rem;
            padding-bottom: 0.35em;
            border-bottom: 2px solid var(--border-light);
        }

        .markdown-body h2 {
            font-size: 1.4rem;
            padding-bottom: 0.25em;
            border-bottom: 1px solid var(--border-light);
        }

        .markdown-body h3 { font-size: 1.15rem; }
        .markdown-body h4 { font-size: 1rem; }

        .markdown-body p,
        .markdown-body ul,
        .markdown-body ol,
        .markdown-body blockquote,
        .markdown-body table,
        .markdown-body pre {
            margin-top: 0;
            margin-bottom: 1rem;
        }

        .markdown-body ul,
        .markdown-body ol { padding-left: 1.6em; }

        .markdown-body li { margin-bottom: 0.25em; }
        .markdown-body li > ul,
        .markdown-body li > ol { margin-top: 0.25em; margin-bottom: 0.25em; }

        .markdown-body hr {
            height: 1px;
            padding: 0;
            margin: 1.8em 0;
            background: var(--border-light);
            border: 0;
        }

        .markdown-body a { color: var(--primary); text-decoration: none; }
        .markdown-body a:hover { text-decoration: underline; }

        .markdown-body code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.88em;
            padding: 0.15em 0.4em;
            background: var(--code-bg);
            border-radius: 4px;
            color: #0f172a;
        }

        .markdown-body pre {
            padding: 14px 16px;
            overflow-x: auto;
            font-size: 0.86rem;
            line-height: 1.45;
            background: var(--code-bg);
            border: 1px solid var(--border-light);
            border-radius: 8px;
        }

        .markdown-body pre code {
            padding: 0;
            background: transparent;
            border-radius: 0;
            font-size: inherit;
        }

        .markdown-body blockquote {
            padding: 0.6em 1em;
            color: #374151;
            background: #f8fafc;
            border-left: 4px solid var(--primary);
            border-radius: 0 6px 6px 0;
        }

        .markdown-body blockquote > :last-child { margin-bottom: 0; }

        .markdown-body table {
            width: 100%;
            border-collapse: collapse;
            display: block;
            overflow-x: auto;
        }

        .markdown-body th,
        .markdown-body td {
            padding: 8px 12px;
            border: 1px solid var(--border);
            text-align: left;
            vertical-align: top;
        }

        .markdown-body th { font-weight: 700; background: #f3f4f6; }
        .markdown-body tr:nth-child(even) td { background: #fafbfc; }
        .markdown-body u { text-decoration-thickness: 1.5px; text-underline-offset: 2px; }
        .markdown-body img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 12px 0 20px;
            border-radius: 8px;
        }

        .pager {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
        }

        @media (max-width: 640px) {
            .markdown-body { padding: 20px 18px; border-radius: 8px; }
        }

        @media print {
            body { background: #fff; }
            .toolbar, .pager { display: none; }
            .container { max-width: none; margin: 0; padding: 0; }
            .markdown-body { border: none; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>
<nav class="toolbar">
    <div class="toolbar-inner">
        <a class="btn" href="index.php">&larr; Tableau de bord</a>
        <?php if (!empty($availableFiles)): ?>
            <select aria-label="Changer d'énoncé"
                    onchange="if (this.value) window.location.href = 'enonce.php?file=' + encodeURIComponent(this.value);">
                <?php if ($displayName === 'readme.md'): ?>
                    <option value="readme.md" selected>readme.md</option>
                <?php endif; ?>
                <?php foreach ($availableFiles as $file): ?>
                    <option value="<?= h($file) ?>" <?= $file === $displayName ? 'selected' : '' ?>>
                        <?= h($file) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
        <span class="spacer"></span>
        <?php if ($solutionUrl): ?>
            <a class="btn btn-success" href="<?= h($solutionUrl) ?>" target="_blank" rel="noopener">Ouvrir la solution</a>
        <?php endif; ?>
        <?php if ($rawLink): ?>
            <a class="btn" href="<?= h($rawLink) ?>" target="_blank" rel="noopener">Markdown brut</a>
        <?php endif; ?>
        <button class="btn btn-primary" type="button" onclick="window.print()">Imprimer</button>
    </div>
</nav>

<main class="container">
    <article class="markdown-body">
        <?= $renderedHtml ?>
    </article>

    <?php if ($prevFile || $nextFile): ?>
        <div class="pager">
            <div>
                <?php if ($prevFile): ?>
                    <a class="btn" href="enonce.php?file=<?= h(urlencode($prevFile)) ?>">&larr; <?= h(pathinfo($prevFile, PATHINFO_FILENAME)) ?></a>
                <?php endif; ?>
            </div>
            <div>
                <?php if ($nextFile): ?>
                    <a class="btn" href="enonce.php?file=<?= h(urlencode($nextFile)) ?>"><?= h(pathinfo($nextFile, PATHINFO_FILENAME)) ?> &rarr;</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
