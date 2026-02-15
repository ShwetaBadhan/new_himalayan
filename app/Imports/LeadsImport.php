<?php

namespace App\Imports;

use App\Models\Leads;
use Maatwebsite\Excel\Concerns\ToModel;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LeadsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['client_name']) || empty($row['mobile'])) {
                continue;
            }

            $lead = Leads::create([
                'client_type'  => $row['client_type'],
                'mobile'       => $row['mobile'],
                'email'        => $row['email'],
                'client_name'  => $row['client_name'],
                'destination'  => $row['destination'],
                'travel_month' => $row['travel_month'],
                'from_date'    => date('Y-m-d', strtotime($row['from_date'])),
                'last_date'    => date('Y-m-d', strtotime($row['last_date'])),
                'adult'        => $row['adult'],
                'child'        => $row['child'],
                'infant'       => $row['infant'],
                'lead_source'  => $row['lead_source'],
                'priority'     => $row['priority'],
                'service'      => $row['service'],
                'remarks'      => $row['remarks'],
            ]);

            // Masked ID generate
            do {
                $maskedId = mt_rand(100000, 999999);
            } while (Leads::where('masked_id', $maskedId)->exists());

            $lead->masked_id = $maskedId;
            $lead->save();
        }
    }
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Leads([
            //
        ]);
    }
}
