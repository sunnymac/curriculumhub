<?php
/**
 * Plugin Name: CurriculumHub
 * Description: Central academic curriculum, syllabus and resources management with responsive public views.
 * Version: 1.2.1
 * Author: Sanjay Makwana
 * Author URI: https://github.com/sunnymac
 * License: GPL-2.0-or-later
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Text Domain: curriculumhub
 */
if (!defined('ABSPATH')) exit;
define('CHUB_VERSION','1.2.1'); define('CHUB_DIR',plugin_dir_path(__FILE__)); define('CHUB_URL',plugin_dir_url(__FILE__));
require_once CHUB_DIR.'includes/model.php';
require_once CHUB_DIR.'includes/migration.php';
require_once CHUB_DIR.'includes/admin.php';
require_once CHUB_DIR.'includes/public.php';
register_activation_hook(__FILE__, 'chub_activate');
