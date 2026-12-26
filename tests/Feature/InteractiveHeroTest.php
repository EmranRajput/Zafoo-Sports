<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class InteractiveHeroTest extends TestCase
{
    private function homepage(): DOMXPath
    {
        return $this->page('/');
    }

    private function page(string $url): DOMXPath
    {
        $html = $this->withoutVite()->get($url)->assertOk()->getContent();
        $this->assertDoesNotMatchRegularExpression('~data:[^,\s]+;base64,[A-Za-z0-9+/]{1024}~i', $html);

        $document = new DOMDocument;
        $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }

    public function test_custom_services_has_a_shared_navbar_and_empty_main(): void
    {
        $home = $this->homepage();
        $services = $this->page('/custom-services');
        foreach ([$home, $services] as $page) {
            $this->assertCount(1, $page->query('//nav[@id="navigation"]/a[@href="'.route('custom-services').'" and @*[name()="wire:navigate"]]'));
            $this->assertCount(1, $page->query('//nav[@id="navigation"]/a[@aria-current="page"]'));
        }
        $this->assertSame('Home', $home->evaluate('normalize-space(//nav/a[@aria-current="page"])'));
        $this->assertSame('Custom Services', $services->evaluate('normalize-space(//nav/a[@aria-current="page"])'));
        $this->assertSame('Custom Services | Zafoo Sports', $services->evaluate('string(//title)'));
        $this->assertSame(route('custom-services'), $services->evaluate('string(//link[@rel="canonical"]/@href)'));
        $this->assertCount(1, $services->query('//main[not(*) and not(normalize-space())]'));
        foreach ($services->query('//header//a[contains(@href, "#")]') as $link) {
            $id = parse_url($link->getAttribute('href'), PHP_URL_FRAGMENT);
            $this->assertCount(1, $home->query("//*[@id='$id']"), "Missing home destination #$id");
        }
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
        $this->assertCount(3, $page->query('//*[@id="home"]//ol/li'));
        $this->assertCount(2, $page->query('//main//*[@id="home"]//button[@data-action="quote"]'));
        $this->assertCount(1, $page->query('//main//button[@data-action="process"]'));
        $this->assertCount(0, $page->query('//*[@data-action="design" or @data-action="view" or @data-shade]'));
        $this->assertCount(0, $page->query('//*[contains(@class, "inspect-kit") or starts-with(@id, "tint")]'));
        $this->assertCount(1, $page->query('//*[@id="turnKit"]'));
        $this->assertCount(1, $page->query('//nav/button[@data-action="reel" and normalize-space(.)="Our Work"]'));
        $this->assertCount(1, $page->query('//nav//a[normalize-space(.)="Home" and @href and @*[name()="wire:navigate"]]'));
        $this->assertCount(1, $page->query('//script[contains(@src, "/livewire") and contains(@src, ".js")]'));
    }

    public function test_manufacturing_section_follows_the_hero_and_is_readable_without_javascript(): void
    {
        $page = $this->homepage();
        $section = $page->query('//main/section[@id="home"]/following-sibling::*[1][@id="manufacturing"]')->item(0);
        $this->assertNotNull($section);
        $this->assertSame('Custom Team Uniforms & Warmups Made in Sialkot, Pakistan', $page->evaluate('normalize-space(.//p)', $section));
        $this->assertSame('Your Colors On Every Kit', $page->evaluate('normalize-space(.//h2)', $section));

        $benefits = $page->query('.//ul/li', $section);
        $this->assertCount(4, $benefits);
        foreach (['Football Uniforms', 'Basketball Uniforms', 'Hoodies & Joggers', 'Varsity Jackets'] as $index => $label) {
            $this->assertSame($label, trim($benefits->item($index)->textContent));
        }

        $this->assertSame('Get a Quote', $page->evaluate('normalize-space(.//button[@data-action="quote"])', $section));
        $this->assertSame('Factory Visit', $page->evaluate('normalize-space(.//button[@data-action="visit"])', $section));
    }

    public function test_portfolio_follows_manufacturing_and_lists_the_kits_in_viewer_order(): void
    {
        $page = $this->homepage();
        $portfolio = $page->query('//main/section[@id="manufacturing"]/following-sibling::*[1][@id="portfolio"]')->item(0);
        $this->assertNotNull($portfolio);
        $this->assertSame('Our Portfolio', $page->evaluate('normalize-space(.//h2)', $portfolio));
        $this->assertSame('Premium sportswear products manufactured for international brands.', $page->evaluate('normalize-space(.//p)', $portfolio));
        $this->assertCount(1, $page->query('.//button[@data-action="reel"]', $portfolio));

        $cards = $page->query('.//button[@data-product and @aria-controls="product"]', $portfolio);
        $this->assertCount(count(config('teamwear')), $cards);
        foreach (config('teamwear') as $index => $kit) {
            $card = $cards->item($index);
            $this->assertSame((string) $index, $card->getAttribute('data-product'));
            $this->assertSame($kit['name'], $page->evaluate('normalize-space(.)', $card));
            $this->assertSame($kit['fit'], $page->evaluate('string(.//*[@data-fit]/@data-fit)', $card));
        }
    }

    public function test_production_cards_keep_their_labels_and_defer_silent_video_downloads(): void
    {
        $page = $this->homepage();
        $clips = $page->query('//main//ol/li/video');
        $steps = ['cutting' => 'Cutting', 'stitching' => 'Stitching', 'quality-check' => 'Quality Check'];

        $this->assertCount(count($steps), $clips);
        foreach ($steps as $clip => $label) {
            $video = $page->query("//main//ol/li/video[@data-clip='$clip' and @muted and @playsinline and @aria-hidden='true']")->item(0);
            $this->assertNotNull($video);
            $this->assertSame($label, $page->evaluate('normalize-space(../span)', $video));
            $this->assertSame('none', $video->getAttribute('preload'));
            $this->assertCount(0, $page->query('@src | source | @autoplay', $video));
            $this->assertFileExists(resource_path("hero/videos/$clip.mp4"));
        }
    }

    public function test_ordering_information_and_quote_form_are_available_after_the_portfolio(): void
    {
        $page = $this->homepage();
        $sections = $page->query('//main/section[@id="portfolio"]/following-sibling::section');
        $this->assertCount(6, $sections);
        foreach (['how-it-works', 'why-zafoo', 'facility', 'faq', 'request-quote', 'design-gallery'] as $index => $id) {
            $section = $sections->item($index);
            $this->assertSame($id, $section->getAttribute('id'));
            $this->assertSame($section->getAttribute('aria-labelledby'), $page->evaluate('string(.//h2/@id)', $section));
        }

        $this->assertCount(4, $page->query('//*[@id="how-it-works"]//ol/li'));
        $this->assertCount(1, $page->query('//*[@id="how-it-works"]//a[@href="#request-quote"]'));
        $this->assertCount(3, $page->query('//*[@id="facility"]//input[@type="radio"]'));
        $this->assertCount(1, $page->query('//*[@id="facility"]//input[@checked]'));
        $this->assertCount(6, $page->query('//*[@id="faq"]//details/summary'));
        $this->assertCount(1, $page->query('//*[@id="request-quote"]//form/button[@type="submit"]'));
        $this->assertCount(1, $page->query('//footer//a[@href="#request-quote"]'));
        foreach ($page->query('//a[starts-with(@href, "#")]') as $link) {
            $target = substr($link->getAttribute('href'), 1);
            $this->assertCount(1, $page->query("//*[@id='$target']"), "Expected one target for #$target");
        }
    }

    public function test_design_gallery_precedes_the_footer_and_defers_its_sample_images(): void
    {
        $page = $this->homepage();
        $gallery = $page->query('//footer/preceding-sibling::*[1][self::main]/*[last()][@id="design-gallery"]')->item(0);
        $this->assertNotNull($gallery);
        $this->assertSame('Make It Yours', $page->evaluate('normalize-space(.//h2)', $gallery));
        $this->assertStringContainsString('sample designs', $page->evaluate('normalize-space(.//p[@class="design-summary"])', $gallery));
        $this->assertCount(2, $page->query('.//div[@class="design-row"]', $gallery));
        $this->assertCount(0, $page->query('//*[@id="exhibitions"] | //img[contains(@src, "/media/exhibitions/")]'));

        $photos = $page->query('.//figure[normalize-space(figcaption)]/img[@srcset and @width and @height]', $gallery);
        $this->assertCount(12, $photos);
        foreach ($photos as $photo) {
            $this->assertNotEmpty($photo->getAttribute('alt'));
            $this->assertSame('lazy', $photo->getAttribute('loading'));
            $file = public_path('media/design-gallery/'.basename($photo->getAttribute('src')));
            $this->assertFileExists($file);
            $this->assertFileExists(str_replace('.webp', '-sm.webp', $file));
        }
    }

    public function test_why_brands_choose_us_includes_local_media_and_a_quote_link(): void
    {
        $page = $this->homepage();
        $section = $page->query('//section[@id="why-zafoo"]')->item(0);
        $this->assertNotNull($section);
        $this->assertSame('Why Brands Choose Us', $page->evaluate('normalize-space(.//h2)', $section));
        $this->assertCount(3, $page->query('.//mark', $section));
        $this->assertCount(1, $page->query('.//video[@controls and @playsinline and @preload="none" and not(@autoplay)]', $section));
        $this->assertSame(asset('media/zafoo-teamwear.mp4'), $page->evaluate('string(.//video/@src)', $section));
        $this->assertCount(6, $page->query('.//ul/li/img[@loading="lazy" and @width and @height]', $section));
        $this->assertCount(5, $page->query('.//ol/li', $section));
        $this->assertSame('Get a Quote', $page->evaluate('normalize-space(.//a[@href="#request-quote"])', $section));

        $facts = $page->query('.//dl/div', $section);
        $this->assertCount(4, $facts);
        foreach (['50 PCS', '15 Years', '3-Step', '24/7'] as $index => $label) {
            $this->assertSame($label, $page->evaluate('normalize-space(dt)', $facts->item($index)));
            $this->assertNotEmpty($page->evaluate('normalize-space(dd)', $facts->item($index)));
        }
        $this->assertStringContainsString('50 pieces per style or design', $page->evaluate('normalize-space(//*[@id="faq"])'));

        foreach (['production-gallery.webp', 'zafoo-teamwear-poster.webp', 'zafoo-teamwear.mp4'] as $file) {
            $this->assertFileExists(public_path('media/'.$file));
        }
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

        $style = $page->evaluate('string(//*[@id="home"]/div[contains(@class, "mainstage")]/@style)');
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
