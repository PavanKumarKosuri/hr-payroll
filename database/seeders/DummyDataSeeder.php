<?php

namespace Database\Seeders;

use App\Models\Bonus;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeDeduction;
use App\Models\EmployeeLoan;
use App\Models\EmployeeSalaryTemplate;
use App\Models\Expense;
use App\Models\Holiday;
use App\Models\LeaveApplication;
use App\Models\LeaveCategory;
use App\Models\LeavePolicy;
use App\Models\LoanInstallment;
use App\Models\PayrollItem;
use App\Models\PayrollRun;
use App\Models\SalaryGrade;
use App\Models\SalaryTemplate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    private User $adminUser;

    public function run(): void
    {
        $this->adminUser = User::query()->where('email', 'admin@hr-payroll.local')->first()
            ?? User::query()->first();

        $this->seedDepartments();
        $this->seedDesignations();
        $this->seedSalaryGrades();
        $this->seedSalaryTemplates();
        $this->seedEmployees();
        $this->seedHolidays();
        $this->seedLeaveCategories();
        $this->seedLeavePolicies();
        $this->seedLoans();
        $this->seedDeductions();
        $this->seedBonuses();
        $this->seedExpenses();
        $this->seedPayrollRuns();
        $this->seedLeaveApplications();

        $this->command->info('✅ Dummy data seeded successfully!');
    }

    private function seedDepartments(): void
    {
        $departments = [
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'HR & People Operations'],
            ['name' => 'Engineering', 'code' => 'ENG', 'description' => 'Software & Systems Engineering'],
            ['name' => 'Product Management', 'code' => 'PM', 'description' => 'Product Strategy & Roadmap'],
            ['name' => 'Finance & Accounting', 'code' => 'FIN', 'description' => 'Financial Operations & Reporting'],
            ['name' => 'Sales', 'code' => 'SALES', 'description' => 'Revenue & Client Acquisition'],
            ['name' => 'Marketing', 'code' => 'MKT', 'description' => 'Brand, Digital & Growth Marketing'],
            ['name' => 'Operations', 'code' => 'OPS', 'description' => 'Business Operations & Logistics'],
            ['name' => 'Customer Support', 'code' => 'CS', 'description' => 'Client Success & Support'],
            ['name' => 'Legal & Compliance', 'code' => 'LEGAL', 'description' => 'Legal Affairs & Regulatory Compliance'],
            ['name' => 'Research & Development', 'code' => 'RND', 'description' => 'Innovation & Product R&D'],
            ['name' => 'Design', 'code' => 'DES', 'description' => 'UI/UX & Brand Design'],
            ['name' => 'IT Infrastructure', 'code' => 'IT', 'description' => 'Systems, Networking & Security'],
        ];

        foreach ($departments as $dept) {
            Department::query()->firstOrCreate(['code' => $dept['code']], $dept);
        }

        $this->command->info('Departments seeded.');
    }

    private function seedDesignations(): void
    {
        $designations = [
            'Chief Executive Officer', 'Chief Technology Officer', 'Chief Financial Officer',
            'Vice President', 'Senior Director', 'Director',
            'Senior Manager', 'Manager', 'Assistant Manager',
            'Senior Software Engineer', 'Software Engineer', 'Junior Software Engineer',
            'Senior Designer', 'UI/UX Designer', 'Graphic Designer',
            'Senior Accountant', 'Accountant', 'Junior Accountant',
            'HR Manager', 'HR Executive', 'HR Coordinator',
            'Sales Manager', 'Sales Executive', 'Business Development Executive',
            'Marketing Manager', 'Digital Marketing Specialist', 'Content Writer',
            'Product Manager', 'Product Analyst', 'Business Analyst',
            'Customer Support Lead', 'Customer Support Agent',
            'Legal Counsel', 'Compliance Officer',
            'IT Manager', 'Systems Administrator', 'Network Engineer',
            'Operations Manager', 'Operations Coordinator',
            'Data Scientist', 'Data Analyst', 'ML Engineer',
            'DevOps Engineer', 'QA Engineer', 'Technical Lead',
        ];

        foreach ($designations as $name) {
            Designation::query()->firstOrCreate(['name' => $name], ['name' => $name]);
        }

        $this->command->info('Designations seeded.');
    }

    private function seedSalaryGrades(): void
    {
        $grades = [
            ['grade_name' => 'Grade A - Executive', 'grade_code' => 'GA', 'band_name' => 'Executive Band', 'min_salary' => 150000, 'max_salary' => 500000, 'is_active' => true],
            ['grade_name' => 'Grade B - Senior Management', 'grade_code' => 'GB', 'band_name' => 'Senior Management', 'min_salary' => 80000, 'max_salary' => 149999, 'is_active' => true],
            ['grade_name' => 'Grade C - Management', 'grade_code' => 'GC', 'band_name' => 'Management', 'min_salary' => 50000, 'max_salary' => 79999, 'is_active' => true],
            ['grade_name' => 'Grade D - Senior Staff', 'grade_code' => 'GD', 'band_name' => 'Senior Staff', 'min_salary' => 30000, 'max_salary' => 49999, 'is_active' => true],
            ['grade_name' => 'Grade E - Staff', 'grade_code' => 'GE', 'band_name' => 'Staff', 'min_salary' => 18000, 'max_salary' => 29999, 'is_active' => true],
            ['grade_name' => 'Grade F - Junior Staff', 'grade_code' => 'GF', 'band_name' => 'Junior', 'min_salary' => 10000, 'max_salary' => 17999, 'is_active' => true],
            ['grade_name' => 'Grade G - Entry Level', 'grade_code' => 'GG', 'band_name' => 'Entry Level', 'min_salary' => 6000, 'max_salary' => 9999, 'is_active' => true],
        ];

        foreach ($grades as $grade) {
            SalaryGrade::query()->firstOrCreate(['grade_code' => $grade['grade_code']], $grade);
        }

        $this->command->info('Salary grades seeded.');
    }

    private function seedSalaryTemplates(): void
    {
        $templates = [
            ['name' => 'Executive Package', 'code' => 'EXP', 'pay_frequency' => 'monthly', 'basic_salary' => 200000, 'house_rent' => 50000, 'medical_allowance' => 20000, 'conveyance_allowance' => 15000, 'other_allowance' => 15000, 'provident_fund_percent' => 12, 'tax_percent' => 20, 'is_active' => true],
            ['name' => 'Senior Management Package', 'code' => 'SMP', 'pay_frequency' => 'monthly', 'basic_salary' => 100000, 'house_rent' => 30000, 'medical_allowance' => 12000, 'conveyance_allowance' => 8000, 'other_allowance' => 5000, 'provident_fund_percent' => 12, 'tax_percent' => 15, 'is_active' => true],
            ['name' => 'Management Package', 'code' => 'MGP', 'pay_frequency' => 'monthly', 'basic_salary' => 60000, 'house_rent' => 20000, 'medical_allowance' => 8000, 'conveyance_allowance' => 5000, 'other_allowance' => 2000, 'provident_fund_percent' => 12, 'tax_percent' => 10, 'is_active' => true],
            ['name' => 'Senior Staff Package', 'code' => 'SSP', 'pay_frequency' => 'monthly', 'basic_salary' => 40000, 'house_rent' => 14000, 'medical_allowance' => 5000, 'conveyance_allowance' => 3000, 'other_allowance' => 1000, 'provident_fund_percent' => 12, 'tax_percent' => 8, 'is_active' => true],
            ['name' => 'Staff Package', 'code' => 'STP', 'pay_frequency' => 'monthly', 'basic_salary' => 25000, 'house_rent' => 8000, 'medical_allowance' => 3000, 'conveyance_allowance' => 2000, 'other_allowance' => 1000, 'provident_fund_percent' => 12, 'tax_percent' => 5, 'is_active' => true],
            ['name' => 'Junior Staff Package', 'code' => 'JSP', 'pay_frequency' => 'monthly', 'basic_salary' => 15000, 'house_rent' => 5000, 'medical_allowance' => 2000, 'conveyance_allowance' => 1500, 'other_allowance' => 500, 'provident_fund_percent' => 12, 'tax_percent' => 3, 'is_active' => true],
            ['name' => 'Entry Level Package', 'code' => 'ELP', 'pay_frequency' => 'monthly', 'basic_salary' => 8000, 'house_rent' => 2500, 'medical_allowance' => 1000, 'conveyance_allowance' => 800, 'other_allowance' => 200, 'provident_fund_percent' => 12, 'tax_percent' => 0, 'is_active' => true],
        ];

        foreach ($templates as $tpl) {
            SalaryTemplate::query()->firstOrCreate(['code' => $tpl['code']], $tpl);
        }

        $this->command->info('Salary templates seeded.');
    }

    private function seedEmployees(): void
    {
        $departments  = Department::query()->pluck('id', 'code');
        $designations = Designation::query()->pluck('id', 'name');
        $salaryGrades = SalaryGrade::query()->pluck('id', 'grade_code');
        $templates    = SalaryTemplate::query()->pluck('id', 'code');

        $employees = [
            // Executive
            ['code' => 'EMP001', 'first' => 'Arjun', 'last' => 'Sharma', 'email' => 'arjun.sharma@company.local', 'dept' => 'ENG', 'desig' => 'Chief Technology Officer', 'grade' => 'GA', 'tpl' => 'EXP', 'join' => '2019-01-15', 'gender' => 'male'],
            ['code' => 'EMP002', 'first' => 'Priya', 'last' => 'Nair', 'email' => 'priya.nair@company.local', 'dept' => 'HR', 'desig' => 'Chief Executive Officer', 'grade' => 'GA', 'tpl' => 'EXP', 'join' => '2018-06-01', 'gender' => 'female'],
            ['code' => 'EMP003', 'first' => 'Rahul', 'last' => 'Gupta', 'email' => 'rahul.gupta@company.local', 'dept' => 'FIN', 'desig' => 'Chief Financial Officer', 'grade' => 'GA', 'tpl' => 'EXP', 'join' => '2019-03-01', 'gender' => 'male'],
            // Senior Management
            ['code' => 'EMP004', 'first' => 'Sneha', 'last' => 'Patel', 'email' => 'sneha.patel@company.local', 'dept' => 'ENG', 'desig' => 'Senior Director', 'grade' => 'GB', 'tpl' => 'SMP', 'join' => '2020-01-10', 'gender' => 'female'],
            ['code' => 'EMP005', 'first' => 'Vivek', 'last' => 'Kumar', 'email' => 'vivek.kumar@company.local', 'dept' => 'SALES', 'desig' => 'Vice President', 'grade' => 'GB', 'tpl' => 'SMP', 'join' => '2019-07-15', 'gender' => 'male'],
            ['code' => 'EMP006', 'first' => 'Ananya', 'last' => 'Reddy', 'email' => 'ananya.reddy@company.local', 'dept' => 'MKT', 'desig' => 'Director', 'grade' => 'GB', 'tpl' => 'SMP', 'join' => '2020-04-01', 'gender' => 'female'],
            ['code' => 'EMP007', 'first' => 'Mohammed', 'last' => 'Ali', 'email' => 'mohammed.ali@company.local', 'dept' => 'OPS', 'desig' => 'Director', 'grade' => 'GB', 'tpl' => 'SMP', 'join' => '2020-08-20', 'gender' => 'male'],
            // Management
            ['code' => 'EMP008', 'first' => 'Deepa', 'last' => 'Menon', 'email' => 'deepa.menon@company.local', 'dept' => 'HR', 'desig' => 'HR Manager', 'grade' => 'GC', 'tpl' => 'MGP', 'join' => '2021-02-01', 'gender' => 'female'],
            ['code' => 'EMP009', 'first' => 'Karthik', 'last' => 'Rao', 'email' => 'karthik.rao@company.local', 'dept' => 'ENG', 'desig' => 'Technical Lead', 'grade' => 'GC', 'tpl' => 'MGP', 'join' => '2021-01-15', 'gender' => 'male'],
            ['code' => 'EMP010', 'first' => 'Lakshmi', 'last' => 'Iyer', 'email' => 'lakshmi.iyer@company.local', 'dept' => 'PM', 'desig' => 'Product Manager', 'grade' => 'GC', 'tpl' => 'MGP', 'join' => '2021-03-10', 'gender' => 'female'],
            ['code' => 'EMP011', 'first' => 'Suresh', 'last' => 'Babu', 'email' => 'suresh.babu@company.local', 'dept' => 'FIN', 'desig' => 'Senior Manager', 'grade' => 'GC', 'tpl' => 'MGP', 'join' => '2020-11-01', 'gender' => 'male'],
            ['code' => 'EMP012', 'first' => 'Kavita', 'last' => 'Singh', 'email' => 'kavita.singh@company.local', 'dept' => 'SALES', 'desig' => 'Sales Manager', 'grade' => 'GC', 'tpl' => 'MGP', 'join' => '2021-06-15', 'gender' => 'female'],
            ['code' => 'EMP013', 'first' => 'Nikhil', 'last' => 'Joshi', 'email' => 'nikhil.joshi@company.local', 'dept' => 'IT', 'desig' => 'IT Manager', 'grade' => 'GC', 'tpl' => 'MGP', 'join' => '2021-05-01', 'gender' => 'male'],
            // Senior Staff
            ['code' => 'EMP014', 'first' => 'Divya', 'last' => 'Krishnan', 'email' => 'divya.krishnan@company.local', 'dept' => 'ENG', 'desig' => 'Senior Software Engineer', 'grade' => 'GD', 'tpl' => 'SSP', 'join' => '2022-01-10', 'gender' => 'female'],
            ['code' => 'EMP015', 'first' => 'Rohit', 'last' => 'Verma', 'email' => 'rohit.verma@company.local', 'dept' => 'ENG', 'desig' => 'Senior Software Engineer', 'grade' => 'GD', 'tpl' => 'SSP', 'join' => '2022-02-01', 'gender' => 'male'],
            ['code' => 'EMP016', 'first' => 'Pooja', 'last' => 'Shah', 'email' => 'pooja.shah@company.local', 'dept' => 'DES', 'desig' => 'Senior Designer', 'grade' => 'GD', 'tpl' => 'SSP', 'join' => '2022-03-15', 'gender' => 'female'],
            ['code' => 'EMP017', 'first' => 'Amit', 'last' => 'Tiwari', 'email' => 'amit.tiwari@company.local', 'dept' => 'FIN', 'desig' => 'Senior Accountant', 'grade' => 'GD', 'tpl' => 'SSP', 'join' => '2022-01-20', 'gender' => 'male'],
            ['code' => 'EMP018', 'first' => 'Rekha', 'last' => 'Pillai', 'email' => 'rekha.pillai@company.local', 'dept' => 'CS', 'desig' => 'Customer Support Lead', 'grade' => 'GD', 'tpl' => 'SSP', 'join' => '2021-10-01', 'gender' => 'female'],
            ['code' => 'EMP019', 'first' => 'Sanjay', 'last' => 'Mehta', 'email' => 'sanjay.mehta@company.local', 'dept' => 'SALES', 'desig' => 'Business Development Executive', 'grade' => 'GD', 'tpl' => 'SSP', 'join' => '2022-04-01', 'gender' => 'male'],
            ['code' => 'EMP020', 'first' => 'Nisha', 'last' => 'Chandra', 'email' => 'nisha.chandra@company.local', 'dept' => 'MKT', 'desig' => 'Marketing Manager', 'grade' => 'GD', 'tpl' => 'SSP', 'join' => '2022-05-10', 'gender' => 'female'],
            // Staff
            ['code' => 'EMP021', 'first' => 'Arun', 'last' => 'Nambiar', 'email' => 'arun.nambiar@company.local', 'dept' => 'ENG', 'desig' => 'Software Engineer', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-01-05', 'gender' => 'male'],
            ['code' => 'EMP022', 'first' => 'Meera', 'last' => 'Bose', 'email' => 'meera.bose@company.local', 'dept' => 'ENG', 'desig' => 'Software Engineer', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-02-01', 'gender' => 'female'],
            ['code' => 'EMP023', 'first' => 'Rajan', 'last' => 'Sinha', 'email' => 'rajan.sinha@company.local', 'dept' => 'ENG', 'desig' => 'DevOps Engineer', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-03-01', 'gender' => 'male'],
            ['code' => 'EMP024', 'first' => 'Geeta', 'last' => 'Nath', 'email' => 'geeta.nath@company.local', 'dept' => 'HR', 'desig' => 'HR Executive', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-01-15', 'gender' => 'female'],
            ['code' => 'EMP025', 'first' => 'Vikram', 'last' => 'Das', 'email' => 'vikram.das@company.local', 'dept' => 'OPS', 'desig' => 'Operations Coordinator', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-04-01', 'gender' => 'male'],
            ['code' => 'EMP026', 'first' => 'Sunita', 'last' => 'Yadav', 'email' => 'sunita.yadav@company.local', 'dept' => 'SALES', 'desig' => 'Sales Executive', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-05-01', 'gender' => 'female'],
            ['code' => 'EMP027', 'first' => 'Manoj', 'last' => 'Pandey', 'email' => 'manoj.pandey@company.local', 'dept' => 'SALES', 'desig' => 'Sales Executive', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-06-01', 'gender' => 'male'],
            ['code' => 'EMP028', 'first' => 'Asha', 'last' => 'Kulkarni', 'email' => 'asha.kulkarni@company.local', 'dept' => 'CS', 'desig' => 'Customer Support Agent', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-02-15', 'gender' => 'female'],
            ['code' => 'EMP029', 'first' => 'Tarun', 'last' => 'Malhotra', 'email' => 'tarun.malhotra@company.local', 'dept' => 'RND', 'desig' => 'Data Analyst', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-07-01', 'gender' => 'male'],
            ['code' => 'EMP030', 'first' => 'Shreya', 'last' => 'Ghosh', 'email' => 'shreya.ghosh@company.local', 'dept' => 'MKT', 'desig' => 'Digital Marketing Specialist', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-08-01', 'gender' => 'female'],
            // Junior Staff
            ['code' => 'EMP031', 'first' => 'Ravi', 'last' => 'Teja', 'email' => 'ravi.teja@company.local', 'dept' => 'ENG', 'desig' => 'Junior Software Engineer', 'grade' => 'GF', 'tpl' => 'JSP', 'join' => '2024-01-08', 'gender' => 'male'],
            ['code' => 'EMP032', 'first' => 'Ankita', 'last' => 'Mishra', 'email' => 'ankita.mishra@company.local', 'dept' => 'ENG', 'desig' => 'QA Engineer', 'grade' => 'GF', 'tpl' => 'JSP', 'join' => '2024-02-05', 'gender' => 'female'],
            ['code' => 'EMP033', 'first' => 'Praveen', 'last' => 'Nair', 'email' => 'praveen.nair@company.local', 'dept' => 'DES', 'desig' => 'UI/UX Designer', 'grade' => 'GF', 'tpl' => 'JSP', 'join' => '2024-01-15', 'gender' => 'male'],
            ['code' => 'EMP034', 'first' => 'Swathi', 'last' => 'Rajan', 'email' => 'swathi.rajan@company.local', 'dept' => 'FIN', 'desig' => 'Accountant', 'grade' => 'GF', 'tpl' => 'JSP', 'join' => '2024-03-01', 'gender' => 'female'],
            ['code' => 'EMP035', 'first' => 'Ganesh', 'last' => 'Pillai', 'email' => 'ganesh.pillai@company.local', 'dept' => 'IT', 'desig' => 'Systems Administrator', 'grade' => 'GF', 'tpl' => 'JSP', 'join' => '2024-04-01', 'gender' => 'male'],
            ['code' => 'EMP036', 'first' => 'Hema', 'last' => 'Lata', 'email' => 'hema.lata@company.local', 'dept' => 'HR', 'desig' => 'HR Coordinator', 'grade' => 'GF', 'tpl' => 'JSP', 'join' => '2024-05-01', 'gender' => 'female'],
            ['code' => 'EMP037', 'first' => 'Ajay', 'last' => 'Bhatt', 'email' => 'ajay.bhatt@company.local', 'dept' => 'CS', 'desig' => 'Customer Support Agent', 'grade' => 'GF', 'tpl' => 'JSP', 'join' => '2024-06-01', 'gender' => 'male'],
            ['code' => 'EMP038', 'first' => 'Preethi', 'last' => 'Balaji', 'email' => 'preethi.balaji@company.local', 'dept' => 'MKT', 'desig' => 'Content Writer', 'grade' => 'GF', 'tpl' => 'JSP', 'join' => '2024-07-01', 'gender' => 'female'],
            // Entry Level
            ['code' => 'EMP039', 'first' => 'Karthi', 'last' => 'Raj', 'email' => 'karthi.raj@company.local', 'dept' => 'ENG', 'desig' => 'Junior Software Engineer', 'grade' => 'GG', 'tpl' => 'ELP', 'join' => '2024-08-01', 'gender' => 'male'],
            ['code' => 'EMP040', 'first' => 'Sona', 'last' => 'Thomas', 'email' => 'sona.thomas@company.local', 'dept' => 'OPS', 'desig' => 'Operations Coordinator', 'grade' => 'GG', 'tpl' => 'ELP', 'join' => '2024-09-01', 'gender' => 'female'],
            ['code' => 'EMP041', 'first' => 'Deva', 'last' => 'Raj', 'email' => 'deva.raj@company.local', 'dept' => 'SALES', 'desig' => 'Sales Executive', 'grade' => 'GG', 'tpl' => 'ELP', 'join' => '2024-10-01', 'gender' => 'male'],
            ['code' => 'EMP042', 'first' => 'Latha', 'last' => 'Mani', 'email' => 'latha.mani@company.local', 'dept' => 'CS', 'desig' => 'Customer Support Agent', 'grade' => 'GG', 'tpl' => 'ELP', 'join' => '2024-11-01', 'gender' => 'female'],
            ['code' => 'EMP043', 'first' => 'Suraj', 'last' => 'Kapoor', 'email' => 'suraj.kapoor@company.local', 'dept' => 'RND', 'desig' => 'Data Analyst', 'grade' => 'GG', 'tpl' => 'ELP', 'join' => '2024-12-01', 'gender' => 'male'],
            ['code' => 'EMP044', 'first' => 'Nithya', 'last' => 'Kumar', 'email' => 'nithya.kumar@company.local', 'dept' => 'DES', 'desig' => 'Graphic Designer', 'grade' => 'GG', 'tpl' => 'ELP', 'join' => '2025-01-06', 'gender' => 'female'],
            ['code' => 'EMP045', 'first' => 'Harish', 'last' => 'Rao', 'email' => 'harish.rao@company.local', 'dept' => 'FIN', 'desig' => 'Junior Accountant', 'grade' => 'GG', 'tpl' => 'ELP', 'join' => '2025-02-03', 'gender' => 'male'],
            ['code' => 'EMP046', 'first' => 'Janani', 'last' => 'Sridhar', 'email' => 'janani.sridhar@company.local', 'dept' => 'HR', 'desig' => 'HR Coordinator', 'grade' => 'GG', 'tpl' => 'ELP', 'join' => '2025-03-01', 'gender' => 'female'],
            ['code' => 'EMP047', 'first' => 'Balaji', 'last' => 'Narayanan', 'email' => 'balaji.n@company.local', 'dept' => 'IT', 'desig' => 'Network Engineer', 'grade' => 'GG', 'tpl' => 'ELP', 'join' => '2025-04-01', 'gender' => 'male'],
            ['code' => 'EMP048', 'first' => 'Saranya', 'last' => 'Mohan', 'email' => 'saranya.mohan@company.local', 'dept' => 'MKT', 'desig' => 'Content Writer', 'grade' => 'GG', 'tpl' => 'ELP', 'join' => '2025-05-01', 'gender' => 'female'],
            ['code' => 'EMP049', 'first' => 'Dinesh', 'last' => 'Siva', 'email' => 'dinesh.siva@company.local', 'dept' => 'LEGAL', 'desig' => 'Compliance Officer', 'grade' => 'GE', 'tpl' => 'STP', 'join' => '2023-09-01', 'gender' => 'male'],
            ['code' => 'EMP050', 'first' => 'Radha', 'last' => 'Krishnan', 'email' => 'radha.krishnan@company.local', 'dept' => 'LEGAL', 'desig' => 'Legal Counsel', 'grade' => 'GD', 'tpl' => 'SSP', 'join' => '2022-06-15', 'gender' => 'female'],
        ];

        foreach ($employees as $data) {
            $deptId   = $departments->get($data['dept']);
            $desigId  = $designations->get($data['desig']);
            $gradeId  = $salaryGrades->get($data['grade']);
            $tplId    = $templates->get($data['tpl']);

            if (!$deptId || !$desigId || !$gradeId) {
                continue;
            }

            $employee = Employee::query()->firstOrCreate(
                ['employee_code' => $data['code']],
                [
                    'first_name'        => $data['first'],
                    'last_name'         => $data['last'],
                    'work_email'        => $data['email'],
                    'department_id'     => $deptId,
                    'designation_id'    => $desigId,
                    'salary_grade_id'   => $gradeId,
                    'gender'            => $data['gender'],
                    'date_of_joining'   => $data['join'],
                    'employment_status' => 'active',
                ]
            );

            // Assign salary template
            if ($tplId && !EmployeeSalaryTemplate::query()->where('employee_id', $employee->id)->exists()) {
                EmployeeSalaryTemplate::query()->create([
                    'employee_id'         => $employee->id,
                    'salary_template_id'  => $tplId,
                    'pay_frequency'       => 'monthly',
                    'effective_from'      => $data['join'],
                    'effective_to'        => null,
                ]);
            }

            // Create user account for each employee
            $user = User::query()->firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'           => $data['first'] . ' ' . $data['last'],
                    'password'       => Hash::make('Password@123'),
                    'account_status' => 'active',
                    'approved_at'    => now(),
                ]
            );

            // Update employee user_id
            $employee->update(['user_id' => $user->id]);
        }

        $this->command->info('Employees seeded (50 employees).');
    }

    private function seedHolidays(): void
    {
        $year = now()->year;
        $holidays = [
            ['name' => 'New Year Day', 'date' => "$year-01-01", 'type' => 'national'],
            ['name' => 'Republic Day', 'date' => "$year-01-26", 'type' => 'national'],
            ['name' => 'Holi', 'date' => "$year-03-14", 'type' => 'festival'],
            ['name' => 'Good Friday', 'date' => "$year-04-18", 'type' => 'national'],
            ['name' => 'Eid ul-Fitr', 'date' => "$year-04-21", 'type' => 'festival'],
            ['name' => 'May Day / Labour Day', 'date' => "$year-05-01", 'type' => 'national'],
            ['name' => 'Independence Day', 'date' => "$year-08-15", 'type' => 'national'],
            ['name' => 'Gandhi Jayanti', 'date' => "$year-10-02", 'type' => 'national'],
            ['name' => 'Dussehra', 'date' => "$year-10-02", 'type' => 'festival'],
            ['name' => 'Diwali', 'date' => "$year-10-20", 'type' => 'festival'],
            ['name' => 'Guru Nanak Jayanti', 'date' => "$year-11-05", 'type' => 'festival'],
            ['name' => 'Christmas Day', 'date' => "$year-12-25", 'type' => 'national'],
        ];

        foreach ($holidays as $h) {
            Holiday::query()->firstOrCreate(
                ['holiday_date' => $h['date']],
                ['title' => $h['name'], 'holiday_date' => $h['date'], 'holiday_type' => $h['type'] ?? 'public']
            );
        }

        $this->command->info('Holidays seeded.');
    }

    private function seedLeaveCategories(): void
    {
        $categories = [
            ['name' => 'Annual Leave', 'code' => 'AL', 'is_paid' => true, 'max_consecutive_days' => 15, 'is_active' => true],
            ['name' => 'Sick Leave', 'code' => 'SL', 'is_paid' => true, 'max_consecutive_days' => 7, 'is_active' => true],
            ['name' => 'Casual Leave', 'code' => 'CL', 'is_paid' => true, 'max_consecutive_days' => 3, 'is_active' => true],
            ['name' => 'Maternity Leave', 'code' => 'ML', 'is_paid' => true, 'max_consecutive_days' => 180, 'is_active' => true],
            ['name' => 'Paternity Leave', 'code' => 'PL', 'is_paid' => true, 'max_consecutive_days' => 15, 'is_active' => true],
            ['name' => 'Unpaid Leave', 'code' => 'UL', 'is_paid' => false, 'max_consecutive_days' => 30, 'is_active' => true],
            ['name' => 'Compensatory Off', 'code' => 'CO', 'is_paid' => true, 'max_consecutive_days' => 2, 'is_active' => true],
            ['name' => 'Bereavement Leave', 'code' => 'BL', 'is_paid' => true, 'max_consecutive_days' => 5, 'is_active' => true],
            ['name' => 'Marriage Leave', 'code' => 'MRL', 'is_paid' => true, 'max_consecutive_days' => 7, 'is_active' => true],
        ];

        foreach ($categories as $cat) {
            LeaveCategory::query()->firstOrCreate(['code' => $cat['code']], $cat);
        }

        $this->command->info('Leave categories seeded.');
    }

    private function seedLeavePolicies(): void
    {
        $grades     = SalaryGrade::query()->pluck('id')->toArray();
        $categories = LeaveCategory::query()->pluck('id', 'code');
        $year       = now()->year;

        $gradeAllotments = [
            'AL' => [21, 18, 15, 12, 12, 10, 10],
            'SL' => [12, 12, 10, 10, 8, 8, 8],
            'CL' => [6, 6, 6, 5, 5, 5, 5],
        ];

        foreach ($grades as $i => $gradeId) {
            foreach (['AL', 'SL', 'CL'] as $code) {
                $catId = $categories->get($code);
                if (!$catId) continue;
                $allotted = $gradeAllotments[$code][$i] ?? 10;
                LeavePolicy::query()->firstOrCreate(
                    ['salary_grade_id' => $gradeId, 'leave_category_id' => $catId, 'effective_from_year' => $year],
                    ['salary_grade_id' => $gradeId, 'leave_category_id' => $catId, 'effective_from_year' => $year, 'days_allocated' => $allotted, 'is_active' => true]
                );
            }
        }

        $this->command->info('Leave policies seeded.');
    }

    private function seedLoans(): void
    {
        $employees = Employee::query()->where('employment_status', 'active')->pluck('id')->toArray();

        $loanData = [
            ['emp_idx' => 0, 'principal' => 500000, 'interest' => 8, 'months' => 24, 'status' => 'active', 'issued' => '2023-06-01'],
            ['emp_idx' => 1, 'principal' => 300000, 'interest' => 6, 'months' => 18, 'status' => 'active', 'issued' => '2023-09-01'],
            ['emp_idx' => 2, 'principal' => 200000, 'interest' => 7, 'months' => 12, 'status' => 'closed', 'issued' => '2023-01-01'],
            ['emp_idx' => 3, 'principal' => 150000, 'interest' => 0, 'months' => 10, 'status' => 'active', 'issued' => '2024-01-01'],
            ['emp_idx' => 4, 'principal' => 100000, 'interest' => 5, 'months' => 6, 'status' => 'active', 'issued' => '2024-03-01'],
            ['emp_idx' => 5, 'principal' => 80000, 'interest' => 0, 'months' => 8, 'status' => 'pending', 'issued' => '2026-04-01'],
            ['emp_idx' => 6, 'principal' => 250000, 'interest' => 10, 'months' => 24, 'status' => 'active', 'issued' => '2023-12-01'],
            ['emp_idx' => 7, 'principal' => 120000, 'interest' => 6, 'months' => 12, 'status' => 'active', 'issued' => '2024-06-01'],
            ['emp_idx' => 8, 'principal' => 50000, 'interest' => 0, 'months' => 5, 'status' => 'active', 'issued' => '2024-08-01'],
            ['emp_idx' => 9, 'principal' => 75000, 'interest' => 8, 'months' => 6, 'status' => 'active', 'issued' => '2025-01-01'],
        ];

        foreach ($loanData as $ld) {
            $empId = $employees[$ld['emp_idx']] ?? null;
            if (!$empId) continue;

            $principal     = (float) $ld['principal'];
            $interest      = (float) $ld['interest'];
            $months        = (int) $ld['months'];
            $totalAmount   = $principal + ($principal * $interest / 100);
            $installAmount = round($totalAmount / $months, 2);

            $loan = EmployeeLoan::query()->create([
                'employee_id'            => $empId,
                'loan_reference'         => 'LN-' . strtoupper(substr(md5($empId . $ld['issued']), 0, 8)),
                'principal_amount'       => $principal,
                'interest_rate_percent'  => $interest,
                'installment_count'      => $months,
                'installment_amount'     => $installAmount,
                'issued_date'            => $ld['issued'],
                'first_installment_date' => Carbon::parse($ld['issued'])->addMonth()->format('Y-m-d'),
                'status'                 => $ld['status'],
                'remarks'               => 'Personal loan for employee welfare.',
            ]);

            $startDate = Carbon::parse($ld['issued'])->addMonth();
            for ($i = 1; $i <= $months; $i++) {
                $dueDate = $startDate->copy()->addMonths($i - 1)->format('Y-m-d');
                $isPast  = Carbon::parse($dueDate)->isPast();
                $status  = ($ld['status'] === 'closed' || ($ld['status'] === 'active' && $isPast)) ? 'paid' : 'pending';

                LoanInstallment::query()->create([
                    'employee_loan_id' => $loan->id,
                    'installment_no'   => $i,
                    'due_date'         => $dueDate,
                    'amount'           => $installAmount,
                    'paid_amount'      => $status === 'paid' ? $installAmount : 0,
                    'paid_date'        => $status === 'paid' ? $dueDate : null,
                    'status'           => $status,
                ]);
            }
        }

        $this->command->info('Loans seeded (10 loans with installment schedules).');
    }

    private function seedDeductions(): void
    {
        $employees = Employee::query()->where('employment_status', 'active')->pluck('id')->toArray();

        $deductionTypes = [
            ['type' => 'Late Fine', 'calc' => 'fixed', 'amount' => 500, 'freq' => 'monthly'],
            ['type' => 'Income Tax', 'calc' => 'percent', 'amount' => 5, 'freq' => 'monthly'],
            ['type' => 'Health Insurance', 'calc' => 'fixed', 'amount' => 1000, 'freq' => 'monthly'],
            ['type' => 'Uniform Deduction', 'calc' => 'fixed', 'amount' => 300, 'freq' => 'monthly'],
        ];

        foreach (array_slice($employees, 0, 20) as $i => $empId) {
            $dt = $deductionTypes[$i % count($deductionTypes)];
            EmployeeDeduction::query()->create([
                'employee_id'      => $empId,
                'deduction_type'   => $dt['type'],
                'calculation_type' => $dt['calc'],
                'amount'           => $dt['amount'],
                'effective_from'   => '2024-01-01',
                'effective_to'     => null,
                'frequency'        => $dt['freq'],
                'reason'           => 'Standard employee deduction',
                'is_active'        => true,
            ]);
        }

        $this->command->info('Deductions seeded.');
    }

    private function seedBonuses(): void
    {
        $employees  = Employee::query()->where('employment_status', 'active')->pluck('id')->toArray();
        $bonusTypes = ['performance', 'festival', 'annual', 'referral'];
        $titles     = ['Q4 Performance Bonus', 'Diwali Festival Bonus', 'Annual Bonus 2024', 'Referral Bonus', 'Q1 Target Achievement', 'Project Completion Bonus', 'Spot Award Bonus'];

        foreach (array_slice($employees, 0, 30) as $i => $empId) {
            $months = [1, 3, 6, 10, 12];
            foreach (array_slice($months, 0, rand(1, 3)) as $month) {
                Bonus::query()->create([
                    'employee_id' => $empId,
                    'title'       => $titles[$i % count($titles)],
                    'amount'      => rand(2000, 50000),
                    'bonus_date'  => now()->setYear(2025)->setMonth($month)->setDay(rand(1, 28))->format('Y-m-d'),
                    'bonus_type'  => $bonusTypes[$i % count($bonusTypes)],
                    'remarks'     => 'Bonus awarded for outstanding performance.',
                    'created_by'  => $this->adminUser->id,
                ]);
            }
        }

        $this->command->info('Bonuses seeded.');
    }

    private function seedExpenses(): void
    {
        $employees  = Employee::query()->where('employment_status', 'active')->pluck('id')->toArray();
        $categories = ['Travel', 'Accommodation', 'Meals', 'Office Supplies', 'Medical', 'Training', 'Equipment', 'Communication'];
        $statuses   = ['submitted', 'approved', 'paid', 'rejected'];
        $vendors    = ['OYO Rooms', 'MakeMyTrip', 'Swiggy Business', 'Amazon Business', 'Apollo Pharmacy', 'NIIT Training', 'Dell India', 'Airtel Business'];

        foreach (array_slice($employees, 0, 40) as $i => $empId) {
            $count = rand(2, 5);
            for ($j = 0; $j < $count; $j++) {
                $cat    = $categories[($i + $j) % count($categories)];
                $status = $statuses[($i + $j) % count($statuses)];

                Expense::query()->create([
                    'expense_number' => 'EXP-' . strtoupper(substr(md5($empId . $i . $j), 0, 8)),
                    'employee_id'    => $empId,
                    'category'       => $cat,
                    'vendor'         => $vendors[($i + $j) % count($vendors)],
                    'expense_date'   => now()->subDays(rand(1, 365))->format('Y-m-d'),
                    'amount'         => rand(500, 25000),
                    'status'         => $status,
                    'description'    => "Expense claim for $cat during official duty.",
                    'approved_by'    => in_array($status, ['approved', 'paid']) ? $this->adminUser->id : null,
                    'approved_at'    => in_array($status, ['approved', 'paid']) ? now()->subDays(rand(1, 30)) : null,
                ]);
            }
        }

        $this->command->info('Expenses seeded (150+ expense claims).');
    }

    private function seedPayrollRuns(): void
    {
        $adminId = $this->adminUser->id;

        for ($month = 1; $month <= 3; $month++) {
            $year        = 2025;
            $periodStart = Carbon::create($year, $month, 1)->startOfMonth();
            $periodEnd   = $periodStart->copy()->endOfMonth();

            $run = PayrollRun::query()->firstOrCreate(
                ['pay_frequency' => 'monthly', 'period_start' => $periodStart->format('Y-m-d'), 'period_end' => $periodEnd->format('Y-m-d')],
                [
                    'payroll_year'  => $year,
                    'payroll_month' => $month,
                    'period_label'  => $periodStart->format('F Y'),
                    'pay_date'      => $periodEnd->format('Y-m-d'),
                    'status'        => $month < 3 ? 'paid' : 'approved',
                    'processed_by'  => $adminId,
                    'processed_at'  => $periodEnd->copy()->addDays(2),
                ]
            );

            $employees   = Employee::query()->where('employment_status', 'active')->with(['salaryGrade'])->get();
            $grossTotal  = 0.0;
            $deductTotal = 0.0;
            $netTotal    = 0.0;

            foreach ($employees as $emp) {
                $assignment = EmployeeSalaryTemplate::query()
                    ->where('employee_id', $emp->id)
                    ->where('effective_from', '<=', $periodEnd->format('Y-m-d'))
                    ->where(fn ($q) => $q->whereNull('effective_to')->orWhere('effective_to', '>=', $periodStart->format('Y-m-d')))
                    ->with('salaryTemplate')
                    ->first();

                if (!$assignment || !$assignment->salaryTemplate) {
                    continue;
                }

                $tpl       = $assignment->salaryTemplate;
                $basic     = (float) $tpl->basic_salary;
                $allowance = (float) $tpl->house_rent + (float) $tpl->medical_allowance + (float) $tpl->conveyance_allowance + (float) $tpl->other_allowance;
                $pfDed     = ($basic * (float) $tpl->provident_fund_percent) / 100;
                $taxDed    = (($basic + $allowance) * (float) $tpl->tax_percent) / 100;
                $otherDed  = rand(0, 800);
                $totalDed  = $pfDed + $taxDed + $otherDed;
                $netPay    = max(0, $basic + $allowance - $totalDed);

                if (PayrollItem::query()->where('payroll_run_id', $run->id)->where('employee_id', $emp->id)->exists()) {
                    continue;
                }

                PayrollItem::query()->create([
                    'payroll_run_id'            => $run->id,
                    'employee_id'               => $emp->id,
                    'pay_frequency'             => 'monthly',
                    'basic_salary'              => $basic,
                    'allowance_total'           => $allowance,
                    'bonus_total'               => 0,
                    'loan_deduction'            => 0,
                    'other_deduction'           => $otherDed,
                    'provident_fund_deduction'  => $pfDed,
                    'tax_deduction'             => $taxDed,
                    'total_deduction'           => $totalDed,
                    'net_payable'               => $netPay,
                    'payment_status'            => $month < 3 ? 'paid' : 'approved',
                ]);

                $grossTotal  += $basic + $allowance;
                $deductTotal += $totalDed;
                $netTotal    += $netPay;
            }

            $run->update(['gross_total' => $grossTotal, 'deduction_total' => $deductTotal, 'net_total' => $netTotal]);
        }

        $this->command->info('Payroll runs seeded (3 months).');
    }

    private function seedLeaveApplications(): void
    {
        $employees      = Employee::query()->where('employment_status', 'active')->pluck('id')->toArray();
        $leaveCategories= LeaveCategory::query()->whereIn('code', ['AL', 'SL', 'CL'])->pluck('id')->toArray();
        $statuses       = ['pending', 'approved', 'approved', 'rejected'];

        if (empty($leaveCategories)) {
            return;
        }

        foreach (array_slice($employees, 0, 35) as $i => $empId) {
            $count = rand(1, 4);
            for ($j = 0; $j < $count; $j++) {
                $startDate = now()->subDays(rand(10, 200));
                $days      = rand(1, 5);
                $catId     = $leaveCategories[$j % count($leaveCategories)];
                $status    = $statuses[($i + $j) % count($statuses)];

                LeaveApplication::query()->create([
                    'employee_id'       => $empId,
                    'leave_category_id' => $catId,
                    'start_date'        => $startDate->format('Y-m-d'),
                    'end_date'          => $startDate->copy()->addDays($days - 1)->format('Y-m-d'),
                    'total_days'        => $days,
                    'is_half_day'       => false,
                    'half_day_session'  => null,
                    'reason'            => 'Personal work / medical / vacation.',
                    'status'            => $status,
                    'approver_id'       => $status !== 'pending' ? $this->adminUser->id : null,
                    'approved_at'       => $status !== 'pending' ? now()->subDays(rand(1, 10)) : null,
                ]);
            }
        }

        $this->command->info('Leave applications seeded.');
    }
}
