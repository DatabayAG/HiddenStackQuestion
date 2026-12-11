# UserInterfaceHook Plugin - HiddenStackQuestion

## Requirements

| Component             | Version(s)                                                                                           | Link                                               |
|-----------------------|------------------------------------------------------------------------------------------------------|----------------------------------------------------|
| PHP                   | ![](https://img.shields.io/badge/8.3-blue.svg) ![](https://img.shields.io/badge/8.4-blue.svg)        | [PHP](https://php.net)                             |
| ILIAS                 | ![](https://img.shields.io/badge/11-orange.svg) to ![](https://img.shields.io/badge/11.999-orange.svg) | [ILIAS](https://ilias.de)                        |
| StackQuestion Plugin  | Branch ![](https://img.shields.io/badge/dev__11-orange.svg)                                          | [GitHub](https://github.com/surlabs/STACK)         |

---

## Table of contents

<!-- TOC -->
* [UserInterfaceHook Plugin - HiddenStackQuestion](#userinterfacehook-plugin---hiddenstackquestion)
  * [Requirements](#requirements)
  * [Table of contents](#table-of-contents)
  * [Installation](#installation)
<!-- TOC -->

---

## Installation

1. Clone this repository to **public/Customizing/global/plugins/Services/UIComponent/UserInterfaceHook/HiddenStackQuestion**
2. Install the Composer dependencies
   ```bash
   cd public/Customizing/global/plugins/Services/UIComponent/UserInterfaceHook/HiddenStackQuestion
   composer install --no-dev
   ```
   Developers **MUST** omit the `--no-dev` argument.
3. Run ``composer dump-autoload`` in the ILIAS root directory so the plugin classes are added to the classmap.
4. Login to ILIAS with an administrator account (e.g. root)
5. Select **Plugins** in **Extending ILIAS** inside the **Administration** main menu.
6. Search for the **HiddenStackQuestion** plugin in the list of plugin and choose **Install** from the **Actions**
   drop-down.
7. Choose **Activate** from the **Actions** dropdown.
