<?php

/**
 * Общий блок динамических вкладок перевода для любой сущности com_pzs.
 * Автоматически создаёт вкладку под каждый опубликованный в Joomla язык контента (EN, ZH, DE...).
 *
 * Ожидаемые переменные: $tabSetName (string), $entityType (string), $item (object).
 */

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Pzs\Component\Pzs\Administrator\Helper\TranslationHelper;

$pzsSecondaryLangs = TranslationHelper::getSecondaryLanguages();
$pzsFieldSchema    = TranslationHelper::getFieldSchema($entityType);
$pzsTranslations   = (array) ($item->translations ?? []);

foreach ($pzsSecondaryLangs as $lang) :
    $code     = (string) $lang->lang_code;
    $tabId    = 'tr-' . strtolower(preg_replace('/[^a-z0-9]/i', '-', $code));
    $tabLabel = 'Перевод: ' . strtoupper((string) $lang->sef) . ' (' . $lang->title_native . ')';
    $values   = (array) ($pzsTranslations[$code] ?? []);
    ?>
    <?php echo HTMLHelper::_('uitab.addTab', $tabSetName, $tabId, $tabLabel); ?>
        <div class="alert alert-info small py-2 mb-3">
            Незаполненные поля на сайте автоматически показывают текст базового языка. Фотографии, координаты, размеры и иконографические коды общие для всех языков.
        </div>
        <div class="row g-3">
            <?php foreach ($pzsFieldSchema as $key => $meta) :
                $val     = (string) ($values[$key] ?? '');
                $name    = 'pzs_translations[' . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . '][' . htmlspecialchars($key, ENT_QUOTES, 'UTF-8') . ']';
                $inputId = 'pzs_tr_' . $tabId . '_' . $key;
                $colCls  = ($meta['type'] === 'textarea_lg' || $meta['type'] === 'textarea') ? 'col-12' : 'col-12 col-lg-6';
                ?>
                <div class="<?php echo $colCls; ?>">
                    <label class="form-label" for="<?php echo $inputId; ?>">
                        <?php echo htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8'); ?>
                    </label>
                    <?php if ($meta['type'] === 'textarea_lg') : ?>
                        <textarea id="<?php echo $inputId; ?>" name="<?php echo $name; ?>" class="form-control" rows="6"><?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <?php elseif ($meta['type'] === 'textarea') : ?>
                        <textarea id="<?php echo $inputId; ?>" name="<?php echo $name; ?>" class="form-control" rows="3"><?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <?php else : ?>
                        <input type="text" id="<?php echo $inputId; ?>" name="<?php echo $name; ?>" class="form-control" value="<?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>
<?php endforeach; ?>
