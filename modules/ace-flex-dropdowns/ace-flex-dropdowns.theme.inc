<?php

/**
 * @file
 * Theming for accordion views.
 */
function template_preprocess_caltrans_view_accordion(&$variables) {
  // View options set by the user.
  $options = $variables['view']->style_plugin->options;

  // Update options for twig.
  $variables['options'] = $options;
}