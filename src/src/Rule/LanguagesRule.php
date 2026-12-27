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
 * Language codes separated by commas, or nothing.
 */
class LanguagesRule extends FormRule
{
    public function test(\SimpleXMLElement $element, $value, $group = null, ?Registry $input = null, ?Form $form = null)
    {
        $value = trim((string) $value);

        return $value === '' || Builder::isLanguages($value);
    }
}
