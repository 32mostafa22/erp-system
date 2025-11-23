<?php

namespace Database\Seeders;

use App\Models\Test;
use App\Models\TestCategory;
use Illuminate\Database\Seeder;

class TestSeeder extends Seeder
{
    public function run(): void
    {
        $hematology = TestCategory::where('name_ar', 'Hematology')->first();
        $chemistry = TestCategory::where('name_ar', 'Chemistry')->first();
        $immunology = TestCategory::where('name_ar', 'Immunology')->first();
        $hormones = TestCategory::where('name_ar', 'Hormones')->first();
        $urineStool = TestCategory::where('name_ar', 'Urine / Stool')->first();

        $tests = [
            // Hematology
            [
                'test_category_id' => $hematology->id,
                'name_ar' => 'CBC',
                'name_en' => 'Complete Blood Count',
                'sample_type' => 'EDTA',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => 'خلايا/µL',
                'normal_range' => 'حسب العمر والجنس',
                'notes' => 'افصل العينة بسرعة بعد السحب',
                'price' => 50.00,
            ],
            
            // Chemistry
            [
                'test_category_id' => $chemistry->id,
                'name_ar' => 'Fasting Glucose',
                'name_en' => 'Fasting Blood Sugar',
                'sample_type' => 'Serum',
                'requires_fasting' => true,
                'fasting_hours' => 8,
                'preferred_time' => 'morning',
                'unit' => 'mg/dL',
                'normal_range' => '70 – 99',
                'notes' => 'ممنوع أكل أو شرب أي شيء غير ماء',
                'price' => 30.00,
            ],
            [
                'test_category_id' => $chemistry->id,
                'name_ar' => 'Random Glucose',
                'name_en' => 'Random Blood Sugar',
                'sample_type' => 'Serum',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => 'mg/dL',
                'normal_range' => '< 140',
                'notes' => 'للتحليل العشوائي',
                'price' => 30.00,
            ],
            [
                'test_category_id' => $chemistry->id,
                'name_ar' => 'HbA1c',
                'name_en' => 'Hemoglobin A1c',
                'sample_type' => 'Serum',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => '%',
                'normal_range' => '4 – 5.6',
                'notes' => 'متوسط السكر على 3 أشهر',
                'price' => 80.00,
            ],
            [
                'test_category_id' => $chemistry->id,
                'name_ar' => 'Lipid Profile',
                'name_en' => 'Lipid Profile',
                'sample_type' => 'Serum',
                'requires_fasting' => true,
                'fasting_hours' => 12,
                'preferred_time' => 'morning',
                'unit' => 'mg/dL',
                'normal_range' => 'LDL < 100, HDL > 40, TG < 150',
                'notes' => 'صيام ضروري',
                'price' => 120.00,
            ],
            [
                'test_category_id' => $chemistry->id,
                'name_ar' => 'LFT',
                'name_en' => 'Liver Function Tests',
                'sample_type' => 'Serum',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => 'IU/L / mg/dL',
                'normal_range' => 'ALT 7–56, AST 10–40',
                'notes' => 'تجنب أدوية الكبد قبل التحليل',
                'price' => 100.00,
            ],
            [
                'test_category_id' => $chemistry->id,
                'name_ar' => 'Kidney Function',
                'name_en' => 'Renal Function Tests',
                'sample_type' => 'Serum',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => 'mg/dL',
                'normal_range' => 'Urea 15–40, Creatinine 0.6–1.3',
                'notes' => 'تجنب الرياضة المكثفة',
                'price' => 90.00,
            ],
            
            // Immunology
            [
                'test_category_id' => $immunology->id,
                'name_ar' => 'CRP',
                'name_en' => 'C-Reactive Protein',
                'sample_type' => 'Serum',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => 'mg/L',
                'normal_range' => '< 10',
                'notes' => 'مؤشّر التهاب',
                'price' => 60.00,
            ],
            [
                'test_category_id' => $immunology->id,
                'name_ar' => 'HBsAg',
                'name_en' => 'Hepatitis B Surface Antigen',
                'sample_type' => 'Serum',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => '-',
                'normal_range' => 'Negative',
                'notes' => 'فحص التهاب الكبد B',
                'price' => 70.00,
            ],
            [
                'test_category_id' => $immunology->id,
                'name_ar' => 'HIV',
                'name_en' => 'Human Immunodeficiency Virus',
                'sample_type' => 'Serum',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => '-',
                'normal_range' => 'Negative',
                'notes' => 'فحص فيروس نقص المناعة',
                'price' => 100.00,
            ],
            
            // Hormones
            [
                'test_category_id' => $hormones->id,
                'name_ar' => 'TSH',
                'name_en' => 'Thyroid Stimulating Hormone',
                'sample_type' => 'Serum',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'morning',
                'unit' => 'µIU/mL',
                'normal_range' => '0.4–4',
                'notes' => 'لتقييم الغدة الدرقية',
                'price' => 80.00,
            ],
            [
                'test_category_id' => $hormones->id,
                'name_ar' => 'Testosterone',
                'name_en' => 'Testosterone',
                'sample_type' => 'Serum',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'morning',
                'unit' => 'ng/dL',
                'normal_range' => 'حسب العمر والجنس',
                'notes' => 'يفضل صباحًا',
                'price' => 150.00,
            ],
            [
                'test_category_id' => $hormones->id,
                'name_ar' => 'Estradiol',
                'name_en' => 'Estradiol',
                'sample_type' => 'Serum',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => 'pg/mL',
                'normal_range' => 'حسب العمر والجنس',
                'notes' => 'هرمون الاستروجين',
                'price' => 150.00,
            ],
            
            // Urine / Stool
            [
                'test_category_id' => $urineStool->id,
                'name_ar' => 'Urine Routine',
                'name_en' => 'Urine Analysis',
                'sample_type' => 'Urine',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => '-',
                'normal_range' => '-',
                'notes' => 'جمع عينة منتصف التبول',
                'price' => 40.00,
            ],
            [
                'test_category_id' => $urineStool->id,
                'name_ar' => 'Urine Culture',
                'name_en' => 'Urine Culture',
                'sample_type' => 'Urine',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => '-',
                'normal_range' => '-',
                'notes' => 'زراعة البول',
                'price' => 80.00,
            ],
            [
                'test_category_id' => $urineStool->id,
                'name_ar' => 'Stool Routine',
                'name_en' => 'Stool Analysis',
                'sample_type' => 'Stool',
                'requires_fasting' => false,
                'fasting_hours' => null,
                'preferred_time' => 'anytime',
                'unit' => '-',
                'normal_range' => '-',
                'notes' => 'جمع عينة نظيفة',
                'price' => 50.00,
            ],
        ];

        foreach ($tests as $test) {
            Test::create($test);
        }
    }
}

