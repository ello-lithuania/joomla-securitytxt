# Security.txt for Joomla

A system plugin for Joomla 5 and 6 that answers `/.well-known/security.txt` and `/security.txt` from its settings, following [RFC 9116](https://www.rfc-editor.org/rfc/rfc9116). The file tells security researchers how to report a problem they found on your site.

No file has to be uploaded to the server. The plugin only answers those two addresses.

## Settings

| Setting | Required | Format |
| --- | --- | --- |
| Contact | yes | one per line, `mailto:`, `tel:` or `https://`, the preferred one first |
| Expires | yes | `YYYY-MM-DD`, not in the past |
| Preferred languages | no | `en, lt` |
| Canonical, Policy, Encryption, Acknowledgments, Hiring | no | one `https://` address per line |

Wrong values are refused when you save the plugin. If the contact or the date is missing, or the date has passed, the address answers 404 instead of showing an outdated file.

## Install

1. Download the zip from [Releases](https://github.com/ello-lithuania/joomla-securitytxt/releases) and install it in **System > Install > Extensions**.
2. Open **System > Manage > Plugins**, find **System - Security.txt**, fill in the contact and the date, and enable it.
3. Open `https://your-site/.well-known/security.txt` to check the result.

Your web server has to pass requests for files that do not exist to Joomla. That is the case when URL rewriting is on. If a real `security.txt` file exists on the server, the server shows that file and the plugin is not asked. The standard expects the file at the root of the domain, so a Joomla site installed in a subfolder cannot answer for the whole domain.

The plugin has English and Lithuanian texts. Tested on Joomla 5.4.12 and 6.2.2 with PHP 8.4.

## Support

Made by [kokybiskasvetaine.lt](https://kokybiskasvetaine.lt/), a web development service in Lithuania. Questions and bug reports: [Issues](https://github.com/ello-lithuania/joomla-securitytxt/issues).

## Licence

GNU General Public License, version 2 or later.
