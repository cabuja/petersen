/**
 * @license Copyright (c) 2003-2015, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see LICENSE.md or http://ckeditor.com/license
 */

CKEDITOR.editorConfig = function( config ) {
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
	config.filebrowserBrowseUrl = '/siafa/gestion/kcfinder/browse.php';
    config.filebrowserImageBrowseUrl = '/siafa/gestion/kcfinder/browse.php?type=images';
    config.filebrowserFlashBrowseUrl = '/siafa/gestion/kcfinder/browse.php?type=flash';
    config.filebrowserUploadUrl = '/siafa/gestion/kcfinder/upload.php?type=files';
    config.filebrowserImageUploadUrl = '/siafa/gestion/kcfinder/upload.php?type=images';
    config.filebrowserFlashUploadUrl = '/siafa/gestion/kcfinder/upload.php?type=flash';
};
