<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreContactEnquiryRequest;
use App\Models\ContactEnquiry;
use App\Services\Content\CompanyContentService;
use App\Services\Content\LandingPageContentService;
use App\Services\Content\ProductContentService;
use App\Services\Email\EmailEvents;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Support\DatabaseWrite;
use Illuminate\Http\Response;

class CompanyController extends Controller
{
    public function __construct(
        protected CompanyContentService $companyService,
        protected LandingPageContentService $landingService,
        protected ProductContentService $productService
    ) {}

    protected function sharedLayoutData(): array
    {
        return [
            'navigation' => $this->landingService->getNavigation(),
            'featuredProducts' => $this->productService->getFeaturedProducts(),
            'products' => $this->productService->getAllProducts(),
            'footer' => $this->landingService->getFooterData(),
        ];
    }

    public function services(): View
    {
        return view('pages.services', array_merge(
            $this->sharedLayoutData(),
            $this->companyService->getServicesPageData()
        ));
    }

    public function technologies(): View
    {
        return view('pages.technologies', array_merge(
            $this->sharedLayoutData(),
            $this->companyService->getTechnologiesPageData()
        ));
    }

    public function about(): View
    {
        return view('pages.about', array_merge(
            $this->sharedLayoutData(),
            $this->companyService->getAboutPageData()
        ));
    }

    public function contact(): View
    {
        return view('pages.contact', array_merge(
            $this->sharedLayoutData(),
            $this->companyService->getContactPageData()
        ));
    }

    public function storeContact(StoreContactEnquiryRequest $request, EmailEvents $emails): RedirectResponse
    {
        $validated = $request->validated();

        $enquiry = DatabaseWrite::run(function () use ($request, $validated, $emails): ContactEnquiry {
            $request->ensureNotDuplicate();
            $enquiry = ContactEnquiry::create([
                'full_name' => $validated['full_name'],
                'business_email' => $validated['business_email'],
                'company_name' => $validated['company_name'],
                'enquiry_type' => $validated['enquiry_type'],
                'related_product' => $validated['related_product'] ?? null,
                'message' => $validated['message'],
                'privacy_consent' => true,
                'status' => ContactEnquiry::STATUS_NEW,
                'submission_hash' => $request->submissionHash(),
                'ip_address' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 512),
                'submitted_at' => now(),
            ]);
            $emails->submitted($enquiry);

            return $enquiry;
        });

        return redirect()
            ->to(route('contact.index') . '#flowiq-contact-form')
            ->with('contact_submitted', [
                'reference' => $enquiry->reference,
                'full_name' => $enquiry->full_name,
            ]);
    }

    public function legal(string $slug): View
    {
        $data = $this->companyService->getLegalPageData($slug);
        abort_if($data === null, 404);

        return view('pages.legal', array_merge(
            $this->sharedLayoutData(),
            $data
        ));
    }

    public function sitemap(): Response
    {
        $urls = $this->companyService->getSitemapUrls();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $loc) {
            $xml .= '  <url><loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc></url>' . "\n";
        }
        $xml .= '</urlset>';

        $headers = ['Content-Type' => 'application/xml; charset=UTF-8'];
        if (! config('app.allow_indexing', false)) {
            $headers['X-Robots-Tag'] = 'noindex, nofollow';
        }

        return response($xml, 200, $headers);
    }
}
