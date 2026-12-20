# codatsoft/codatcars

The cars module shared by the Codatsoft apps (Rafik, Mawfie, ...): the car and colour catalogue
and a user's cars. Extracted from Rafik's `app/Cars` on 2026-10-18; namespace `Codatsoft\CodatCars`,
module prefix `Car`.

## Install

```json
"require": { "codatsoft/codatcars": "^1.0" },
"repositories": {
    "codatcars": { "type": "vcs", "url": "https://github.com/<org>/codatcars.git" }
}
```

A local checkout beside it: `"codatcars-local": { "type": "path", "url": "../Packages/*/codatcars",
"options": { "symlink": true, "versions": { "codatsoft/codatcars": "1.0.0" } } }` (the glob keeps the
entry valid on a machine without the checkout; the pin lets an untagged checkout satisfy `^1.0`).

The service provider is auto-discovered. Publish the config with
`php artisan vendor:publish --tag=codatcars-config`, or add `config/codatcars.php` by hand.

## What the app provides

- `config/codatcars.php`: `middleware`, the list the car routes run under (the app's authenticated
  list), and `schema`, the database holding the shared catalogue (empty = the app's own database).
- `App\Models\MUserBase` is no longer needed: `CarActions` takes `Codatsoft\Codatbase\Base\MUserBase`.
- A listener on `Codatsoft\CodatCars\Events\UserCarAdded` (userId, userCarId) for whatever the app
  keeps of its own about a user's cars; Rafik and Mawfie make the first car the active one.
- Optionally a listener on `Codatsoft\CodatCars\Events\UserCarRemoved` (userId, userCarId; since
  1.2.0), raised once the row is deleted: Rafik makes the user's first remaining car the active one
  when the removed car was.
- Optionally a binding for `Codatsoft\CodatCars\Services\PActiveCar` (since 1.3.0), one method,
  `activeUserCarId(int $userId): ?int`: the cars then go out with `isActive` true on that car and
  false on the others. With nothing bound `isActive` is null on every car. Since 1.5.0 the
  contract has a second method, `activateUserCar(int $userId, int $userCarId): void`, and an app
  that binds it gets `POST user/activate-car` (`userCarId`), which makes one of the user's cars
  the active one and answers the car. An app upgrading from 1.3 or 1.4 adds the method to its
  class BEFORE it installs 1.5.0: a class without it no longer satisfies the interface.
- Optionally seats per car (since 1.4.0): `codatcars.max_seats` on, and a nullable `max_seats`
  column (1 to 99, the riders a car takes, the driver's own seat not counted) on the app's
  `user_cars`. `add-car` then stores an optional `maxSeats`, `user/update-car` (`userCarId`,
  `maxSeats`) sets it on a car already there, and the cars go out with `maxSeats`. Off, the
  default: nothing names the column, `update-car` is not registered and `maxSeats` is null.

## Data

`database/sql/` holds the four catalogue tables: `cars`, `car_translations`, `colors`,
`color_translations`. They live once, in a schema every app on the server shares
(`codatcars.schema`, in production `catalog_data`); the package prefixes their names with it, so
`user_cars` in the app's own database references them across schemas on one server. `user_cars`
is the app's table and is never prefixed.

## Routes

Under the `user` prefix, unchanged for the mobile clients: `GET user/car-catalogue`,
`GET user/get-cars`, `POST user/add-car`, `POST user/remove-car`. Since 1.3.0 `add-car` answers the
car it saved in `data`, in the shape `get-cars` lists (its `id` included); before, `success` alone.

## Rules

- Validation against the catalogue goes by model, `Rule::exists(Car::class, 'id')`, never
  `exists:cars,id`: the table may be in another schema.
- Controllers extend nothing (see the note on `CarController`).
- Coding style follows the Codatsoft house style (Allman braces on control flow, typed properties,
  explicit `...FromDb` mapping, no auto-formatter).
