Installation in OroCRM app
==================================================

    "repositories": {
      "outlook4": {
        "type": "vcs",
        "url": "https://github.com/Cube-Solutions/outlook.git"
      }
    }
    [...]
    "require": {
        "oro/outlook4": "dev-master"
    }


OroCRM/OroCommerce connector for Microsoft Outlook
==================================================

The Enterprise edition of your Oro application (OroCRM or OroCommerce) supports
an integration with MS Outlook (2010, 2013, 2016). All contacts,
tasks and calendar events can be synchronized between Oro and a specific
MS Outlook account with the help of an MS Outlook add-in. In addition, with
the help of the add-in, leads, opportunities and cases can be created
on the Outlook side and synchronized back to Oro.

Please see the online documentation at
https://oroinc.com/orocrm/doc/current/admin-guide/integrations/outlook for more information.

Deprecation Notice
==================

This connector is available in 3.1 LTS version of OroCRM and OroCommerce, but it will be deprecated in the next LTS release.
