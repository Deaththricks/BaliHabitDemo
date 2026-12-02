<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Demo Baca pages for the 4 demo stories (D-80), so Baca can be tried on a local
 * computer. Demo only: the real pages come from Story Management.
 *
 *   php artisan db:seed --class=DemoStoryPagesSeeder         add the demo pages
 *   php artisan db:seed --class=RemoveDemoStoryPagesSeeder   remove them again
 *
 * - Only stories in DemoFamiliesSeeder::STORY_IDS that exist and have NO pages yet get any,
 *   so pages made in Story Management are never touched.
 * - Kedis Puuh: its 10 real scenes (Bali / Indonesia / English, from the old Baca script).
 *   The other 3: 5 pages of simple demo text (the 5-page rule to publish, D-69).
 * - Picture: a copy of the story's cover from public/assets/images, one file per PAGE
 *   (stories/pages/illustrations/demo-<story>-<page>.png). Not shared: Story Management
 *   deletes a page's old picture when it is replaced or the page is deleted, and a shared
 *   file would vanish from the other pages too. No audio: the play buttons say the audio
 *   isn't uploaded yet.
 */
class DemoStoryPagesSeeder extends Seeder
{
    /** Start of every demo page picture: how RemoveDemoStoryPagesSeeder finds them. */
    public const PICTURE_PREFIX = 'stories/pages/illustrations/demo-';

    private const COVERS = [
        'kedis-puuh' => 'assets/images/alu_puuh.png',
        'lutung-kekua' => 'assets/images/lutung_kekua.png',
        'lelipi-selem' => 'assets/images/lelipi_selem.png',
        'lutung-pecalang' => 'assets/images/lutung_pecalang.png',
    ];

    /** Kedis Puuh's 10 scenes: [Bali, Indonesia, English]. */
    private const KEDIS_PUUH = [
        ['Goa nike dadi umah I Kedis Puuh. Ia demen pesan idup ditu krana liu ada tetamanan ane bungan ne sedeng mekar, tur udara disediabesik sangat sejuk lan nyaman.', 'Gua itu menjadi rumah bagi I Kedis Puuh. Ia sangat senang tinggal di sana karena ada banyak tanaman dan bunga yang sedang bermekaran dengan indah.', 'The cave is the home of I Kedis Puuh. She loves living there because there are many plants and flowers blooming beautifully all around.'],
        ['Sedek dina anu, teka lantas I Alu mererod ngalih amah. I Alu matolihan tur nepukin goa ane asri pesan ento.', 'Suatu hari, datanglah I Alu merayap mencari makan. I Alu menoleh dan melihat gua yang sangat asri tersebut.', 'One day, I Alu came crawling looking for food. I Alu looked around and saw the very beautiful cave.'],
        ['I Alu ngelah keneh corah lakar ngrebut goane ento. Ia ngenehang kenken carane apang I Kedis Puuh magedi uli ditu.', 'I Alu memiliki niat licik untuk merebut gua itu. Ia memikirkan bagaimana caranya agar I Kedis Puuh pergi dari sana.', 'I Alu had a cunning intention to take over the cave. He thought about how to make I Kedis Puuh leave the place.'],
        ['I Alu ngeraos ngaku-ngaku goane ento warisan uli kumpi-kumpine, tur ngorahin I Kedis Puuh apang enggal makisid.', 'I Alu berbicara mengaku-ngaku bahwa gua itu adalah warisan dari leluhurnya, lalu menyuruh I Kedis Puuh agar segera pindah.', 'I Alu spoke, claiming that the cave was an inheritance from his ancestors, and told I Kedis Puuh to move away immediately.'],
        ['I Kedis Puuh tengkejut tur bingung, krana ia suba makelo idup ditu. Nanging ia tusing nyerah keto dogen.', 'I Kedis Puuh terkejut dan bingung, karena ia sudah lama tinggal di sana. Namun, ia tidak menyerah begitu saja.', 'I Kedis Puuh was surprised and confused, because she had lived there for a long time. However, she didn\\'],
        ['I Kedis Puuh makeber ngalih timpal-timpalne, ngidih tulung apang ngidaang ngusir I Alu uli goane.', 'I Kedis Puuh terbang menemui teman-temannya, meminta bantuan agar bisa mengusir I Alu dari gua tersebut.', 'I Kedis Puuh flew to meet her friends, asking for help to drive I Alu away from the cave.'],
        ['Makasami kedise lantas masikep, nyiapang rencana cerdik. Ditu lantas kedise pada makumpul di duur goane.', 'Semua burung kemudian bersatu, menyiapkan rencana cerdik. Mereka pun berkumpul di atas gua tersebut.', 'All the birds then united, preparing a clever plan. They gathered on top of the cave.'],
        ['Kedise masuryak bareng-bareng makada suara mageluran. I Alu tengkejut ngadenang ada musuh gede teka.', 'Burung-burung bersorak bersamaan membuat suara yang menggelegar. I Alu terkejut mengira ada musuh besar datang.', 'The birds chirped together making a roaring sound. I Alu was surprised thinking a huge enemy was coming.'],
        ['Kala ento, I Alu jejeh tur malaib patipurug ninggalin goane, tusing bani buin teka mai.', 'Saat itu juga, I Alu ketakutan dan lari terbirit-birit meninggalkan gua, tidak berani datang lagi.', 'At that moment, I Alu was terrified and ran away leaving the cave, not daring to come back.'],
        ['Pamuputne, I Kedis Puuh lega pesan. Ia muah timpal-timpalne nyidaang buin idup damai di goa ane asri ento.', 'Akhirnya, I Kedis Puuh sangat lega. Ia dan teman-temannya bisa kembali hidup damai di gua yang asri itu.', 'Finally, I Kedis Puuh felt very relieved. She and her friends could live peacefully again in the beautiful cave.'],
    ];

    private const DEMO_PAGES = 5;

    public function run(): void
    {
        $now = now();
        $added = [];

        foreach (DemoFamiliesSeeder::STORY_IDS as $storyId) {
            $story = DB::table('stories')->where('story_id', $storyId)->first(['story_id', 'title']);
            if (! $story || DB::table('story_pages')->where('story_id', $storyId)->exists()) {
                continue;   // missing, or it already has pages (maybe real ones): leave it alone
            }

            $cover = file_get_contents(public_path(self::COVERS[$storyId]));

            $texts = $storyId === 'kedis-puuh' ? self::KEDIS_PUUH : $this->demoTexts($story->title);
            foreach (array_values($texts) as $i => [$bali, $indo, $eng]) {
                $picture = self::PICTURE_PREFIX.$storyId.'-'.($i + 1).'.png';
                Storage::disk('public')->put($picture, $cover);

                DB::table('story_pages')->insert([
                    'story_id' => $storyId,
                    'page_number' => $i + 1,
                    'illustration' => $picture,
                    'balinese_text' => $bali,
                    'balinese_audio' => '',
                    'indonesian_text' => $indo,
                    'indonesian_audio' => '',
                    'english_text' => $eng,
                    'english_audio' => '',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
            $added[] = $story->title.' ('.count($texts).')';
        }

        $this->command?->info($added === []
            ? 'No demo pages added: the demo stories are missing or already have pages.'
            : 'Demo pages added: '.implode(', ', $added).'.');
    }

    /** @return list<array{0: string, 1: string, 2: string}> */
    private function demoTexts(string $title): array
    {
        $pages = [];
        for ($n = 1; $n <= self::DEMO_PAGES; $n++) {
            $pages[] = [
                'Kaca '.$n.' saking satua "'.$title.'" (conto demo).',
                'Halaman '.$n.' dari cerita "'.$title.'" (contoh demo).',
                'Page '.$n.' of the story "'.$title.'" (demo sample).',
            ];
        }

        return $pages;
    }
}
