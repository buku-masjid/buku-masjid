<?php

namespace Tests\Traits;

use Tests\Fakes\FakeMpdfWrapper;

trait AssertsReportTitles
{
    private function assertHeadingContains(string $expectedText): void
    {
        $this->seeInElement('h1.page-title', $expectedText);
    }

    private function assertPageTitleContains(string $expectedText): void
    {
        $this->assertStringContainsString($expectedText, $this->extractTitle($this->normalizeWhitespace($this->response->getContent())), 'The page title should show the report period.');
    }

    private function assertPdfContains(string $routeName, string $expectedText): void
    {
        $fakeWrapper = new FakeMpdfWrapper;
        $this->app->instance('mpdf.wrapper', $fakeWrapper);

        $this->get(route($routeName, $this->dateRangeQuery));

        $html = $this->normalizeWhitespace($fakeWrapper->renderedHtml);

        $this->assertStringContainsString($expectedText, $this->extractHeading($html), 'The PDF heading should show the report period.');
        $this->assertStringContainsString($expectedText, $this->extractTitle($html), 'The PDF title should show the report period.');
    }

    private function extractHeading(string $html): string
    {
        preg_match('/<h2 class="text-center strong">(.*?)<\/h2>/s', $html, $matches);

        return $matches[1] ?? '';
    }

    private function extractTitle(string $html): string
    {
        preg_match('/<title>(.*?)<\/title>/s', $html, $matches);

        return $matches[1] ?? '';
    }

    private function normalizeWhitespace(string $content): string
    {
        return preg_replace('/\s+/', ' ', $content);
    }
}
