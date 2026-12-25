<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&layout=edit&id=' . (int) ($this->item->id ?? 0)); ?>" method="post" name="adminForm" id="exhibit-form" class="form-validate">
    <?php echo HTMLHelper::_('uitab.startTabSet', 'pzsExhibitTabs', ['active' => 'general', 'recall' => true]); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsExhibitTabs', 'general', Text::_('COM_PZS_TAB_GENERAL')); ?>
        <div class="row">
            <div class="col-lg-8">
                <?php echo $this->form->renderField('title'); ?>
                <?php echo $this->form->renderField('alias'); ?>
                <?php echo $this->form->renderField('alt_names'); ?>
                <?php echo $this->form->renderField('introtext'); ?>
                <?php echo $this->form->renderField('fulltext'); ?>
            </div>
            <div class="col-lg-4">
                <?php echo $this->form->renderField('catalog_code'); ?>
                <?php echo $this->form->renderField('catid'); ?>
                <?php echo $this->form->renderField('culture_id'); ?>
                <?php echo $this->form->renderField('dating_label'); ?>
                <div class="row">
                    <div class="col-6"><?php echo $this->form->renderField('date_from'); ?></div>
                    <div class="col-6"><?php echo $this->form->renderField('date_to'); ?></div>
                </div>
                <div class="card mt-3">
                    <div class="card-header py-2">
                        <strong><?php echo Text::_('COM_PZS_TAB_COMPLETENESS'); ?></strong>
                    </div>
                    <div class="card-body py-2">
                        <?php echo $this->form->renderField('completeness_mode', 'params'); ?>
                        <?php echo $this->form->renderField('completeness_note', 'params'); ?>
                        <?php echo $this->form->renderField('source_url', 'params'); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsExhibitTabs', 'iconography', Text::_('COM_PZS_TAB_ICONOGRAPHY')); ?>
        <div class="row">
            <div class="col-lg-6">
                <?php echo $this->form->renderField('world_tier'); ?>
                <?php echo $this->form->renderField('lizard_direction'); ?>
                <?php echo $this->form->renderField('profile_direction'); ?>
                <?php echo $this->form->renderField('composition_type'); ?>
                <?php echo $this->form->renderField('border_type'); ?>
                <?php echo $this->form->renderField('elk_heads'); ?>
                <?php echo $this->form->renderField('has_chest_face'); ?>
                <?php echo $this->form->renderField('has_wings'); ?>
            </div>
            <div class="col-lg-6">
                <?php echo $this->form->renderField('motifs'); ?>
                <?php echo $this->form->renderField('extra_traits'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsExhibitTabs', 'geo', Text::_('COM_PZS_TAB_GEO')); ?>
        <div class="row">
            <div class="col-lg-5">
                <?php echo $this->form->renderField('site_id'); ?>
                <?php echo $this->form->renderField('find_year'); ?>
                <?php echo $this->form->renderField('discoverer'); ?>
                <?php echo $this->form->renderField('geo_precision'); ?>
                <div class="row">
                    <div class="col-6"><?php echo $this->form->renderField('lat'); ?></div>
                    <div class="col-6"><?php echo $this->form->renderField('lng'); ?></div>
                </div>
            </div>
            <div class="col-lg-7">
                <?php echo $this->form->renderField('map_picker'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsExhibitTabs', 'tech', Text::_('COM_PZS_TAB_TECH')); ?>
        <div class="row">
            <div class="col-lg-6">
                <?php echo $this->form->renderField('material'); ?>
                <?php echo $this->form->renderField('technique'); ?>
                <div class="row">
                    <div class="col-4"><?php echo $this->form->renderField('dim_h_mm'); ?></div>
                    <div class="col-4"><?php echo $this->form->renderField('dim_w_mm'); ?></div>
                    <div class="col-4"><?php echo $this->form->renderField('dim_d_mm'); ?></div>
                </div>
                <?php echo $this->form->renderField('weight_g'); ?>
                <?php echo $this->form->renderField('preservation'); ?>
                <?php echo $this->form->renderField('mount_type'); ?>
                <?php echo $this->form->renderField('casting_features'); ?>
            </div>
            <div class="col-lg-6">
                <?php echo $this->form->renderField('storage_type'); ?>
                <?php echo $this->form->renderField('museum_id'); ?>
                <?php echo $this->form->renderField('collection_name'); ?>
                <?php echo $this->form->renderField('inventory_number'); ?>
                <?php echo $this->form->renderField('goskatalog_id'); ?>
                <?php echo $this->form->renderField('goskatalog_url'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsExhibitTabs', 'media', Text::_('COM_PZS_TAB_MEDIA')); ?>
        <?php echo $this->form->renderField('main_image'); ?>
        <?php echo $this->form->renderField('gallery'); ?>
        <?php echo $this->form->renderField('model_3d_url'); ?>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsExhibitTabs', 'bibliography', Text::_('COM_PZS_TAB_BIBLIOGRAPHY')); ?>
        <?php echo $this->form->renderField('publications'); ?>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsExhibitTabs', 'publishing', Text::_('COM_PZS_TAB_PUBLISHING')); ?>
        <div class="row">
            <div class="col-lg-6">
                <?php echo $this->form->renderField('state'); ?>
                <?php echo $this->form->renderField('featured'); ?>
                <?php echo $this->form->renderField('access'); ?>
                <?php echo $this->form->renderField('language'); ?>
                <?php echo $this->form->renderField('ordering'); ?>
            </div>
            <div class="col-lg-6">
                <?php echo $this->form->renderField('metadesc'); ?>
                <?php echo $this->form->renderField('metakey'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php
    $tabSetName = 'pzsExhibitTabs';
    $entityType = 'exhibit';
    $item       = $this->item;
    include dirname(__DIR__) . '/_translations.php';
    ?>

    <?php echo HTMLHelper::_('uitab.endTabSet'); ?>

    <?php echo $this->form->renderField('id'); ?>
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
