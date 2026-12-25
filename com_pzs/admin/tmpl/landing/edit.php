<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&layout=edit&id=' . (int) ($this->item->id ?? 0)); ?>" method="post" name="adminForm" id="landing-form" class="form-validate">
    <?php echo HTMLHelper::_('uitab.startTabSet', 'pzsLandingTabs', ['active' => 'general', 'recall' => true]); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsLandingTabs', 'general', Text::_('COM_PZS_TAB_GENERAL')); ?>
        <div class="row">
            <div class="col-lg-8">
                <?php echo $this->form->renderField('title'); ?>
                <?php echo $this->form->renderField('alias'); ?>
                <?php echo $this->form->renderField('eyebrow'); ?>
                <?php echo $this->form->renderField('introtext'); ?>
                <?php echo $this->form->renderField('fulltext'); ?>
            </div>
            <div class="col-lg-4">
                <?php echo $this->form->renderField('image'); ?>
                <?php echo $this->form->renderField('show_in_catalog'); ?>
                <?php echo $this->form->renderField('state'); ?>
                <?php echo $this->form->renderField('ordering'); ?>
                <?php echo $this->form->renderField('language'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsLandingTabs', 'rules', Text::_('COM_PZS_TAB_FILTER_RULES')); ?>
        <div class="row">
            <div class="col-lg-6">
                <?php echo $this->form->renderField('rule_culture'); ?>
                <?php echo $this->form->renderField('rule_catid'); ?>
                <?php echo $this->form->renderField('rule_motif'); ?>
                <?php echo $this->form->renderField('rule_lizard'); ?>
                <?php echo $this->form->renderField('rule_profile'); ?>
                <?php echo $this->form->renderField('rule_border'); ?>
            </div>
            <div class="col-lg-6">
                <?php echo $this->form->renderField('rule_site'); ?>
                <?php echo $this->form->renderField('rule_museum'); ?>
                <?php echo $this->form->renderField('rule_storage'); ?>
                <?php echo $this->form->renderField('rule_basin'); ?>
                <?php echo $this->form->renderField('rule_from'); ?>
                <?php echo $this->form->renderField('rule_to'); ?>
                <?php echo $this->form->renderField('rule_chest_face'); ?>
                <?php echo $this->form->renderField('rule_wings'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsLandingTabs', 'seo', Text::_('COM_PZS_TAB_PUBLISHING')); ?>
        <div class="row">
            <div class="col-lg-8">
                <?php echo $this->form->renderField('metatitle'); ?>
                <?php echo $this->form->renderField('metadesc'); ?>
                <?php echo $this->form->renderField('metakey'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php
    $tabSetName = 'pzsLandingTabs';
    $entityType = 'landing';
    $item       = $this->item;
    include dirname(__DIR__) . '/_translations.php';
    ?>

    <?php echo HTMLHelper::_('uitab.endTabSet'); ?>

    <?php echo $this->form->renderField('id'); ?>
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
