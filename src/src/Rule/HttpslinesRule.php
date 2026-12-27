<?php

/**
 * @package     Security.txt
 *
 * @copyright   (C) 2026 Justas Arbatauskis
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace KokybiskaSvetaine\Plugin\System\SecurityTxt\Rule;

use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormRule;
use Joomla\Registry\Registry;
use KokybiskaSvetaine\Plugin\System\SecurityTxt\Builder;

\defined('_JEXEC') or die;

/**
 * Every line must be a full https address.
 */
class HttpslinesRule extends FormRule
{
    public function test(\SimpleXMLElement $element, $value, $group = null, ?Registry $input = null, ?Form $form = null)
    {
        foreach (Builder::lines($value) as $line) {
            if (!Builder::isHttps($line)) {
                return false;
            }
        }

        return true;
    }
}
