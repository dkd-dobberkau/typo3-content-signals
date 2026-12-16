..  include:: /Includes.rst.txt

..  _upgrade:

=======
Upgrade
=======

..  _upgrade-2-0:

From 1.x to 2.0
===============

Version 2.0 requires TYPO3 13.4 or 14.3 and PHP 8.2. Support for TYPO3 12.4
and PHP 8.1 was removed. For TYPO3 12.4, stay on 1.0.x.

The configuration did not change: TypoScript constants, page fields and
database columns are the same. After the update:

#.  Flush all caches.
#.  Optional: install b13/ai-bots-love-markdown to pass the signal on to
    the Markdown version of your pages, see :ref:`markdown`.

..  _upgrade-1-0-1:

Security update 1.0.1
=====================

Version 1.0.1 fixes stored cross-site scripting through the page fields,
see advisory
`GHSA-823p-4r2f-xw6m <https://github.com/dkd-dobberkau/typo3-content-signals/security/advisories/GHSA-823p-4r2f-xw6m>`__.
All later versions include the fix.

Values that were stored before the update stay in the database. They are
HTML-encoded on output and no longer executed, but the meta tag then contains
an invalid signal. Find the affected pages with this query and set the
fields to Default:

..  code-block:: sql

    SELECT uid, title
    FROM pages
    WHERE tx_dkdcontentsignals_ai_train NOT IN ('', 'yes', 'no')
       OR tx_dkdcontentsignals_search NOT IN ('', 'yes', 'no')
       OR tx_dkdcontentsignals_ai_input NOT IN ('', 'yes', 'no');
