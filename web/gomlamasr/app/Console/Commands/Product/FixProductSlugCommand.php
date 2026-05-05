<?php

namespace App\Console\Commands\Product;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixProductSlugCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:product-slug';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fixing product slug');
//SELECT slug, COUNT(*) FROM products GROUP BY slug HAVING COUNT(*) > 1;
        $products = DB::table('products')
            ->select(
                'slug',
                DB::raw('COUNT(*)'),
            )->groupBy('slug')
            ->havingRaw('COUNT(*) > 1')->get();

        foreach ($products as $product) {
            $updates = Product::withTrashed()->where('slug', $product->slug)->get();

            foreach ($updates as $update) {
                $new =  $update->ProductID. '-'.$update->slug;
                $this->info('Product New Slug: '.$new);
                $update->slug = $new;
                $update->save();
                $this->info('Product Slug Updated');
            }
        }
        $this->info('End Fixing Product');
    }
}
