..  include:: /Includes.rst.txt

..  _configuration:

=============
Configuration
=============

..  _configuration-typoscript:

Include the static TypoScript
=============================

#.  Open the :guilabel:`Site Management > TypoScript` module and select the
    root page of your site.
#.  Edit the TypoScript record and open the :guilabel:`Advanced Options` tab.
#.  Add :guilabel:`Content Signals (dkd_content_signals)` to
    :guilabel:`Include TypoScript sets` and save.

The meta tag is now rendered on every page of the site.

..  _configuration-constants:

Site-wide defaults
==================

The TypoScript constants define the signals for every page that does not
override them. You can change them in the constant editor or in your
site package:

..  code-block:: typoscript
    :caption: Example: opt out of AI training and AI input site-wide

    plugin.tx_dkdcontentsignals.settings.aiTrain = no
    plugin.tx_dkdcontentsignals.settings.search = yes
    plugin.tx_dkdcontentsignals.settings.aiInput = no

..  confval-menu::
    :name: constants
    :display: table
    :type:
    :default:

    ..  confval:: aiTrain
        :name: constants-aiTrain
        :type: :code:`yes` or :code:`no`
        :default: :code:`yes`

        Path: :typoscript:`plugin.tx_dkdcontentsignals.settings.aiTrain`

        Allows AI models to train on the content.

    ..  confval:: search
        :name: constants-search
        :type: :code:`yes` or :code:`no`
        :default: :code:`yes`

        Path: :typoscript:`plugin.tx_dkdcontentsignals.settings.search`

        Allows search engines to index the content.

    ..  confval:: aiInput
        :name: constants-aiInput
        :type: :code:`yes` or :code:`no`
        :default: :code:`yes`

        Path: :typoscript:`plugin.tx_dkdcontentsignals.settings.aiInput`

        Allows AI agents to use the content as input.

..  _configuration-page-fields:

Page fields
===========

The page properties contain the palette
:guilabel:`Content Signals (contentsignals.org)` on the
:guilabel:`Metadata` tab with three select fields:

..  t3-field-list-table::
    :header-rows: 1

    -   :Field: Field
        :Column: Database column
        :Options: Options

    -   :Field: :guilabel:`AI Training`
        :Column: :sql:`tx_dkdcontentsignals_ai_train`
        :Options: Default, Yes, No

    -   :Field: :guilabel:`Search Indexing`
        :Column: :sql:`tx_dkdcontentsignals_search`
        :Options: Default, Yes, No

    -   :Field: :guilabel:`AI Input`
        :Column: :sql:`tx_dkdcontentsignals_ai_input`
        :Options: Default, Yes, No

:guilabel:`Default` uses the value of the matching TypoScript constant.

When a page is saved, the extension checks the three fields: the DataHandler
only stores Default, Yes or No. Any other value, for example from a
manipulated request or an import, is stored as Default.

..  _configuration-permissions:

Backend permissions
===================

The three page fields are exclude fields. Administrators see them
automatically. For other backend users:

#.  Open :guilabel:`System > Backend Users` and edit the backend user group.
#.  On the :guilabel:`Access Lists` tab, enable the three fields of
    :guilabel:`Page` under :guilabel:`Allowed excludefields`.

Grant the fields only to groups that may decide about the AI usage of the
content.
