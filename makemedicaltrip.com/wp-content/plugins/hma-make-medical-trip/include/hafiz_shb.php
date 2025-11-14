<?php

add_action('wp_loaded', 'myfunsss');

function myfunsss() {
    if (isset($_GET['test']) && $_GET['test'] == 'delete') {
        $form = GFAPI::get_form('15');
        $ProcedureTypeChoices = $form['fields'][5]->choices;
        $PreferredDestination1Choices = $form['fields'][7]->choices;
        echo '<pre>';
        print_r($ProcedureTypeChoices);
        echo '</pre>';
        wp_die();
    }
    if (isset($_GET['test']) && $_GET['test'] == 'delete_terms') {
        $procedure_types = get_terms([
            'taxonomy' => 'procedure-type',
            'hide_empty' => false,
        ]);
        foreach ($procedure_types as $procedure_type) {
            $term_id = (int) $procedure_type->term_id;
            $res = wp_delete_term($term_id, 'procedure-type');
            echo '<pre>';
            print_r($res);
            echo '</pre>';
        }
        wp_die();
    }
    $services_offered = [
        '24/7 full patient support service',
        'Arrange entertainment and shopping',
        'Arrange the transfer of medical records',
        'Assistance with currency exchange',
        'Book flights and hotels',
        'Coordinate video conference calls between patient and doctor',
        'Free estimates and quotes from hospital/clinic',
        'Lisa, transportation, and passport assistance',
        'Logistical support such as transportation and accommodation',
        'Make sure someone on medical staff speaks patient’s native language',
        'Provide a main point of contact while patient is at the hospital',
        'Provide aftercare services to patients after procedure',
        'Provide concierge services',
        'Provide treatment options in multiple countries',
        'Select the best doctor to treat specific disease',
        'Translators and Interpreters in major foreign Languages',
        'Visa, transportation, and passport assistance',
    ];
    $all_countries = [
        'Afghanistan',
        'Albania',
        'Algeria',
        'American Samoa',
        'Andorra',
        'Angola',
        'Anguilla',
        'Antigua & Barbuda',
        'Argentina',
        'Armenia',
        'Aruba',
        'Australia',
        'Austria',
        'Azerbaijan',
        'Bahamas',
        'Bahrain',
        'Bangladesh',
        'Barbados',
        'Belarus',
        'Belgium',
        'Belize',
        'Benin',
        'Bermuda',
        'Bhutan',
        'Bolivia',
        'Bosnia & Herzegovina',
        'Botswana',
        'Brazil',
        'British Virgin Is',
        'Brunei',
        'Bulgaria',
        'Burkina Faso',
        'Burma',
        'Burundi',
        'Cambodia',
        'Cameroon',
        'Canada',
        'Cape Verde',
        'Cayman Islands',
        'Central African Rep',
        'Chad',
        'Chile',
        'China',
        'Colombia',
        'Comoros',
        'Congo, Dem. Rep',
        'Congo, Repub',
        'Cook Islands',
        'Costa Rica',
        'Croatia',
        'Cuba',
        'Cyprus',
        'Czech Republic',
        'Denmark',
        'Djibouti',
        'Dominica',
        'Dominican Republic',
        'East Timor',
        'Ecuador',
        'Egypt',
        'El Salvador',
        'Equatorial Guinea',
        'Eritrea',
        'Estonia',
        'Ethiopia',
        'Faroe Islands',
        'Fiji',
        'Finland',
        'France',
        'French Guiana',
        'French Polynesia',
        'Gabon',
        'Gambia',
        'Gaza Strip',
        'Georgia',
        'Germany',
        'Ghana',
        'Gibraltar',
        'Greece',
        'Greenland',
        'Grenada',
        'Guadeloupe',
        'Guam',
        'Guatemala',
        'Guernsey',
        'Guinea',
        'Guinea-Bissau',
        'Guyana',
        'Haiti',
        'Honduras',
        'Hong Kong',
        'Hungary',
        'Iceland',
        'India',
        'Indonesia',
        'Iran',
        'Iraq',
        'Ireland',
        'Isle of Man',
        'Israel',
        'Italy',
        'Jamaica',
        'Japan',
        'Jersey',
        'Jordan',
        'Kazakhstan',
        'Kenya',
        'Kiribati',
        'Korea, North',
        'Korea, South',
        'Kuwait',
        'Kyrgyzstan',
        'Laos',
        'Latvia',
        'Lebanon',
        'Lesotho',
        'Liberia',
        'Libya',
        'Liechtenstein',
        'Lithuania',
        'Luxembourg',
        'Macau',
        'Macedonia',
        'Madagascar',
        'Malawi',
        'Malaysia',
        'Maldives',
        'Mali',
        'Malta',
        'Marshall Islands',
        'Martinique',
        'Mauritania',
        'Mauritius',
        'Mayotte',
        'Mexico',
        'Moldova',
        'Monaco',
        'Mongolia',
        'Montserrat',
        'Morocco',
        'Mozambique',
        'Namibia',
        'Nauru',
        'Nepal',
        'Netherlands',
        'Netherlands Antilles',
        'New Caledonia',
        'New Zealand',
        'Nicaragua',
        'Niger',
        'Nigeria',
        'N. Mariana Islands',
        'Norway',
        'Oman',
        'Pakistan',
        'Palau',
        'Panama',
        'Papua New Guinea',
        'Paraguay',
        'Peru',
        'Philippines',
        'Poland',
        'Portugal',
        'Puerto Rico',
        'Qatar',
        'Reunion',
        'Romania',
        'Russia',
        'Rwanda',
        'Saint Helena',
        'Saint Kitts & Nevis',
        'Saint Lucia',
        'St Pierre & Miquelon',
        'Saint Vincent and the Grenadines',
        'Samoa',
        'San Marino',
        'Sao Tome & Principe',
        'Saudi Arabia',
        'Senegal',
        'Serbia',
        'Seychelles',
        'Sierra Leone',
        'Singapore',
        'Slovakia',
        'Slovenia',
        'Solomon Islands',
        'Somalia',
        'South Africa',
        'Spain',
        'Sri Lanka',
        'Sudan',
        'Suriname',
        'Swaziland',
        'Sweden',
        'Switzerland',
        'Syria',
        'Taiwan',
        'Tajikistan',
        'Tanzania',
        'Thailand',
        'Togo',
        'Tonga',
        'Trinidad & Tobago',
        'Tunisia',
        'Turkey',
        'Turkmenistan',
        'Turks & Caicos Is',
        'Tuvalu',
        'Uganda',
        'Ukraine',
        'United Arab Emirates',
        'United Kingdom',
        'United States',
        'Uruguay',
        'Uzbekistan',
        'Vanuatu',
        'Venezuela',
        'Vietnam',
        'Virgin Islands',
        'Wallis and Futuna',
        'West Bank',
        'Western Sahara',
        'Yemen',
        'Zambia',
        'Zimbabwe',
    ];
    $procedures_countries = [
        'Argentina',
        'Armenia',
        'Australia',
        'Austria',
        'Bahamas',
        'Barbados',
        'Belgium',
        'Brazil',
        'Bolivia',
        'Bulgaria',
        'Canada',
        'Chile',
        'China',
        'Colombia',
        'Costa Rica',
        'Croatia',
        'Cyprus',
        'Czech Republic',
        'Denmark',
        'Dominican Republic',
        'Egypt',
        'El Salvador',
        'Estonia',
        'France',
        'Germany',
        'Greece',
        'Guatemala',
        'Hong Kong',
        'Hungary',
        'Ireland',
        'Iran',
        'Iraq',
        'Israel',
        'Italy',
        'India',
        'Jordan',
        'Japan',
        'Latvia',
        'Lithuania',
        'Macedonia',
        'Malaysia',
        'Malta',
        'Mexico',
        'New Zealand',
        'Nicaragua',
        'Panama',
        'Peru',
        'Philippines',
        'Poland',
        'Portugal',
        'Puerto Rico',
        'Romania',
        'Russia',
        'Serbia',
        'Singapore',
        'Slovakia',
        'Slovenia',
        'South Korea',
        'South Africa',
        'Spain',
        'Switzerland',
        'Taiwan',
        'Thailand',
        'Tanzania',
        'Tunisia',
        'Turkey',
        'Ukraine',
        'United Arab Emirates',
        'United Kingdom',
        'United States',
        'Venezuela ',
        'Vietnam',
    ];
    if (isset($_GET['action']) && $_GET['action'] == 'add_procedures') {
        $procedures = [
            'Dental Implants',
            'Root Canal',
            'Crown',
            'Veneer',
            'Dentures',
            'Bridge',
            'Lap Band',
            'Gastric Sleeve',
            'Liposuction',
            'Gastric Bypass',
            'Tummy Tuck',
            'Breast Implants',
            'Face Lift',
            'Butt Lift',
            'Mommy Makeover',
            'IVF Treatment',
            'Rhinoplasty (nose job)',
            'Hair Transplant',
            'Knee Replacement',
            'Hip Replacement',
            'Hip Resurfacing',
            'Cataract Surgery (per eye)',
            'Lasik (both eyes)',
            'Cornea (per eye)',
            'Retina',
            'Heart Bypass',
            'Angioplasty',
            'Heart Valve Replacement',
            'Spinal Fusion',
            'Hysterectomy',
        ];
        foreach ($procedures as $term_name) {
            $res = wp_insert_term(
                    $term_name, // the term
                    'procedure-type', // the taxonomy
                    []
            );
            echo '<pre>';
            print_r($res);
            echo '</pre>';
        }
        wp_die();
    }
    if (isset($_GET['action']) && $_GET['action'] == 'add_countries_to_procedures') {
        $procedure_types = get_terms([
            'taxonomy' => 'procedure-type',
            'hide_empty' => false,
            'parent' => 0,
        ]);
        foreach ($procedure_types as $procedure_type) {
            foreach ($procedures_countries as $new_term) {
                $res = wp_insert_term(
                        $new_term, // the term
                        'procedure-type', // the taxonomy
                        array(
                    'description' => 'we will contact you with customized quotes',
                    'parent' => $procedure_type->term_id,
                        )
                );
                echo '<pre>';
                print_r($res);
                echo '</pre>';
            }
        }
        wp_die();
    }
    if (isset($_GET['action']) && $_GET['action'] == 'add-country-residanc') {
        foreach ($all_countries as $term_name) {
            $res = wp_insert_term(
                    $term_name, // the term
                    'country-residancy', // the taxonomy
                    []
            );
            echo '<pre>';
            print_r($res);
            echo '</pre>';
        }
        wp_die();
    }
    if (isset($_GET['action']) && $_GET['action'] == 'add-clinic-country') {

        foreach ($procedures_countries as $term_name) {
            $res = wp_insert_term(
                    $term_name, // the term
                    'clinic-country', // the taxonomy
                    []
            );
            echo '<pre>';
            print_r($res);
            echo '</pre>';
        }
        wp_die();
    }
    if (isset($_GET['action']) && $_GET['action'] == 'add_services_to_directory_type') {
        $directory_types = get_terms([
            'taxonomy' => 'directory-type',
            'hide_empty' => false,
            'parent' => 0,
        ]);
        foreach ($directory_types as $term) {
            foreach ($services_offered as $new_term) {
                $res = wp_insert_term(
                        $new_term, // the term
                        'directory-type', // the taxonomy
                        array('parent' => $term->term_id)
                );
                echo '<pre>';
                print_r($res);
                echo '</pre>';
            }
        }
        wp_die();
    }


    if (isset($_GET['action']) && $_GET['action'] == 'ssssssssssssss') {
        $ssadfasd = [
            'United States',
            'Costa Rica',
            'Colombia',
            'India',
            'Jordan',
            'South Korea',
            'Mexico',
            'Israel',
            'Thailand',
            'Malaysia',
            'Poland',
            'Singapore',
            'Turkey',
            'Taiwan',
            'Brazil',
            'United Arab Emirates',
            'Iran',
            'Czech Republic',
            'Slovakia',
            'Germany',
            'United Kingdm',
            'Spain',
            'Italy',
            'Lithuania',
            'Romania',
            'Ecuador',
            'Croatia',
            'Hungary',
        ];
        foreach ($ssadfasd as $term_name) {
            echo '<pre>';
            print_r($term_name);
            echo '</pre>';
            $res = wp_insert_term(
                    $term_name, // the term
                    'procedure-type', // the taxonomy
                    array('parent' => 6530, 'description' => 'we will contact you with customized quotes')
            );
            echo '<pre>';
            print_r($res);
            echo '</pre>';
        }
        exit();
    }
}
