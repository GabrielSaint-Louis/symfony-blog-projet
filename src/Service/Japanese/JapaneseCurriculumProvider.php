<?php

namespace App\Service\Japanese;

class JapaneseCurriculumProvider
{
    public function getAllModules(): array
    {
        return [
            [
                'slug' => 'introduction',
                'title' => 'Introduction',
                'lessons' => [$this->lessonIntro()],
            ],
            [
                'slug' => 'hiragana-basics',
                'title' => 'Hiragana - Les bases',
                'lessons' => [
                    $this->lessonHiraganaVowels(),
                    $this->lessonHiraganaKa(),
                    $this->lessonHiraganaSa(),
                    $this->lessonHiraganaTa(),
                    $this->lessonHiraganaNa(),
                    $this->lessonHiraganaHa(),
                    $this->lessonHiraganaMa(),
                    $this->lessonHiraganaYa(),
                    $this->lessonHiraganaRa(),
                    $this->lessonHiraganaWa(),
                ],
            ],
            [
                'slug' => 'hiragana-variations',
                'title' => 'Hiragana - Variations',
                'lessons' => [
                    $this->lessonHiraganaDakuten(),
                    $this->lessonHiraganaHandakuten(),
                    $this->lessonHiraganaCombo(),
                ],
            ],
            [
                'slug' => 'katakana',
                'title' => 'Katakana',
                'lessons' => [
                    $this->lessonKatakanaBasic(),
                    $this->lessonKatakanaDakuten(),
                    $this->lessonKatakanaCombo(),
                ],
            ],
            [
                'slug' => 'numbers',
                'title' => 'Nombres',
                'lessons' => [
                    $this->lessonNumbers1to10(),
                    $this->lessonNumbers11to99(),
                    $this->lessonNumbers100to9999(),
                    $this->lessonNumbersSpecial(),
                ],
            ],
        ];
    }

    public function getAllLessons(): array
    {
        $lessons = [];
        foreach ($this->getAllModules() as $module) {
            foreach ($module['lessons'] as $lesson) {
                $lessons[] = $lesson;
            }
        }
        return $lessons;
    }

    public function getLesson(string $slug): ?array
    {
        foreach ($this->getAllLessons() as $lesson) {
            if ($lesson['slug'] === $slug) {
                return $lesson;
            }
        }
        return null;
    }

    public function getLessonCount(): int
    {
        return count($this->getAllLessons());
    }

    public function getNextLesson(string $currentSlug): ?array
    {
        $lessons = $this->getAllLessons();
        foreach ($lessons as $i => $lesson) {
            if ($lesson['slug'] === $currentSlug && isset($lessons[$i + 1])) {
                return $lessons[$i + 1];
            }
        }
        return null;
    }

    public function getPreviousLesson(string $currentSlug): ?array
    {
        $lessons = $this->getAllLessons();
        foreach ($lessons as $i => $lesson) {
            if ($lesson['slug'] === $currentSlug && $i > 0) {
                return $lessons[$i - 1];
            }
        }
        return null;
    }

    // ─── Module 1: Introduction ───

    private function lessonIntro(): array
    {
        return [
            'slug' => 'intro',
            'title' => 'Decouverte du japonais',
            'module' => 'Introduction',
            'moduleSlug' => 'introduction',
            'order' => 1,
            'description' => 'Les 3 systemes d\'ecriture, la logique des kana et les bases de prononciation.',
            'type' => 'theory',
            'characters' => [
                ['kana' => 'あ', 'romaji' => 'a', 'mnemonic' => 'Comme un "A" stylise', 'words' => ['あさ (asa) = matin', 'あめ (ame) = pluie']],
                ['kana' => 'ア', 'romaji' => 'a', 'mnemonic' => 'Un angle pointu comme un "A"', 'words' => ['アメリカ (amerika) = Amerique']],
            ],
            'theory' => '<h4>Les 3 systemes d\'ecriture</h4>
<p>Le japonais utilise trois systemes d\'ecriture complementaires :</p>
<ul>
<li><strong>Hiragana (ひらがな)</strong> : 46 caracteres de base pour les mots japonais natifs. Formes arrondies et fluides.</li>
<li><strong>Katakana (カタカナ)</strong> : 46 caracteres pour les mots etrangers et l\'emphase. Formes angulaires.</li>
<li><strong>Kanji (漢字)</strong> : caracteres chinois pour les concepts. Il en existe des milliers.</li>
</ul>
<h4>Comment fonctionnent les kana ?</h4>
<p>Les hiragana et katakana sont des syllabaires : chaque caractere represente une syllabe (un son). Ils sont organises en lignes basees sur les consonnes :</p>
<ul>
<li><strong>Voyelles</strong> : a, i, u, e, o</li>
<li><strong>Ligne K</strong> : ka, ki, ku, ke, ko</li>
<li><strong>Ligne S</strong> : sa, shi, su, se, so</li>
<li>...et ainsi de suite pour chaque consonne.</li>
</ul>
<h4>Prononciation</h4>
<p>Le japonais se prononce de maniere tres reguliere. Chaque voyelle a un seul son :</p>
<ul>
<li><strong>a</strong> comme dans "papa"</li>
<li><strong>i</strong> comme dans "pire"</li>
<li><strong>u</strong> comme dans "loup" (plus court)</li>
<li><strong>e</strong> comme dans "pe" (e ferme)</li>
<li><strong>o</strong> comme dans "pot"</li>
</ul>',
            'tips' => [
                'Les hiragana ont des formes arrondies, les katakana des formes angulaires.',
                'On commence toujours par les hiragana, puis les katakana.',
                'Chaque kana = une syllabe. Pas de lettre isolee (sauf les voyelles et "n").',
            ],
        ];
    }

    // ─── Module 2: Hiragana basics (10 lessons) ───

    private function lessonHiraganaVowels(): array
    {
        return [
            'slug' => 'hiragana-vowels',
            'title' => 'Les voyelles',
            'module' => 'Hiragana - Les bases',
            'moduleSlug' => 'hiragana-basics',
            'order' => 2,
            'description' => 'Les 5 sons fondamentaux du japonais.',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'あ', 'romaji' => 'a', 'mnemonic' => 'Un "a" avec un trait en plus', 'words' => ['あさ (asa) = matin', 'あめ (ame) = pluie']],
                ['kana' => 'い', 'romaji' => 'i', 'mnemonic' => 'Deux traits comme deux "i"', 'words' => ['いぬ (inu) = chien', 'いえ (ie) = maison']],
                ['kana' => 'う', 'romaji' => 'u', 'mnemonic' => 'Une bouche ouverte qui dit "ou"', 'words' => ['うみ (umi) = mer', 'うた (uta) = chanson']],
                ['kana' => 'え', 'romaji' => 'e', 'mnemonic' => 'Un "e" energique avec un chapeau', 'words' => ['えき (eki) = gare', 'えん (en) = yen']],
                ['kana' => 'お', 'romaji' => 'o', 'mnemonic' => 'Un bonhomme qui dit "oh!"', 'words' => ['おに (oni) = demon', 'おと (oto) = son']],
            ],
            'theory' => '<h4>Les 5 voyelles japonaises</h4>
<p>Les voyelles sont la base de tous les sons japonais. Chaque consonne se combine avec ces voyelles pour former des syllabes.</p>
<p>L\'ordre japonais est <strong>a, i, u, e, o</strong> (et non a, e, i, o, u comme en francais).</p>
<p>Ces 5 caracteres sont les plus simples et les plus utilises. Maitrisez-les avant de continuer !</p>',
            'tips' => [
                'Repetez chaque caractere a voix haute en l\'ecrivant.',
                'Le "u" japonais est plus court et moins arrondi que le "ou" francais.',
                'Le "e" se prononce toujours "e" ferme, jamais "eu".',
            ],
        ];
    }

    private function lessonHiraganaKa(): array
    {
        return [
            'slug' => 'hiragana-ka',
            'title' => 'Ligne Ka',
            'module' => 'Hiragana - Les bases',
            'moduleSlug' => 'hiragana-basics',
            'order' => 3,
            'description' => 'La consonne K combinee avec les 5 voyelles.',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'か', 'romaji' => 'ka', 'mnemonic' => 'Un "ka" comme une lame qui coupe', 'words' => ['かさ (kasa) = parapluie', 'かわ (kawa) = riviere']],
                ['kana' => 'き', 'romaji' => 'ki', 'mnemonic' => 'Une cle (key) avec des traits', 'words' => ['きく (kiku) = ecouter', 'きた (kita) = nord']],
                ['kana' => 'く', 'romaji' => 'ku', 'mnemonic' => 'Un bec d\'oiseau qui fait "cou"', 'words' => ['くち (kuchi) = bouche', 'くも (kumo) = nuage']],
                ['kana' => 'け', 'romaji' => 'ke', 'mnemonic' => 'Un portail (gate = "ke" en imaginant)', 'words' => ['けさ (kesa) = ce matin', 'けむり (kemuri) = fumee']],
                ['kana' => 'こ', 'romaji' => 'ko', 'mnemonic' => 'Deux traits horizontaux comme un "ko"', 'words' => ['こども (kodomo) = enfant', 'ここ (koko) = ici']],
            ],
            'theory' => '<h4>La ligne K : ka, ki, ku, ke, ko</h4>
<p>La ligne K est la premiere ligne de consonnes. Le son "k" se combine avec chaque voyelle. C\'est un son dur, identique au "k" francais.</p>
<p>Notez que l\'ordre suit toujours : consonne + a, i, u, e, o.</p>',
            'tips' => [
                'か (ka) est l\'un des caracteres les plus frequents en japonais.',
                'き (ki) peut aussi s\'ecrire sans connecter les traits du bas.',
                'Pratiquez l\'ecriture dans le bon ordre des traits.',
            ],
        ];
    }

    private function lessonHiraganaSa(): array
    {
        return [
            'slug' => 'hiragana-sa',
            'title' => 'Ligne Sa',
            'module' => 'Hiragana - Les bases',
            'moduleSlug' => 'hiragana-basics',
            'order' => 4,
            'description' => 'La consonne S avec une exception : し (shi).',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'さ', 'romaji' => 'sa', 'mnemonic' => 'Un "sa" comme une personne assise', 'words' => ['さくら (sakura) = cerisier', 'さかな (sakana) = poisson']],
                ['kana' => 'し', 'romaji' => 'shi', 'mnemonic' => 'Un hamecon (fish hook = "shi")', 'words' => ['しろ (shiro) = blanc', 'しま (shima) = ile']],
                ['kana' => 'す', 'romaji' => 'su', 'mnemonic' => 'Un fil avec une boucle', 'words' => ['すし (sushi) = sushi', 'すき (suki) = aimer']],
                ['kana' => 'せ', 'romaji' => 'se', 'mnemonic' => 'Un "se" avec un trait qui croise', 'words' => ['せかい (sekai) = monde', 'せんせい (sensei) = professeur']],
                ['kana' => 'そ', 'romaji' => 'so', 'mnemonic' => 'Un zigzag comme "so"', 'words' => ['そら (sora) = ciel', 'そと (soto) = dehors']],
            ],
            'theory' => '<h4>La ligne S : sa, shi, su, se, so</h4>
<p>Attention a la premiere irregularite ! Le son "si" n\'existe pas en japonais : il est remplace par <strong>し (shi)</strong>.</p>
<p>C\'est la meme consonne "s" mais devant le "i", elle se transforme en "sh" (comme "chien" sans le "t").</p>',
            'tips' => [
                'し (shi) et non "si" ! C\'est la premiere irregularite a retenir.',
                'す (su) se retrouve dans "sushi" et "suki" (aimer).',
                'せんせい (sensei = professeur) utilise deux caracteres de cette ligne.',
            ],
        ];
    }

    private function lessonHiraganaTa(): array
    {
        return [
            'slug' => 'hiragana-ta',
            'title' => 'Ligne Ta',
            'module' => 'Hiragana - Les bases',
            'moduleSlug' => 'hiragana-basics',
            'order' => 5,
            'description' => 'La consonne T avec deux exceptions : ち (chi) et つ (tsu).',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'た', 'romaji' => 'ta', 'mnemonic' => 'Ressemble a "ta" avec une croix', 'words' => ['たべる (taberu) = manger', 'たかい (takai) = cher/haut']],
                ['kana' => 'ち', 'romaji' => 'chi', 'mnemonic' => 'Un chiffre 5 a l\'envers = "chi"', 'words' => ['ちいさい (chiisai) = petit', 'ちず (chizu) = carte']],
                ['kana' => 'つ', 'romaji' => 'tsu', 'mnemonic' => 'Un smiley avec des cornes = "tsou"', 'words' => ['つき (tsuki) = lune', 'つよい (tsuyoi) = fort']],
                ['kana' => 'て', 'romaji' => 'te', 'mnemonic' => 'Une main (te = main en japonais)', 'words' => ['てがみ (tegami) = lettre', 'てんき (tenki) = meteo']],
                ['kana' => 'と', 'romaji' => 'to', 'mnemonic' => 'Un orteil (toe) = "to"', 'words' => ['ともだち (tomodachi) = ami', 'とり (tori) = oiseau']],
            ],
            'theory' => '<h4>La ligne T : ta, chi, tsu, te, to</h4>
<p>Cette ligne a deux irregularites :</p>
<ul>
<li><strong>ち (chi)</strong> au lieu de "ti"</li>
<li><strong>つ (tsu)</strong> au lieu de "tu"</li>
</ul>
<p>Le son "tsu" est typiquement japonais. Pensez au mot "tsunami" !</p>',
            'tips' => [
                'ち (chi) et つ (tsu) sont les deux irregularites de cette ligne.',
                'つ en petit (っ) double la consonne suivante : きって (kitte) = timbre.',
                'ともだち (tomodachi = ami) est un mot tres utile a connaitre.',
            ],
        ];
    }

    private function lessonHiraganaNa(): array
    {
        return [
            'slug' => 'hiragana-na',
            'title' => 'Ligne Na',
            'module' => 'Hiragana - Les bases',
            'moduleSlug' => 'hiragana-basics',
            'order' => 6,
            'description' => 'La consonne N, reguliere et simple.',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'な', 'romaji' => 'na', 'mnemonic' => 'Un noeud complexe = "na"', 'words' => ['なつ (natsu) = ete', 'なまえ (namae) = nom']],
                ['kana' => 'に', 'romaji' => 'ni', 'mnemonic' => 'Ressemble au mot "ni" (genou/knee)', 'words' => ['にほん (nihon) = Japon', 'にく (niku) = viande']],
                ['kana' => 'ぬ', 'romaji' => 'nu', 'mnemonic' => 'Des noodles (nouilles) = "nu"', 'words' => ['いぬ (inu) = chien', 'ぬの (nuno) = tissu']],
                ['kana' => 'ね', 'romaji' => 'ne', 'mnemonic' => 'Un chat qui dort (neko = chat) = "ne"', 'words' => ['ねこ (neko) = chat', 'ねる (neru) = dormir']],
                ['kana' => 'の', 'romaji' => 'no', 'mnemonic' => 'Le signe "no" (interdit) tourne', 'words' => ['のむ (nomu) = boire', 'もの (mono) = chose']],
            ],
            'theory' => '<h4>La ligne N : na, ni, nu, ne, no</h4>
<p>Bonne nouvelle : cette ligne est completement reguliere ! Le "n" se combine normalement avec les 5 voyelles.</p>
<p>Le caractere の (no) est le plus facile a reconnaitre car il ressemble a un tourbillon. C\'est aussi la particule possessive (comme "de" en francais) : ねこのなまえ = le nom du chat.</p>',
            'tips' => [
                'の (no) est la particule possessive la plus utilisee.',
                'にほん (nihon) = Japon. Vous utilisez deja に et ほ !',
                'ね (ne) en fin de phrase est une particule qui signifie "n\'est-ce pas ?".',
            ],
        ];
    }

    private function lessonHiraganaHa(): array
    {
        return [
            'slug' => 'hiragana-ha',
            'title' => 'Ligne Ha',
            'module' => 'Hiragana - Les bases',
            'moduleSlug' => 'hiragana-basics',
            'order' => 7,
            'description' => 'La consonne H avec une exception : ふ (fu).',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'は', 'romaji' => 'ha', 'mnemonic' => 'Ressemble a "ha" avec un chapeau', 'words' => ['はな (hana) = fleur/nez', 'はし (hashi) = pont/baguettes']],
                ['kana' => 'ひ', 'romaji' => 'hi', 'mnemonic' => 'Un sourire = "hi hi hi"', 'words' => ['ひと (hito) = personne', 'ひる (hiru) = midi']],
                ['kana' => 'ふ', 'romaji' => 'fu', 'mnemonic' => 'Un Mont Fuji = "fu"', 'words' => ['ふね (fune) = bateau', 'ふゆ (fuyu) = hiver']],
                ['kana' => 'へ', 'romaji' => 'he', 'mnemonic' => 'Un sommet de montagne = "he"', 'words' => ['へや (heya) = chambre', 'へいわ (heiwa) = paix']],
                ['kana' => 'ほ', 'romaji' => 'ho', 'mnemonic' => 'Un visage avec un "ho!" de surprise', 'words' => ['ほし (hoshi) = etoile', 'ほん (hon) = livre']],
            ],
            'theory' => '<h4>La ligne H : ha, hi, fu, he, ho</h4>
<p>Irregularite : <strong>ふ (fu)</strong> au lieu de "hu". Le son est entre "f" et "h", un souffle leger des levres.</p>
<p>Attention : は (ha) se prononce <strong>"wa"</strong> quand il est utilise comme particule de sujet. Ex: わたしは = watashi wa (je suis...).</p>',
            'tips' => [
                'は se prononce "wa" comme particule, "ha" dans les mots.',
                'へ se prononce "e" comme particule de direction, "he" dans les mots.',
                'ふ (fu) : le "f" japonais est tres leger, entre "f" et "h".',
            ],
        ];
    }

    private function lessonHiraganaMa(): array
    {
        return [
            'slug' => 'hiragana-ma',
            'title' => 'Ligne Ma',
            'module' => 'Hiragana - Les bases',
            'moduleSlug' => 'hiragana-basics',
            'order' => 8,
            'description' => 'La consonne M, reguliere.',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'ま', 'romaji' => 'ma', 'mnemonic' => 'Ressemble a "mama" avec des traits', 'words' => ['まち (machi) = ville', 'まど (mado) = fenetre']],
                ['kana' => 'み', 'romaji' => 'mi', 'mnemonic' => 'Le chiffre 21 = "mi"', 'words' => ['みず (mizu) = eau', 'みみ (mimi) = oreille']],
                ['kana' => 'む', 'romaji' => 'mu', 'mnemonic' => 'Une vache qui fait "moo" = "mu"', 'words' => ['むし (mushi) = insecte', 'むら (mura) = village']],
                ['kana' => 'め', 'romaji' => 'me', 'mnemonic' => 'Un oeil (me = oeil en japonais)', 'words' => ['め (me) = oeil', 'あめ (ame) = pluie']],
                ['kana' => 'も', 'romaji' => 'mo', 'mnemonic' => 'Un hamecon qui attrape "more" = "mo"', 'words' => ['もの (mono) = chose', 'もり (mori) = foret']],
            ],
            'theory' => '<h4>La ligne M : ma, mi, mu, me, mo</h4>
<p>Ligne reguliere ! Le "m" se combine normalement avec les 5 voyelles.</p>
<p>も (mo) est aussi une particule qui signifie "aussi" : わたしも = moi aussi.</p>',
            'tips' => [
                'も (mo) comme particule signifie "aussi".',
                'みず (mizu = eau) est un mot essentiel a connaitre.',
                'Attention a ne pas confondre ま (ma) et も (mo).',
            ],
        ];
    }

    private function lessonHiraganaYa(): array
    {
        return [
            'slug' => 'hiragana-ya',
            'title' => 'Ligne Ya',
            'module' => 'Hiragana - Les bases',
            'moduleSlug' => 'hiragana-basics',
            'order' => 9,
            'description' => 'Seulement 3 caracteres : や ゆ よ.',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'や', 'romaji' => 'ya', 'mnemonic' => 'Un yakuza avec un chapeau = "ya"', 'words' => ['やま (yama) = montagne', 'やすい (yasui) = pas cher']],
                ['kana' => 'ゆ', 'romaji' => 'yu', 'mnemonic' => 'Un poisson qui nage = "yu"', 'words' => ['ゆき (yuki) = neige', 'ゆめ (yume) = reve']],
                ['kana' => 'よ', 'romaji' => 'yo', 'mnemonic' => 'Un yo-yo = "yo"', 'words' => ['よる (yoru) = nuit', 'よむ (yomu) = lire']],
            ],
            'theory' => '<h4>La ligne Y : ya, yu, yo</h4>
<p>Cette ligne n\'a que 3 caracteres car "yi" et "ye" n\'existent pas en japonais moderne.</p>
<p>En petit (ゃ ゅ ょ), ils se combinent avec d\'autres kana pour former des sons composes (youon), qu\'on verra plus tard.</p>',
            'tips' => [
                'Seulement 3 a apprendre ! ya, yu, yo.',
                'やま (yama = montagne) est l\'un des premiers mots qu\'on apprend.',
                'Ces caracteres en petit forment les combinaisons (youon).',
            ],
        ];
    }

    private function lessonHiraganaRa(): array
    {
        return [
            'slug' => 'hiragana-ra',
            'title' => 'Ligne Ra',
            'module' => 'Hiragana - Les bases',
            'moduleSlug' => 'hiragana-basics',
            'order' => 10,
            'description' => 'La consonne R (entre L et R francais).',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'ら', 'romaji' => 'ra', 'mnemonic' => 'Un "ra" comme une note de musique', 'words' => ['さくら (sakura) = cerisier', 'から (kara) = de/depuis']],
                ['kana' => 'り', 'romaji' => 'ri', 'mnemonic' => 'Deux traits comme des roseaux = "ri"', 'words' => ['りんご (ringo) = pomme', 'とり (tori) = oiseau']],
                ['kana' => 'る', 'romaji' => 'ru', 'mnemonic' => 'Une boucle en bas = "ru"', 'words' => ['たべる (taberu) = manger', 'みる (miru) = regarder']],
                ['kana' => 'れ', 'romaji' => 're', 'mnemonic' => 'Ressemble a ね sans la boucle = "re"', 'words' => ['きれい (kirei) = joli', 'れきし (rekishi) = histoire']],
                ['kana' => 'ろ', 'romaji' => 'ro', 'mnemonic' => 'Un chemin (road) = "ro"', 'words' => ['しろ (shiro) = blanc/chateau', 'ろく (roku) = six']],
            ],
            'theory' => '<h4>La ligne R : ra, ri, ru, re, ro</h4>
<p>Le "r" japonais est unique : c\'est un son entre le "r" et le "l" francais. La langue touche brievement le palais, comme un "d" rapide.</p>
<p>C\'est souvent la ligne la plus difficile a prononcer pour les francophones. Ne vous inquietez pas, cela vient avec la pratique !</p>',
            'tips' => [
                'Le "r" japonais est entre "r" et "l" : un rapide coup de langue sur le palais.',
                'る (ru) termine beaucoup de verbes a l\'infinitif : たべる, みる, のむ...',
                'Attention a ne pas confondre る (ru) et ろ (ro).',
            ],
        ];
    }

    private function lessonHiraganaWa(): array
    {
        return [
            'slug' => 'hiragana-wa',
            'title' => 'Ligne Wa + N',
            'module' => 'Hiragana - Les bases',
            'moduleSlug' => 'hiragana-basics',
            'order' => 11,
            'description' => 'Les derniers hiragana de base : わ を ん.',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'わ', 'romaji' => 'wa', 'mnemonic' => 'Ressemble a ね et れ = "wa"', 'words' => ['わたし (watashi) = je/moi', 'かわ (kawa) = riviere']],
                ['kana' => 'を', 'romaji' => 'wo', 'mnemonic' => 'Un "wo" acrobatique', 'words' => ['みずをのむ (mizu wo nomu) = boire de l\'eau']],
                ['kana' => 'ん', 'romaji' => 'n', 'mnemonic' => 'Le seul caractere consonne seule = "n"', 'words' => ['にほん (nihon) = Japon', 'さん (san) = trois/M./Mme']],
            ],
            'theory' => '<h4>La ligne W et le N final</h4>
<p><strong>わ (wa)</strong> : seul survivant de la ligne W. Les sons "wi", "wu", "we", "wo" ont disparu.</p>
<p><strong>を (wo)</strong> : se prononce "o" en pratique. Il sert uniquement de particule d\'objet direct. Exemple : みずを のむ = boire de l\'eau.</p>
<p><strong>ん (n)</strong> : le seul kana qui represente une consonne seule. C\'est le dernier hiragana de base. Il se prononce "n" ou "m" selon le son qui suit.</p>
<h4>Felicitations !</h4>
<p>Vous connaissez maintenant les 46 hiragana de base ! Il reste les variations (dakuten, handakuten, combos) a decouvrir.</p>',
            'tips' => [
                'を (wo) ne s\'utilise QUE comme particule d\'objet, jamais dans un mot.',
                'ん (n) est le seul kana consonne seule. Il ne peut pas commencer un mot.',
                'Vous avez appris les 46 hiragana de base. Bravo !',
            ],
        ];
    }

    // ─── Module 3: Hiragana variations ───

    private function lessonHiraganaDakuten(): array
    {
        return [
            'slug' => 'hiragana-dakuten',
            'title' => 'Dakuten (゛)',
            'module' => 'Hiragana - Variations',
            'moduleSlug' => 'hiragana-variations',
            'order' => 12,
            'description' => 'Les consonnes sonores : ajouter ゛ transforme K→G, S→Z, T→D, H→B.',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'が', 'romaji' => 'ga', 'mnemonic' => 'か + ゛= ga', 'words' => ['がっこう (gakkou) = ecole']],
                ['kana' => 'ぎ', 'romaji' => 'gi', 'mnemonic' => 'き + ゛= gi', 'words' => ['ぎんこう (ginkou) = banque']],
                ['kana' => 'ぐ', 'romaji' => 'gu', 'mnemonic' => 'く + ゛= gu', 'words' => ['ぐうぜん (guuzen) = hasard']],
                ['kana' => 'げ', 'romaji' => 'ge', 'mnemonic' => 'け + ゛= ge', 'words' => ['げんき (genki) = en forme']],
                ['kana' => 'ご', 'romaji' => 'go', 'mnemonic' => 'こ + ゛= go', 'words' => ['ごご (gogo) = apres-midi']],
                ['kana' => 'ざ', 'romaji' => 'za', 'mnemonic' => 'さ + ゛= za', 'words' => ['ざっし (zasshi) = magazine']],
                ['kana' => 'じ', 'romaji' => 'ji', 'mnemonic' => 'し + ゛= ji', 'words' => ['じかん (jikan) = temps']],
                ['kana' => 'ず', 'romaji' => 'zu', 'mnemonic' => 'す + ゛= zu', 'words' => ['すず (suzu) = clochette']],
                ['kana' => 'ぜ', 'romaji' => 'ze', 'mnemonic' => 'せ + ゛= ze', 'words' => ['かぜ (kaze) = vent']],
                ['kana' => 'ぞ', 'romaji' => 'zo', 'mnemonic' => 'そ + ゛= zo', 'words' => ['ぞう (zou) = elephant']],
                ['kana' => 'だ', 'romaji' => 'da', 'mnemonic' => 'た + ゛= da', 'words' => ['だれ (dare) = qui']],
                ['kana' => 'ぢ', 'romaji' => 'di', 'mnemonic' => 'ち + ゛= di (rare)', 'words' => ['はなぢ (hanadi) = saignement de nez']],
                ['kana' => 'づ', 'romaji' => 'du', 'mnemonic' => 'つ + ゛= du (rare)', 'words' => ['つづく (tsuduku) = continuer']],
                ['kana' => 'で', 'romaji' => 'de', 'mnemonic' => 'て + ゛= de', 'words' => ['でんわ (denwa) = telephone']],
                ['kana' => 'ど', 'romaji' => 'do', 'mnemonic' => 'と + ゛= do', 'words' => ['どこ (doko) = ou']],
                ['kana' => 'ば', 'romaji' => 'ba', 'mnemonic' => 'は + ゛= ba', 'words' => ['ばん (ban) = soir']],
                ['kana' => 'び', 'romaji' => 'bi', 'mnemonic' => 'ひ + ゛= bi', 'words' => ['びじゅつ (bijutsu) = beaux-arts']],
                ['kana' => 'ぶ', 'romaji' => 'bu', 'mnemonic' => 'ふ + ゛= bu', 'words' => ['ぶんか (bunka) = culture']],
                ['kana' => 'べ', 'romaji' => 'be', 'mnemonic' => 'へ + ゛= be', 'words' => ['たべる (taberu) = manger']],
                ['kana' => 'ぼ', 'romaji' => 'bo', 'mnemonic' => 'ほ + ゛= bo', 'words' => ['ぼく (boku) = moi (masculin)']],
            ],
            'theory' => '<h4>Le dakuten (゛) : des sons doux aux sons sonores</h4>
<p>En ajoutant deux petits traits (゛) appeles <strong>dakuten</strong> ou <strong>tenten</strong>, on transforme les consonnes sourdes en consonnes sonores :</p>
<ul>
<li><strong>K → G</strong> : か→が, き→ぎ, く→ぐ, け→げ, こ→ご</li>
<li><strong>S → Z</strong> : さ→ざ, し→じ, す→ず, せ→ぜ, そ→ぞ</li>
<li><strong>T → D</strong> : た→だ, ち→ぢ, つ→づ, て→で, と→ど</li>
<li><strong>H → B</strong> : は→ば, ひ→び, ふ→ぶ, へ→べ, ほ→ぼ</li>
</ul>
<p>Pas de nouveau caractere a memoriser ! Vous reconnaissez la base + les deux traits.</p>',
            'tips' => [
                'じ (ji) et ず (zu) sont bien plus courants que ぢ (di) et づ (du).',
                'で (de) est une particule de lieu : がっこうで = a l\'ecole.',
                'Le dakuten ne change que le son de la consonne, pas la forme du kana.',
            ],
        ];
    }

    private function lessonHiraganaHandakuten(): array
    {
        return [
            'slug' => 'hiragana-handakuten',
            'title' => 'Handakuten (゜)',
            'module' => 'Hiragana - Variations',
            'moduleSlug' => 'hiragana-variations',
            'order' => 13,
            'description' => 'Le petit cercle ゜ : H → P. Seulement 5 caracteres.',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'ぱ', 'romaji' => 'pa', 'mnemonic' => 'は + ゜ = pa', 'words' => ['ぱん (pan) = pain']],
                ['kana' => 'ぴ', 'romaji' => 'pi', 'mnemonic' => 'ひ + ゜ = pi', 'words' => ['ぴかぴか (pikapika) = brillant']],
                ['kana' => 'ぷ', 'romaji' => 'pu', 'mnemonic' => 'ふ + ゜ = pu', 'words' => ['てんぷら (tenpura) = tempura']],
                ['kana' => 'ぺ', 'romaji' => 'pe', 'mnemonic' => 'へ + ゜ = pe', 'words' => ['ぺん (pen) = stylo']],
                ['kana' => 'ぽ', 'romaji' => 'po', 'mnemonic' => 'ほ + ゜ = po', 'words' => ['にっぽん (nippon) = Japon']],
            ],
            'theory' => '<h4>Le handakuten (゜) : H → P</h4>
<p>Le petit cercle (゜) s\'appelle <strong>handakuten</strong> ou <strong>maru</strong>. Il ne s\'applique qu\'a la ligne H et la transforme en P :</p>
<ul>
<li>は→ぱ, ひ→ぴ, ふ→ぷ, へ→ぺ, ほ→ぽ</li>
</ul>
<p>C\'est tout ! Seulement 5 caracteres a ajouter.</p>',
            'tips' => [
                'Le handakuten ne s\'applique QU\'a la ligne H (= P).',
                'ぱん (pan = pain) vient du portugais !',
                'にっぽん (nippon) est une autre facon de dire "Japon".',
            ],
        ];
    }

    private function lessonHiraganaCombo(): array
    {
        return [
            'slug' => 'hiragana-combo',
            'title' => 'Youon (combinaisons)',
            'module' => 'Hiragana - Variations',
            'moduleSlug' => 'hiragana-variations',
            'order' => 14,
            'description' => 'Combinaisons avec petit や ゆ よ : kya, sha, cha...',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'きゃ', 'romaji' => 'kya', 'mnemonic' => 'き + petit や', 'words' => ['きゃく (kyaku) = client']],
                ['kana' => 'きゅ', 'romaji' => 'kyu', 'mnemonic' => 'き + petit ゆ', 'words' => ['きゅう (kyuu) = neuf']],
                ['kana' => 'きょ', 'romaji' => 'kyo', 'mnemonic' => 'き + petit よ', 'words' => ['きょう (kyou) = aujourd\'hui']],
                ['kana' => 'しゃ', 'romaji' => 'sha', 'mnemonic' => 'し + petit や', 'words' => ['しゃしん (shashin) = photo']],
                ['kana' => 'しゅ', 'romaji' => 'shu', 'mnemonic' => 'し + petit ゆ', 'words' => ['しゅくだい (shukudai) = devoirs']],
                ['kana' => 'しょ', 'romaji' => 'sho', 'mnemonic' => 'し + petit よ', 'words' => ['しょうがっこう (shougakkou) = ecole primaire']],
                ['kana' => 'ちゃ', 'romaji' => 'cha', 'mnemonic' => 'ち + petit や', 'words' => ['おちゃ (ocha) = the']],
                ['kana' => 'ちゅ', 'romaji' => 'chu', 'mnemonic' => 'ち + petit ゆ', 'words' => ['ちゅうごく (chuugoku) = Chine']],
                ['kana' => 'ちょ', 'romaji' => 'cho', 'mnemonic' => 'ち + petit よ', 'words' => ['ちょっと (chotto) = un peu']],
                ['kana' => 'にゃ', 'romaji' => 'nya', 'mnemonic' => 'に + petit や', 'words' => ['にゃん (nyan) = miaou']],
                ['kana' => 'にゅ', 'romaji' => 'nyu', 'mnemonic' => 'に + petit ゆ', 'words' => ['にゅうがく (nyuugaku) = admission']],
                ['kana' => 'にょ', 'romaji' => 'nyo', 'mnemonic' => 'に + petit よ', 'words' => ['にょうぼう (nyoubou) = epouse']],
                ['kana' => 'ひゃ', 'romaji' => 'hya', 'mnemonic' => 'ひ + petit や', 'words' => ['ひゃく (hyaku) = cent']],
                ['kana' => 'ひゅ', 'romaji' => 'hyu', 'mnemonic' => 'ひ + petit ゆ', 'words' => ['ひゅう (hyuu) = sifflement du vent']],
                ['kana' => 'ひょ', 'romaji' => 'hyo', 'mnemonic' => 'ひ + petit よ', 'words' => ['ひょう (hyou) = grele']],
                ['kana' => 'みゃ', 'romaji' => 'mya', 'mnemonic' => 'み + petit や', 'words' => ['みゃく (myaku) = pouls']],
                ['kana' => 'みゅ', 'romaji' => 'myu', 'mnemonic' => 'み + petit ゆ', 'words' => ['みゅーじかる (myuujikaru) = musical']],
                ['kana' => 'みょ', 'romaji' => 'myo', 'mnemonic' => 'み + petit よ', 'words' => ['みょうじ (myouji) = nom de famille']],
                ['kana' => 'りゃ', 'romaji' => 'rya', 'mnemonic' => 'り + petit や', 'words' => ['りゃく (ryaku) = abreviation']],
                ['kana' => 'りゅ', 'romaji' => 'ryu', 'mnemonic' => 'り + petit ゆ', 'words' => ['りゅう (ryuu) = dragon']],
                ['kana' => 'りょ', 'romaji' => 'ryo', 'mnemonic' => 'り + petit よ', 'words' => ['りょこう (ryokou) = voyage']],
                ['kana' => 'ぎゃ', 'romaji' => 'gya', 'mnemonic' => 'ぎ + petit や', 'words' => ['ぎゃく (gyaku) = inverse']],
                ['kana' => 'ぎゅ', 'romaji' => 'gyu', 'mnemonic' => 'ぎ + petit ゆ', 'words' => ['ぎゅうにく (gyuuniku) = boeuf']],
                ['kana' => 'ぎょ', 'romaji' => 'gyo', 'mnemonic' => 'ぎ + petit よ', 'words' => ['ぎょうざ (gyouza) = ravioli japonais']],
                ['kana' => 'じゃ', 'romaji' => 'ja', 'mnemonic' => 'じ + petit や', 'words' => ['じゃあね (jaa ne) = a plus']],
                ['kana' => 'じゅ', 'romaji' => 'ju', 'mnemonic' => 'じ + petit ゆ', 'words' => ['じゅう (juu) = dix']],
                ['kana' => 'じょ', 'romaji' => 'jo', 'mnemonic' => 'じ + petit よ', 'words' => ['じょせい (josei) = femme']],
                ['kana' => 'びゃ', 'romaji' => 'bya', 'mnemonic' => 'び + petit や', 'words' => ['さんびゃく (sanbyaku) = trois cents']],
                ['kana' => 'びゅ', 'romaji' => 'byu', 'mnemonic' => 'び + petit ゆ', 'words' => ['びゅう (byuu) = vue']],
                ['kana' => 'びょ', 'romaji' => 'byo', 'mnemonic' => 'び + petit よ', 'words' => ['びょういん (byouin) = hopital']],
                ['kana' => 'ぴゃ', 'romaji' => 'pya', 'mnemonic' => 'ぴ + petit や', 'words' => ['ろっぴゃく (roppyaku) = six cents']],
                ['kana' => 'ぴゅ', 'romaji' => 'pyu', 'mnemonic' => 'ぴ + petit ゆ', 'words' => ['ぴゅう (pyuu) = whoosh']],
                ['kana' => 'ぴょ', 'romaji' => 'pyo', 'mnemonic' => 'ぴ + petit よ', 'words' => ['ぴょん (pyon) = bond']],
            ],
            'theory' => '<h4>Les Youon : combinaisons avec ゃ ゅ ょ</h4>
<p>En ajoutant un petit や (ゃ), ゆ (ゅ) ou よ (ょ) apres certains kana de la colonne "i", on cree des sons combines :</p>
<ul>
<li>き + ゃ = きゃ (kya), き + ゅ = きゅ (kyu), き + ょ = きょ (kyo)</li>
<li>し + ゃ = しゃ (sha), し + ゅ = しゅ (shu), し + ょ = しょ (sho)</li>
</ul>
<p>Le petit kana est ecrit plus petit et colle au kana precedent. Cela forme une seule syllabe, pas deux.</p>',
            'tips' => [
                'Les youon forment UNE syllabe, pas deux : きょう = "kyou" (2 syllabes), pas "ki-yo-u" (3 syllabes).',
                'Seuls les kana en "i" (き, し, ち, に, ひ, み, り, ぎ, じ, び, ぴ) se combinent.',
                'しゃしん (shashin = photo) et りょこう (ryokou = voyage) sont des mots tres courants.',
            ],
        ];
    }

    // ─── Module 4: Katakana ───

    private function lessonKatakanaBasic(): array
    {
        return [
            'slug' => 'katakana-basic',
            'title' => 'Katakana de base',
            'module' => 'Katakana',
            'moduleSlug' => 'katakana',
            'order' => 15,
            'description' => 'Les 46 katakana de base, equivalents angulaires des hiragana.',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'ア', 'romaji' => 'a', 'mnemonic' => 'Angle pointu comme un "A"', 'words' => ['アメリカ (amerika) = Amerique']],
                ['kana' => 'イ', 'romaji' => 'i', 'mnemonic' => 'Comme un "i" penche', 'words' => ['イギリス (igirisu) = Angleterre']],
                ['kana' => 'ウ', 'romaji' => 'u', 'mnemonic' => 'Un chapeau sur un trait', 'words' => ['ウイスキー (uisukii) = whisky']],
                ['kana' => 'エ', 'romaji' => 'e', 'mnemonic' => 'Un "I" pose sur le cote', 'words' => ['エレベーター (erebeetaa) = ascenseur']],
                ['kana' => 'オ', 'romaji' => 'o', 'mnemonic' => 'Un "t" avec un slash', 'words' => ['オレンジ (orenji) = orange']],
                ['kana' => 'カ', 'romaji' => 'ka', 'mnemonic' => 'Comme un "ka" anguleux', 'words' => ['カメラ (kamera) = camera']],
                ['kana' => 'キ', 'romaji' => 'ki', 'mnemonic' => 'Une cle (key)', 'words' => ['キロ (kiro) = kilo']],
                ['kana' => 'ク', 'romaji' => 'ku', 'mnemonic' => 'Un angle aigu', 'words' => ['クラス (kurasu) = classe']],
                ['kana' => 'ケ', 'romaji' => 'ke', 'mnemonic' => 'Un "K" simplifie', 'words' => ['ケーキ (keeki) = gateau']],
                ['kana' => 'コ', 'romaji' => 'ko', 'mnemonic' => 'Un coin (corner)', 'words' => ['コーヒー (koohii) = cafe']],
                ['kana' => 'サ', 'romaji' => 'sa', 'mnemonic' => 'Traits croises', 'words' => ['サラダ (sarada) = salade']],
                ['kana' => 'シ', 'romaji' => 'shi', 'mnemonic' => 'Un smiley ;) = "shi"', 'words' => ['シャツ (shatsu) = chemise']],
                ['kana' => 'ス', 'romaji' => 'su', 'mnemonic' => 'Un trait qui descend', 'words' => ['スポーツ (supootsu) = sport']],
                ['kana' => 'セ', 'romaji' => 'se', 'mnemonic' => 'Un trait qui croise', 'words' => ['セーター (seetaa) = pull']],
                ['kana' => 'ソ', 'romaji' => 'so', 'mnemonic' => 'Deux traits qui descendent (vs シ)', 'words' => ['ソファ (sofa) = canape']],
                ['kana' => 'タ', 'romaji' => 'ta', 'mnemonic' => 'Comme un "ta" japonais', 'words' => ['タクシー (takushii) = taxi']],
                ['kana' => 'チ', 'romaji' => 'chi', 'mnemonic' => 'Comme un "5" a l\'envers', 'words' => ['チーズ (chiizu) = fromage']],
                ['kana' => 'ツ', 'romaji' => 'tsu', 'mnemonic' => 'Un smiley :) (vs シ ;))', 'words' => ['ツアー (tsuaa) = tour']],
                ['kana' => 'テ', 'romaji' => 'te', 'mnemonic' => 'Un T aplati', 'words' => ['テレビ (terebi) = television']],
                ['kana' => 'ト', 'romaji' => 'to', 'mnemonic' => 'Un totem', 'words' => ['トイレ (toire) = toilettes']],
                ['kana' => 'ナ', 'romaji' => 'na', 'mnemonic' => 'Un trait croise', 'words' => ['ナイフ (naifu) = couteau']],
                ['kana' => 'ニ', 'romaji' => 'ni', 'mnemonic' => 'Deux traits = ni (deux)', 'words' => ['ニュース (nyuusu) = nouvelles']],
                ['kana' => 'ヌ', 'romaji' => 'nu', 'mnemonic' => 'Des nouilles croisees', 'words' => ['カヌー (kanuu) = canoe']],
                ['kana' => 'ネ', 'romaji' => 'ne', 'mnemonic' => 'Un filet (net)', 'words' => ['ネクタイ (nekutai) = cravate']],
                ['kana' => 'ノ', 'romaji' => 'no', 'mnemonic' => 'Un trait simple', 'words' => ['ノート (nooto) = cahier']],
                ['kana' => 'ハ', 'romaji' => 'ha', 'mnemonic' => 'Comme un "ha" ouvert', 'words' => ['ハンバーガー (hanbaagaa) = hamburger']],
                ['kana' => 'ヒ', 'romaji' => 'hi', 'mnemonic' => 'Un "hi" souriant', 'words' => ['ヒーロー (hiiroo) = heros']],
                ['kana' => 'フ', 'romaji' => 'fu', 'mnemonic' => 'Un Mont Fuji angulaire', 'words' => ['フランス (furansu) = France']],
                ['kana' => 'ヘ', 'romaji' => 'he', 'mnemonic' => 'Un accent circonflexe', 'words' => ['ヘリコプター (herikoputa) = helicoptere']],
                ['kana' => 'ホ', 'romaji' => 'ho', 'mnemonic' => 'Comme ハ avec un trait', 'words' => ['ホテル (hoteru) = hotel']],
                ['kana' => 'マ', 'romaji' => 'ma', 'mnemonic' => 'Un angle droit', 'words' => ['マクドナルド (makudonarudo) = McDonald\'s']],
                ['kana' => 'ミ', 'romaji' => 'mi', 'mnemonic' => 'Trois traits = mi (trois)', 'words' => ['ミルク (miruku) = lait']],
                ['kana' => 'ム', 'romaji' => 'mu', 'mnemonic' => 'Comme "mu" en grec', 'words' => ['ゲーム (geemu) = jeu']],
                ['kana' => 'メ', 'romaji' => 'me', 'mnemonic' => 'Un X = "me"', 'words' => ['メニュー (menyuu) = menu']],
                ['kana' => 'モ', 'romaji' => 'mo', 'mnemonic' => 'Un "E" a l\'envers', 'words' => ['モデル (moderu) = modele']],
                ['kana' => 'ヤ', 'romaji' => 'ya', 'mnemonic' => 'Un "ya" angulaire', 'words' => ['タイヤ (taiya) = pneu']],
                ['kana' => 'ユ', 'romaji' => 'yu', 'mnemonic' => 'Un "U" ouvert', 'words' => ['ユーロ (yuuro) = euro']],
                ['kana' => 'ヨ', 'romaji' => 'yo', 'mnemonic' => 'Un "E" retourne', 'words' => ['ヨーロッパ (yooroppa) = Europe']],
                ['kana' => 'ラ', 'romaji' => 'ra', 'mnemonic' => 'Un trait arrondi', 'words' => ['ラーメン (raamen) = ramen']],
                ['kana' => 'リ', 'romaji' => 'ri', 'mnemonic' => 'Deux traits verticaux', 'words' => ['リモコン (rimokon) = telecommande']],
                ['kana' => 'ル', 'romaji' => 'ru', 'mnemonic' => 'Un pied qui marche', 'words' => ['ルール (ruuru) = regle']],
                ['kana' => 'レ', 'romaji' => 're', 'mnemonic' => 'Un angle penche', 'words' => ['レストラン (resutoran) = restaurant']],
                ['kana' => 'ロ', 'romaji' => 'ro', 'mnemonic' => 'Un carre ouvert (口)', 'words' => ['ロボット (robotto) = robot']],
                ['kana' => 'ワ', 'romaji' => 'wa', 'mnemonic' => 'Un angle arrondi', 'words' => ['ワイン (wain) = vin']],
                ['kana' => 'ヲ', 'romaji' => 'wo', 'mnemonic' => 'Rarement utilise en katakana', 'words' => []],
                ['kana' => 'ン', 'romaji' => 'n', 'mnemonic' => 'Un trait montant', 'words' => ['パン (pan) = pain']],
            ],
            'theory' => '<h4>Les 46 katakana de base</h4>
<p>Les katakana sont les equivalents angulaires des hiragana. Ils partagent exactement les memes sons. On les utilise pour :</p>
<ul>
<li><strong>Les mots etrangers</strong> : コーヒー (koohii = cafe), テレビ (terebi = TV)</li>
<li><strong>Les noms propres etrangers</strong> : フランス (furansu = France)</li>
<li><strong>L\'emphase</strong> (comme les italiques en francais)</li>
<li><strong>Les onomatopees</strong></li>
</ul>
<p>Le trait long ー (choon) allonge la voyelle precedente : コーヒー = "koohii".</p>',
            'tips' => [
                'シ (shi) et ツ (tsu) se confondent facilement ! シ a les traits horizontaux, ツ les a verticaux.',
                'ソ (so) et ン (n) aussi : ソ a les traits qui descendent, ン remonte.',
                'Le trait long ー est propre aux katakana.',
            ],
        ];
    }

    private function lessonKatakanaDakuten(): array
    {
        return [
            'slug' => 'katakana-dakuten',
            'title' => 'Dakuten + Handakuten katakana',
            'module' => 'Katakana',
            'moduleSlug' => 'katakana',
            'order' => 16,
            'description' => 'Les variations sonores des katakana (25 caracteres).',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'ガ', 'romaji' => 'ga', 'mnemonic' => 'カ + ゛', 'words' => ['ガス (gasu) = gaz']],
                ['kana' => 'ギ', 'romaji' => 'gi', 'mnemonic' => 'キ + ゛', 'words' => ['ギター (gitaa) = guitare']],
                ['kana' => 'グ', 'romaji' => 'gu', 'mnemonic' => 'ク + ゛', 'words' => ['グラス (gurasu) = verre']],
                ['kana' => 'ゲ', 'romaji' => 'ge', 'mnemonic' => 'ケ + ゛', 'words' => ['ゲーム (geemu) = jeu']],
                ['kana' => 'ゴ', 'romaji' => 'go', 'mnemonic' => 'コ + ゛', 'words' => ['ゴルフ (gorufu) = golf']],
                ['kana' => 'ザ', 'romaji' => 'za', 'mnemonic' => 'サ + ゛', 'words' => ['デザート (dezaato) = dessert']],
                ['kana' => 'ジ', 'romaji' => 'ji', 'mnemonic' => 'シ + ゛', 'words' => ['ジュース (juusu) = jus']],
                ['kana' => 'ズ', 'romaji' => 'zu', 'mnemonic' => 'ス + ゛', 'words' => ['チーズ (chiizu) = fromage']],
                ['kana' => 'ゼ', 'romaji' => 'ze', 'mnemonic' => 'セ + ゛', 'words' => ['ゼロ (zero) = zero']],
                ['kana' => 'ゾ', 'romaji' => 'zo', 'mnemonic' => 'ソ + ゛', 'words' => ['ゾーン (zoon) = zone']],
                ['kana' => 'ダ', 'romaji' => 'da', 'mnemonic' => 'タ + ゛', 'words' => ['ダンス (dansu) = danse']],
                ['kana' => 'ヂ', 'romaji' => 'di', 'mnemonic' => 'チ + ゛', 'words' => []],
                ['kana' => 'ヅ', 'romaji' => 'du', 'mnemonic' => 'ツ + ゛', 'words' => []],
                ['kana' => 'デ', 'romaji' => 'de', 'mnemonic' => 'テ + ゛', 'words' => ['デザイン (dezain) = design']],
                ['kana' => 'ド', 'romaji' => 'do', 'mnemonic' => 'ト + ゛', 'words' => ['ドア (doa) = porte']],
                ['kana' => 'バ', 'romaji' => 'ba', 'mnemonic' => 'ハ + ゛', 'words' => ['バス (basu) = bus']],
                ['kana' => 'ビ', 'romaji' => 'bi', 'mnemonic' => 'ヒ + ゛', 'words' => ['ビール (biiru) = biere']],
                ['kana' => 'ブ', 'romaji' => 'bu', 'mnemonic' => 'フ + ゛', 'words' => ['ブログ (burogu) = blog']],
                ['kana' => 'ベ', 'romaji' => 'be', 'mnemonic' => 'ヘ + ゛', 'words' => ['ベッド (beddo) = lit']],
                ['kana' => 'ボ', 'romaji' => 'bo', 'mnemonic' => 'ホ + ゛', 'words' => ['ボール (booru) = balle']],
                ['kana' => 'パ', 'romaji' => 'pa', 'mnemonic' => 'ハ + ゜', 'words' => ['パーティー (paatii) = fete']],
                ['kana' => 'ピ', 'romaji' => 'pi', 'mnemonic' => 'ヒ + ゜', 'words' => ['ピアノ (piano) = piano']],
                ['kana' => 'プ', 'romaji' => 'pu', 'mnemonic' => 'フ + ゜', 'words' => ['プール (puuru) = piscine']],
                ['kana' => 'ペ', 'romaji' => 'pe', 'mnemonic' => 'ヘ + ゜', 'words' => ['ペット (petto) = animal de compagnie']],
                ['kana' => 'ポ', 'romaji' => 'po', 'mnemonic' => 'ホ + ゜', 'words' => ['ポスト (posuto) = poste']],
            ],
            'theory' => '<h4>Dakuten et Handakuten katakana</h4>
<p>Exactement le meme principe qu\'en hiragana :</p>
<ul>
<li><strong>Dakuten (゛)</strong> : K→G, S→Z, T→D, H→B</li>
<li><strong>Handakuten (゜)</strong> : H→P</li>
</ul>
<p>Comme ce sont des mots etrangers, les katakana avec dakuten/handakuten sont tres frequents : ゲーム (jeu), ビール (biere), パーティー (fete)...</p>',
            'tips' => [
                'Si vous connaissez les dakuten hiragana, les katakana suivent la meme logique.',
                'ヂ (di) et ヅ (du) sont extremement rares meme en katakana.',
                'Les mots etrangers en katakana utilisent beaucoup ces variations.',
            ],
        ];
    }

    private function lessonKatakanaCombo(): array
    {
        return [
            'slug' => 'katakana-combo',
            'title' => 'Youon katakana',
            'module' => 'Katakana',
            'moduleSlug' => 'katakana',
            'order' => 17,
            'description' => 'Combinaisons katakana avec petit ャ ュ ョ.',
            'type' => 'kana',
            'characters' => [
                ['kana' => 'キャ', 'romaji' => 'kya', 'mnemonic' => 'キ + petit ャ', 'words' => ['キャンプ (kyanpu) = camping']],
                ['kana' => 'キュ', 'romaji' => 'kyu', 'mnemonic' => 'キ + petit ュ', 'words' => ['バーベキュー (baabekyuu) = barbecue']],
                ['kana' => 'キョ', 'romaji' => 'kyo', 'mnemonic' => 'キ + petit ョ', 'words' => ['トーキョー (tookyoo) = Tokyo']],
                ['kana' => 'シャ', 'romaji' => 'sha', 'mnemonic' => 'シ + petit ャ', 'words' => ['シャワー (shawaa) = douche']],
                ['kana' => 'シュ', 'romaji' => 'shu', 'mnemonic' => 'シ + petit ュ', 'words' => ['シュークリーム (shuukuriimu) = chou a la creme']],
                ['kana' => 'ショ', 'romaji' => 'sho', 'mnemonic' => 'シ + petit ョ', 'words' => ['ショッピング (shoppingu) = shopping']],
                ['kana' => 'チャ', 'romaji' => 'cha', 'mnemonic' => 'チ + petit ャ', 'words' => ['チャンス (chansu) = chance']],
                ['kana' => 'チュ', 'romaji' => 'chu', 'mnemonic' => 'チ + petit ュ', 'words' => ['チューリップ (chuurippu) = tulipe']],
                ['kana' => 'チョ', 'romaji' => 'cho', 'mnemonic' => 'チ + petit ョ', 'words' => ['チョコレート (chokoreeto) = chocolat']],
                ['kana' => 'ニャ', 'romaji' => 'nya', 'mnemonic' => 'ニ + petit ャ', 'words' => []],
                ['kana' => 'ニュ', 'romaji' => 'nyu', 'mnemonic' => 'ニ + petit ュ', 'words' => ['ニュース (nyuusu) = news']],
                ['kana' => 'ニョ', 'romaji' => 'nyo', 'mnemonic' => 'ニ + petit ョ', 'words' => []],
                ['kana' => 'ヒャ', 'romaji' => 'hya', 'mnemonic' => 'ヒ + petit ャ', 'words' => []],
                ['kana' => 'ヒュ', 'romaji' => 'hyu', 'mnemonic' => 'ヒ + petit ュ', 'words' => ['ヒューズ (hyuuzu) = fusible']],
                ['kana' => 'ヒョ', 'romaji' => 'hyo', 'mnemonic' => 'ヒ + petit ョ', 'words' => []],
                ['kana' => 'ミャ', 'romaji' => 'mya', 'mnemonic' => 'ミ + petit ャ', 'words' => ['ミャンマー (myanmaa) = Myanmar']],
                ['kana' => 'ミュ', 'romaji' => 'myu', 'mnemonic' => 'ミ + petit ュ', 'words' => ['ミュージック (myuujikku) = musique']],
                ['kana' => 'ミョ', 'romaji' => 'myo', 'mnemonic' => 'ミ + petit ョ', 'words' => []],
                ['kana' => 'リャ', 'romaji' => 'rya', 'mnemonic' => 'リ + petit ャ', 'words' => []],
                ['kana' => 'リュ', 'romaji' => 'ryu', 'mnemonic' => 'リ + petit ュ', 'words' => ['リュック (ryukku) = sac a dos']],
                ['kana' => 'リョ', 'romaji' => 'ryo', 'mnemonic' => 'リ + petit ョ', 'words' => []],
                ['kana' => 'ギャ', 'romaji' => 'gya', 'mnemonic' => 'ギ + petit ャ', 'words' => ['ギャラリー (gyararii) = galerie']],
                ['kana' => 'ギュ', 'romaji' => 'gyu', 'mnemonic' => 'ギ + petit ュ', 'words' => []],
                ['kana' => 'ギョ', 'romaji' => 'gyo', 'mnemonic' => 'ギ + petit ョ', 'words' => []],
                ['kana' => 'ジャ', 'romaji' => 'ja', 'mnemonic' => 'ジ + petit ャ', 'words' => ['ジャケット (jaketto) = veste']],
                ['kana' => 'ジュ', 'romaji' => 'ju', 'mnemonic' => 'ジ + petit ュ', 'words' => ['ジュース (juusu) = jus']],
                ['kana' => 'ジョ', 'romaji' => 'jo', 'mnemonic' => 'ジ + petit ョ', 'words' => ['ジョギング (jogingu) = jogging']],
                ['kana' => 'ビャ', 'romaji' => 'bya', 'mnemonic' => 'ビ + petit ャ', 'words' => []],
                ['kana' => 'ビュ', 'romaji' => 'byu', 'mnemonic' => 'ビ + petit ュ', 'words' => ['インタビュー (intabyuu) = interview']],
                ['kana' => 'ビョ', 'romaji' => 'byo', 'mnemonic' => 'ビ + petit ョ', 'words' => []],
                ['kana' => 'ピャ', 'romaji' => 'pya', 'mnemonic' => 'ピ + petit ャ', 'words' => []],
                ['kana' => 'ピュ', 'romaji' => 'pyu', 'mnemonic' => 'ピ + petit ュ', 'words' => ['コンピューター (konpyuutaa) = ordinateur']],
                ['kana' => 'ピョ', 'romaji' => 'pyo', 'mnemonic' => 'ピ + petit ョ', 'words' => []],
            ],
            'theory' => '<h4>Youon katakana</h4>
<p>Meme principe qu\'en hiragana : un petit ャ, ュ ou ョ apres un kana en "i" forme un son combine.</p>
<p>En katakana, les youon sont tres frequents pour transcrire les mots etrangers : チョコレート (chocolat), コンピューター (ordinateur), ジョギング (jogging).</p>',
            'tips' => [
                'Les youon katakana sont identiques aux hiragana dans le principe.',
                'チョコレート (chokoreeto = chocolat) est un grand classique.',
                'コンピューター (konpyuutaa = ordinateur) utilise un youon + trait long.',
            ],
        ];
    }

    // ─── Module 5: Numbers ───

    private function lessonNumbers1to10(): array
    {
        return [
            'slug' => 'numbers-1-10',
            'title' => 'Chiffres de base (1-10)',
            'module' => 'Nombres',
            'moduleSlug' => 'numbers',
            'order' => 18,
            'description' => 'Les nombres de 0 a 10 en kanji avec leur lecture.',
            'type' => 'numbers',
            'characters' => [
                ['kana' => '零', 'romaji' => 'zero', 'mnemonic' => 'ゼロ / れい', 'words' => ['零 (zero/rei) = 0']],
                ['kana' => '一', 'romaji' => 'ichi', 'mnemonic' => 'Un trait = un', 'words' => ['一つ (hitotsu) = un objet']],
                ['kana' => '二', 'romaji' => 'ni', 'mnemonic' => 'Deux traits = deux', 'words' => ['二つ (futatsu) = deux objets']],
                ['kana' => '三', 'romaji' => 'san', 'mnemonic' => 'Trois traits = trois', 'words' => ['三つ (mittsu) = trois objets']],
                ['kana' => '四', 'romaji' => 'yon/shi', 'mnemonic' => 'Un carre avec des traits', 'words' => ['四つ (yottsu) = quatre objets']],
                ['kana' => '五', 'romaji' => 'go', 'mnemonic' => 'Cinq traits croises', 'words' => ['五つ (itsutsu) = cinq objets']],
                ['kana' => '六', 'romaji' => 'roku', 'mnemonic' => 'Un chapeau avec des pattes', 'words' => ['六つ (muttsu) = six objets']],
                ['kana' => '七', 'romaji' => 'nana/shichi', 'mnemonic' => 'Un sept inverse', 'words' => ['七つ (nanatsu) = sept objets']],
                ['kana' => '八', 'romaji' => 'hachi', 'mnemonic' => 'Deux traits qui s\'ecartent', 'words' => ['八つ (yattsu) = huit objets']],
                ['kana' => '九', 'romaji' => 'kyuu/ku', 'mnemonic' => 'Ressemble a un bras plie', 'words' => ['九つ (kokonotsu) = neuf objets']],
                ['kana' => '十', 'romaji' => 'juu', 'mnemonic' => 'Une croix = dix', 'words' => ['十 (too) = dix objets']],
            ],
            'theory' => '<h4>Les nombres de 0 a 10</h4>
<p>Les kanji de 1 a 3 sont tres intuitifs : 一 (un trait), 二 (deux traits), 三 (trois traits).</p>
<p>Attention, certains chiffres ont deux lectures :</p>
<ul>
<li><strong>4</strong> : よん (yon) ou し (shi) - on evite し car il sonne comme 死 (mort)</li>
<li><strong>7</strong> : なな (nana) ou しち (shichi)</li>
<li><strong>9</strong> : きゅう (kyuu) ou く (ku) - on evite く car il sonne comme 苦 (souffrance)</li>
</ul>',
            'tips' => [
                '一, 二, 三 sont les kanji les plus simples : 1, 2, 3 traits.',
                'Evitez し (4) et く (9) car ils evoquent la mort et la souffrance.',
                '十 (juu = 10) ressemble a une croix +.',
            ],
        ];
    }

    private function lessonNumbers11to99(): array
    {
        return [
            'slug' => 'numbers-11-99',
            'title' => 'Dizaines (11-99)',
            'module' => 'Nombres',
            'moduleSlug' => 'numbers',
            'order' => 19,
            'description' => 'La logique de composition des dizaines.',
            'type' => 'numbers',
            'characters' => [
                ['kana' => '十一', 'romaji' => 'juu-ichi', 'mnemonic' => '10 + 1 = 11', 'words' => ['じゅういち = onze']],
                ['kana' => '十五', 'romaji' => 'juu-go', 'mnemonic' => '10 + 5 = 15', 'words' => ['じゅうご = quinze']],
                ['kana' => '二十', 'romaji' => 'ni-juu', 'mnemonic' => '2 x 10 = 20', 'words' => ['にじゅう = vingt']],
                ['kana' => '三十', 'romaji' => 'san-juu', 'mnemonic' => '3 x 10 = 30', 'words' => ['さんじゅう = trente']],
                ['kana' => '四十', 'romaji' => 'yon-juu', 'mnemonic' => '4 x 10 = 40', 'words' => ['よんじゅう = quarante']],
                ['kana' => '五十', 'romaji' => 'go-juu', 'mnemonic' => '5 x 10 = 50', 'words' => ['ごじゅう = cinquante']],
                ['kana' => '九十九', 'romaji' => 'kyuu-juu-kyuu', 'mnemonic' => '9 x 10 + 9 = 99', 'words' => ['きゅうじゅうきゅう = quatre-vingt-dix-neuf']],
            ],
            'theory' => '<h4>Composer les nombres de 11 a 99</h4>
<p>La logique est simple et reguliere :</p>
<ul>
<li><strong>11-19</strong> : 十 (juu) + chiffre. Ex: 十三 = juu-san = 13</li>
<li><strong>20-90</strong> : chiffre + 十 (juu). Ex: 五十 = go-juu = 50</li>
<li><strong>21-99</strong> : chiffre + 十 + chiffre. Ex: 二十五 = ni-juu-go = 25</li>
</ul>
<p>C\'est bien plus logique que le francais (pas de "soixante-dix" ou "quatre-vingt") !</p>',
            'tips' => [
                'Formule : X十Y = X * 10 + Y. Tres logique !',
                'Pas de nombres bizarres comme "soixante-dix" ou "quatre-vingt".',
                'Pratiquez en decomposant : 47 = よんじゅうなな (4 x 10 + 7).',
            ],
        ];
    }

    private function lessonNumbers100to9999(): array
    {
        return [
            'slug' => 'numbers-100-9999',
            'title' => 'Centaines et milliers',
            'module' => 'Nombres',
            'moduleSlug' => 'numbers',
            'order' => 20,
            'description' => 'Les centaines (百) et les milliers (千) avec les irregularites.',
            'type' => 'numbers',
            'characters' => [
                ['kana' => '百', 'romaji' => 'hyaku', 'mnemonic' => 'ひゃく = cent', 'words' => ['百円 (hyaku-en) = 100 yens']],
                ['kana' => '三百', 'romaji' => 'sanbyaku', 'mnemonic' => 'Attention : san + hyaku → sanbyaku', 'words' => ['三百 = 300']],
                ['kana' => '六百', 'romaji' => 'roppyaku', 'mnemonic' => 'Attention : roku + hyaku → roppyaku', 'words' => ['六百 = 600']],
                ['kana' => '八百', 'romaji' => 'happyaku', 'mnemonic' => 'Attention : hachi + hyaku → happyaku', 'words' => ['八百 = 800']],
                ['kana' => '千', 'romaji' => 'sen', 'mnemonic' => 'せん = mille', 'words' => ['千円 (sen-en) = 1000 yens']],
                ['kana' => '三千', 'romaji' => 'sanzen', 'mnemonic' => 'Attention : san + sen → sanzen', 'words' => ['三千 = 3000']],
                ['kana' => '八千', 'romaji' => 'hassen', 'mnemonic' => 'Attention : hachi + sen → hassen', 'words' => ['八千 = 8000']],
            ],
            'theory' => '<h4>Centaines (百 hyaku) et Milliers (千 sen)</h4>
<p>Le principe est le meme : chiffre + 百/千. Mais attention aux irregularites phonetiques :</p>
<h5>Centaines irregulieres</h5>
<ul>
<li>300 = さん<strong>びゃく</strong> (sanbyaku, pas sanhyaku)</li>
<li>600 = <strong>ろっぴゃく</strong> (roppyaku, pas rokuhyaku)</li>
<li>800 = <strong>はっぴゃく</strong> (happyaku, pas hachihyaku)</li>
</ul>
<h5>Milliers irreguliers</h5>
<ul>
<li>3000 = さん<strong>ぜん</strong> (sanzen, pas sansen)</li>
<li>8000 = <strong>はっせん</strong> (hassen, pas hachisen)</li>
</ul>',
            'tips' => [
                '300, 600, 800 changent de prononciation pour des raisons phonetiques.',
                '3000 et 8000 aussi : les consonnes se doublent ou changent.',
                'Entrainez-vous avec des prix en yens : 250円 = にひゃくごじゅうえん.',
            ],
        ];
    }

    private function lessonNumbersSpecial(): array
    {
        return [
            'slug' => 'numbers-special',
            'title' => 'Compteurs et dates',
            'module' => 'Nombres',
            'moduleSlug' => 'numbers',
            'order' => 21,
            'description' => 'Les compteurs generaux, les jours et les mois.',
            'type' => 'numbers',
            'characters' => [
                ['kana' => '一つ', 'romaji' => 'hitotsu', 'mnemonic' => 'Compteur general : 1', 'words' => ['一つください = Un s\'il vous plait']],
                ['kana' => '二つ', 'romaji' => 'futatsu', 'mnemonic' => 'Compteur general : 2', 'words' => ['二つあります = Il y en a deux']],
                ['kana' => '三つ', 'romaji' => 'mittsu', 'mnemonic' => 'Compteur general : 3', 'words' => []],
                ['kana' => '一月', 'romaji' => 'ichi-gatsu', 'mnemonic' => 'Mois 1 = janvier', 'words' => ['一月 = janvier']],
                ['kana' => '一日', 'romaji' => 'tsuitachi', 'mnemonic' => '1er du mois (irregulier)', 'words' => ['一月一日 = 1er janvier']],
                ['kana' => '二日', 'romaji' => 'futsuka', 'mnemonic' => '2e du mois', 'words' => []],
                ['kana' => '万', 'romaji' => 'man', 'mnemonic' => 'まん = dix mille', 'words' => ['一万円 (ichi-man-en) = 10 000 yens']],
            ],
            'theory' => '<h4>Les compteurs (助数詞 josushi)</h4>
<p>En japonais, on ne peut pas dire "trois pommes" directement. Il faut utiliser un <strong>compteur</strong> adapte a la forme de l\'objet. Le compteur general ～つ (tsu) marche pour presque tout :</p>
<ul>
<li>一つ (hitotsu), 二つ (futatsu), 三つ (mittsu), 四つ (yottsu), 五つ (itsutsu)...</li>
</ul>
<h4>Les mois</h4>
<p>Les mois sont simplement : chiffre + 月 (gatsu). Janvier = 一月 (ichi-gatsu), fevrier = 二月 (ni-gatsu), etc.</p>
<h4>Les jours du mois</h4>
<p>Les 10 premiers jours ont des lectures irregulieres :</p>
<ul>
<li>1er = 一日 (tsuitachi), 2 = 二日 (futsuka), 3 = 三日 (mikka)...</li>
</ul>',
            'tips' => [
                'Le compteur ～つ marche pour la plupart des objets au debut.',
                'Les mois sont logiques : numero + 月 (gatsu).',
                'Les 10 premiers jours du mois ont des lectures speciales a memoriser.',
            ],
        ];
    }
}
