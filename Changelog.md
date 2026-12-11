V1.3.0 December 2026  
New: Translations: German, French, Italian, Polish, Swedish and Persian  
New: Category tag option type (thumbnail, detail, original or an own image type of JoomGallery)  
Changed: Own image types of JoomGallery also work in the image tag; an unknown type gives detail  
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
