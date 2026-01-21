<?php

/**
 * Add Favourites tab to Ultimate Member profile
 */
function add_um_favourites_tab($tabs) {
  $tabs['favourites'] = array(
    'name'   => 'Favourites',
    'icon'   => 'um-faicon-heart',
    'custom' => true,
    'default' => false, // not default active tab
  );
  return $tabs;
}
add_filter('um_profile_tabs', 'add_um_favourites_tab', 1000);


/**
 * Favourites tab content
 */
function um_favourites_tab_content($args) {

  // Code here

}
add_action('um_profile_content_favourites', 'um_favourites_tab_content');
