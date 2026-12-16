..  include:: /Includes.rst.txt

..  _installation:

============
Installation
============

..  _installation-composer:

With Composer
=============

..  code-block:: bash

    composer require dkd/content-signals

Then set up the extension and update the database schema:

..  code-block:: bash

    vendor/bin/typo3 extension:setup --extension=dkd_content_signals
    vendor/bin/typo3 cache:flush

The extension adds three fields to the :sql:`pages` table.

..  _installation-classic:

Without Composer (classic mode)
===============================

#.  Open :guilabel:`Admin Tools > Extensions`.
#.  Search for :guilabel:`Content Signals` (:code:`dkd_content_signals`)
    and install it.
#.  Open :guilabel:`Admin Tools > Maintenance > Analyze Database Structure`
    and apply the changes for the :sql:`pages` table.

..  _installation-next:

Next step
=========

Include the static TypoScript, see :ref:`configuration-typoscript`.
