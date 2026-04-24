<?php

namespace App\Service\Geography;

class CapitalsDataProvider
{
    public function getAll(): array
    {
        return [
            ['country' => 'Afghanistan', 'capital' => 'Kaboul', 'code' => 'af'],
            ['country' => 'Afrique du Sud', 'capital' => 'Pretoria', 'code' => 'za'],
            ['country' => 'Albanie', 'capital' => 'Tirana', 'code' => 'al'],
            ['country' => 'Algérie', 'capital' => 'Alger', 'code' => 'dz'],
            ['country' => 'Allemagne', 'capital' => 'Berlin', 'code' => 'de'],
            ['country' => 'Andorre', 'capital' => 'Andorre-la-Vieille', 'code' => 'ad'],
            ['country' => 'Angola', 'capital' => 'Luanda', 'code' => 'ao'],
            ['country' => 'Arabie saoudite', 'capital' => 'Riyad', 'code' => 'sa'],
            ['country' => 'Argentine', 'capital' => 'Buenos Aires', 'code' => 'ar'],
            ['country' => 'Arménie', 'capital' => 'Erevan', 'code' => 'am'],
            ['country' => 'Australie', 'capital' => 'Canberra', 'code' => 'au'],
            ['country' => 'Autriche', 'capital' => 'Vienne', 'code' => 'at'],
            ['country' => 'Azerbaïdjan', 'capital' => 'Bakou', 'code' => 'az'],
            ['country' => 'Bangladesh', 'capital' => 'Dacca', 'code' => 'bd'],
            ['country' => 'Belgique', 'capital' => 'Bruxelles', 'code' => 'be'],
            ['country' => 'Bénin', 'capital' => 'Porto-Novo', 'code' => 'bj'],
            ['country' => 'Biélorussie', 'capital' => 'Minsk', 'code' => 'by'],
            ['country' => 'Bolivie', 'capital' => 'Sucre', 'code' => 'bo'],
            ['country' => 'Bosnie-Herzégovine', 'capital' => 'Sarajevo', 'code' => 'ba'],
            ['country' => 'Botswana', 'capital' => 'Gaborone', 'code' => 'bw'],
            ['country' => 'Brésil', 'capital' => 'Brasília', 'code' => 'br'],
            ['country' => 'Bulgarie', 'capital' => 'Sofia', 'code' => 'bg'],
            ['country' => 'Burkina Faso', 'capital' => 'Ouagadougou', 'code' => 'bf'],
            ['country' => 'Cambodge', 'capital' => 'Phnom Penh', 'code' => 'kh'],
            ['country' => 'Cameroun', 'capital' => 'Yaoundé', 'code' => 'cm'],
            ['country' => 'Canada', 'capital' => 'Ottawa', 'code' => 'ca'],
            ['country' => 'Chili', 'capital' => 'Santiago', 'code' => 'cl'],
            ['country' => 'Chine', 'capital' => 'Pékin', 'code' => 'cn'],
            ['country' => 'Chypre', 'capital' => 'Nicosie', 'code' => 'cy'],
            ['country' => 'Colombie', 'capital' => 'Bogota', 'code' => 'co'],
            ['country' => 'Corée du Nord', 'capital' => 'Pyongyang', 'code' => 'kp'],
            ['country' => 'Corée du Sud', 'capital' => 'Séoul', 'code' => 'kr'],
            ['country' => 'Costa Rica', 'capital' => 'San José', 'code' => 'cr'],
            ['country' => 'Côte d\'Ivoire', 'capital' => 'Yamoussoukro', 'code' => 'ci'],
            ['country' => 'Croatie', 'capital' => 'Zagreb', 'code' => 'hr'],
            ['country' => 'Cuba', 'capital' => 'La Havane', 'code' => 'cu'],
            ['country' => 'Danemark', 'capital' => 'Copenhague', 'code' => 'dk'],
            ['country' => 'Égypte', 'capital' => 'Le Caire', 'code' => 'eg'],
            ['country' => 'Émirats arabes unis', 'capital' => 'Abou Dabi', 'code' => 'ae'],
            ['country' => 'Équateur', 'capital' => 'Quito', 'code' => 'ec'],
            ['country' => 'Espagne', 'capital' => 'Madrid', 'code' => 'es'],
            ['country' => 'Estonie', 'capital' => 'Tallinn', 'code' => 'et'],
            ['country' => 'États-Unis', 'capital' => 'Washington', 'code' => 'us'],
            ['country' => 'Éthiopie', 'capital' => 'Addis-Abeba', 'code' => 'et'],
            ['country' => 'Finlande', 'capital' => 'Helsinki', 'code' => 'fi'],
            ['country' => 'France', 'capital' => 'Paris', 'code' => 'fr'],
            ['country' => 'Gabon', 'capital' => 'Libreville', 'code' => 'ga'],
            ['country' => 'Géorgie', 'capital' => 'Tbilissi', 'code' => 'ge'],
            ['country' => 'Ghana', 'capital' => 'Accra', 'code' => 'gh'],
            ['country' => 'Grèce', 'capital' => 'Athènes', 'code' => 'gr'],
            ['country' => 'Guatemala', 'capital' => 'Guatemala', 'code' => 'gt'],
            ['country' => 'Guinée', 'capital' => 'Conakry', 'code' => 'gn'],
            ['country' => 'Haïti', 'capital' => 'Port-au-Prince', 'code' => 'ht'],
            ['country' => 'Honduras', 'capital' => 'Tegucigalpa', 'code' => 'hn'],
            ['country' => 'Hongrie', 'capital' => 'Budapest', 'code' => 'hu'],
            ['country' => 'Inde', 'capital' => 'New Delhi', 'code' => 'in'],
            ['country' => 'Indonésie', 'capital' => 'Jakarta', 'code' => 'id'],
            ['country' => 'Irak', 'capital' => 'Bagdad', 'code' => 'iq'],
            ['country' => 'Iran', 'capital' => 'Téhéran', 'code' => 'ir'],
            ['country' => 'Irlande', 'capital' => 'Dublin', 'code' => 'ie'],
            ['country' => 'Islande', 'capital' => 'Reykjavik', 'code' => 'is'],
            ['country' => 'Israël', 'capital' => 'Jérusalem', 'code' => 'il'],
            ['country' => 'Italie', 'capital' => 'Rome', 'code' => 'it'],
            ['country' => 'Jamaïque', 'capital' => 'Kingston', 'code' => 'jm'],
            ['country' => 'Japon', 'capital' => 'Tokyo', 'code' => 'jp'],
            ['country' => 'Jordanie', 'capital' => 'Amman', 'code' => 'jo'],
            ['country' => 'Kazakhstan', 'capital' => 'Astana', 'code' => 'kz'],
            ['country' => 'Kenya', 'capital' => 'Nairobi', 'code' => 'ke'],
            ['country' => 'Koweït', 'capital' => 'Koweït', 'code' => 'kw'],
            ['country' => 'Laos', 'capital' => 'Vientiane', 'code' => 'la'],
            ['country' => 'Lettonie', 'capital' => 'Riga', 'code' => 'lv'],
            ['country' => 'Liban', 'capital' => 'Beyrouth', 'code' => 'lb'],
            ['country' => 'Libye', 'capital' => 'Tripoli', 'code' => 'ly'],
            ['country' => 'Lituanie', 'capital' => 'Vilnius', 'code' => 'lt'],
            ['country' => 'Luxembourg', 'capital' => 'Luxembourg', 'code' => 'lu'],
            ['country' => 'Madagascar', 'capital' => 'Antananarivo', 'code' => 'mg'],
            ['country' => 'Malaisie', 'capital' => 'Kuala Lumpur', 'code' => 'my'],
            ['country' => 'Mali', 'capital' => 'Bamako', 'code' => 'ml'],
            ['country' => 'Malte', 'capital' => 'La Valette', 'code' => 'mt'],
            ['country' => 'Maroc', 'capital' => 'Rabat', 'code' => 'ma'],
            ['country' => 'Mexique', 'capital' => 'Mexico', 'code' => 'mx'],
            ['country' => 'Moldavie', 'capital' => 'Chișinău', 'code' => 'md'],
            ['country' => 'Monaco', 'capital' => 'Monaco', 'code' => 'mc'],
            ['country' => 'Mongolie', 'capital' => 'Oulan-Bator', 'code' => 'mn'],
            ['country' => 'Monténégro', 'capital' => 'Podgorica', 'code' => 'me'],
            ['country' => 'Mozambique', 'capital' => 'Maputo', 'code' => 'mz'],
            ['country' => 'Myanmar', 'capital' => 'Naypyidaw', 'code' => 'mm'],
            ['country' => 'Népal', 'capital' => 'Katmandou', 'code' => 'np'],
            ['country' => 'Nicaragua', 'capital' => 'Managua', 'code' => 'ni'],
            ['country' => 'Niger', 'capital' => 'Niamey', 'code' => 'ne'],
            ['country' => 'Nigeria', 'capital' => 'Abuja', 'code' => 'ng'],
            ['country' => 'Norvège', 'capital' => 'Oslo', 'code' => 'no'],
            ['country' => 'Nouvelle-Zélande', 'capital' => 'Wellington', 'code' => 'nz'],
            ['country' => 'Oman', 'capital' => 'Mascate', 'code' => 'om'],
            ['country' => 'Ouganda', 'capital' => 'Kampala', 'code' => 'ug'],
            ['country' => 'Ouzbékistan', 'capital' => 'Tachkent', 'code' => 'uz'],
            ['country' => 'Pakistan', 'capital' => 'Islamabad', 'code' => 'pk'],
            ['country' => 'Panama', 'capital' => 'Panama', 'code' => 'pa'],
            ['country' => 'Paraguay', 'capital' => 'Asunción', 'code' => 'py'],
            ['country' => 'Pays-Bas', 'capital' => 'Amsterdam', 'code' => 'nl'],
            ['country' => 'Pérou', 'capital' => 'Lima', 'code' => 'pe'],
            ['country' => 'Philippines', 'capital' => 'Manille', 'code' => 'ph'],
            ['country' => 'Pologne', 'capital' => 'Varsovie', 'code' => 'pl'],
            ['country' => 'Portugal', 'capital' => 'Lisbonne', 'code' => 'pt'],
            ['country' => 'Qatar', 'capital' => 'Doha', 'code' => 'qa'],
            ['country' => 'République dominicaine', 'capital' => 'Saint-Domingue', 'code' => 'do'],
            ['country' => 'République tchèque', 'capital' => 'Prague', 'code' => 'cz'],
            ['country' => 'Roumanie', 'capital' => 'Bucarest', 'code' => 'ro'],
            ['country' => 'Royaume-Uni', 'capital' => 'Londres', 'code' => 'gb'],
            ['country' => 'Russie', 'capital' => 'Moscou', 'code' => 'ru'],
            ['country' => 'Rwanda', 'capital' => 'Kigali', 'code' => 'rw'],
            ['country' => 'Salvador', 'capital' => 'San Salvador', 'code' => 'sv'],
            ['country' => 'Sénégal', 'capital' => 'Dakar', 'code' => 'sn'],
            ['country' => 'Serbie', 'capital' => 'Belgrade', 'code' => 'rs'],
            ['country' => 'Singapour', 'capital' => 'Singapour', 'code' => 'sg'],
            ['country' => 'Slovaquie', 'capital' => 'Bratislava', 'code' => 'sk'],
            ['country' => 'Slovénie', 'capital' => 'Ljubljana', 'code' => 'si'],
            ['country' => 'Somalie', 'capital' => 'Mogadiscio', 'code' => 'so'],
            ['country' => 'Soudan', 'capital' => 'Khartoum', 'code' => 'sd'],
            ['country' => 'Sri Lanka', 'capital' => 'Sri Jayawardenapura', 'code' => 'lk'],
            ['country' => 'Suède', 'capital' => 'Stockholm', 'code' => 'se'],
            ['country' => 'Suisse', 'capital' => 'Berne', 'code' => 'ch'],
            ['country' => 'Syrie', 'capital' => 'Damas', 'code' => 'sy'],
            ['country' => 'Taïwan', 'capital' => 'Taipei', 'code' => 'tw'],
            ['country' => 'Tanzanie', 'capital' => 'Dodoma', 'code' => 'tz'],
            ['country' => 'Tchad', 'capital' => 'N\'Djaména', 'code' => 'td'],
            ['country' => 'Thaïlande', 'capital' => 'Bangkok', 'code' => 'th'],
            ['country' => 'Togo', 'capital' => 'Lomé', 'code' => 'tg'],
            ['country' => 'Tunisie', 'capital' => 'Tunis', 'code' => 'tn'],
            ['country' => 'Turquie', 'capital' => 'Ankara', 'code' => 'tr'],
            ['country' => 'Ukraine', 'capital' => 'Kiev', 'code' => 'ua'],
            ['country' => 'Uruguay', 'capital' => 'Montevideo', 'code' => 'uy'],
            ['country' => 'Venezuela', 'capital' => 'Caracas', 'code' => 've'],
            ['country' => 'Viêt Nam', 'capital' => 'Hanoï', 'code' => 'vn'],
            ['country' => 'Yémen', 'capital' => 'Sanaa', 'code' => 'ye'],
            ['country' => 'Zambie', 'capital' => 'Lusaka', 'code' => 'zm'],
            ['country' => 'Zimbabwe', 'capital' => 'Harare', 'code' => 'zw'],
        ];
    }

    public function generateQuestions(int $count = 10, string $mode = 'country_to_capital'): array
    {
        $all = $this->getAll();
        shuffle($all);
        $questions = [];

        for ($i = 0; $i < min($count, count($all)); $i++) {
            $correct = $all[$i];
            $wrongPool = array_values(array_filter($all, fn($item) => $item['country'] !== $correct['country']));
            shuffle($wrongPool);
            $wrong = array_slice($wrongPool, 0, 3);

            if ($mode === 'country_to_capital') {
                $options = array_map(fn($w) => $w['capital'], $wrong);
                $options[] = $correct['capital'];
                shuffle($options);
                $questions[] = [
                    'question' => 'Quelle est la capitale de ' . $correct['country'] . ' ?',
                    'options' => array_values($options),
                    'answer' => $correct['capital'],
                    'code' => $correct['code'],
                ];
            } else {
                $options = array_map(fn($w) => $w['country'], $wrong);
                $options[] = $correct['country'];
                shuffle($options);
                $questions[] = [
                    'question' => $correct['capital'] . ' est la capitale de quel pays ?',
                    'options' => array_values($options),
                    'answer' => $correct['country'],
                    'code' => $correct['code'],
                ];
            }
        }

        return $questions;
    }
}
