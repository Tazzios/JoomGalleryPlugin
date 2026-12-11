<?php

namespace Joomgallery\Plugin\Content\Joomgallery\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Checks the Joomla 5/6 extension structure, the manifest and the language files.
 */
final class StructureTest extends TestCase
{
    private const ROOT = __DIR__ . '/../..';
    private const LANGUAGES = ['en-GB', 'nl-NL', 'de-DE', 'fr-FR', 'it-IT', 'pl-PL', 'sv-SE', 'fa-IR'];
    private const NAMESPACE = 'Joomgallery\Plugin\Content\Joomgallery';

    private function manifest(): \SimpleXMLElement
    {
        return simplexml_load_file(self::ROOT . '/joomgallery.xml');
    }

    private function ini(string $tag, string $file): array
    {
        $strings = parse_ini_file(self::ROOT . '/language/' . $tag . '/plg_content_joomgallery.' . $file, false, INI_SCANNER_RAW);
        $this->assertNotFalse($strings);

        return $strings;
    }

    public function testManifestUsesNamespaceAndServiceProvider(): void
    {
        $manifest = $this->manifest();

        $this->assertSame('plugin', (string) $manifest['type']);
        $this->assertSame('content', (string) $manifest['group']);
        $this->assertSame('upgrade', (string) $manifest['method']);
        $this->assertSame(self::NAMESPACE, (string) $manifest->namespace);
        $this->assertSame('src', (string) $manifest->namespace['path']);
        $this->assertSame('services', (string) $manifest->files->xpath('folder[@plugin="joomgallery"]')[0]);
        $this->assertSame([], $manifest->files->xpath('filename[@plugin]'), 'no legacy entry file');
        $this->assertFileDoesNotExist(self::ROOT . '/joomgallery.php');

        $provider = file_get_contents(self::ROOT . '/services/provider.php');
        $this->assertStringContainsString('use ' . self::NAMESPACE . '\Extension\JoomGalleryPlugin;', $provider);
        $this->assertFileExists(self::ROOT . '/src/Extension/JoomGalleryPlugin.php');
    }

    public function testManifestUsesLanguageKeys(): void
    {
        $manifest = $this->manifest();

        $this->assertSame('PLG_CONTENT_JOOMGALLERY', (string) $manifest->name, 'the name is a language key, not a fixed text');
        $this->assertSame('PLG_CONTENT_JOOMGALLERY_DESC', (string) $manifest->description);

        foreach (['en-GB' => 'Content - ', 'nl-NL' => 'Content - ', 'de-DE' => 'Inhalt - ', 'fr-FR' => 'Contenu - ', 'it-IT' => 'Contenuto - ', 'pl-PL' => 'Zawartość - ', 'sv-SE' => 'Innehåll - ', 'fa-IR' => 'محتوا - '] as $tag => $prefix) {
            $sys = $this->ini($tag, 'sys.ini');
            $this->assertArrayHasKey('PLG_CONTENT_JOOMGALLERY', $sys);
            $this->assertArrayHasKey('PLG_CONTENT_JOOMGALLERY_DESC', $sys);
            $this->assertStringStartsWith($prefix, $sys['PLG_CONTENT_JOOMGALLERY'], 'named like the other content plugins');
        }
    }

    public function testEveryLanguageFileInTheManifestExists(): void
    {
        $files = array_map('strval', $this->manifest()->xpath('languages/language'));
        $this->assertCount(2 * \count(self::LANGUAGES), $files);

        foreach ($files as $file) {
            $this->assertFileExists(self::ROOT . '/' . $file);
        }
    }

    public function testEveryLanguageKeyExistsInAllLanguages(): void
    {
        $code = file_get_contents(self::ROOT . '/joomgallery.xml');

        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT . '/src', \FilesystemIterator::SKIP_DOTS)) as $file) {
            $code .= file_get_contents($file->getPathname());
        }

        preg_match_all('/\bPLG_(?:JGAL|JGALLERY)_[A-Z0-9_]+/', $code, $keys);
        $this->assertNotEmpty($keys[0]);

        $english = $this->ini('en-GB', 'ini');

        foreach (array_unique($keys[0]) as $key) {
            $this->assertArrayHasKey($key, $english, $key . ' is missing in en-GB');
        }

        foreach (array_diff(self::LANGUAGES, ['en-GB']) as $tag) {
            $this->assertSame(array_keys($english), array_keys($this->ini($tag, 'ini')), $tag . ' has the same keys as en-GB');
            $this->assertSame(array_keys($this->ini('en-GB', 'sys.ini')), array_keys($this->ini($tag, 'sys.ini')));
        }
    }

    public function testNoOldOrDeprecatedApi(): void
    {
        $code = '';

        foreach (['src', 'services'] as $dir) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT . '/' . $dir, \FilesystemIterator::SKIP_DOTS)) as $file) {
                if ($file->getExtension() === 'php') {
                    $code .= file_get_contents($file->getPathname());
                }
            }
        }

        // getQuery(true) is only allowed as the fallback for Joomla before 5.2
        $code = str_replace('$db->createQuery() : $db->getQuery(true)', '', $code);

        $old = [
            'J3 class names'  => '/\bJ(Factory|Plugin|PluginHelper|Text|Uri|Session|Object|Registry)\b/',
            'CMSObject'       => '/\bCMSObject\b/',
            'Factory::getDbo' => '/getDbo\(/',
            'getQuery(true)'  => '/getQuery\(\s*true\s*\)/',
        ];

        foreach ($old as $name => $pattern) {
            $this->assertDoesNotMatchRegularExpression($pattern, $code, $name . ' is old or deprecated');
        }
    }

    public function testUpdateServerAndChangelogPointToMain(): void
    {
        $manifest = file_get_contents(self::ROOT . '/joomgallery.xml');

        $this->assertStringContainsString('/main/changelog.xml', $manifest);
        $this->assertStringContainsString('/main/updates.xml', $manifest);
    }
}
