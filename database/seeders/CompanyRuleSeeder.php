<?php

namespace Database\Seeders;

use App\Models\CompanyRule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanyRuleSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            "Employees must arrive before 9:00 AM.",
            "Any arrival after 9:15 AM will be considered late.",
            "Employees are entitled to one day off per week.",
            "Leave requests must be submitted at least three days in advance.",
            "Personal device usage during working hours is not allowed unless necessary.",
            "Employees must follow the company dress code at all times.",
            "Employee performance is reviewed every three months.",
            "Management reserves the right to terminate contracts in case of policy violations.",
            "All employees must maintain the confidentiality of company and client data.",
            "Official working hours are from 9:00 AM to 5:00 PM.",
            "Employees must complete assigned tasks within deadlines.",
            "Any absence without prior notice may result in disciplinary action.",
            "Company equipment must be used responsibly and for work purposes only.",
            "Remote work is allowed only with prior approval from management.",
            "All employees must respect workplace ethics and colleagues."
        ];

        foreach ($rules as $rule) {
            CompanyRule::create([
                'content' => $rule
            ]);
        }
    }
}
