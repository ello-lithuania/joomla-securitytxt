<?php

/**
 * @package     Security.txt
 *
 * @copyright   (C) 2026 Justas Arbatauskis
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace KokybiskaSvetaine\Plugin\System\SecurityTxt\Extension;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\SubscriberInterface;
use KokybiskaSvetaine\Plugin\System\SecurityTxt\Builder;

\defined('_JEXEC') or die;

/**
 * Answers requests for /.well-known/security.txt with the text built from the settings.
 */
final class SecurityTxt extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return ['onAfterInitialise' => 'serve'];
    }

    public function serve(): void
    {
        $app = $this->getApplication();

        if (!$app->isClient('site')) {
            return;
        }

        if (Uri::getInstance()->getPath() !== rtrim(Uri::base(true), '/') . '/.well-known/security.txt') {
            return;
        }

        $text = Builder::build($this->params->toArray());

        // Nothing valid to publish: the site answers with its usual "page not found".
        if ($text === null) {
            return;
        }

        $app->setHeader('Content-Type', 'text/plain; charset=utf-8', true);
        $app->setHeader('X-Content-Type-Options', 'nosniff', true);
        $app->sendHeaders();

        echo $text;

        $app->close();
    }
}
