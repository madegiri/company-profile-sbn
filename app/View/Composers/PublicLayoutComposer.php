<?php

namespace App\View\Composers;

use App\Models\AboutCompany;
use App\Models\Brand;
use Illuminate\View\View;

class PublicLayoutComposer
{
    /** @var array<string, mixed>|null */
    private ?array $data = null;

    public function compose(View $view): void
    {
        $this->data ??= $this->load();

        $view->with($this->data);
    }

    /** @return array<string, mixed> */
    private function load(): array
    {
        $company = AboutCompany::query()->first();

        return [
            'company' => $company,
            'contact' => $company?->company_contact ?? [],
            'siteName' => $company?->company_name ?: config('app.name'),
            'navBrands' => Brand::query()
                ->orderBy('brand_name')
                ->get(['id', 'slug', 'brand_name', 'brand_logo']),

            'socialLabels' => [
                'instagram' => 'Instagram',
                'facebook' => 'Facebook',
                'linkedin' => 'LinkedIn',
                'youtube' => 'YouTube',
                'tiktok' => 'TikTok',
                'x' => 'X',
            ],
        ];
    }
}
