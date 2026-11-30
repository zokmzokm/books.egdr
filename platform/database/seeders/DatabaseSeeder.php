<?php
namespace Database\Seeders;
use App\Support\Arabic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder {
    public function run(): void
    {
        $catalog = json_decode(file_get_contents(__DIR__.'/catalog.json'), true, flags: JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($catalog) {
            foreach ($catalog as $item) {
                DB::table('books')->updateOrInsert(['slug'=>$item['id']], [
                    'title'=>$item['title'], 'description'=>$item['description'],
                    'category'=>$item['id']==='blue-door' ? 'قصص قصيرة' : 'طبيعة وحياة',
                    'price_piastres'=>$item['price'] * 100,
                ]);
                $book = DB::table('books')->where('slug',$item['id'])->value('id');
                foreach ($item['pages'] as $index=>$body) {
                    $topic = $item['topics'][$index];
                    DB::table('pages')->updateOrInsert(['book_id'=>$book,'number'=>$index+1], [
                        'body'=>$body,'topic'=>$topic,'search_text'=>Arabic::normalize($body.' '.$topic),
                    ]);
                }
            }
        });
    }
}
