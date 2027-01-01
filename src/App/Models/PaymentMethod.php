<?php

declare(strict_types=1);

namespace App\Models;

final class PaymentMethod extends AbstractUserDictionary
{
    protected const TABLE = 'payment_methods_assigned_to_users';
    protected const ID_COLUMN = 'id';
    protected const NAME_COLUMN = 'name';
}
