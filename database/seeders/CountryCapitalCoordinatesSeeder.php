<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * CountryCapitalCoordinatesSeeder
 * ──────────────────────────────────────────────────────────────────
 * Updates latitude/longitude of all countries to their CAPITAL CITY
 * coordinates (not country centroid).
 *
 * Data source: GeoNames / Wikipedia verified coordinates.
 * Key: iso2_code (matches countries table unique column).
 * ──────────────────────────────────────────────────────────────────
 */
class CountryCapitalCoordinatesSeeder extends Seeder
{
    /**
     * Capital city coordinates keyed by ISO2 country code.
     * Format: 'ISO2' => [latitude, longitude]
     */
    private array $capitalCoords = [
        // ── ASIA ──────────────────────────────────────────────────
        'AF' => [34.5253,  69.1783],  // Afghanistan → Kabul
        'AM' => [40.1811,  44.5136],  // Armenia → Yerevan
        'AZ' => [40.4093,  49.8671],  // Azerbaijan → Baku
        'BH' => [26.2154,  50.5832],  // Bahrain → Manama
        'BD' => [23.7275,  90.4093],  // Bangladesh → Dhaka
        'BT' => [27.4728,  89.6390],  // Bhutan → Thimphu
        'BN' => [4.9031,   114.9398], // Brunei → Bandar Seri Begawan
        'KH' => [11.5625,  104.9160], // Cambodia → Phnom Penh
        'CN' => [39.9042,  116.4074], // China → Beijing
        'CY' => [35.1856,  33.3823],  // Cyprus → Nicosia
        'GE' => [41.6938,  44.8015],  // Georgia → Tbilisi
        'IN' => [28.6139,  77.2090],  // India → New Delhi
        'ID' => [-6.2088,  106.8456], // Indonesia → Jakarta
        'IR' => [35.6892,  51.3890],  // Iran → Tehran
        'IQ' => [33.3152,  44.3661],  // Iraq → Baghdad
        'IL' => [31.7683,  35.2137],  // Israel → Jerusalem
        'JP' => [35.6762,  139.6503], // Japan → Tokyo
        'JO' => [31.9566,  35.9457],  // Jordan → Amman
        'KZ' => [51.1801,  71.4460],  // Kazakhstan → Astana (Nur-Sultan)
        'KW' => [29.3697,  47.9783],  // Kuwait → Kuwait City
        'KG' => [42.8746,  74.5698],  // Kyrgyzstan → Bishkek
        'LA' => [17.9757,  102.6331], // Laos → Vientiane
        'LB' => [33.8886,  35.4955],  // Lebanon → Beirut
        'MY' => [3.1390,   101.6869], // Malaysia → Kuala Lumpur
        'MV' => [4.1755,   73.5093],  // Maldives → Malé
        'MN' => [47.8864,  106.9057], // Mongolia → Ulaanbaatar
        'MM' => [19.7633,  96.0785],  // Myanmar → Naypyidaw
        'NP' => [27.7172,  85.3240],  // Nepal → Kathmandu
        'KP' => [39.0194,  125.7381], // North Korea → Pyongyang
        'OM' => [23.5880,  58.3829],  // Oman → Muscat
        'PK' => [33.6844,  73.0479],  // Pakistan → Islamabad
        'PH' => [14.5995,  120.9842], // Philippines → Manila
        'QA' => [25.2854,  51.5310],  // Qatar → Doha
        'SA' => [24.6877,  46.7219],  // Saudi Arabia → Riyadh
        'SG' => [1.3521,   103.8198], // Singapore → Singapore City
        'KR' => [37.5665,  126.9780], // South Korea → Seoul
        'LK' => [6.9271,   79.8612],  // Sri Lanka → Sri Jayawardenepura Kotte
        'SY' => [33.5138,  36.2765],  // Syria → Damascus
        'TW' => [25.0330,  121.5654], // Taiwan → Taipei
        'TJ' => [38.5598,  68.7870],  // Tajikistan → Dushanbe
        'TH' => [13.7563,  100.5018], // Thailand → Bangkok
        'TL' => [-8.5569,  125.5789], // Timor-Leste → Dili
        'TR' => [39.9334,  32.8597],  // Turkey → Ankara
        'TM' => [37.9601,  58.3261],  // Turkmenistan → Ashgabat
        'AE' => [24.4539,  54.3773],  // UAE → Abu Dhabi
        'UZ' => [41.2995,  69.2401],  // Uzbekistan → Tashkent
        'VN' => [21.0285,  105.8542], // Vietnam → Hanoi
        'YE' => [15.5527,  48.5164],  // Yemen → Sana'a

        // ── EUROPE ────────────────────────────────────────────────
        'AL' => [41.3317,  19.8317],  // Albania → Tirana
        'AD' => [42.5063,  1.5218],   // Andorra → Andorra la Vella
        'AT' => [48.2082,  16.3738],  // Austria → Vienna
        'BY' => [53.9045,  27.5615],  // Belarus → Minsk
        'BE' => [50.8503,  4.3517],   // Belgium → Brussels
        'BA' => [43.8476,  18.3564],  // Bosnia → Sarajevo
        'BG' => [42.6977,  23.3219],  // Bulgaria → Sofia
        'HR' => [45.8150,  15.9819],  // Croatia → Zagreb
        'CZ' => [50.0755,  14.4378],  // Czech Republic → Prague
        'DK' => [55.6761,  12.5683],  // Denmark → Copenhagen
        'EE' => [59.4370,  24.7536],  // Estonia → Tallinn
        'FI' => [60.1699,  24.9384],  // Finland → Helsinki
        'FR' => [48.8566,  2.3522],   // France → Paris
        'DE' => [52.5200,  13.4050],  // Germany → Berlin
        'GR' => [37.9838,  23.7275],  // Greece → Athens
        'HU' => [47.4979,  19.0402],  // Hungary → Budapest
        'IS' => [64.1355,  -21.8954], // Iceland → Reykjavik
        'IE' => [53.3498,  -6.2603],  // Ireland → Dublin
        'IT' => [41.9028,  12.4964],  // Italy → Rome
        'XK' => [42.6629,  21.1655],  // Kosovo → Pristina
        'LV' => [56.9460,  24.1059],  // Latvia → Riga
        'LI' => [47.1410,  9.5209],   // Liechtenstein → Vaduz
        'LT' => [54.6872,  25.2797],  // Lithuania → Vilnius
        'LU' => [49.8153,  6.1296],   // Luxembourg → Luxembourg City
        'MT' => [35.8997,  14.5147],  // Malta → Valletta
        'MD' => [47.0105,  28.8638],  // Moldova → Chișinău
        'MC' => [43.7384,  7.4246],   // Monaco → Monaco
        'ME' => [42.4304,  19.2594],  // Montenegro → Podgorica
        'NL' => [52.3676,  4.9041],   // Netherlands → Amsterdam
        'MK' => [41.9981,  21.4254],  // North Macedonia → Skopje
        'NO' => [59.9139,  10.7522],  // Norway → Oslo
        'PL' => [52.2297,  21.0122],  // Poland → Warsaw
        'PT' => [38.7223,  -9.1393],  // Portugal → Lisbon
        'RO' => [44.4268,  26.1025],  // Romania → Bucharest
        'RU' => [55.7558,  37.6173],  // Russia → Moscow
        'SM' => [43.9424,  12.4578],  // San Marino → San Marino City
        'RS' => [44.8176,  20.4569],  // Serbia → Belgrade
        'SK' => [48.1486,  17.1077],  // Slovakia → Bratislava
        'SI' => [46.0569,  14.5058],  // Slovenia → Ljubljana
        'ES' => [40.4168,  -3.7038],  // Spain → Madrid
        'SE' => [59.3293,  18.0686],  // Sweden → Stockholm
        'CH' => [46.9481,  7.4474],   // Switzerland → Bern
        'UA' => [50.4501,  30.5234],  // Ukraine → Kyiv
        'GB' => [51.5074,  -0.1278],  // UK → London
        'VA' => [41.9029,  12.4534],  // Vatican → Vatican City

        // ── AFRICA ────────────────────────────────────────────────
        'DZ' => [36.7538,  3.0588],   // Algeria → Algiers
        'AO' => [-8.8368,  13.2343],  // Angola → Luanda
        'BJ' => [6.3677,   2.4252],   // Benin → Porto-Novo
        'BW' => [-24.6282, 25.9231],  // Botswana → Gaborone
        'BF' => [12.3714,  -1.5197],  // Burkina Faso → Ouagadougou
        'BI' => [-3.3731,  29.9189],  // Burundi → Gitega
        'CM' => [3.8480,   11.5021],  // Cameroon → Yaoundé
        'CV' => [14.9305,  -23.5133], // Cape Verde → Praia
        'CF' => [4.3612,   18.5550],  // Central African Republic → Bangui
        'TD' => [12.1048,  15.0440],  // Chad → N'Djamena
        'KM' => [-11.7022, 43.2551],  // Comoros → Moroni
        'CD' => [-4.3217,  15.3222],  // DR Congo → Kinshasa
        'CG' => [-4.2661,  15.2832],  // Republic of Congo → Brazzaville
        'CI' => [5.3600,   -4.0083],  // Ivory Coast → Yamoussoukro / Abidjan
        'DJ' => [11.5720,  43.1456],  // Djibouti → Djibouti City
        'EG' => [30.0444,  31.2357],  // Egypt → Cairo
        'GQ' => [3.7500,   8.7833],   // Equatorial Guinea → Malabo
        'ER' => [15.3229,  38.9251],  // Eritrea → Asmara
        'SZ' => [-26.3168, 31.1367],  // Eswatini → Mbabane
        'ET' => [9.1450,   40.4897],  // Ethiopia → Addis Ababa
        'GA' => [0.4162,   9.4673],   // Gabon → Libreville
        'GM' => [13.4531,  -16.5775], // Gambia → Banjul
        'GH' => [5.6037,   -0.1870],  // Ghana → Accra
        'GN' => [9.6412,   -13.5784], // Guinea → Conakry
        'GW' => [11.8037,  -15.1800], // Guinea-Bissau → Bissau
        'KE' => [-1.2921,  36.8219],  // Kenya → Nairobi
        'LS' => [-29.3142, 27.4833],  // Lesotho → Maseru
        'LR' => [6.2907,   -10.7605], // Liberia → Monrovia
        'LY' => [32.8872,  13.1913],  // Libya → Tripoli
        'MG' => [-18.9249, 47.5185],  // Madagascar → Antananarivo
        'MW' => [-13.9626, 33.7741],  // Malawi → Lilongwe
        'ML' => [12.6392,  -8.0029],  // Mali → Bamako
        'MR' => [18.0735,  -15.9582], // Mauritania → Nouakchott
        'MU' => [-20.1609, 57.4989],  // Mauritius → Port Louis
        'MA' => [34.0209,  -6.8416],  // Morocco → Rabat
        'MZ' => [-25.9666, 32.5699],  // Mozambique → Maputo
        'NA' => [-22.5594, 17.0832],  // Namibia → Windhoek
        'NE' => [13.5137,  2.1098],   // Niger → Niamey
        'NG' => [9.0579,   7.4951],   // Nigeria → Abuja
        'RW' => [-1.9441,  30.0619],  // Rwanda → Kigali
        'ST' => [0.3365,   6.7273],   // São Tomé → São Tomé
        'SN' => [14.6928,  -17.4467], // Senegal → Dakar
        'SC' => [-4.6191,  55.4513],  // Seychelles → Victoria
        'SL' => [8.4657,   -13.2317], // Sierra Leone → Freetown
        'SO' => [2.0469,   45.3182],  // Somalia → Mogadishu
        'ZA' => [-25.7479, 28.2293],  // South Africa → Pretoria
        'SS' => [4.8594,   31.5713],  // South Sudan → Juba
        'SD' => [15.5007,  32.5599],  // Sudan → Khartoum
        'TZ' => [-6.1630,  35.7516],  // Tanzania → Dodoma
        'TG' => [6.1375,   1.2123],   // Togo → Lomé
        'TN' => [36.8190,  10.1658],  // Tunisia → Tunis
        'UG' => [0.3476,   32.5825],  // Uganda → Kampala
        'ZM' => [-15.3875, 28.3228],  // Zambia → Lusaka
        'ZW' => [-17.8252, 31.0335],  // Zimbabwe → Harare

        // ── NORTH & CENTRAL AMERICA ───────────────────────────────
        'AG' => [17.1274,  -61.8468], // Antigua & Barbuda → St. John's
        'BS' => [25.0480,  -77.3559], // Bahamas → Nassau
        'BB' => [13.0969,  -59.6145], // Barbados → Bridgetown
        'BZ' => [17.2514,  -88.7590], // Belize → Belmopan
        'CA' => [45.4215,  -75.6972], // Canada → Ottawa
        'CR' => [9.9281,   -84.0907], // Costa Rica → San José
        'CU' => [23.1136,  -82.3666], // Cuba → Havana
        'DM' => [15.3010,  -61.3880], // Dominica → Roseau
        'DO' => [18.4861,  -69.9312], // Dominican Republic → Santo Domingo
        'SV' => [13.6929,  -89.2182], // El Salvador → San Salvador
        'GD' => [12.0561,  -61.7489], // Grenada → St. George's
        'GT' => [14.6349,  -90.5069], // Guatemala → Guatemala City
        'HT' => [18.5944,  -72.3074], // Haiti → Port-au-Prince
        'HN' => [14.0818,  -87.2068], // Honduras → Tegucigalpa
        'JM' => [17.9970,  -76.7936], // Jamaica → Kingston
        'MX' => [19.4326,  -99.1332], // Mexico → Mexico City
        'NI' => [12.1364,  -86.2514], // Nicaragua → Managua
        'PA' => [8.9936,   -79.5197], // Panama → Panama City
        'KN' => [17.3026,  -62.7177], // Saint Kitts → Basseterre
        'LC' => [13.9094,  -60.9789], // Saint Lucia → Castries
        'VC' => [13.1600,  -61.2248], // Saint Vincent → Kingstown
        'TT' => [10.6918,  -61.2225], // Trinidad & Tobago → Port of Spain
        'US' => [38.9072,  -77.0369], // USA → Washington D.C.

        // ── SOUTH AMERICA ─────────────────────────────────────────
        'AR' => [-34.6037, -58.3816], // Argentina → Buenos Aires
        'BO' => [-16.4897, -68.1193], // Bolivia → La Paz / Sucre
        'BR' => [-15.7801, -47.9292], // Brazil → Brasília
        'CL' => [-33.4489, -70.6693], // Chile → Santiago
        'CO' => [4.7110,   -74.0721], // Colombia → Bogotá
        'EC' => [-0.2295,  -78.5243], // Ecuador → Quito
        'GY' => [6.8013,   -58.1551], // Guyana → Georgetown
        'PY' => [-25.2637, -57.5759], // Paraguay → Asunción
        'PE' => [-12.0464, -77.0428], // Peru → Lima
        'SR' => [5.8520,   -55.2038], // Suriname → Paramaribo
        'UY' => [-34.9011, -56.1645], // Uruguay → Montevideo
        'VE' => [10.4806,  -66.9036], // Venezuela → Caracas

        // ── OCEANIA ───────────────────────────────────────────────
        'AU' => [-35.2809, 149.1300], // Australia → Canberra
        'FJ' => [-18.1416, 178.4419], // Fiji → Suva
        'KI' => [1.3290,   172.9790], // Kiribati → South Tarawa
        'MH' => [7.0897,   171.3805], // Marshall Islands → Majuro
        'FM' => [6.9248,   158.1610], // Micronesia → Palikir
        'NR' => [-0.5228,  166.9315], // Nauru → Yaren (unofficial)
        'NZ' => [-41.2865, 174.7762], // New Zealand → Wellington
        'PW' => [7.5000,   134.6243], // Palau → Ngerulmud
        'PG' => [-9.4438,  147.1803], // Papua New Guinea → Port Moresby
        'WS' => [-13.8314, -171.7674],// Samoa → Apia
        'SB' => [-9.4280,  160.0570], // Solomon Islands → Honiara
        'TO' => [-21.1789, -175.1982],// Tonga → Nukuʻalofa
        'TV' => [-8.5170,  179.1980], // Tuvalu → Funafuti
        'VU' => [-17.7333, 168.3210], // Vanuatu → Port Vila

        // ── CARIBBEAN & TERRITORIES ───────────────────────────────
        'CW' => [12.1224,  -68.8820], // Curaçao → Willemstad
        'TC' => [21.4614,  -71.1390], // Turks & Caicos → Cockburn Town
        'AI' => [18.2208,  -63.0517], // Anguilla → The Valley
        'AW' => [12.5211,  -70.0229], // Aruba → Oranjestad
        'BM' => [32.2832,  -64.7737], // Bermuda → Hamilton
        'VG' => [18.4207,  -64.6400], // British Virgin Islands → Road Town
        'KY' => [19.2869,  -81.3674], // Cayman Islands → George Town
        'FK' => [-51.6938, -57.8592], // Falkland Islands → Stanley
        'GI' => [36.1408,  -5.3536],  // Gibraltar → Gibraltar
        'GG' => [49.4657,  -2.5854],  // Guernsey → St. Peter Port
        'JE' => [49.2144,  -2.1313],  // Jersey → St. Helier
        'IM' => [54.2361,  -4.5481],  // Isle of Man → Douglas
        'MS' => [16.7425,  -62.1874], // Montserrat → Plymouth (abandoned)
        'PM' => [46.7808,  -56.1760], // Saint Pierre & Miquelon → Saint-Pierre
        'SH' => [-15.9251, -5.7179],  // Saint Helena → Jamestown
        'TK' => [-9.1666,  -171.8333],// Tokelau → Fakaofo
        'WF' => [-13.2825, -176.1763],// Wallis & Futuna → Mata-Utu

        // ── ADDITIONAL / SPECIAL TERRITORIES ─────────────────────
        'AX' => [60.1167,  19.9000],  // Åland Islands → Mariehamn
        'BL' => [17.8958,  -62.8509], // Saint Barthélemy → Gustavia
        'BQ' => [12.1783,  -68.2385], // Bonaire → Kralendijk
        'CC' => [-12.1642, 96.8710],  // Cocos Islands → West Island
        'CK' => [-21.2000, -159.7700],// Cook Islands → Avarua
        'CX' => [-10.4475, 105.6904], // Christmas Island → Flying Fish Cove
        'EH' => [27.1536,  -13.2034], // Western Sahara → El Aaiún
        'FO' => [62.0079,  -6.7907],  // Faroe Islands → Tórshavn
        'GF' => [4.9224,   -52.3135], // French Guiana → Cayenne
        'GL' => [64.1814,  -51.6941], // Greenland → Nuuk
        'GP' => [16.0000,  -61.7333], // Guadeloupe → Basse-Terre
        'GU' => [13.4443,  144.7937], // Guam → Hagåtña
        'HK' => [22.3193,  114.1694], // Hong Kong → Victoria City
        'IO' => [-7.3133,  72.4226],  // British Indian Ocean → Diego Garcia
        'MF' => [18.0708,  -63.0501], // Saint Martin → Marigot
        'MO' => [22.1987,  113.5439], // Macao → Macao
        'MQ' => [14.6415,  -61.0242], // Martinique → Fort-de-France
        'NC' => [-22.2758, 166.4580], // New Caledonia → Nouméa
        'NF' => [-29.0408, 167.9547], // Norfolk Island → Kingston
        'NU' => [-19.0550, -169.9204],// Niue → Alofi
        'PF' => [-17.5334, -149.5667],// French Polynesia → Papeete
        'PN' => [-25.0660, -130.1010],// Pitcairn → Adamstown
        'PR' => [18.4655,  -66.1057], // Puerto Rico → San Juan
        'PS' => [31.9522,  35.2332],  // Palestine → Ramallah
        'RE' => [-20.8807, 55.4506],  // Réunion → Saint-Denis
        'SJ' => [78.2232,  15.6267],  // Svalbard → Longyearbyen
        'SX' => [18.0337,  -63.0685], // Sint Maarten → Philipsburg
        'TF' => [-49.3500, 70.2167],  // French Southern Territories → Port-aux-Français
        'UM' => [19.2823,  166.6470], // U.S. Minor Outlying Islands → Johnston Atoll
        'VI' => [18.3358,  -64.8963], // U.S. Virgin Islands → Charlotte Amalie
        'YT' => [-12.8275, 45.1662],  // Mayotte → Mamoudzou
    ];

    public function run(): void
    {
        $this->command->info('Updating country capital coordinates...');
        $updated = 0;
        $notFound = [];

        foreach ($this->capitalCoords as $iso2 => [$lat, $lng]) {
            $rows = DB::table('countries')
                ->where('iso2_code', $iso2)
                ->update([
                    'latitude'   => $lat,
                    'longitude'  => $lng,
                    'updated_at' => now(),
                ]);

            if ($rows > 0) {
                $updated++;
            } else {
                $notFound[] = $iso2;
            }
        }

        $this->command->info("✓ Updated {$updated} countries with capital city coordinates.");

        if (!empty($notFound)) {
            $this->command->warn('Countries not found in DB (iso2): ' . implode(', ', $notFound));
        }

        // Report countries in DB that have no capital coordinates yet
        $missing = DB::table('countries')
            ->whereNull('latitude')
            ->orWhereNull('longitude')
            ->pluck('iso2_code')
            ->toArray();

        if (!empty($missing)) {
            $this->command->warn('Countries still without coordinates: ' . implode(', ', $missing));
        }
    }
}
