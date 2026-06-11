<?php

namespace App\Validation;

class CustomRules
{
    /**
     * Checks if the end date is greater than or equal to the start date.
     *
     * @param string|null $endDate
     * @param string      $startDateFieldName
     * @param array       $data
     *
     * @return bool
     */
    public function checkNgayKetThuc(?string $endDate, string $startDateFieldName, array $data): bool
    {
        if (!isset($data[$startDateFieldName]) || !isset($endDate)) {
            return false; // Should be caught by 'required' rule, but good to have
        }

        $startDate = strtotime($data[$startDateFieldName]);
        $parsedEndDate = strtotime($endDate);

        // If strtotime fails, it returns false.
        if ($startDate === false || $parsedEndDate === false) {
            return false;
        }

        return $parsedEndDate >= $startDate;
    }
}
