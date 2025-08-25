<?php

/**
 * @file
 * Definition of Drupal\ace_flex_dropdowns\Plugin\views\style\Accordion.
 */

namespace Drupal\ace_flex_dropdowns\Plugin\views\style;

use Drupal\core\form\FormStateInterface;
use Drupal\views\Plugin\views\style\StylePluginBase;

/**
 * Style plugin to render a list of years and months
 * in reverse chronological order linked to content.
 *
 * @ingroup views_style_plugins
 *
 * @ViewsStyle(
 *   id = "ace_flex_dropdowns",
 *   title = @Translation("Caltrans Accordion View"),
 *   help = @Translation("Render a list of accordions"),
 *   theme = "views_view_caltrans_views_accordion",
 *   display_types = { "normal" }
 * )
 *
 * 
 * documentation:
 * https://api.drupal.org/api/drupal/core%21modules%21views%21src%21Plugin%21views%21style%21StylePluginBase.php/class/StylePluginBase/10
 * 
 */
class AccordionStyle extends StylePluginBase {

  /**
   * Specifies if the plugin uses row plugins.
   *
   * @var bool
   */
  protected $usesRowPlugin = TRUE;

  /**
   * Does the Style plugin support grouping of rows?
   *
   * @var bool
   */
  protected $usesGrouping = FALSE;

  /**
   * Does the style plugin for itself support to add fields to it's output.
   */
  protected $usesFields = TRUE;

  /**
   * Set default options.
   */
  protected function defineOptions() {
    $options = parent::defineOptions();
    /*$options['path'] = ['default' => 'ace_flex_dropdowns'];*/
    return $options;
  }

  public function buildOptionsForm(&$form, FormStateInterface $form_state) {
    parent::buildOptionsForm($form, $form_state);

    //$allowedVals = ["$entity->get('field_name')->getSettings()"]['allowed_values'];
    $allowedVals = ["Title"];
    //$allowedVals = parent::service('entity_field.manager')->getFieldDefinitions(); 

    $form['headline'] = [
      '#type' => 'select',
      '#title' => t('Headline content'),
      '#options' => $allowedVals,
      //'#default_value' => (isset($this->options['allowedVals'])) ? $this->allowedVals['nesting'] : 0,
      '#default_value' => 0,
      '#description' => t('Select content to be used as the headline dropdown. The rest of the content will be under the accordion.')
    ];

  }

}

?>