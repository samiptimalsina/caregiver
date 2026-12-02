<?php

namespace Modules\Menubuilder\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Menubuilder\app\Service\MenuCacheClear;
use RuntimeException;

class GalleryMenuSeeder extends Seeder
{
    public function run(): void
    {
        $menu = DB::table('menus')->where('slug', 'nav-menu')->first();
        if (!$menu) {
            throw new RuntimeException('The nav-menu must exist before seeding its Gallery item.');
        }

        if (DB::table('menu_items')->where('menu_id', $menu->id)->where('link', '/gallery')->exists()) {
            return;
        }

        $now = now();
        $menuItemId = DB::table('menu_items')->insertGetId([
            'label' => 'Gallery',
            'link' => '/gallery',
            'parent_id' => 0,
            'sort' => DB::table('menu_items')->where('menu_id', $menu->id)->max('sort') + 1,
            'menu_id' => $menu->id,
            'depth' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $languages = DB::table('languages')->pluck('code');
        if ($languages->isEmpty()) {
            $languages = collect(['en']);
        }

        DB::table('menu_item_translations')->insert(
            $languages->map(fn ($code) => [
                'menu_item_id' => $menuItemId,
                'lang_code' => $code,
                'label' => 'Gallery',
                'created_at' => $now,
                'updated_at' => $now,
            ])->all()
        );

        MenuCacheClear::clear('nav-menu');
    }
}
