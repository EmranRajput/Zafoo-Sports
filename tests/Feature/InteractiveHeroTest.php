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

    public function test_custom_services_has_a_shared_navbar_and_working_page_destinations(): void
    {
        $home = $this->homepage();
        $services = $this->page('/custom-services');
        foreach ([$home, $services] as $page) {
            $this->assertCount(1, $page->query('//nav[@id="navigation"]/a[@href="'.route('custom-services').'" and @*[name()="wire:navigate.hover"]]'));
            $this->assertCount(1, $page->query('//nav[@id="navigation"]/a[@aria-current="page"]'));
        }
        $this->assertSame('Home', $home->evaluate('normalize-space(//nav/a[@aria-current="page"])'));
        $this->assertSame('Custom Services', $services->evaluate('normalize-space(//nav/a[@aria-current="page"])'));
        $this->assertSame('Custom Services | Zafoo Sports', $services->evaluate('string(//title)'));
        $this->assertSame(route('custom-services'), $services->evaluate('string(//link[@rel="canonical"]/@href)'));
        $this->assertNotEmpty($services->evaluate('string(//meta[@name="description"]/@content)'));
        $this->assertCount(0, $services->query('//meta[@name="robots" and contains(@content,"noindex")]'));
        $this->assertCount(1, $services->query('//main//h1'));
        foreach ($services->query('//a[contains(@href, "#")]') as $link) {
            $id = parse_url($link->getAttribute('href'), PHP_URL_FRAGMENT);
            $page = str_starts_with($link->getAttribute('href'), '#') ? $services : $home;
            $this->assertCount(1, $page->query("//*[@id='$id']"), "Missing destination #$id");
        }
    }

    public function test_sitemap_includes_the_public_pages_and_all_product_categories(): void
    {
        $sitemap = $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.route('home').'</loc>', false)
            ->assertSee('<loc>'.route('products.index').'</loc>', false)
            ->assertSee('<loc>'.route('custom-services').'</loc>', false);
        foreach (array_keys(config('products')) as $slug) {
            $sitemap->assertSee('<loc>'.route('products.show', $slug).'</loc>', false);
        }
    }

    public function test_products_link_and_catalog_are_available_without_javascript(): void
    {
        $catalog = $this->page('/products');
        foreach ([$this->homepage(), $this->page('/custom-services'), $catalog] as $page) {
            $this->assertCount(1, $page->query('//nav[@id="navigation"]//a[@href="'.route('products.index').'" and @*[name()="wire:navigate.hover"]]'));
            $this->assertCount(1, $page->query('//button[@id="catalogTrigger" and @aria-controls="catalog"]'));
        }
        $this->assertSame('Products', $catalog->evaluate('normalize-space(//nav[@id="navigation"]//a[@aria-current="page"])'));
        $this->assertSame('Apparel We Manufacture', $catalog->evaluate('normalize-space(//main//h1)'));
        $this->assertSame(route('products.index'), $catalog->evaluate('string(//link[@rel="canonical"]/@href)'));
        $cards = $catalog->query('//ul[@class="product-grid"]/li/a');
        $this->assertCount(10, $cards);
        $this->assertCount(4, $catalog->query('//*[@id="markets"]//li'));
        foreach (array_values(config('products')) as $i => $product) {
            $card = $cards->item($i);
            $slug = basename($card->getAttribute('href'));
            $this->assertSame(route('products.show', $slug), $card->getAttribute('href'));
            $this->assertSame($product['title'], trim($card->textContent));
            $this->assertSame($product['alt'], $catalog->evaluate('string(img/@alt)', $card));
            $this->assertStringContainsString("$slug-sm.webp 360w", $catalog->evaluate('string(img/@srcset)', $card));
            $this->assertFileExists(public_path("media/products/$slug.webp"));
            $this->assertFileExists(public_path("media/products/$slug-sm.webp"));
        }
    }

    public function test_product_pages_have_specific_content_and_a_matching_quote_selection(): void
    {
        config(['services.whatsapp.number' => '+1 202 555 0142']);
        foreach (config('products') as $slug => $product) {
            $url = route('products.show', $slug);
            $page = $this->page($url);
            $this->assertSame($url, $page->evaluate('string(//link[@rel="canonical"]/@href)'));
            $this->assertSame($product['description'], $page->evaluate('string(//meta[@name="description"]/@content)'));
            $this->assertSame($product['heading'], $page->evaluate('normalize-space(//h1/mark)'));
            $this->assertSame($product['title'], $page->evaluate('normalize-space(//select[@id="service-choice"]/option[@selected])'));
            $this->assertCount(1, $page->query('//form[@action="https://wa.me/12025550142"]'));
            $this->assertCount(4, $page->query('//main//dl/dd[normalize-space()]'));
            $schema = json_decode($page->evaluate('string(//script[@type="application/ld+json"])'), true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame($url, $schema['@graph'][0]['url']);
            $this->assertSame('BreadcrumbList', $schema['@graph'][1]['@type']);
        }
        $this->get('/products/nonexistent-category')->assertNotFound();
    }

    public function test_seven_custom_services_have_readable_details_responsive_images_and_inquiry_links(): void
    {
        $page = $this->page('/custom-services');
        $this->assertCount(7, $page->query('//main//article'));
        foreach (['design', 'sizing', 'labels', 'print', 'embroidery', 'sewing', 'shipping'] as $slug) {
            $service = $page->query("//main//article[@id='$slug']")->item(0);
            $this->assertNotNull($service);
            $this->assertSame($page->evaluate("normalize-space(//main//nav/a[@href='#$slug'])"), $page->evaluate('normalize-space(.//h2)', $service));
            $this->assertCount(5, $page->query('.//li[normalize-space()]', $service));
            $this->assertCount(1, $page->query('.//a[@href="#request-quote"]', $service));
            $photo = $page->query('.//img[@width="1200" and @height="756" and @srcset and @sizes and normalize-space(@alt)]', $service)->item(0);
            $this->assertNotNull($photo);
            $this->assertSame(asset("media/services/$slug.webp"), $photo->getAttribute('src'));
            $this->assertStringContainsString("$slug-sm.webp 600w", $photo->getAttribute('srcset'));
            $this->assertStringContainsString("$slug-md.webp 800w", $photo->getAttribute('srcset'));
            $this->assertSame(800, getimagesize(public_path("media/services/$slug-md.webp"))[0]);
            $this->assertFileExists(public_path("media/services/$slug.webp"));
            $this->assertFileExists(public_path("media/services/$slug-sm.webp"));
        }
        $this->assertCount(6, $page->query('//article//img[@loading="lazy"]'));
    }

    public function test_custom_service_inquiries_use_the_public_number_or_fall_back_to_the_quote_page(): void
    {
        config(['services.whatsapp.number' => '+1 (202) 555-0142']);
        $page = $this->page('/custom-services');
        $form = $page->query('//form[@action="https://wa.me/12025550142"]')->item(0);
        $this->assertNotNull($form);
        $this->assertCount(8, $page->query('.//select/option', $form));
        $this->assertCount(1, $page->query('.//*[@name]', $form));
        $this->assertCount(1, $page->query('.//input[@name="text"]', $form));
        $this->assertCount(1, $page->query('//a[@class="floating-whatsapp" and @href="https://wa.me/12025550142"]'));

        config(['services.whatsapp.number' => null]);
        $page = $this->page('/custom-services');
        $this->assertCount(0, $page->query('//form | //a[contains(@href, "wa.me")]'));
        $this->assertCount(1, $page->query('//*[@id="request-quote"]//a[@href="'.route('home').'#request-quote"]'));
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
        $this->assertCount(1, $page->query('//script[@data-navigate-once and contains(., "window.livewireScriptConfig")]'));
        $this->assertCount(0, $page->query('//script[contains(@src, "/livewire") and contains(@src, ".js")]'));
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

    public function test_markets_and_flags_appear_between_manufacturing_and_the_portfolio(): void
    {
        $page = $this->homepage();
        $markets = $page->query('//main/section[@id="manufacturing"]/following-sibling::*[1][@id="markets"]')->item(0);
        $this->assertNotNull($markets);
        $this->assertSame('We make clothing for brands in', $page->evaluate('normalize-space(.//h2)', $markets));
        $this->assertCount(1, $page->query('following-sibling::*[1][@id="portfolio"]', $markets));
        $this->assertCount(4, $page->query('.//li', $markets));
        foreach (['us' => 'USA', 'gb' => 'United Kingdom', 'au' => 'Australia', 'eu' => 'Europe'] as $code => $label) {
            $src = $page->evaluate("string(.//li[normalize-space()='$label']/img/@src)", $markets);
            $this->assertSame(asset("media/flags/$code.svg"), $src);
            $this->assertFileExists(public_path("media/flags/$code.svg"));
        }
    }

    public function test_portfolio_lists_the_kits_in_viewer_order(): void
    {
        $page = $this->homepage();
        $portfolio = $page->query('//main/section[@id="portfolio"]')->item(0);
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
        $this->assertCount(1, $page->query('//*[@id="home"]//*[@id="kitDetails" and @hidden]'));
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
        $this->assertCount(8, $sections);
        foreach (['design-gallery', 'why-zafoo', 'apparel-manufacturers', 'facility', 'why-us', 'how-it-works', 'faq', 'request-quote'] as $index => $id) {
            $section = $sections->item($index);
            $this->assertSame($id, $section->getAttribute('id'));
            $this->assertSame($section->getAttribute('aria-labelledby'), $page->evaluate('string(.//h2/@id)', $section));
        }

        $this->assertCount(4, $page->query('//*[@id="how-it-works"]//ol/li'));
        $this->assertCount(1, $page->query('//*[@id="how-it-works"]//a[@href="#request-quote"]'));
        $this->assertCount(3, $page->query('//*[@id="facility"]//input[@type="radio"]'));
        $this->assertCount(1, $page->query('//*[@id="facility"]//input[@checked]'));
        $this->assertCount(1, $page->query('//*[@id="request-quote"]//form/button[@type="submit"]'));
        $this->assertCount(1, $page->query('//footer//a[@href="#request-quote"]'));
        foreach ($page->query('//a[starts-with(@href, "#")]') as $link) {
            $target = substr($link->getAttribute('href'), 1);
            $this->assertCount(1, $page->query("//*[@id='$target']"), "Expected one target for #$target");
        }
    }

    public function test_social_strip_links_to_platform_homepages_before_the_shared_footer(): void
    {
        $networks = [
            'Instagram' => 'https://www.instagram.com/',
            'TikTok' => 'https://www.tiktok.com/',
            'LinkedIn' => 'https://www.linkedin.com/',
            'Facebook' => 'https://www.facebook.com/',
            'Twitter' => 'https://x.com/',
        ];

        foreach (['/', '/custom-services', '/products', '/products/football-uniforms', '/products/football-uniforms/jr-cubs'] as $path) {
            $page = $this->page($path);
            $strip = $page->query('//section[@id="social"]');
            $this->assertCount(1, $strip, $path);
            $section = $strip->item(0);
            $this->assertCount(1, $page->query('following-sibling::*[1][self::footer]', $section));
            $this->assertCount(1, $page->query('.//button[@aria-controls="social-track"]', $section));
            $links = $page->query('.//ul[not(@aria-hidden)]//a', $section);
            $this->assertCount(count($networks), $links);
            foreach ($links as $link) {
                $name = trim($link->textContent);
                $this->assertSame($networks[$name], $link->getAttribute('href'));
                $this->assertSame('_blank', $link->getAttribute('target'));
                $this->assertStringContainsString('noopener', $link->getAttribute('rel'));
                $this->assertCount(1, $page->query('.//*[@id="social-'.strtolower($name).'"]', $section));
            }
            $this->assertCount(5, $page->query('.//ul[@aria-hidden="true"]//a[@tabindex="-1"]', $section));
        }
    }

    public function test_faq_renders_questions_and_answers_for_each_teamwear_category(): void
    {
        config(['services.whatsapp.number' => null]);
        $page = $this->homepage();
        $faq = $page->query('//section[@id="faq"]')->item(0);
        $this->assertNotNull($faq);
        $this->assertCount(16, $page->query('.//details', $faq));
        $this->assertCount(0, $page->query('.//details[@open]', $faq));
        foreach (['Football Uniforms', 'Basketball Uniforms', 'Hoodies & Joggers', 'Varsity Jackets'] as $category) {
            $this->assertCount(1, $page->query(".//button[@aria-controls='faq-list' and normalize-space()='$category']", $faq));
            $this->assertCount(4, $page->query(".//details[@data-category='$category' and normalize-space(summary) and normalize-space(p)]", $faq));
        }
        $this->assertCount(1, $page->query('.//a[@href="#request-quote"]', $faq));
        $this->assertCount(0, $page->query('//a[contains(@href, "wa.me")]'));
    }

    public function test_faq_and_floating_chat_link_use_the_same_public_whatsapp_number(): void
    {
        config(['services.whatsapp.number' => '+1 (202) 555-0142']);
        $page = $this->homepage();
        $this->assertCount(1, $page->query('//*[@id="faq"]//a[@href="https://wa.me/12025550142" and normalize-space()="Chat on WhatsApp"]'));
        $link = $page->query('//a[@class="floating-whatsapp"]');
        $this->assertCount(1, $link);
        $this->assertSame('https://wa.me/12025550142', $link->item(0)->getAttribute('href'));
        $this->assertSame('Chat with Zafoo Sports on WhatsApp', $link->item(0)->getAttribute('aria-label'));
        $this->assertCount(1, $page->query('./svg[@aria-hidden="true"]', $link->item(0)));
    }

    public function test_apparel_section_lists_styles_and_loads_responsive_studio_photos(): void
    {
        $page = $this->homepage();
        $apparel = $page->query('//section[@id="apparel-manufacturers"]')->item(0);
        $this->assertNotNull($apparel);
        $this->assertSame('Apparel Manufacturers', $page->evaluate('normalize-space(.//h2)', $apparel));
        $this->assertCount(21, $page->query('.//ul/li', $apparel));
        $this->assertCount(1, $page->query('.//a[@href="#request-quote"]', $apparel));
        $this->assertCount(1, $page->query('.//img[@srcset and @sizes and @loading="lazy" and @width and @height and normalize-space(@alt)]', $apparel));
        foreach (['apparel-studio.webp', 'apparel-studio-sm.webp'] as $file) {
            $this->assertFileExists(public_path('media/'.$file));
        }
    }

    public function test_why_us_cards_are_readable_without_javascript_and_have_local_photos(): void
    {
        $page = $this->homepage();
        $section = $page->query('//section[@id="why-us"]')->item(0);
        $this->assertNotNull($section);
        $this->assertSame('Wondering Why Us !!', $page->evaluate('normalize-space(.//h2)', $section));
        $cards = $page->query('.//ul/li[.//h3[normalize-space()] and .//p[normalize-space()]]', $section);
        $this->assertCount(6, $cards);
        foreach ($cards as $card) {
            $image = $page->query('./img[@srcset and @loading="lazy" and @width and @height and normalize-space(@alt)]', $card)->item(0);
            $this->assertNotNull($image);
            $filename = basename($image->getAttribute('src'), '.webp');
            $this->assertFileExists(public_path("media/why-us/{$filename}.webp"));
            $this->assertFileExists(public_path("media/why-us/{$filename}-sm.webp"));
        }
    }

    public function test_football_gallery_follows_the_portfolio_and_defers_all_eleven_photos(): void
    {
        $page = $this->homepage();
        $gallery = $page->query('//*[@id="portfolio"]/following-sibling::*[1][@id="design-gallery"]')->item(0);
        $this->assertNotNull($gallery);
        $this->assertSame('Made by Zafoo Sports', $page->evaluate('normalize-space(.//h2)', $gallery));
        $this->assertStringContainsString('We made these custom football uniforms for the JR Cubs, the TC Ducks', $page->evaluate('normalize-space(.//p[@class="design-summary"])', $gallery));
        $this->assertCount(2, $page->query('.//div[@class="design-row"]', $gallery));
        foreach ($page->query('.//div[@class="design-row"]', $gallery) as $row) {
            $this->assertCount(3, $page->query('.//div[@class="design-pair"]', $row));
        }
        $this->assertCount(0, $page->query('//*[@id="exhibitions"] | //img[contains(@src, "/media/exhibitions/")]'));

        $photos = $page->query('.//figure[normalize-space(figcaption)]/img[@srcset and @width and @height]', $gallery);
        $this->assertCount(11, $photos);
        $sources = [];
        foreach ($photos as $photo) {
            $sources[] = $photo->getAttribute('src');
            $this->assertNotEmpty($photo->getAttribute('alt'));
            $this->assertSame('lazy', $photo->getAttribute('loading'));
            $file = public_path('media/design-gallery/'.basename($photo->getAttribute('src')));
            $this->assertFileExists($file);
            $small = str_replace('.webp', '-sm.webp', $file);
            $this->assertFileExists($small);
            [$width, $height] = getimagesize($file);
            $this->assertSame((string) $width, $photo->getAttribute('width'));
            $this->assertSame((string) $height, $photo->getAttribute('height'));
            $this->assertStringContainsString(getimagesize($small)[0].'w, ', $photo->getAttribute('srcset'));
        }
        $this->assertCount(11, array_unique($sources));
    }

    public function test_football_gallery_is_shown_once_before_relevant_inquiry_sections(): void
    {
        foreach (['/products' => 'markets', '/custom-services' => 'services-catalog', '/products/football-uniforms' => 'designs'] as $url => $before) {
            $page = $this->page($url);
            $galleries = $page->query('//*[@id="design-gallery"]');
            $this->assertCount(1, $galleries, $url);
            $gallery = $galleries->item(0);
            $this->assertCount(1, $page->query("preceding-sibling::*[1][@id='$before' or @class='$before']", $gallery));
            $this->assertCount(11, $page->query('.//figure/img[@loading="lazy"]', $gallery));
            if ($url === '/products/football-uniforms') {
                $this->assertCount(1, $page->query('following-sibling::*[1][@class="product-details"]', $gallery));
            }
            $this->assertCount(1, $page->query('following-sibling::*[@id="request-quote"]', $gallery));
        }

        $football = $this->page('/products/football-uniforms/jr-cubs');
        $url = route('products.show', 'football-uniforms').'#design-gallery';
        $this->assertCount(1, $football->query('//a[@href="'.$url.'" and @*[name()="wire:navigate"]]'));
        $this->assertCount(0, $football->query('//*[@id="design-gallery"]'));
        $this->assertCount(0, $this->page('/products/varsity-jackets')->query('//*[@id="design-gallery"]'));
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

    public function test_only_the_opening_frames_are_preloaded_and_their_dimensions_match(): void
    {
        $page = $this->homepage();
        $preloads = $page->query('//link[@rel="preload" and @as="image" and @fetchpriority="high"]');
        $this->assertCount(2, $preloads);
        foreach (config('teamwear')[0]['views']['front'] as $index => $part) {
            $image = $part['image'];
            $path = resource_path('hero/images/'.$image['file']);
            $this->assertSame([$image['width'], $image['height']], array_slice(getimagesize($path), 0, 2));
            $this->assertSame(
                $preloads->item($index)->getAttribute('href'),
                $page->query('//*[@id="product"]//img')->item($index)->getAttribute('src')
            );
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
