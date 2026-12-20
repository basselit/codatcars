<?php

namespace Codatsoft\CodatCars\Business;

use Codatsoft\CodatCars\Database\CarConvert;
use Codatsoft\CodatCars\Database\CarDatabase;
use Codatsoft\CodatCars\Database\CarRead;
use Codatsoft\CodatCars\Database\CarSave;
use Codatsoft\CodatCars\Models\DBMapped\CCarCatalogue;
use Codatsoft\CodatCars\Models\DBMapped\CUserCar;
use Codatsoft\CodatCars\Models\DBMapped\CUserCars;
use Codatsoft\CodatCars\Events\UserCarAdded;
use Codatsoft\CodatCars\Events\UserCarRemoved;
use Codatsoft\CodatCars\Services\PActiveCar;
use Codatsoft\Codatbase\Base\MUserBase;

class CarActions
{
    protected CarConvert $mapper;
    protected CarRead $reader;
    protected CarSave $saver;

    /**
     * $activeCar is the app's answer to "which car is active" (Services\PActiveCar). It is null
     * when the app binds nothing, and the cars then go out with isActive null.
     */
    public function __construct(protected CarDatabase $db, protected MUserBase $user, protected ?PActiveCar $activeCar = null)
    {
        $this->mapper = $db->converter;
        $this->reader = $db->reader;
        $this->saver = $db->saver;
    }

    /**
     * Everything a client needs to fill the add-car pickers, in the caller's language.
     */
    public function getCarCatalogue(): CCarCatalogue
    {
        $catalogue = new CCarCatalogue();
        $catalogue->cars = $this->reader->loadCars();
        $catalogue->colors = $this->reader->loadColors();

        return $catalogue;
    }

    public function getUserCars(): CUserCars
    {
        $cars = $this->reader->loadUserCars($this->user->userId);
        $this->flagActive($cars->elements);

        return $cars;
    }

    public function getUserCar(int $userCarId): ?CUserCar
    {
        $car = $this->reader->loadUserCar($this->user->userId, $userCarId);

        if (!is_null($car))
        {
            $this->flagActive([$car]);
        }

        return $car;
    }

    /**
     * Sets isActive on each car from the app's PActiveCar: true on the active one, false on the
     * others, all false when the user has no active car. Left null when the app binds nothing.
     *
     * @param CUserCar[] $cars
     */
    private function flagActive(array $cars): void
    {
        if (is_null($this->activeCar) || $cars === []) return;

        $activeId = $this->activeCar->activeUserCarId($this->user->userId);

        foreach ($cars as $car)
        {
            $car->isActive = $car->id === $activeId;
        }

    }

    /**
     * Raises UserCarAdded so modules that keep their own state about a user's cars can
     * react — Cars itself has no opinion on which car is "active".
     */
    public function addUserCar(CUserCar $userCar): int
    {
        $userCarId = $this->saver->saveUserCar($userCar);

        UserCarAdded::dispatch($userCar->userId, $userCarId);

        return $userCarId;
    }

    /**
     * Makes one of the user's cars their active one, through the app's PActiveCar (Cars keeps no
     * such state), and answers the car as it now reads. Null when the car is not theirs, or when
     * the app binds no PActiveCar (the route is not registered then).
     */
    public function activateUserCar(int $userCarId): ?CUserCar
    {
        if (is_null($this->activeCar)) return null;

        if (is_null($this->reader->loadUserCar($this->user->userId, $userCarId)))
        {
            return null;
        }

        $this->activeCar->activateUserCar($this->user->userId, $userCarId);

        return $this->getUserCar($userCarId);
    }

    /**
     * Sets the most riders one of the user's cars takes, and answers the car as it now reads.
     * Null when the car is not theirs.
     */
    public function setUserCarMaxSeats(int $userCarId, int $maxSeats): ?CUserCar
    {
        if (!$this->saver->saveUserCarMaxSeats($this->user->userId, $userCarId, $maxSeats))
        {
            return null;
        }

        return $this->getUserCar($userCarId);
    }

    /**
     * user_settings.active_car_id is ON DELETE SET NULL, so the row going away clears any
     * module state pointing at it. Raises UserCarRemoved once the row is gone, so an app can
     * put another of the user's cars in its place.
     */
    public function removeUserCar(int $userCarId): bool
    {
        $removed = $this->saver->removeUserCar($this->user->userId, $userCarId);

        if ($removed)
        {
            UserCarRemoved::dispatch($this->user->userId, $userCarId);
        }

        return $removed;
    }

}
