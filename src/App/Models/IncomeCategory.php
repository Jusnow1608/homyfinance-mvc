<?php

declare(strict_types=1);

namespace App\Models;

final class IncomeCategory extends AbstractUserDictionary
{
    protected const TABLE = 'incomes_category_assigned_to_users';
    protected const ID_COLUMN = 'id';
    protected const NAME_COLUMN = 'name';
}
