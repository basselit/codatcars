<?php

namespace Codatsoft\CodatCars\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * POST user/activate-car: makes one of the user's cars their active one.
 *   userCarId   the car's own id, the `id` get-cars lists
 */
class HTReqUserCarActivate extends FormRequest
{
    public int $userCarId;

    public function rules(): array
    {
        return [
            'userCarId' => ['required', 'integer', 'min:1'],
        ];
    }

    protected function passedValidation(): void
    {
        $v = $this->validated();
        $this->userCarId = (int) $v['userCarId'];

    }

}
