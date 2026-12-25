<?php

\defined('_JEXEC') or die;

use Joomla\CMS\Router\Route;

$e      = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$q      = $this->query;
$res    = $this->results;
$groups = $res['groups'] ?? [];
$isEn   = $this->isEn;
$action = Route::_('index.php?option=com_pzs&view=search');

$sections = [
    ['key' => 'exhibits', 'title' => $isEn ? 'Exhibits' : 'Экспонаты', 'kind' => 'exhibit'],
    ['key' => 'articles', 'title' => $isEn ? 'Articles & Lectures' : 'Статьи и лекции', 'kind' => 'article'],
    ['key' => 'publications', 'title' => $isEn ? 'Bibliography' : 'Библиография', 'kind' => 'pub'],
    ['key' => 'taxonomies', 'title' => $isEn ? 'Cultures & Selections' : 'Культуры и подборки', 'kind' => 'tax'],
];
?>
<div class="pzs-search-page">
    <div class="mb-4">
        <div style="max-width: 68rem;">
            <p class="pzs-eyebrow mb-2"><?php echo $isEn ? 'ARCHIVE SEARCH' : 'ПОИСК ПО АРХИВУ'; ?></p>
            <h1 class="pzs-display display-5 mb-3"><?php echo $isEn ? 'Search Results' : 'Поиск по архиву'; ?></h1>
        </div>
        <form action="<?php echo $e($action); ?>" method="get" class="pzs-spotlight-bar" style="max-width: 46rem;">
            <input type="hidden" name="option" value="com_pzs">
            <input type="hidden" name="view" value="search">
            <svg class="pzs-spotlight-bar__ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7.5"/>
                <path d="m20 20-3.8-3.8"/>
            </svg>
            <input type="search" name="q" class="pzs-spotlight-bar__input" value="<?php echo $e($q); ?>" placeholder="<?php echo $isEn ? 'Search exhibits, articles, authors, cultures...' : 'Поиск по экспонатам, статьям, авторам, культурам...'; ?>">
            <button type="submit" class="btn pzs-btn-gold pzs-btn-sm px-3"><?php echo $isEn ? 'Search' : 'Найти'; ?></button>
        </form>
    </div>

    <?php if (mb_strlen($q) < 2) : ?>
        <div class="pzs-panel p-4 text-body-secondary">
            <?php echo $isEn ? 'Enter at least 2 characters to search across exhibits, articles, bibliography, and cultures.' : 'Введите минимум 2 символа для поиска по экспонатам, статьям, библиографии и культурам.'; ?>
        </div>
    <?php elseif (empty($res['total'])) : ?>
        <div class="pzs-panel p-5 text-center text-body-secondary">
            <?php echo $isEn ? 'Nothing found for your query.' : 'По вашему запросу ничего не найдено.'; ?>
        </div>
    <?php else : ?>
        <div class="d-flex flex-column gap-4">
            <?php foreach ($sections as $sec) :
                $items = (array) ($groups[$sec['key']] ?? []);
                if (!$items) {
                    continue;
                }
                ?>
                <section>
                    <div class="d-flex align-items-baseline justify-content-between mb-3">
                        <h2 class="h4 pzs-display mb-0"><?php echo $e($sec['title']); ?></h2>
                        <span class="pzs-mono small text-body-secondary"><?php echo count($items); ?></span>
                    </div>
                    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-3">
                        <?php foreach ($items as $it) : ?>
                            <div class="col">
                                <a class="pzs-spotlight-item h-100" href="<?php echo $e($it['url']); ?>">
                                    <?php if (!empty($it['image'])) : ?>
                                        <span class="pzs-spotlight-thumb<?php echo $sec['kind'] === 'exhibit' ? ' is-exhibit' : ''; ?>">
                                            <img src="<?php echo $e($it['image']); ?>" alt="" loading="lazy">
                                        </span>
                                    <?php else : ?>
                                        <span class="pzs-spotlight-thumb is-placeholder">
                                            <?php echo $sec['kind'] === 'article' ? '&#9998;' : ($sec['kind'] === 'pub' ? '&#128214;' : '&#10022;'); ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="pzs-spotlight-info">
                                        <span class="pzs-spotlight-title">
                                            <?php if (!empty($it['code'])) : ?>
                                                <span class="pzs-spotlight-code"><?php echo $e($it['code']); ?></span>
                                            <?php endif; ?>
                                            <?php echo $e($it['title']); ?>
                                        </span>
                                        <?php if (!empty($it['meta'])) : ?>
                                            <span class="pzs-spotlight-meta"><?php echo $e($it['meta']); ?></span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="pzs-spotlight-arr" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
