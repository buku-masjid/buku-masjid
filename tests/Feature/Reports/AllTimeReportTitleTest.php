<?php

namespace Tests\Feature\Reports;

use App\Models\Book;
use App\Transaction;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\AssertsReportTitles;

class AllTimeReportTitleTest extends TestCase
{
    use AssertsReportTitles;
    use RefreshDatabase;

    private $dateRangeQuery = ['start_date' => '2026-01-05', 'end_date' => '2026-11-15'];

    private $expectedPeriodText = 'Periode 05 Jan - 15 Nov 2026';

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-11-18 10:00:00');

        $user = $this->loginAsUser();
        $book = factory(Book::class)->create(['report_periode_code' => Book::REPORT_PERIODE_ALL_TIME]);
        session()->put('active_book_id', $book->id);

        factory(Transaction::class)->create([
            'date' => '2026-01-05',
            'book_id' => $book->id,
            'creator_id' => $user->id,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /** @test */
    public function the_all_time_summary_page_shows_the_period_in_the_heading_and_the_page_title()
    {
        $this->visitRoute('reports.finance.summary', $this->dateRangeQuery);

        $this->assertHeadingContains('Keseluruhan '.$this->expectedPeriodText);
        $this->assertPageTitleContains('Keseluruhan '.$this->expectedPeriodText);
    }

    /** @test */
    public function the_all_time_categorized_page_shows_the_period_in_the_heading_and_the_page_title()
    {
        $this->visitRoute('reports.finance.categorized', $this->dateRangeQuery);

        $this->assertHeadingContains('Per Kategori '.$this->expectedPeriodText);
        $this->assertPageTitleContains('Per Kategori '.$this->expectedPeriodText);
    }

    /** @test */
    public function the_all_time_detailed_page_shows_the_period_in_the_heading_and_the_page_title()
    {
        $this->visitRoute('reports.finance.detailed', $this->dateRangeQuery);

        $this->assertHeadingContains('Rincian Transaksi '.$this->expectedPeriodText);
        $this->assertPageTitleContains('Rincian Transaksi '.$this->expectedPeriodText);
    }

    /** @test */
    public function the_all_time_summary_pdf_shows_the_period_in_the_heading_and_the_title()
    {
        $this->assertPdfContains('reports.finance.summary_pdf', 'Keseluruhan '.$this->expectedPeriodText);
    }

    /** @test */
    public function the_all_time_categorized_pdf_shows_the_period_in_the_heading_and_the_title()
    {
        $this->assertPdfContains('reports.finance.categorized_pdf', 'Per Kategori '.$this->expectedPeriodText);
    }

    /** @test */
    public function the_all_time_detailed_pdf_shows_the_period_in_the_heading_and_the_title()
    {
        $this->assertPdfContains('reports.finance.detailed_pdf', 'Rincian Transaksi '.$this->expectedPeriodText);
    }

    /** @test */
    public function the_all_time_reports_fall_back_to_the_first_transaction_date_until_today()
    {
        $this->visitRoute('reports.finance.summary', ['year' => '2026', 'month' => '11']);

        $this->assertHeadingContains('Keseluruhan Periode 05 Jan - 18 Nov 2026');
        $this->assertPageTitleContains('Keseluruhan Periode 05 Jan - 18 Nov 2026');
    }

    /** @test */
    public function the_period_is_appended_to_a_custom_all_time_report_title()
    {
        $book = auth()->activeBook();
        $book->report_titles = [
            'finance_summary' => 'Kas Keseluruhan',
            'finance_categorized' => 'Kas Per Kategori',
            'finance_detailed' => 'Kas Rincian',
        ];
        $book->save();

        $this->visitRoute('reports.finance.summary', $this->dateRangeQuery);
        $this->assertHeadingContains('Kas Keseluruhan '.$this->expectedPeriodText);
        $this->assertPageTitleContains('Kas Keseluruhan '.$this->expectedPeriodText);

        $this->visitRoute('reports.finance.categorized', $this->dateRangeQuery);
        $this->assertHeadingContains('Kas Per Kategori '.$this->expectedPeriodText);
        $this->assertPageTitleContains('Kas Per Kategori '.$this->expectedPeriodText);

        $this->visitRoute('reports.finance.detailed', $this->dateRangeQuery);
        $this->assertHeadingContains('Kas Rincian '.$this->expectedPeriodText);
        $this->assertPageTitleContains('Kas Rincian '.$this->expectedPeriodText);
    }
}
