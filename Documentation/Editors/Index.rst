..  include:: /Includes.rst.txt

..  _editors:

===========
For editors
===========

The site-wide signals are set by your administrator. For a single page, you
can override them in the page properties.

..  note::
    If you do not see the fields described here, your backend user group
    does not have access to them. Ask your administrator, see
    :ref:`configuration-permissions`.

..  _editors-opt-out:

Exclude a page from AI training
===============================

#.  Open the :guilabel:`Page` module and select the page.
#.  Open the page properties and go to the :guilabel:`Metadata` tab.
#.  In the palette :guilabel:`Content Signals (contentsignals.org)`, set
    :guilabel:`AI Training` to :guilabel:`No`.
#.  Save the page.

The page now renders:

..  code-block:: html

    <meta name="content-signal" content="ai-train=no, search=yes, ai-input=yes">

The other signals still use the site-wide defaults.

..  _editors-options:

Options
=======

:guilabel:`Default`
    Uses the site-wide value. Choose this unless the page needs a different
    signal.

:guilabel:`Yes`
    Allows the use, even if the site-wide value is No.

:guilabel:`No`
    Does not allow the use, even if the site-wide value is Yes.

The setting applies to this page only. Subpages keep their own settings.
