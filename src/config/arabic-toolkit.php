<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Default Dialect
    |--------------------------------------------------------------------------
    |
    | Controls letter mappings for region-specific pronunciation.
    | Options: "egyptian", "levantine", "gulf"
    |
    */
    'dialect' => 'egyptian',

    /*
    |--------------------------------------------------------------------------
    | Capitalize Transliterated Names
    |--------------------------------------------------------------------------
    |
    | When true, each word in the transliterated output will be title-cased.
    |
    */
    'capitalize' => true,

    /*
    |--------------------------------------------------------------------------
    | Default Currency
    |--------------------------------------------------------------------------
    |
    | The default ISO 4217 currency code used when none is specified.
    |
    */
    'default_currency' => 'EGP',

    /*
    |--------------------------------------------------------------------------
    | Ta Marbuta Mapping
    |--------------------------------------------------------------------------
    |
    | How to transliterate the ta marbuta (ة) character.
    | Options: "a", "ah", "et"
    |
    */
    'ta_marbuta' => 'a',

    /*
    |--------------------------------------------------------------------------
    | Money Conversion Options
    |--------------------------------------------------------------------------
    */
    'money' => [

        /*
        | Append "Only" (or "فقط" in Arabic) to the end of converted amounts.
        | Common in checks and invoices.
        */
        'append_only' => false,

        /*
        | Output locale for money conversion.
        | Options: "en" (English), "ar" (Arabic)
        */
        'locale' => 'en',

    ],

];
