<?php

namespace App\Service\Geography;

class MapDataProvider
{
    public function getCountrySvgMapping(): array
    {
        return [
            'AF' => 'Afghanistan',
            'ZA' => 'Afrique du Sud',
            'AL' => 'Albanie',
            'DZ' => 'Algérie',
            'DE' => 'Allemagne',
            'AO' => 'Angola',
            'SA' => 'Arabie saoudite',
            'AR' => 'Argentine',
            'AM' => 'Arménie',
            'AU' => 'Australie',
            'AT' => 'Autriche',
            'AZ' => 'Azerbaïdjan',
            'BD' => 'Bangladesh',
            'BE' => 'Belgique',
            'BY' => 'Biélorussie',
            'BO' => 'Bolivie',
            'BA' => 'Bosnie-Herzégovine',
            'BW' => 'Botswana',
            'BR' => 'Brésil',
            'BG' => 'Bulgarie',
            'BF' => 'Burkina Faso',
            'KH' => 'Cambodge',
            'CM' => 'Cameroun',
            'CA' => 'Canada',
            'CL' => 'Chili',
            'CN' => 'Chine',
            'CO' => 'Colombie',
            'KP' => 'Corée du Nord',
            'KR' => 'Corée du Sud',
            'CR' => 'Costa Rica',
            'CI' => 'Côte d\'Ivoire',
            'HR' => 'Croatie',
            'CU' => 'Cuba',
            'DK' => 'Danemark',
            'EG' => 'Égypte',
            'AE' => 'Émirats arabes unis',
            'EC' => 'Équateur',
            'ES' => 'Espagne',
            'EE' => 'Estonie',
            'US' => 'États-Unis',
            'ET' => 'Éthiopie',
            'FI' => 'Finlande',
            'FR' => 'France',
            'GA' => 'Gabon',
            'GE' => 'Géorgie',
            'GH' => 'Ghana',
            'GR' => 'Grèce',
            'GT' => 'Guatemala',
            'GN' => 'Guinée',
            'HT' => 'Haïti',
            'HN' => 'Honduras',
            'HU' => 'Hongrie',
            'IN' => 'Inde',
            'ID' => 'Indonésie',
            'IQ' => 'Irak',
            'IR' => 'Iran',
            'IE' => 'Irlande',
            'IS' => 'Islande',
            'IL' => 'Israël',
            'IT' => 'Italie',
            'JM' => 'Jamaïque',
            'JP' => 'Japon',
            'JO' => 'Jordanie',
            'KZ' => 'Kazakhstan',
            'KE' => 'Kenya',
            'KW' => 'Koweït',
            'LA' => 'Laos',
            'LV' => 'Lettonie',
            'LB' => 'Liban',
            'LY' => 'Libye',
            'LT' => 'Lituanie',
            'LU' => 'Luxembourg',
            'MG' => 'Madagascar',
            'MY' => 'Malaisie',
            'ML' => 'Mali',
            'MA' => 'Maroc',
            'MX' => 'Mexique',
            'MD' => 'Moldavie',
            'MN' => 'Mongolie',
            'ME' => 'Monténégro',
            'MZ' => 'Mozambique',
            'MM' => 'Myanmar',
            'NP' => 'Népal',
            'NI' => 'Nicaragua',
            'NE' => 'Niger',
            'NG' => 'Nigeria',
            'NO' => 'Norvège',
            'NZ' => 'Nouvelle-Zélande',
            'OM' => 'Oman',
            'UG' => 'Ouganda',
            'UZ' => 'Ouzbékistan',
            'PK' => 'Pakistan',
            'PA' => 'Panama',
            'PY' => 'Paraguay',
            'NL' => 'Pays-Bas',
            'PE' => 'Pérou',
            'PH' => 'Philippines',
            'PL' => 'Pologne',
            'PT' => 'Portugal',
            'QA' => 'Qatar',
            'DO' => 'République dominicaine',
            'CZ' => 'République tchèque',
            'RO' => 'Roumanie',
            'GB' => 'Royaume-Uni',
            'RU' => 'Russie',
            'RW' => 'Rwanda',
            'SV' => 'Salvador',
            'SN' => 'Sénégal',
            'RS' => 'Serbie',
            'SG' => 'Singapour',
            'SK' => 'Slovaquie',
            'SI' => 'Slovénie',
            'SO' => 'Somalie',
            'SD' => 'Soudan',
            'LK' => 'Sri Lanka',
            'SE' => 'Suède',
            'CH' => 'Suisse',
            'SY' => 'Syrie',
            'TW' => 'Taïwan',
            'TZ' => 'Tanzanie',
            'TD' => 'Tchad',
            'TH' => 'Thaïlande',
            'TG' => 'Togo',
            'TN' => 'Tunisie',
            'TR' => 'Turquie',
            'UA' => 'Ukraine',
            'UY' => 'Uruguay',
            'VE' => 'Venezuela',
            'VN' => 'Viêt Nam',
            'YE' => 'Yémen',
            'ZM' => 'Zambie',
            'ZW' => 'Zimbabwe',
        ];
    }

    public function generateQuestions(int $count = 10): array
    {
        $mapping = $this->getCountrySvgMapping();
        $entries = [];
        foreach ($mapping as $svgId => $country) {
            $entries[] = ['svgId' => $svgId, 'country' => $country];
        }
        shuffle($entries);
        $questions = [];

        for ($i = 0; $i < min($count, count($entries)); $i++) {
            $correct = $entries[$i];
            $wrongPool = array_values(array_filter($entries, fn($e) => $e['svgId'] !== $correct['svgId']));
            shuffle($wrongPool);
            $wrong = array_slice($wrongPool, 0, 3);

            $options = array_map(fn($w) => $w['country'], $wrong);
            $options[] = $correct['country'];
            shuffle($options);

            $questions[] = [
                'question' => 'Quel est ce pays ?',
                'svgId' => $correct['svgId'],
                'options' => array_values($options),
                'answer' => $correct['country'],
            ];
        }

        return $questions;
    }
}
