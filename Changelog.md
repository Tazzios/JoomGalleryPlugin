Unreleased  
Fixed: Removed an unused getChildren() call that made JoomGallery read the article id and fail with "Configuration Set not properly loaded"  
Fixed: Category tags in articles gave "Configuration Set not properly loaded" because JoomGallery took the article id as its own; the request id is hidden while tags are rendered  
New: German translation (de-DE)  
New: Category tag option type (thumbnail, detail, original)  
New: Image tag options width and height  
Fixed: Image titles are escaped in the alt text  
New: Several categories in one tag, {joomgallerycat:3,5,7}  
New: Option subcats=1 includes the images of all subcategories  
Fixed: sort, top and limit now work on all images of the category, not only on the first page that JoomGallery loads  
New: Category tag options sort (ordering, title, date, created, id, hits, downloads, random) and dir (asc, desc)  
New: Category tag options top (first X of the sorted list) and shuffle, limit shows Y of them  

V1.2.0 December 2026  
Changed: Code style fixed with php-cs-fixer; language strings for the settings moved to the .ini file  
New: PHPUnit tests for tags, options, manifest and language files; release and offer-update workflows  
Changed: Plugin name and language files follow Joomla naming (Content - JoomGallery, plg_content_joomgallery); Dutch translation added  
Fixed: Several options separated by spaces now work (before, only a single option or pipes did); type=image is the detail size  
Fixed: Typos (Exeption, JText, cache_id) that broke error handling and the page id after a category tag  
New: Release script, tests and CI (ported from JoomBu)  
Changed: Own namespace Joomgallery\Plugin\Content\Joomgallery  

V1.1 2024  
Base: mastervanleeuwen/JoomGalleryPlugin  
