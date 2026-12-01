<?php


function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}


function loadJsonData(string $filePath): array
{
    if (!file_exists($filePath)) {
        return [];
    }

    $jsonContent = file_get_contents($filePath);
    if ($jsonContent === false) {
        return [];
    }

    $data = json_decode($jsonContent, true);
    return is_array($data) ? $data : [];
}


function renderNavIcons(array $icons): void
{
    foreach ($icons as $icon) {
        echo '<img src="' . e($icon['src']) . '" alt="' . e($icon['alt']) . '">' . "\n";
    }
}


function renderNavLinks(array $links): void
{
    foreach ($links as $link) {
        echo '<h5><a href="' . e($link['href']) . '">' . e($link['text']) . '</a></h5>' . "\n";
    }
}


function renderInfoCards(array $infos): void
{
    foreach ($infos as $info) {
        echo '<h5>' . e($info['titre']) . '</h5>' . "\n";
        echo '<h6 style="color: blue;">' . e($info['sous_titre']) . '</h6>' . "\n";
    }
}


function renderProjects(array $projects): void
{
    if (empty($projects)) {
        echo '<p class="empty-msg">Aucun projet disponible pour le moment.</p>' . "\n";
        return;
    }

    foreach ($projects as $project) {
        $titre = e($project['titre'] ?? 'Projet sans titre');
        $description = e($project['description'] ?? '');
        $statut = e($project['statut'] ?? 'En cours');
        $github = e($project['lien_github'] ?? '#');
        $techs = $project['technologies'] ?? [];

        echo '<article class="project-card">' . "\n";
        echo '    <div class="project-header">' . "\n";
        echo '        <h3>' . $titre . '</h3>' . "\n";
        echo '        <span class="project-status">' . $statut . '</span>' . "\n";
        echo '    </div>' . "\n";
        echo '    <p class="project-desc">' . $description . '</p>' . "\n";

        if (!empty($techs)) {
            echo '    <div class="project-techs">' . "\n";
            foreach ($techs as $tech) {
                echo '        <span class="tech-badge">' . e((string)$tech) . '</span>' . "\n";
            }
            echo '    </div>' . "\n";
        }

        echo '    <a href="' . $github . '" class="project-link" target="_blank" rel="noopener noreferrer">Voir sur GitHub &rarr;</a>' . "\n";
        echo '</article>' . "\n";
    }
}


function renderCompetences(array $competences): void
{
    foreach ($competences as $img) {
        $classAttr = (!empty($img['special']) && $img['special'] === true) ? ' class="im10"' : '';
        echo '<img src="' . e($img['src']) . '" alt="' . e($img['alt']) . '"' . $classAttr . '>' . "\n";
    }
}
?>
