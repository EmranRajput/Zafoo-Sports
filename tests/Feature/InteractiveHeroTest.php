<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class InteractiveHeroTest extends TestCase
{
    private function homepage(): DOMXPath
    {
        $html = $this->withoutVite()->get('/')->assertOk()->getContent();
        $this->assertDoesNotMatchRegularExpression('~data:[^,\s]+;base64,[A-Za-z0-9+/]{1024}~i', $html);

        $document = new DOMDocument;
        $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }

    public function test_homepage_exposes_metadata_and_navigation_without_javascript(): void
    {
        $page = $this->homepage();

        $this->assertStringContainsString('Zafoo Sports', $page->evaluate('normalize-space(//title)'));
        $this->assertNotEmpty($page->evaluate('normalize-space(//meta[@name="description"]/@content)'));
        $this->assertSame(url('/'), rtrim($page->evaluate('string(//link[@rel="canonical"]/@href)'), '/'));
        $this->assertCount(1, $page->query('//h1'));
        $this->assertSame('Custom Sportswear', $page->evaluate('normalize-space(//h1/span[1])'));
        $this->assertSame('Manufacturer', $page->evaluate('normalize-space(//h1/span[2])'));
        $this->assertSame('Sialkot, Pakistan', $page->evaluate('normalize-space(//main//p[@class="eyebrow"])'));
        $this->assertCount(3, $page->query('//main//ol/li'));
        $this->assertCount(2, $page->query('//main//button[@data-action="quote"]'));
        $this->assertCount(1, $page->query('//main//button[@data-action="process"]'));
        $this->assertCount(0, $page->query('//*[@data-action="design" or @data-action="view" or @data-shade]'));
        $this->assertCount(0, $page->query('//*[contains(@class, "inspect-kit") or starts-with(@id, "tint")]'));
        $this->assertCount(1, $page->query('//*[@id="turnKit"]'));
        $this->assertCount(1, $page->query('//nav/button[@data-action="reel" and normalize-space(.)="Our Work"]'));
        $this->assertCount(1, $page->query('//nav//a[normalize-space(.)="Home" and @href and @*[name()="wire:navigate"]]'));
        $this->assertCount(1, $page->query('//script[contains(@src, "/livewire") and contains(@src, ".js")]'));
    }

    public function test_homepage_includes_the_complete_opening_kit_and_five_named_choices(): void
    {
        $page = $this->homepage();
        $kit = '//*[@id="product"]//*[contains(@class, "kit") and @data-fit="football"]';
        $this->assertCount(1, $page->query($kit.'//*[contains(@class, "upper")]'));
        $this->assertCount(1, $page->query($kit.'//*[contains(@class, "lower")]'));
        $this->assertCount(2, $page->query($kit.'//img[@width and @height and @fetchpriority="high" and normalize-space(@alt)]'));

        $choices = $page->query('//*[@id="thumbnails"]//button');
        $this->assertCount(5, $choices);
        $this->assertCount(1, $page->query('//*[@id="thumbnails"]//button[@aria-pressed="true" and @data-product="0"]'));
        $names = ['JR Cubs Football Kit', 'Aztecs Basketball Kit', 'FBU Warmup Set', 'Steinbeck Varsity Set', 'Venom Football Kit'];
        $categories = ['Football', 'Basketball', 'Hoodies', 'Jackets', 'Venom'];
        foreach ($names as $index => $name) {
            $this->assertStringContainsString($name, $choices->item($index)->getAttribute('aria-label'));
            $this->assertSame($categories[$index], $page->evaluate('normalize-space(.//span[@class="category"])', $choices->item($index)));
        }
    }

    public function test_hero_has_initial_product_lighting_without_a_background_number(): void
    {
        $page = $this->homepage();
        $kits = config('teamwear');
        foreach ($kits as $kit) {
            $this->assertMatchesRegularExpression('/^#[0-9a-f]{6}$/i', $kit['light']);
        }

        $style = $page->evaluate('string(//main/div[contains(@class, "mainstage")]/@style)');
        $this->assertStringContainsString('--kit-light: '.$kits[0]['light'], $style);
        $this->assertCount(0, $page->query('//main//*[contains(@class, "jersey-number")]'));
        $this->assertCount(1, $page->query('//*[@id="product"]//img[contains(@alt, "number 24")]'));
    }

    public function test_refresh_preserves_the_hero_and_unknown_paths_still_return_404(): void
    {
        $this->withoutVite();
        $this->get('/')->assertOk()->assertSeeText('Custom Sportswear');
        $this->get('/')->assertOk()->assertSeeText('Custom Sportswear');
        $this->get('/missing-teamwear-page')->assertNotFound();
    }
}
