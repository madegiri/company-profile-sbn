<?php

namespace App\Filament\Widgets;

use App\Models\Brand;
use App\Models\CompanyBranch;
use App\Models\CompanyClient;
use App\Models\News;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            //
            Stat::make('Brand', Brand::count())
                ->description('Total brand')
                ->descriptionIcon(Heroicon::OutlinedTag)
                ->color('info'),

            Stat::make('Produk', Product::count())
                ->description('Total produk terdaftar')
                ->descriptionIcon(Heroicon::OutlinedCube)
                ->color('primary'),

            Stat::make('Klien', CompanyClient::count())
                ->description('Total klien')
                ->descriptionIcon(Heroicon::OutlinedUserGroup)
                ->color('success'),

            Stat::make('Cabang', CompanyBranch::count())
                ->description('Total cabang')
                ->descriptionIcon(Heroicon::OutlinedBuildingOffice2)
                ->color('warning'),

            Stat::make('Berita', News::count())
                ->description('Total berita')
                ->descriptionIcon(Heroicon::OutlinedNewspaper)
                ->color('gray'),
        ];
    }
}
