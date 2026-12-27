<?php

/**
 * HiTechCloud SSL Certificates for ClientExec — generated from hitechcloud/clientexec-core 0.1.0.
 */
if (!class_exists('ServerPlugin')) {
    require_once 'modules/admin/models/ServerPlugin.php';
}
require_once __DIR__ . '/vendor/autoload.php';

class PluginHitechcloudssl extends \HiTechCloud\ClientExec\BaseServerPlugin
{
    public const GROUP = 'ssl';
    public const TITLE = 'SSL Certificates';
}
