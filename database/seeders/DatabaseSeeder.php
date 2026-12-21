<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Favorite;
use App\Models\Listing;
use App\Models\Message;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use App\Notifications\MarketplaceNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Categorie
        |--------------------------------------------------------------------------
        */

        $categoryData = [
            ['name' => 'Motori', 'slug' => 'motori', 'icon' => 'car', 'color' => '#2563EB', 'description' => 'Auto, moto, scooter e ricambi.', 'sort_order' => 1],
            ['name' => 'Elettronica', 'slug' => 'elettronica', 'icon' => 'device', 'color' => '#0891B2', 'description' => 'Smartphone, computer, foto e audio.', 'sort_order' => 2],
            ['name' => 'Casa e Arredamento', 'slug' => 'casa-arredamento', 'icon' => 'sofa', 'color' => '#F05A24', 'description' => 'Divani, tavoli, lampade e complementi.', 'sort_order' => 3],
            ['name' => 'Abbigliamento e Accessori', 'slug' => 'abbigliamento-accessori', 'icon' => 'shirt', 'color' => '#DB2777', 'description' => 'Abbigliamento, scarpe e accessori.', 'sort_order' => 4],
            ['name' => 'Sport e Tempo libero', 'slug' => 'sport-tempo-libero', 'icon' => 'bike', 'color' => '#15803D', 'description' => 'Bici, fitness, campeggio e hobby.', 'sort_order' => 5],
            ['name' => 'Bambini e Neonati', 'slug' => 'bambini-neonati', 'icon' => 'baby', 'color' => '#D97706', 'description' => 'Passeggini, giocattoli e abbigliamento bimbo.', 'sort_order' => 6],
            ['name' => 'Libri, Musica e Film', 'slug' => 'libri-musica-film', 'icon' => 'book', 'color' => '#7C3AED', 'description' => 'Libri, strumenti musicali, vinili e film.', 'sort_order' => 7],
            ['name' => 'Collezionismo e Arte', 'slug' => 'collezionismo-arte', 'icon' => 'gem', 'color' => '#4F46E5', 'description' => 'Vinili, francobolli, oggetti vintage e arte.', 'sort_order' => 8],
            ['name' => 'Lavoro e Servizi', 'slug' => 'lavoro-servizi', 'icon' => 'briefcase', 'color' => '#475569', 'description' => 'Opportunità, corsi e servizi per la casa.', 'sort_order' => 9],
            ['name' => 'Immobili', 'slug' => 'immobili', 'icon' => 'building', 'color' => '#0F766E', 'description' => 'Affitti e vendite di case e appartamenti.', 'sort_order' => 10],
        ];

        $categories = [];
        foreach ($categoryData as $data) {
            $categories[$data['slug']] = Category::create($data + ['is_active' => true]);
        }

        /*
        |--------------------------------------------------------------------------
        | Utenti
        |--------------------------------------------------------------------------
        */

        $makeUser = function (array $data, int $monthsAgo, int $daysAgo = 0): User {
            $user = User::create($data + ['password' => 'password']);
            $user->timestamps = false;
            $user->forceFill([
                'created_at' => now()->subMonths($monthsAgo)->subDays($daysAgo),
                'updated_at' => now(),
            ])->save();
            $user->timestamps = true;

            return $user->fresh();
        };

        $admin = $makeUser([
            'name' => 'Admin Vicino',
            'email' => 'admin@vicino.it',
            'is_admin' => true,
            'cover_color' => 'blu',
            'city' => 'Milano',
            'region' => 'Lombardia',
            'bio' => 'Il team di Vicino. Curiamo il mercato, aiutiamo le persone e proteggiamo la community.',
            'last_seen_at' => now(),
        ], 10);

        $demo = $makeUser([
            'name' => 'Giulia Ferri',
            'email' => 'demo@vicino.it',
            'cover_color' => 'arancio',
            'city' => 'Milano',
            'region' => 'Lombardia',
            'phone' => '+39 347 123 4567',
            'show_phone' => true,
            'bio' => 'Designer, collezionista di vinili e ciclista della domenica. Rispondo sempre entro un paio d\'ore.',
            'notify_messages' => true,
            'notify_reviews' => true,
            'last_seen_at' => now()->subMinutes(5),
        ], 8, 4);

        $luca = $makeUser([
            'name' => 'Luca Bianchi',
            'email' => 'luca@vicino.it',
            'cover_color' => 'blu',
            'city' => 'Roma',
            'region' => 'Lazio',
            'phone' => '+39 333 987 6543',
            'show_phone' => true,
            'bio' => 'Appassionato di motori e fotografia. Vendo solo cose che conosco bene.',
            'last_seen_at' => now()->subHours(2),
        ], 11, 2);

        $sofia = $makeUser([
            'name' => 'Sofia Romano',
            'email' => 'sofia@vicino.it',
            'cover_color' => 'rosa',
            'city' => 'Torino',
            'region' => 'Piemonte',
            'phone' => '+39 348 555 1122',
            'show_phone' => false,
            'bio' => 'Arredo case con pezzi scelti uno a uno. Ogni oggetto ha una storia.',
            'last_seen_at' => now()->subHours(6),
        ], 7, 5);

        $matteo = $makeUser([
            'name' => 'Matteo Esposito',
            'email' => 'matteo@vicino.it',
            'cover_color' => 'verde',
            'city' => 'Napoli',
            'region' => 'Campania',
            'phone' => '+39 329 444 7788',
            'show_phone' => true,
            'bio' => 'Tecnico audio e videomaker. Vendo elettronica testata e curata.',
            'last_seen_at' => now()->subMinutes(40),
        ], 6, 1);

        $chiara = $makeUser([
            'name' => 'Chiara Conti',
            'email' => 'chiara@vicino.it',
            'cover_color' => 'mare',
            'city' => 'Bologna',
            'region' => 'Emilia-Romagna',
            'phone' => '+39 346 222 3344',
            'show_phone' => false,
            'bio' => 'Mamma, insegnante di musica e riparatrice di biciclette per passione.',
            'last_seen_at' => now()->subHours(3),
        ], 9, 3);

        $davide = $makeUser([
            'name' => 'Davide Ricci',
            'email' => 'davide@vicino.it',
            'cover_color' => 'viola',
            'city' => 'Firenze',
            'region' => 'Toscana',
            'phone' => '+39 331 678 9012',
            'show_phone' => false,
            'bio' => 'Cerco e restauro oggetti di design dagli anni Sessanta a oggi.',
            'last_seen_at' => now()->subDay(),
        ], 5, 6);

        $elisa = $makeUser([
            'name' => 'Elisa Greco',
            'email' => 'elisa@vicino.it',
            'cover_color' => 'rosa',
            'city' => 'Bari',
            'region' => 'Puglia',
            'is_blocked' => true,
            'bio' => 'Vendo di tutto, affari imperdibili.',
            'last_seen_at' => now()->subDays(3),
        ], 4, 2);

        /*
        |--------------------------------------------------------------------------
        | Annunci
        |--------------------------------------------------------------------------
        */

        $makeListing = function (User $seller, Category $category, array $data, array $images): Listing {
            $slug = Str::slug($data['title']);
            $base = $slug;
            $counter = 2;
            while (Listing::where('slug', $slug)->exists()) {
                $slug = $base.'-'.$counter;
                $counter++;
            }

            $publishedAt = now()->subDays($data['days_ago'])->setTime(9 + ($data['views'] % 9), ($data['views'] * 7) % 60);
            $featuredDays = $data['featured_days'] ?? null;
            $status = $data['status'] ?? 'active';

            $listing = new Listing;
            $listing->fill([
                'user_id' => $seller->id,
                'category_id' => $category->id,
                'title' => $data['title'],
                'slug' => $slug,
                'description' => $data['description'],
                'price' => $data['price'],
                'condition' => $data['condition'],
                'region' => $data['region'],
                'city' => $data['city'],
                'postal_code' => $data['postal_code'] ?? null,
                'phone' => $data['phone'] ?? $seller->phone,
                'show_phone' => $data['show_phone'] ?? $seller->show_phone,
                'negotiable' => $data['negotiable'] ?? false,
                'shipping' => $data['shipping'] ?? false,
                'status' => $status,
                'is_featured' => (bool) $featuredDays,
                'featured_until' => $featuredDays ? now()->addDays($featuredDays) : null,
                'views_count' => $data['views'],
                'published_at' => $publishedAt,
                'sold_at' => $status === 'sold' ? now()->subDays(max(1, $data['days_ago'] - 4)) : null,
            ]);

            $listing->created_at = $publishedAt->copy()->subHours(2);
            $listing->updated_at = $publishedAt;
            $listing->save();

            foreach ($images as $index => $path) {
                $listing->images()->create([
                    'path' => $path,
                    'sort_order' => $index,
                ]);
            }

            return $listing->fresh(['images', 'user', 'category']);
        };

        $l = [];

        $l['fiat'] = $makeListing($luca, $categories['motori'], [
            'title' => 'Fiat 500 1.2 Lounge, 2015, 78.000 km',
            'description' => "Fiat 500 1.2 Lounge del 2015, colore Rosso Passione, 78.000 km certificati. Tagliandi regolari, ultimo eseguito a settembre. Interni in tessuto grigio, climatizzatore manuale, Bluetooth, cerchi in lega da 15\". Auto sempre in garage, mai incidentata. Gomme estive all'80%. Passaggio di proprietà a carico dell'acquirente. Disponibile per prova su appuntamento a Roma, zona Ostiense.",
            'price' => 7900, 'condition' => 'ottimo', 'region' => 'Lazio', 'city' => 'Roma', 'postal_code' => '00154',
            'views' => 486, 'days_ago' => 4, 'featured_days' => 10, 'negotiable' => true, 'shipping' => false,
        ], ['images/listings/fiat.jpg']);

        $l['iphone14'] = $makeListing($matteo, $categories['elettronica'], [
            'title' => 'iPhone 14 Pro 256 GB, ottimo stato',
            'description' => "iPhone 14 Pro 256 GB color blu profondo. Batteria al 91%, schermo e scocca senza graffi visibili. Sempre usato con cover e vetro temperato. Inclusi scatola originale, cavo e cover trasparente. Nessun segno di riparazione, Face ID perfetto. Spedisco con corriere assicurato oppure consegna a mano a Napoli, zona Vomero.",
            'price' => 640, 'condition' => 'ottimo', 'region' => 'Campania', 'city' => 'Napoli', 'postal_code' => '80128',
            'views' => 620, 'days_ago' => 2, 'featured_days' => 8, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/iphone.jpg']);

        $l['sofa'] = $makeListing($sofia, $categories['casa-arredamento'], [
            'title' => 'Divano 3 posti in velluto verde salvia',
            'description' => "Divano a tre posti in velluto verde salvia, acquistato due anni fa e usato in salotto senza animali né fumatori. Seduta morbida e ancora sostenuta, piedini in legno chiari. Misure: 225 x 92 x 84 cm. Vendo per cambio arredamento. Ritiro a mano a Torino, zona Crocetta. Cuscini e plaid inclusi.",
            'price' => 480, 'condition' => 'ottimo', 'region' => 'Piemonte', 'city' => 'Torino', 'postal_code' => '10129',
            'views' => 310, 'days_ago' => 6, 'featured_days' => 9, 'negotiable' => true, 'shipping' => false,
        ], ['images/listings/sofa.jpg']);

        $l['loft'] = $makeListing($sofia, $categories['immobili'], [
            'title' => 'Affitto monolocale arredato a Milano, zona Navigli',
            'description' => "Monolocale di 42 mq completamente arredato in via Savona, a cinque minuti dalla Darsena. Luminoso, quarto piano con ascensore, parquet chiaro, cucina attrezzata e zona notte separata da una libreria. Spese condominiali 90 € al mese, riscaldamento autonomo. Contratto 4+4, disponibile da subito, graditi referenziati. Nessuna agenzia: trattativa diretta con proprietario.",
            'price' => 950, 'condition' => 'come_nuovo', 'region' => 'Lombardia', 'city' => 'Milano', 'postal_code' => '20144',
            'views' => 540, 'days_ago' => 3, 'featured_days' => 12, 'negotiable' => false, 'shipping' => false,
        ], ['images/listings/loft.jpg']);

        $l['bike'] = $makeListing($demo, $categories['sport-tempo-libero'], [
            'title' => 'Bici da città vintage con cestino',
            'description' => "Bici da città vintage in perfette condizioni d'uso: telaio color crema, sellino in pelle, cestino in vimini e portapacchi posteriore. Recentemente revisionata: freni nuovi, catena ingrassata e copertoncini sostituiti. Ideale per spostarsi in città o per una gita fuori porta. Taglia adatta a chi è alto tra 1,65 e 1,80 m. Ritiro a Milano, zona Porta Romana.",
            'price' => 180, 'condition' => 'buono', 'region' => 'Lombardia', 'city' => 'Milano', 'postal_code' => '20135',
            'views' => 720, 'days_ago' => 1, 'featured_days' => 11, 'negotiable' => true, 'shipping' => false,
        ], ['images/listings/bike.jpg']);

        $l['camera'] = $makeListing($luca, $categories['elettronica'], [
            'title' => 'Fotocamera mirrorless con obiettivo 50 mm',
            'description' => "Fotocamera mirrorless argento e nera con obiettivo fisso 50 mm, sensore APS-C da 24 MP. Circa 4.000 scatti, tenuta in armadio con scatola e tappo. Include batteria originale, caricabatterie, cinghia in pelle, paraluce e memory card da 64 GB. Perfetta per chi inizia con la fotografia o vuole una compatta seria da portare in viaggio.",
            'price' => 690, 'condition' => 'come_nuovo', 'region' => 'Lazio', 'city' => 'Roma', 'postal_code' => '00185',
            'views' => 405, 'days_ago' => 2, 'featured_days' => 8, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/camera.jpg']);

        $l['lamp'] = $makeListing($demo, $categories['casa-arredamento'], [
            'title' => 'Lampada da tavolo design a fungo',
            'description' => "Lampada da tavolo in vetro satinato color ambra, forma a fungo, luce calda e avvolgente. Diametro 28 cm, altezza 32 cm. Comprata un anno fa, usata come luce d'ambiente sul comodino. Nessun graffio, cavo e interruttore perfetti. Spedisco in imballaggio protettivo oppure ritiro a Milano, zona Porta Romana.",
            'price' => 75, 'condition' => 'come_nuovo', 'region' => 'Lombardia', 'city' => 'Milano', 'postal_code' => '20135',
            'views' => 260, 'days_ago' => 5, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/lamp.jpg']);

        $l['desk'] = $makeListing($sofia, $categories['casa-arredamento'], [
            'title' => 'Scrivania in rovere massello stile anni \'60',
            'description' => "Scrivania in rovere massello con due cassetti e maniglie originali, stile anni Sessanta. Piano restaurato a mano con olio naturale, piccoli segni del tempo che ne raccontano la storia. Misure: 120 x 60 cm, altezza 76 cm. Solida e pesante, ideale come scrivania da studio o postazione smart working. Ritiro a Torino, zona San Donato.",
            'price' => 240, 'condition' => 'buono', 'region' => 'Piemonte', 'city' => 'Torino', 'postal_code' => '10144',
            'views' => 190, 'days_ago' => 9, 'negotiable' => true, 'shipping' => false,
        ], ['images/listings/desk.jpg']);

        $l['sneakers'] = $makeListing($demo, $categories['abbigliamento-accessori'], [
            'title' => 'Sneakers in pelle bianca, numero 42',
            'description' => "Sneakers in pelle bianca minimal, numero 42, indossate solo due volte. Suola pulita, nessun segno sul tomaio. Senza scatola originale, ma spedisco con scatola neutra e carta velina. Vendo perché ho sbagliato taglia. Perfette per completare un look casual o elegante.",
            'price' => 55, 'condition' => 'come_nuovo', 'region' => 'Lombardia', 'city' => 'Milano', 'postal_code' => '20135',
            'views' => 150, 'days_ago' => 7, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/sneakers.jpg']);

        $l['stroller'] = $makeListing($chiara, $categories['bambini-neonati'], [
            'title' => 'Passeggino leggero con cappottina',
            'description' => "Passeggino leggero color sabbia con cappottina parasole, schienale reclinabile e cesto capiente. Peso 7 kg, si chiude con una mano e sta nel bagagliaio. Usato per due anni da un solo bambino, lavato e igienizzato. Ruote controllate, tela senza macchie. Include sacchetto antipioggia e borsa coordinata. Ritiro a Bologna, zona Santo Stefano.",
            'price' => 95, 'condition' => 'ottimo', 'region' => 'Emilia-Romagna', 'city' => 'Bologna', 'postal_code' => '40125',
            'views' => 210, 'days_ago' => 4, 'negotiable' => true, 'shipping' => false,
        ], ['images/listings/stroller.jpg']);

        $l['vinyl'] = $makeListing($davide, $categories['libri-musica-film'], [
            'title' => 'Giradischi vintage con cassa integrata',
            'description' => "Giradischi vintage in legno con cassa integrata, anni Settanta. Funziona perfettamente, testina sostituita di recente e cinghia nuova. Il coperchio ha qualche segno d'uso, coerente con l'età. Suono caldo e avvolgente, ideale per iniziare una collezione di vinili. Spedizione assicurata a carico dell'acquirente oppure ritiro a Firenze.",
            'price' => 130, 'condition' => 'buono', 'region' => 'Toscana', 'city' => 'Firenze', 'postal_code' => '50122',
            'views' => 175, 'days_ago' => 8, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/vinyl.jpg']);

        $l['monitor'] = $makeListing($matteo, $categories['elettronica'], [
            'title' => 'Monitor ultrawide 34\'\' curvo 144 Hz',
            'description' => "Monitor ultrawide curvo da 34 pollici, risoluzione 3440 x 1440, refresh 144 Hz, ideale per lavoro e gaming. Nessun pixel morto né macchie, pellicola protettiva rimossa un mese dopo l'acquisto. Include stand originale, alimentatore e cavo DisplayPort. Vendo per passaggio a un modello più grande. Spedizione nell'imballo originale.",
            'price' => 290, 'condition' => 'come_nuovo', 'region' => 'Campania', 'city' => 'Napoli', 'postal_code' => '80128',
            'views' => 360, 'days_ago' => 7, 'featured_days' => 7, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/monitor.jpg']);

        $l['guitar_sold'] = $makeListing($demo, $categories['libri-musica-film'], [
            'title' => 'Chitarra acustica in abete massello',
            'description' => "Chitarra acustica con top in abete massello, fondo e fasce in mogano, tastiera in palissandro. Suono pieno e bilanciato, ottima per accompagnamento e fingerpicking. Usata solo a casa, corde nuove e custodia morbida inclusa. Venduta a un ragazzo che sta iniziando a suonare: spero le faccia fare tanta musica.",
            'price' => 160, 'condition' => 'ottimo', 'region' => 'Lombardia', 'city' => 'Milano', 'postal_code' => '20135',
            'views' => 280, 'days_ago' => 14, 'status' => 'sold', 'negotiable' => true, 'shipping' => false,
        ], ['images/listings/guitar.jpg']);

        $l['iphone13'] = $makeListing($matteo, $categories['elettronica'], [
            'title' => 'iPhone 13 128 GB, batteria 89%',
            'description' => "iPhone 13 128 GB color mezzanotte, batteria all'89%. Piccolo segno sul bordo inferiore, schermo perfetto con vetro temperato applicato dal primo giorno. Face ID e fotocamere funzionanti, nessuna riparazione. Inclusi cavo USB-C nuovo e cover nera. Spedisco in tutta Italia con corriere tracciato.",
            'price' => 430, 'condition' => 'buono', 'region' => 'Campania', 'city' => 'Napoli', 'postal_code' => '80128',
            'views' => 240, 'days_ago' => 10, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/iphone.jpg']);

        $l['sofa_bed'] = $makeListing($sofia, $categories['casa-arredamento'], [
            'title' => 'Divano letto 3 posti in tessuto',
            'description' => "Divano letto a tre posti in tessuto verde, apribile in pochi secondi per ospitare due persone. Struttura in legno e ferro, rete a doghe, materasso sfoderabile e lavabile. Qualche lieve segno sul bracciolo destro, per il resto ottimo. Misure da chiuso: 230 x 95 cm. Ritiro a Torino, piano terra.",
            'price' => 350, 'condition' => 'buono', 'region' => 'Piemonte', 'city' => 'Torino', 'postal_code' => '10129',
            'views' => 120, 'days_ago' => 12, 'status' => 'reserved', 'negotiable' => true, 'shipping' => false,
        ], ['images/listings/sofa.jpg']);

        $l['bilocale'] = $makeListing($sofia, $categories['immobili'], [
            'title' => 'Affitto bilocale arredato a Torino, San Salvario',
            'description' => "Bilocale di 55 mq a San Salvario, arredato con pezzi di design italiani. Soggiorno con cucina a vista, camera matrimoniale, bagno con doccia e balcone interno. A 400 metri dalla metro Porta Nuova. Disponibile da gennaio, contratto transitorio di 12 mesi rinnovabile. Spese condominiali 70 € al mese. No agenzie, no subaffitto.",
            'price' => 780, 'condition' => 'buono', 'region' => 'Piemonte', 'city' => 'Torino', 'postal_code' => '10125',
            'views' => 330, 'days_ago' => 11, 'negotiable' => false, 'shipping' => false,
        ], ['images/listings/loft.jpg']);

        $l['bike_bologna'] = $makeListing($chiara, $categories['sport-tempo-libero'], [
            'title' => 'Bici da città taglia M, appena revisionata',
            'description' => "Bici da città taglia M, telaio in acciaio color crema, tre rapporti al mozzo, parafanghi e portapacchi. Revisione completa eseguita dal meccanico sotto casa: freni, catena e copertoni nuovi. Perfetta per andare all'università o al lavoro. Vendo perché ho preso una bici elettrica. Ritiro a Bologna, zona universitaria.",
            'price' => 140, 'condition' => 'buono', 'region' => 'Emilia-Romagna', 'city' => 'Bologna', 'postal_code' => '40126',
            'views' => 205, 'days_ago' => 13, 'negotiable' => true, 'shipping' => false,
        ], ['images/listings/bike.jpg']);

        $l['guitar_classic'] = $makeListing($chiara, $categories['libri-musica-film'], [
            'title' => 'Chitarra classica da studio',
            'description' => "Chitarra classica da studio, tavola in abete, fondo in acero, ideale per chi inizia o per accompagnare il canto. Action bassa e comoda, corde nuove. Qualche segno sul retro, nessuna crepa. Include custodia rigida imbottita. Spedisco oppure consegno a mano a Bologna.",
            'price' => 85, 'condition' => 'buono', 'region' => 'Emilia-Romagna', 'city' => 'Bologna', 'postal_code' => '40126',
            'views' => 130, 'days_ago' => 16, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/guitar.jpg']);

        $l['vinyl_lot'] = $makeListing($davide, $categories['collezionismo-arte'], [
            'title' => 'Lotto di 20 vinili anni \'80',
            'description' => "Lotto di 20 dischi in vinile degli anni Ottanta, generi vari: pop, rock e italo disco. Condizioni generali buone, alcuni con copertine vissute ma dischi suonabili senza salti. Elenco completo su richiesta. Vendo in blocco, non singolarmente. Spedisco in box rigido oppure ritiro a Firenze.",
            'price' => 90, 'condition' => 'buono', 'region' => 'Toscana', 'city' => 'Firenze', 'postal_code' => '50122',
            'views' => 170, 'days_ago' => 15, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/vinyl.jpg']);

        $l['stroller_trio'] = $makeListing($chiara, $categories['bambini-neonati'], [
            'title' => 'Passeggino trio completo con ovetto',
            'description' => "Trio completo: passeggino, carrozzina e ovetto omologato per auto. Colore beige, telaio in alluminio, ruote grandi per terreni sconnessi. Usato per un solo bambino, tutto pulito e completo di copertura antipioggia e zanzariera. Ingombra in cantina, vendo a chi ne ha davvero bisogno. Ritiro a Bologna.",
            'price' => 160, 'condition' => 'buono', 'region' => 'Emilia-Romagna', 'city' => 'Bologna', 'postal_code' => '40125',
            'views' => 145, 'days_ago' => 18, 'negotiable' => true, 'shipping' => false,
        ], ['images/listings/stroller.jpg']);

        $l['desks_demo'] = $makeListing($demo, $categories['casa-arredamento'], [
            'title' => 'Coppia di scrivanie in rovere',
            'description' => "Due scrivanie identiche in rovere, perfette per una postazione doppia in camera o in ufficio. Ognuna misura 110 x 55 cm, con un cassetto e passacavi sul retro. Piccoli segni sui piani, struttura solidissima. Vendo in coppia, ritiro a Milano zona Navigli.",
            'price' => 190, 'condition' => 'buono', 'region' => 'Lombardia', 'city' => 'Milano', 'postal_code' => '20144',
            'views' => 115, 'days_ago' => 20, 'status' => 'reserved', 'negotiable' => true, 'shipping' => false,
        ], ['images/listings/desk.jpg']);

        $l['coffee'] = $makeListing($luca, $categories['casa-arredamento'], [
            'title' => 'Macchina caffè espresso professionale',
            'description' => "Macchina caffè espresso con gruppo professionale e lancia vapore, corpo in acciaio inox. Sempre decalcificata ogni due mesi, guarnizioni nuove. Fa un espresso cremoso come al bar. Include portafiltro, due filtri, pressino e caraffa per il latte. Vendo per mancanza di spazio in cucina. Ritiro a Roma o spedizione.",
            'price' => 210, 'condition' => 'ottimo', 'region' => 'Lazio', 'city' => 'Roma', 'postal_code' => '00154',
            'views' => 225, 'days_ago' => 17, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/coffee.jpg']);

        $l['coffee_capsules'] = $makeListing($sofia, $categories['casa-arredamento'], [
            'title' => 'Macchina caffè a capsule, poco usata',
            'description' => "Macchina caffè a capsule compatta, colore crema. Usata per meno di sei mesi, funziona perfettamente. Include 20 capsule miste regalate dal rivenditore. Perfetta per l'ufficio o per una cucina piccola. Spedisco con imballo protettivo.",
            'price' => 45, 'condition' => 'come_nuovo', 'region' => 'Piemonte', 'city' => 'Torino', 'postal_code' => '10129',
            'views' => 85, 'days_ago' => 22, 'negotiable' => false, 'shipping' => true,
        ], ['images/listings/coffee.jpg']);

        $l['sneakers_suspended'] = $makeListing($elisa, $categories['abbigliamento-accessori'], [
            'title' => 'Sneakers running taglia 43',
            'description' => "Sneakers da running taglia 43, usate pochissimo. Suola ammortizzata, tomaia traspirante. Vendo per taglia sbagliata. Spedizione veloce in tutta Italia, pagamento solo amici e parenti.",
            'price' => 35, 'condition' => 'buono', 'region' => 'Puglia', 'city' => 'Bari', 'postal_code' => '70121',
            'views' => 60, 'days_ago' => 25, 'status' => 'suspended', 'negotiable' => false, 'shipping' => true,
        ], ['images/listings/sneakers.jpg']);

        $l['monitor_office'] = $makeListing($matteo, $categories['elettronica'], [
            'title' => 'Monitor 27\'\' per ufficio, full HD',
            'description' => "Monitor da 27 pollici full HD, pannello IPS, ingressi HDMI e VGA, base regolabile in altezza. Usato in ufficio per due anni, nessun pixel morto. Include cavo HDMI e alimentatore. Ottimo per smart working, studio o come secondo schermo. Spedizione in imballo protettivo.",
            'price' => 110, 'condition' => 'buono', 'region' => 'Campania', 'city' => 'Napoli', 'postal_code' => '80128',
            'views' => 135, 'days_ago' => 21, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/monitor.jpg']);

        $l['lamps_pair'] = $makeListing($davide, $categories['casa-arredamento'], [
            'title' => 'Lampade da comodino in vetro, coppia',
            'description' => "Coppia di lampade da comodino in vetro satinato ambra, luce calda, interruttore a pulsante sul cavo. Altezza 30 cm, diametro 24 cm. Comprate per la camera degli ospiti e usate pochissimo. Nessun difetto. Vendo in coppia, spedizione inclusa in imballo imbottito.",
            'price' => 60, 'condition' => 'come_nuovo', 'region' => 'Toscana', 'city' => 'Firenze', 'postal_code' => '50122',
            'views' => 95, 'days_ago' => 24, 'negotiable' => true, 'shipping' => true,
        ], ['images/listings/lamp.jpg']);

        /*
        |--------------------------------------------------------------------------
        | Preferiti
        |--------------------------------------------------------------------------
        */

        $favoriteData = [
            [$demo, $l['fiat']],
            [$demo, $l['sofa']],
            [$demo, $l['loft']],
            [$demo, $l['camera']],
            [$demo, $l['coffee']],
            [$luca, $l['bike']],
            [$matteo, $l['bike']],
            [$matteo, $l['lamp']],
            [$matteo, $l['sneakers']],
            [$chiara, $l['bike']],
            [$chiara, $l['sofa']],
            [$sofia, $l['bike']],
            [$sofia, $l['lamp']],
            [$davide, $l['sneakers']],
            [$luca, $l['iphone14']],
            [$davide, $l['camera']],
        ];

        foreach ($favoriteData as [$user, $listing]) {
            Favorite::firstOrCreate([
                'user_id' => $user->id,
                'listing_id' => $listing->id,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Conversazioni e messaggi
        |--------------------------------------------------------------------------
        */

        $addMessage = function (Conversation $conversation, User $sender, string $body, Carbon $at, bool $readByOther = true): Message {
            $message = $conversation->messages()->create([
                'sender_id' => $sender->id,
                'body' => $body,
                'read_at' => $readByOther ? $at->copy()->addMinutes(20) : null,
            ]);

            $message->timestamps = false;
            $message->forceFill(['created_at' => $at, 'updated_at' => $at])->save();
            $message->timestamps = true;

            return $message;
        };

        $makeConversation = function (Listing $listing, User $buyer, User $seller, array $messages) use ($addMessage): Conversation {
            $conversation = Conversation::create([
                'listing_id' => $listing->id,
                'buyer_id' => $buyer->id,
                'seller_id' => $seller->id,
                'last_message_at' => now(),
            ]);

            foreach ($messages as [$sender, $body, $at, $read]) {
                $addMessage($conversation, $sender, $body, $at, $read);
            }

            $conversation->update(['last_message_at' => end($messages)[2]]);

            return $conversation;
        };

        $convFiat = $makeConversation($l['fiat'], $demo, $luca, [
            [$demo, 'Ciao Luca, la Fiat è ancora disponibile? Sono interessata a vederla questo fine settimana.', now()->subDays(2)->setTime(10, 15), true],
            [$luca, 'Ciao Giulia! Sì, disponibile. Posso fartela vedere sabato mattina, così la provi con calma.', now()->subDays(1)->setTime(18, 40), true],
            [$demo, 'Perfetto, sabato mattina va benissimo. Posso portare un amico che se ne intende?', now()->subHours(5)->setTime(12, 20), true],
            [$luca, 'Certo Giulia, sabato alle 10 ci troviamo in via Ostiense 142. Mandami un messaggio quando arrivi!', now()->subMinutes(25), false],
        ]);

        $convSofa = $makeConversation($l['sofa'], $demo, $sofia, [
            [$demo, 'Ciao Sofia, il divano è ancora disponibile? Mi piace molto il colore.', now()->subDays(3)->setTime(9, 30), true],
            [$sofia, 'Ciao Giulia, sì! È in ottime condizioni, lo vendo solo perché cambio casa.', now()->subDays(3)->setTime(11, 5), true],
            [$demo, 'Perfetto, ci sentiamo venerdì per l\'indirizzo. Grazie!', now()->subDay()->setTime(15, 10), true],
        ]);

        $convBike = $makeConversation($l['bike'], $chiara, $demo, [
            [$chiara, 'Ciao Giulia, la bici è ancora in vendita? Sono alta 1,70 m, può andare bene?', now()->subHours(6), true],
            [$demo, 'Ciao Chiara, sì è disponibile! Per 1,70 m è perfetta, la uso io che sono 1,68.', now()->subHours(4), true],
            [$chiara, 'Fantastico, posso passare domani pomeriggio a Porta Romana?', now()->subHours(2), false],
        ]);

        $convLamp = $makeConversation($l['lamp'], $matteo, $demo, [
            [$matteo, 'Ciao! La lampada è ancora disponibile? Spediresti a Napoli?', now()->subDay()->setTime(14, 0), true],
            [$demo, 'Ciao Matteo, sì disponibile. Spedizione con corriere assicurato a 12 €, dimmi pure.', now()->subHours(22), true],
            [$matteo, 'Perfetto, la prendo. Come preferisci per il pagamento?', now()->subHours(20), false],
        ]);

        $convCamera = $makeConversation($l['camera'], $chiara, $luca, [
            [$chiara, 'Buongiorno Luca, la fotocamera è adatta a chi è alle prime armi?', now()->subDays(4)->setTime(10, 0), true],
            [$luca, 'Ciao Chiara, assolutamente sì: è semplice da usare e l\'obiettivo fisso aiuta a imparare.', now()->subDays(4)->setTime(10, 45), true],
            [$chiara, 'Grazie mille, ci penso e ti faccio sapere entro il weekend.', now()->subDays(3)->setTime(9, 20), true],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Recensioni
        |--------------------------------------------------------------------------
        */

        $makeReview = function (User $reviewer, User $seller, ?Listing $listing, int $rating, string $body, int $daysAgo, bool $visible = true): Review {
            $review = Review::updateOrCreate(
                ['reviewer_id' => $reviewer->id, 'seller_id' => $seller->id],
                ['listing_id' => $listing?->id, 'rating' => $rating, 'body' => $body, 'is_visible' => $visible]
            );

            $review->timestamps = false;
            $review->forceFill([
                'created_at' => now()->subDays($daysAgo)->setTime(17, 30),
                'updated_at' => now()->subDays($daysAgo)->setTime(17, 30),
            ])->save();
            $review->timestamps = true;

            return $review;
        };

        $makeReview($chiara, $demo, $l['guitar_sold'], 5, 'Giulia è stata gentilissima e precisa. La chitarra era esattamente come descritta, anzi meglio. Consigliatissima!', 10);
        $makeReview($matteo, $demo, $l['lamp'], 5, 'Lampada arrivata in due giorni, imballata con cura. Comunicazione rapida e cordiale.', 6);
        $makeReview($demo, $luca, $l['fiat'], 5, 'Luca è un venditore serio: mi ha fatto provare l\'auto con calma e mi ha mostrato tutti i tagliandi.', 3);
        $makeReview($sofia, $luca, $l['camera'], 4, 'Persona disponibile e onesta. Piccolo ritardo all\'appuntamento ma niente di grave.', 8);
        $makeReview($luca, $sofia, $l['sofa'], 5, 'Divano stupendo e Sofia è stata molto disponibile anche per il trasporto. Grazie!', 5);
        $makeReview($chiara, $sofia, $l['desk'], 4, 'Scrivania bellissima, corrisponde alla descrizione. Consegna puntuale.', 7);
        $makeReview($davide, $matteo, $l['monitor'], 5, 'Monitor perfetto, imballo originale e spedizione veloce. Ragazzo affidabile.', 9);
        $makeReview($chiara, $matteo, $l['iphone14'], 5, 'iPhone impeccabile, Matteo ha risposto a tutte le domande prima di spedire.', 4);
        $makeReview($luca, $chiara, $l['bike_bologna'], 4, 'Bici revisionata davvero bene. Chiara è stata precisa e puntuale.', 6);
        $makeReview($demo, $davide, $l['vinyl'], 5, 'Giradischi meraviglioso, suona che è una meraviglia. Davide è un vero appassionato.', 12);
        $makeReview($sofia, $davide, $l['lamps_pair'], 5, 'Lampade curate nei minimi dettagli, imballaggio impeccabile.', 15);

        /*
        |--------------------------------------------------------------------------
        | Segnalazioni
        |--------------------------------------------------------------------------
        */

        $makeReport = function (Listing $listing, ?User $user, string $reason, ?string $details, string $status, ?string $adminNote, int $daysAgo, ?Carbon $resolvedAt = null): Report {
            $report = Report::create([
                'listing_id' => $listing->id,
                'user_id' => $user?->id,
                'reason' => $reason,
                'details' => $details,
                'status' => $status,
                'admin_note' => $adminNote,
                'resolved_at' => $resolvedAt,
            ]);

            $report->timestamps = false;
            $report->forceFill([
                'created_at' => now()->subDays($daysAgo),
                'updated_at' => $resolvedAt ?? now()->subDays($daysAgo),
            ])->save();
            $report->timestamps = true;

            return $report;
        };

        $makeReport(
            $l['sneakers_suspended'],
            $demo,
            'truffa',
            'Chiede pagamento anticipato con bonifico e dice di spedire solo dopo il pagamento. Il prezzo è troppo basso per essere vero.',
            'open',
            null,
            1,
        );

        $makeReport(
            $l['iphone13'],
            $sofia,
            'prezzo_ingannevole',
            'Nella descrizione si parla di 128 GB, ma nelle foto la confezione sembra quella da 256 GB. Vorrei chiarisse.',
            'open',
            null,
            0,
        );

        $makeReport(
            $l['bike_bologna'],
            $luca,
            'categoria_sbagliata',
            'Questo annuncio era comparso in Elettronica invece che in Sport e Tempo libero.',
            'resolved',
            'Annuncio verificato e spostato nella categoria corretta. Nessun contenuto illecito.',
            4,
            now()->subDays(2),
        );

        /*
        |--------------------------------------------------------------------------
        | Notifiche dimostrative
        |--------------------------------------------------------------------------
        */

        $demo->notify(new MarketplaceNotification(
            'Nuovo messaggio da Luca Bianchi',
            'Certo Giulia, sabato alle 10 ci troviamo in via Ostiense 142. Mandami un messaggio quando arrivi!',
            route('conversations.show', $convFiat, false),
            'message',
        ));

        $demo->notify(new MarketplaceNotification(
            'Nuovo messaggio da Chiara Conti',
            'Fantastico, posso passare domani pomeriggio a Porta Romana?',
            route('conversations.show', $convBike, false),
            'message',
        ));

        $demo->notify(new MarketplaceNotification(
            'Nuovo messaggio da Matteo Esposito',
            'Perfetto, la prendo. Come preferisci per il pagamento?',
            route('conversations.show', $convLamp, false),
            'message',
        ));

        $demo->notify(new MarketplaceNotification(
            'Nuova recensione da Chiara Conti',
            'Giulia è stata gentilissima e precisa. La chitarra era esattamente come descritta, anzi meglio. Consigliatissima!',
            route('sellers.show', $demo, false).'#recensioni',
            'star',
        ));
    }
}
