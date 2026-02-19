<?php

namespace Database\Seeders;

use Erp\Financial\App\Models\ChartOfAccount;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChartOfTreeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $accounts = [
            ['id'=>1,'name_ar'=>'Assets','name_en'=>'Assets','type'=>'asset','parent_id'=>null,'level'=>1,'is_postable'=>0],
            ['id'=>2,'name_ar'=>'Liabilities','name_en'=>'Liabilities','type'=>'liability','parent_id'=>null,'level'=>1,'is_postable'=>0],
            ['id'=>3,'name_ar'=>'Expense','name_en'=>'Expense','type'=>'expense','parent_id'=>null,'level'=>1,'is_postable'=>0],
            ['id'=>4,'name_ar'=>'Revenues','name_en'=>'Revenues','type'=>'revenue','parent_id'=>null,'level'=>1,'is_postable'=>0],
            ['id'=>5,'name_ar'=>'Equity','name_en'=>'Equity','type'=>'equity','parent_id'=>null,'level'=>1,'is_postable'=>0],

            ['id'=>6,'name_ar'=>'الأصول المتداولة','name_en'=>'الأصول المتداولة','type'=>'asset','parent_id'=>1,'level'=>2,'is_postable'=>0],
            ['id'=>7,'name_ar'=>'الأصول غير المتداولة','name_en'=>'الأصول غير المتداولة','type'=>'asset','parent_id'=>1,'level'=>2,'is_postable'=>0],

            ['id'=>8,'name_ar'=>'النقدية','name_en'=>'النقدية','type'=>'asset','parent_id'=>6,'level'=>3,'is_postable'=>1],
            ['id'=>9,'name_ar'=>'البنوك','name_en'=>'البنوك','type'=>'asset','parent_id'=>6,'level'=>3,'is_postable'=>1],
            ['id'=>10,'name_ar'=>'العملاء','name_en'=>'العملاء','type'=>'asset','parent_id'=>6,'level'=>3,'is_postable'=>1],
            ['id'=>11,'name_ar'=>'المخزون','name_en'=>'المخزون','type'=>'asset','parent_id'=>6,'level'=>3,'is_postable'=>1],

            ['id'=>12,'name_ar'=>'الأصول الثابتة','name_en'=>'الأصول الثابتة','type'=>'asset','parent_id'=>7,'level'=>3,'is_postable'=>0],
            ['id'=>13,'name_ar'=>'سيارات','name_en'=>'سيارات','type'=>'asset','parent_id'=>12,'level'=>4,'is_postable'=>1],
            ['id'=>14,'name_ar'=>'أثاث','name_en'=>'أثاث','type'=>'asset','parent_id'=>12,'level'=>4,'is_postable'=>1],
            ['id'=>15,'name_ar'=>'أجهزة','name_en'=>'أجهزة','type'=>'asset','parent_id'=>12,'level'=>4,'is_postable'=>1],

            ['id'=>16,'name_ar'=>'الالتزامات المتداولة','name_en'=>'الالتزامات المتداولة','type'=>'liability','parent_id'=>2,'level'=>2,'is_postable'=>0],
            ['id'=>17,'name_ar'=>'الالتزامات غير المتداولة','name_en'=>'الالتزامات غير المتداولة','type'=>'liability','parent_id'=>2,'level'=>2,'is_postable'=>0],

            ['id'=>18,'name_ar'=>'الموردين','name_en'=>'الموردين','type'=>'liability','parent_id'=>16,'level'=>3,'is_postable'=>1],
            ['id'=>19,'name_ar'=>'مستحقات رواتب','name_en'=>'مستحقات رواتب','type'=>'liability','parent_id'=>16,'level'=>3,'is_postable'=>1],
            ['id'=>20,'name_ar'=>'ضرائب مستحقة','name_en'=>'ضرائب مستحقة','type'=>'liability','parent_id'=>16,'level'=>3,'is_postable'=>1],

            ['id'=>21,'name_ar'=>'إيرادات المبيعات','name_en'=>'إيرادات المبيعات','type'=>'revenue','parent_id'=>4,'level'=>2,'is_postable'=>1],
            ['id'=>22,'name_ar'=>'مصروفات تشغيلية','name_en'=>'مصروفات تشغيلية','type'=>'expense','parent_id'=>3,'level'=>2,'is_postable'=>0],
            ['id'=>23,'name_ar'=>'مصروفات إدارية','name_en'=>'مصروفات إدارية','type'=>'expense','parent_id'=>3,'level'=>2,'is_postable'=>0],

            ['id'=>24,'name_ar'=>'مصروف رواتب','name_en'=>'مصروف رواتب','type'=>'expense','parent_id'=>22,'level'=>3,'is_postable'=>1],
            ['id'=>25,'name_ar'=>'مصروف صيانة','name_en'=>'مصروف صيانة','type'=>'expense','parent_id'=>22,'level'=>3,'is_postable'=>1],
            ['id'=>26,'name_ar'=>'مصروف بنزين','name_en'=>'مصروف بنزين','type'=>'expense','parent_id'=>22,'level'=>3,'is_postable'=>1],
            ['id'=>27,'name_ar'=>'مصروف تأمينات','name_en'=>'مصروف تأمينات','type'=>'expense','parent_id'=>22,'level'=>3,'is_postable'=>1],
            ['id'=>28,'name_ar'=>'مصروف مكافآت','name_en'=>'مصروف مكافآت','type'=>'expense','parent_id'=>22,'level'=>3,'is_postable'=>1],

            ['id'=>29,'name_ar'=>'مصروف إيجار','name_en'=>'مصروف إيجار','type'=>'expense','parent_id'=>23,'level'=>3,'is_postable'=>1],
            ['id'=>30,'name_ar'=>'مصروف كهرباء ومياه','name_en'=>'مصروف كهرباء ومياه','type'=>'expense','parent_id'=>23,'level'=>3,'is_postable'=>1],
            ['id'=>31,'name_ar'=>'مصروف قرطاسية','name_en'=>'مصروف قرطاسية','type'=>'expense','parent_id'=>23,'level'=>3,'is_postable'=>1],
        ];

        // add timestamps (because insert() won't auto add them)
        $accounts = collect($accounts)->map(function ($a) use ($now) {
            $a['created_at'] = $now;
            $a['updated_at'] = $now;
            return $a;
        })->toArray();

        ChartOfAccount::query()->truncate();

        ChartOfAccount::query()->upsert(
            $accounts,
            ['name_en'],
            ['name_ar', 'type', 'parent_id', 'level', 'is_postable', 'updated_at']
        );

    }
}
