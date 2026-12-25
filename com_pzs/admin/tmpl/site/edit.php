<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&layout=edit&id=' . (int) ($this->item->id ?? 0)); ?>" method="post" name="adminForm" id="site-form" class="form-validate">
    <?php echo HTMLHelper::_('uitab.startTabSet', 'pzsSiteTabs', ['active' => 'general', 'recall' => true]); ?>
    <?php echo HTMLHelper::_('uitab.addTab', 'pzsSiteTabs', 'general', Text::_('COM_PZS_TAB_GENERAL')); ?>
        <div class="row">
            <div class="col-lg-6">
                <?php echo $this->form->renderField('title'); ?>
                <?php echo $this->form->renderField('alias'); ?>
                <?php echo $this->form->renderField('site_type'); ?>
                <?php echo $this->form->renderField('region'); ?>
                <?php echo $this->form->renderField('district'); ?>
                <?php echo $this->form->renderField('locality'); ?>
                <?php echo $this->form->renderField('river_basin'); ?>
                <?php echo $this->form->renderField('description'); ?>
            </div>
            <div class="col-lg-6">
                <?php echo $this->form->renderField('geo_precision'); ?>
                <?php echo $this->form->renderField('geo_radius_m'); ?>
                <div class="row">
                    <div class="col-6"><?php echo $this->form->renderField('lat'); ?></div>
                    <div class="col-6"><?php echo $this->form->renderField('lng'); ?></div>
                </div>
                <?php echo $this->form->renderField('map_picker'); ?>
                <?php echo $this->form->renderField('state'); ?>
                <?php echo $this->form->renderField('language'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>
    <?php
    $tabSetName = 'pzsSiteTabs';
    $entityType = 'site';
    $item       = $this->item;
    include dirname(__DIR__) . '/_translations.php';
    ?>
    <?php echo HTMLHelper::_('uitab.endTabSet'); ?>

    <?php echo $this->form->renderField('id'); ?>
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
