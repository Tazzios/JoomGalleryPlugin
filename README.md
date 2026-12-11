# JoomGalleryPlugin

Content plugin for [JoomGallery](https://www.joomgalleryfriends.net/) 4 (Joomla 5 and 6). It replaces tags in articles and other content with a single image or a gallery of a category.

This plugin is a reimplementation of [JoomPlu](https://github.com/JoomGalleryfriends/JoomPlu) for Joomla 4 and later. It is based on [mastervanleeuwen/JoomGalleryPlugin](https://github.com/mastervanleeuwen/JoomGalleryPlugin).

## Usage

```
{joomgallery:1 type=thumbnail}
{joomgallerycat:1 limit=12}
```

The first tag shows one image, the second a gallery of a category. The number after the colon is the id of the image or the category.

Options are written after the id. Separate them with spaces or with the pipe symbol `|`; both work and can be mixed:

```
{joomgallery:1 type=thumbnail align=right}
{joomgallery:1 type=thumbnail|align=right|caption}
```

### Image options

| Option | Values | Description |
|---|---|---|
| `type` | `thumbnail`, `detail`, `original` or your own image type | Image size. `thumb`, `orig`, `img` and `image` are accepted too (`image` and `img` mean the detail size, which is what the JoomBu button inserts). Default: `detail`. |
| `align` | `left`, `right`, `center` | Alignment of the image. |
| `float` | `0`, `1` | With `1` (default) the text flows around the image (only with `left` and `right`). |
| `linked` | `0`, `1` | With `1` (default) the image links to the JoomGallery image page. `nolink` does the same as `linked=0`. |
| `width`, `height` | | Size of the image on the page. A number is pixels; `px`, `%`, `em`, `rem`, `vw` and `vh` also work (`width=300`, `width=50%`). With both, the image is cropped to fit (`object-fit: cover`). `type` still decides which file is loaded, so use `type=detail` or `original` for large sizes. |
| `caption` | no value | Shows the title of the image below it. |

### Category options

Give one or more category ids, separated by commas: `{joomgallerycat:3}` or `{joomgallerycat:3,5,7}`. With several categories the images are shown together in one gallery, so `sort`, `top` and `limit` work across all of them. The settings (columns, layout, lightbox) come from the first category.

Subcategories are **not** included by default: only the images that are directly in the given category are shown. Add `subcats=1` to include the images of all subcategories, at any depth.

**Selection** (which images, in which order):

| Option | Description |
|---|---|
| `subcats` | `1` also shows the images of all subcategories. |
| `sort` | Order of the images: `ordering` (order in JoomGallery), `title` (natural, so img2 comes before img10), `date` (image date), `created`, `id`, `hits`, `downloads` or `random`. Without `sort` the order of JoomGallery is kept. |
| `dir` | `asc` (default) or `desc`. Use with `sort`. |
| `top` | Only use the first X images of the sorted list. |
| `shuffle` | `1` shuffles the images that are left after `top`. |

**Display** (how the selection is shown, always applied last):

| Option | Description |
|---|---|
| `limit` | Maximum number of images to show (Y). Without `limit` the number of the JoomGallery setting "number of images" is shown (all images when pagination is on). |
| `columns` | Number of columns. |
| `type` | Image type of the images in the grid: `thumbnail`, `detail`, `original` (also `thumb`, `orig`, `image`) or one of your own image types from JoomGallery, by name or alias. Default: the JoomGallery setting of the category. |

The selection is made first (`subcats`, `sort` and `dir`, `top`, `shuffle`); `limit` and `columns` only affect the display afterwards.

Examples:

- `{joomgallerycat:3 sort=date dir=desc limit=6}` shows the six newest images.
- `{joomgallerycat:3 sort=hits dir=desc top=20 shuffle=1 limit=6}` shows six random images from the 20 most viewed.

The defaults come from the JoomGallery settings of the category.

### Old JoomPlu tags

Enable "Accept legacy tags" in the plugin parameters to also replace the tags of the old plugin (`{joomplu:1}`, `{joomplucat:1}` and `joomplulink:` links). This only works when the image and category ids are the same as in JoomGallery 3.

## Development

```
node --test tests/js     # tests of the release script
node tools/release.js build   # builds dist/plg_content_joomgallery_<version>.zip
```

See `Changelog.md` for the changes. PHP checks run in GitHub Actions (`.github/workflows/tests.yml`).

## License

GNU General Public License version 3 or later.

## Languages

English, Dutch, German, French, Italian, Polish, Swedish and Persian (en-GB, nl-NL, de-DE, fr-FR, it-IT, pl-PL, sv-SE, fa-IR).
