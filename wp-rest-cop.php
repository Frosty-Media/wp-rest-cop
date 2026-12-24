<?php
/**
 * Plugin Name: WP REST Cop
 * Plugin URI: https://github.com/Frosty-Media/wp-rest-cop
 * Description: Manage access to the WP REST API.
 * Version: 2.1.2
 * Author: Austin Passy
 * Author URI: https://austin.passy.co
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.8
 * Tested up to: 7.2.0
 * Requires PHP: 8.4
 * Plugin URI: https://github.com/Frosty-Media/wp-rest-cop
 * GitHub Plugin URI: https://github.com/Frosty-Media/wp-rest-cop
 * Update URI: https://github.com/Frosty-Media/wp-rest-cop
 * Primary Branch: develop
 * Release Asset: true
 */

namespace FrostyMedia\WpRestCop;

defined('ABSPATH') || exit;

use Dwnload\WpSettingsApi\WpSettingsApi;
use FrostyMedia\WpRestCop\RestApi\Officer;
use ReflectionMethod;
use TheFrosty\WpUtilities\Plugin\PluginFactory;
use TheFrosty\WpUtilities\Utils\Composer;
use TheFrosty\WpUtilities\WpAdmin\AddPluginIcons;
use TheFrosty\WpUtilities\WpAdmin\DisablePluginAutoUpdates;
use TheFrosty\WpUtilities\WpAdmin\DisablePluginUpdateCheck;
use WP_CLI;
use function add_action;
use function defined;

if (is_readable(__DIR__ . '/vendor/autoload.php')) {
    include_once __DIR__ . '/vendor/autoload.php';
}

$plugin = PluginFactory::create('wp-rest-cop');
$plugin->addServiceProvider(new ServiceProvider());
$container = $plugin->getContainer();
// Composer installs are updated by Composer, so keep WordPress from offering or auto-installing updates.
$is_composer_install = Composer::isComposerInstall($plugin);

$plugin
    ->addIfCondition(DisablePluginUpdateCheck::class, $is_composer_install)
    ->addIfCondition(DisablePluginAutoUpdates::class, $is_composer_install)
    ->add(new AddPluginIcons([ServiceProvider::ICON_SVG => $plugin->getUrl('assets/icon.svg')]))
    ->add(new Settings\Settings())
    ->add(new WpSettingsApi(Settings\Settings::factory($plugin)))
    ->addOnHook(Officer::class, 'rest_api_init', priority: 5, args: [$container])
    ->initialize();

// Make sure we set up our default settings.
register_activation_hook(__FILE__, static function () use ($container): void {
    $initializeSettings = new ReflectionMethod(Officer::class, 'initializeSettings');
    $initializeSettings->invoke(new Officer($container));
});

/**
 * Register our CLI command.
 */
add_action('cli_init', static function () use ($container): void {
    $initializeIpRules = new ReflectionMethod(Officer::class, 'initializeIpRules');
    $initializeIpRules->invoke(new Officer($container));
    WP_CLI::add_command('restcop', new Cli\RestCop()->setContainer($container));
});
