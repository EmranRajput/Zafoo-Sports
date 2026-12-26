<?php

namespace Tests\Feature;

use App\Support\ProductPortfolio;
use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class ProductPortfolioTest extends TestCase
{
    private function page(string $url): DOMXPath
    {
        $document = new DOMDocument;
        $html = $this->withoutVite()->get($url)->assertOk()->getContent();
        $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }

    public function test_every_homepage_kit_belongs_to_its_product_category(): void
    {
        $categories = [
            'football' => 'football-uniforms',
            'venom' => 'football-uniforms',
            'court' => 'basketball-uniforms',
            'hoodie' => 'hoodies-joggers',
            'varsity' => 'varsity-jackets',
        ];
        foreach (config('teamwear') as $kit) {
            $this->assertSame($categories[$kit['fit']], $kit['catalog']);
            $portfolio = ProductPortfolio::forCategory($kit['catalog']);
            $this->assertArrayHasKey($kit['slug'], $portfolio);
            $this->assertSame($kit['name'], $portfolio[$kit['slug']]['name']);
            $this->assertSame($kit['views']['front'], $portfolio[$kit['slug']]['views']['front']);
            $this->assertSame($kit['views']['back'], $portfolio[$kit['slug']]['views']['back']);
        }
    }

    public function test_category_pages_and_sitemap_link_to_each_matching_design(): void
    {
        $sitemap = $this->get('/sitemap.xml')->assertOk();
        foreach (array_keys(config('products')) as $slug) {
            $category = $this->page(route('products.show', $slug));
            $portfolio = ProductPortfolio::forCategory($slug);
            $this->assertNotEmpty($portfolio, $slug);
            $sample = config('product-samples')[$slug] ?? null;
            if ($sample) {
                $this->assertArrayHasKey($sample['slug'], $portfolio);
            }
            foreach ($portfolio as $key => $design) {
                if (isset($design['catalog'])) {
                    $this->assertSame($slug, $design['catalog']);
                }
                $this->assertSame($key, $design['slug']);
                $url = route('products.design', [$slug, $key]);
                $this->assertSame(url("/products/$slug/$key"), $url);
                $links = $category->query('//main//a[not(ancestor::template) and @href="'.$url.'" and @*[name()="wire:navigate"]]');
                $this->assertGreaterThan(0, $links->length, "Missing portfolio link to $url");
                $sitemap->assertSee('<loc>'.$url.'</loc>', false);
                $this->assertFileExists(public_path($design['image']));
                $card = str_replace('.webp', '-card.webp', $design['image']);
                $this->assertSame(480, getimagesize(public_path($card))[0]);
                $this->assertStringContainsString(asset($card).' 480w', $category->evaluate('string(.//img/@srcset)', $links->item(0)));
                foreach (['front', 'side', 'back'] as $angle) {
                    $view = $design['views'][$angle];
                    $this->assertNotEmpty($view, "Missing $angle view for $key");
                    if (is_string($view)) {
                        $this->assertFileExists(public_path(ltrim(parse_url($view, PHP_URL_PATH), '/')));
                    }
                }
            }
        }
    }

    public function test_design_pages_render_individual_content_metadata_and_quote_selection(): void
    {
        config(['services.whatsapp.number' => '+1 202 555 0142']);
        $titles = [];
        foreach (config('products') as $slug => $product) {
            foreach (ProductPortfolio::forCategory($slug) as $key => $design) {
                $url = route('products.design', [$slug, $key]);
                $page = $this->page($url);
                $this->assertSame($url, $page->evaluate('string(//link[@rel="canonical"]/@href)'));
                $this->assertSame($design['desc'], $page->evaluate('normalize-space(//meta[@name="description"]/@content)'));
                $title = $page->evaluate('normalize-space(//title)');
                $this->assertStringContainsString($design['name'], $title);
                $this->assertNotContains($title, $titles);
                $titles[] = $title;
                $this->assertCount(1, $page->query('//main//h1'));
                $this->assertStringContainsString($design['name'], $page->evaluate('normalize-space(//main//h1)'));
                $content = $page->evaluate('normalize-space(//main)');
                foreach (['desc', 'customize'] as $field) {
                    $this->assertNotEmpty($design[$field]);
                    $this->assertStringContainsString($design[$field], $content, $url);
                }
                $this->assertSame($product['title'], $page->evaluate('normalize-space(//select[@id="service-choice"]/option[@selected])'));
                $schema = json_decode($page->evaluate('string(//script[@type="application/ld+json"])'), true, flags: JSON_THROW_ON_ERROR);
                $nodes = array_column($schema['@graph'] ?? [$schema], null, '@type');
                $this->assertArrayHasKey('Product', $nodes);
                $this->assertSame($url, $nodes['Product']['url']);
                $this->assertStringContainsString($design['name'], $nodes['Product']['name']);
                $trail = $nodes['BreadcrumbList']['itemListElement'];
                $this->assertSame(route('products.show', $slug), $trail[2]['item']);
                $this->assertSame($url, $trail[3]['item']);
            }
        }
    }

    public function test_kit_preloads_are_specific_to_the_selected_design(): void
    {
        $preloads = '//link[@rel="preload" and @as="image"]';
        $category = '/products/football-uniforms';
        $this->assertCount(0, $this->page($category)->query($preloads));
        $this->assertCount(2, $this->page($category.'/jr-cubs')->query($preloads));
        $this->assertCount(1, $this->page($category.'/venom')->query($preloads));
    }

    public function test_design_urls_reject_unknown_categories_unknown_designs_and_wrong_parents(): void
    {
        $this->withoutVite();
        $this->get('/products/unknown-category/steinbeck')->assertNotFound();
        $this->get('/products/varsity-jackets/unknown-design')->assertNotFound();
        $this->get('/products/varsity-jackets/venom')->assertNotFound();
        $this->get('/products/football-uniforms/steinbeck')->assertNotFound();
    }
}
