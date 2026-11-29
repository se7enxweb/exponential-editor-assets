<?php
/**
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license MIT (the libraries) and CC-BY-4.0 (the codicon icons); see THIRD_PARTY_LICENSES.txt
 * @package exponential_editor_assets
 */

class exponential_editor_assetsInfo
{
    public static function info()
    {
        return array(
            'Name'      => '<a href="https://github.com/se7enxweb/exponential-editor-assets">Exponential editor assets: the browser libraries of Exponential Code</a>',
            'Version'   => "0.0.0.1",
            'Copyright' => 'Copyright &copy; 1998 - 2026 Exponential Foundation and 7x; the libraries: their authors',
            'License'   => "MIT License (the libraries), CC-BY-4.0 (the codicon icons)",
            'Info_url'  => 'https://github.com/se7enxweb/exponential-editor-assets',
            'Includes the following third-party software' => array(
                'Name' => 'Monaco Editor', 'Version' => '0.57.0', 'Copyright' => 'Copyright (c) 2016 - present Microsoft Corporation', 'License' => 'MIT License' ),
            'Includes the following third-party software (2)' => array(
                'Name' => 'codicons', 'Version' => '0.0.36', 'Copyright' => 'Copyright (c) Microsoft Corporation', 'License' => 'CC-BY-4.0 (icons), MIT License (code)' )
        );
    }
}
