<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shared catalogue schema
    |--------------------------------------------------------------------------
    | The database (schema) that holds the car and colour catalogue every app shares: cars,
    | car_translations, colors, color_translations. Empty means the app's own database. When
    | set, every query names the tables as `<schema>.<table>`, so the app's database user needs
    | rights on that schema and both must sit on one server (user_cars joins and references
    | them from the app's own database).
    |
    | user_cars, which account owns which car, always stays in the app's own database.
    */
    'schema' => env('CODATCARS_SCHEMA'),

    /*
    |--------------------------------------------------------------------------
    | Route middleware
    |--------------------------------------------------------------------------
    | The middleware the car routes run under: the same list the app uses for its own
    | authenticated routes; the app's config/codatcars.php overrides this default.
    */
    'middleware' => ['auth:api'],

    /*
    |--------------------------------------------------------------------------
    | Seats per car
    |--------------------------------------------------------------------------
    | Whether the app keeps, for each of a user's cars, the most riders it takes (the driver's
    | own seat not counted): user_cars.max_seats, a nullable column the app adds to its own
    | table. On: add-car stores an optional maxSeats and user/update-car sets it on a car already
    | there. Off (the default, for an app with no use for seats and no such column): maxSeats is
    | never written, update-car is not registered, and a car's maxSeats reads null.
    */
    'max_seats' => false,
];
