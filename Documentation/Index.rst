..  include:: /Includes.rst.txt

..  _start:

===============
Content Signals
===============

:Extension key:
    dkd_content_signals

:Package name:
    dkd/content-signals

:Version:
    |release|

:Language:
    en

:Author:
    dkd Internet Service GmbH

:License:
    This document is published under the
    `Creative Commons BY 4.0 <https://creativecommons.org/licenses/by/4.0/>`__
    license.

:Rendered:
    |today|

----

Tell crawlers, search engines and AI agents how they may use your content.
The extension renders a `content signal <https://contentsignals.org/>`__
into every page, configurable for the whole site and per page. Together with
b13/ai-bots-love-markdown, the signal also reaches bots that only read the
Markdown version of a page.

----

..  card-grid::
    :columns: 1
    :columns-md: 2
    :gap: 4
    :class: pb-4
    :card-height: 100

    ..  card:: :ref:`Introduction <introduction>`

        What content signals are and what the extension renders.

    ..  card:: :ref:`Installation <installation>`

        Install the extension with Composer or from the TER.

    ..  card:: :ref:`Configuration <configuration>`

        Site-wide defaults, page fields and backend permissions.

    ..  card:: :ref:`For editors <editors>`

        Change the signals of a single page.

    ..  card:: :ref:`Markdown for AI bots <markdown>`

        Pass the signal on to b13/ai-bots-love-markdown.

    ..  card:: :ref:`Upgrade <upgrade>`

        Update from version 1.x to 2.0.

..  toctree::
    :maxdepth: 2
    :titlesonly:
    :hidden:

    Introduction/Index
    Installation/Index
    Configuration/Index
    Editors/Index
    Markdown/Index
    Upgrade/Index
    Developer/Index
