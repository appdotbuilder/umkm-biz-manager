<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $accounts = [
            // Assets
            ['code' => '1000', 'name' => 'Cash', 'type' => 'asset', 'description' => 'Cash on hand'],
            ['code' => '1100', 'name' => 'Accounts Receivable', 'type' => 'asset', 'description' => 'Money owed by customers'],
            ['code' => '1200', 'name' => 'Inventory - Raw Materials', 'type' => 'asset', 'description' => 'Raw materials inventory'],
            ['code' => '1210', 'name' => 'Inventory - Finished Goods', 'type' => 'asset', 'description' => 'Finished products inventory'],
            ['code' => '1300', 'name' => 'Equipment', 'type' => 'asset', 'description' => 'Manufacturing equipment'],
            
            // Liabilities
            ['code' => '2000', 'name' => 'Accounts Payable', 'type' => 'liability', 'description' => 'Money owed to suppliers'],
            ['code' => '2100', 'name' => 'Short-term Loans', 'type' => 'liability', 'description' => 'Short-term debt'],
            
            // Equity
            ['code' => '3000', 'name' => 'Owner\'s Equity', 'type' => 'equity', 'description' => 'Owner\'s investment in business'],
            ['code' => '3100', 'name' => 'Retained Earnings', 'type' => 'equity', 'description' => 'Accumulated profits'],
            
            // Income
            ['code' => '4000', 'name' => 'Sales Revenue', 'type' => 'income', 'description' => 'Revenue from product sales'],
            ['code' => '4100', 'name' => 'Other Income', 'type' => 'income', 'description' => 'Other sources of income'],
            
            // Expenses
            ['code' => '5000', 'name' => 'Cost of Goods Sold', 'type' => 'expense', 'description' => 'Direct costs of production'],
            ['code' => '5100', 'name' => 'Raw Materials', 'type' => 'expense', 'description' => 'Cost of raw materials'],
            ['code' => '6000', 'name' => 'Operating Expenses', 'type' => 'expense', 'description' => 'General operating expenses'],
            ['code' => '6100', 'name' => 'Salaries', 'type' => 'expense', 'description' => 'Employee salaries'],
            ['code' => '6200', 'name' => 'Utilities', 'type' => 'expense', 'description' => 'Electricity, water, etc.'],
            ['code' => '6300', 'name' => 'Rent', 'type' => 'expense', 'description' => 'Facility rent'],
        ];

        foreach ($accounts as $account) {
            Account::create($account);
        }
    }
}