<aside class="left-sidebar">
    <div class="slimscroll-left-sidebar">
        <nav class="sidebar-nav">
            @php
                $s = $sidebarState ?? [];
                $authUser = auth()->user();
                $avatarPath = $authUser?->employee?->avatar_path ?: 'assets/img/user/default.jpg';
                $showLegacyModuleMenus = false;
            @endphp
            <div class="sidebar-header text-center" style="padding: 25px 0; position: relative; top: 0;">
                <figure class="side-user-bg" style="background-image: url('assets/img/sidebar.jpg'); margin: 0; position: absolute; top: 0; right: 0; bottom: 0; left: 0; opacity: 0.2; background-size: cover; background-position: center center;">
                    <img src="assets/img/sidebar.jpg" alt="" style="display: none;">
                </figure>

                <img
                    src="{{ asset($avatarPath) }}"
                    alt="profile image"
                    style="width: 50px; height: 50px; border-radius: 50%; margin: 0 auto; object-fit: cover;"
                >

                <h5 class="text-center font-weight-medium" style="color: #ffffff; padding-bottom: 10px;">
                    {{ $authUser?->name ?? 'HR Payroll User' }}
                </h5>
            </div>

            <ul class="sidebar-menu">
                <li id="menu-dashboard" data-id="menu-dashboard" class="main {{ ($s['isDashboard'] ?? false) ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="icon-grid"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li id="menu-organization-structure" data-id="menu-organization-structure" class="main {{ ($s['isOrganizationStructure'] ?? false) ? 'active' : '' }}">
                    <a href="{{ route('organization.structure') }}">
                        <i class="icon-share-alt"></i>
                        <span>Organization Structure</span>
                    </a>
                </li>

                @if(($s['canEmployeeView'] ?? false) || ($s['canEmployeeCreate'] ?? false) || ($s['canEmployeeUpdate'] ?? false) || ($s['canRoleAssign'] ?? false) || ($s['canAttendanceView'] ?? false) || ($s['canLeaveView'] ?? false))
                    <li id="menu-hrms-suite" data-id="menu-hrms-suite" class="main {{ request()->routeIs('hrms.*') ? 'active' : '' }}">
                        <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('hrms.*') ? 'true' : 'false' }}">
                            <i class="icon-briefcase"></i>
                            <span>HRMS Suite</span>
                        </a>
                        <ul aria-expanded="{{ request()->routeIs('hrms.*') ? 'true' : 'false' }}">
                            <li class="{{ request()->routeIs('hrms.recruitments') ? 'active' : '' }}"><a href="{{ route('hrms.recruitments') }}">Recruitments</a></li>
                            <li class="{{ request()->routeIs('hrms.onboarding') ? 'active' : '' }}"><a href="{{ route('hrms.onboarding') }}">Onboarding</a></li>
                            <li class="{{ request()->routeIs('departments.*') ? 'active' : '' }}"><a href="{{ route('departments.index') }}">Departments</a></li>
                            <li class="{{ request()->routeIs('roles.*') ? 'active' : '' }}"><a href="{{ route('roles.index') }}">Roles Assignation</a></li>
                            <li class="{{ request()->routeIs('employees.*') ? 'active' : '' }}"><a href="{{ route('employees.index') }}">Employees List</a></li>
                            <li class="{{ request()->routeIs('hrms.lifecycle-ytd') ? 'active' : '' }}"><a href="{{ route('hrms.lifecycle-ytd') }}">Employee Life-Cycle &amp; YTD</a></li>
                            <li class="{{ request()->routeIs('hrms.performance') ? 'active' : '' }}"><a href="{{ route('hrms.performance') }}">Performance</a></li>
                            <li class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}"><a href="{{ route('attendance.index') }}">Shift &amp; Attendance</a></li>
                            <li class="{{ request()->routeIs('expenses.*') ? 'active' : '' }}"><a href="{{ route('expenses.index') }}">Expense Claims</a></li>
                            <li class="{{ request()->routeIs('leave-balances.*') || request()->routeIs('leave-applications.*') || request()->routeIs('leave-approvals.*') || request()->routeIs('leave-reports.*') ? 'active' : '' }}"><a href="{{ route('leave-balances.index') }}">Leaves</a></li>
                            <li class="{{ request()->routeIs('payroll-runs.*') ? 'active' : '' }}"><a href="{{ route('payroll-runs.index') }}">Payrolls</a></li>
                            <li class="{{ request()->routeIs('hrms.advances') ? 'active' : '' }}"><a href="{{ route('hrms.advances') }}">Advance Payouts &amp; Requests</a></li>
                            <li class="{{ request()->routeIs('hrms.salary-payouts') ? 'active' : '' }}"><a href="{{ route('hrms.salary-payouts') }}">Salary Payouts</a></li>
                            <li class="{{ request()->routeIs('hrms.tax-benefits') ? 'active' : '' }}"><a href="{{ route('hrms.tax-benefits') }}">Tax &amp; Benefits</a></li>
                            <li class="{{ request()->routeIs('hrms.documents-policies') ? 'active' : '' }}"><a href="{{ route('hrms.documents-policies') }}">Documents &amp; Policies</a></li>
                        </ul>
                    </li>
                @endif

                <li class="main" style="padding: 6px 14px 0;">
                    <span style="display:block; font-size:11px; text-transform:uppercase; letter-spacing:0.08em; color:rgba(255,255,255,0.65);">Module Menus</span>
                </li>

                @if($showLegacyModuleMenus && (($s['canEmployeeView'] ?? false) || ($s['canEmployeeCreate'] ?? false) || ($s['canEmployeeUpdate'] ?? false) || ($s['canResignationApply'] ?? false) || ($s['canResignationSupervisorApprove'] ?? false) || ($s['canResignationFinalApprove'] ?? false) || ($s['canEmployeeStatusView'] ?? false) || ($s['canDepartmentView'] ?? false) || ($s['canDepartmentCreate'] ?? false) || ($s['canDesignationView'] ?? false) || ($s['canDesignationCreate'] ?? false)))
                    <li id="menu-employees" data-id="menu-employees" class="main {{ ($s['isEmployees'] ?? false) ? 'active' : '' }}">
                        <a class="has-arrow" href="#" aria-expanded="{{ ($s['isEmployees'] ?? false) ? 'true' : 'false' }}">
                            <i class="icon-user"></i>
                            <span>Employees</span>
                        </a>
                        <ul aria-expanded="{{ ($s['isEmployees'] ?? false) ? 'true' : 'false' }}">
                            @if($s['canEmployeeView'] ?? false)
                                <li class="{{ request()->routeIs('employees.index') || request()->routeIs('employees.show') || request()->routeIs('employees.edit') ? 'active' : '' }}"><a href="{{ route('employees.index') }}">Employee List</a></li>
                            @endif
                            @if($s['canEmployeeCreate'] ?? false)
                                <li class="{{ request()->routeIs('employees.create') ? 'active' : '' }}"><a href="{{ route('employees.create') }}">Add Employee</a></li>
                            @endif
                            @if($s['canEmployeeUpdate'] ?? false)
                                <li class="{{ request()->routeIs('employees.profile-updates.index') || request()->routeIs('employees.profile-updates.show') ? 'active' : '' }}"><a href="{{ route('employees.profile-updates.index') }}">Update Approval Queue</a></li>
                            @endif
                            @if($s['canResignationApply'] ?? false)
                                <li class="{{ request()->routeIs('employee-resignations.index') ? 'active' : '' }}"><a href="{{ route('employee-resignations.index') }}">Resignation Apply</a></li>
                            @endif
                            @if($s['canResignationSupervisorApprove'] ?? false)
                                <li class="{{ request()->routeIs('employee-resignations.supervisor-approvals') ? 'active' : '' }}"><a href="{{ route('employee-resignations.supervisor-approvals') }}">Resignation Supervisor Approval</a></li>
                            @endif
                            @if($s['canResignationFinalApprove'] ?? false)
                                <li class="{{ request()->routeIs('employee-resignations.final-approvals') ? 'active' : '' }}"><a href="{{ route('employee-resignations.final-approvals') }}">Resignation Final Approval</a></li>
                            @endif
                            @if($s['canEmployeeStatusView'] ?? false)
                                <li class="{{ request()->routeIs('employee-statuses.*') ? 'active' : '' }}"><a href="{{ route('employee-statuses.index') }}">Employee Status</a></li>
                            @endif
                            @if($s['canDepartmentView'] ?? false)
                                <li class="{{ request()->routeIs('departments.index') || request()->routeIs('departments.edit') ? 'active' : '' }}"><a href="{{ route('departments.index') }}">Departments</a></li>
                            @endif
                            @if($s['canDesignationView'] ?? false)
                                <li class="{{ request()->routeIs('designations.index') || request()->routeIs('designations.edit') ? 'active' : '' }}"><a href="{{ route('designations.index') }}">Designations</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if($showLegacyModuleMenus && (($s['canAttendanceView'] ?? false) || ($s['canAttendanceClock'] ?? false) || ($s['canAttendanceManage'] ?? false) || ($s['canAttendanceReport'] ?? false)))
                    <li id="menu-attendance" data-id="menu-attendance" class="main {{ ($s['isAttendance'] ?? false) ? 'active' : '' }}">
                        <a class="has-arrow" href="#" aria-expanded="{{ ($s['isAttendance'] ?? false) ? 'true' : 'false' }}">
                            <i class="icon-clock"></i>
                            <span>Attendance</span>
                        </a>
                        <ul aria-expanded="{{ ($s['isAttendance'] ?? false) ? 'true' : 'false' }}">
                            @if(($s['canAttendanceView'] ?? false) || ($s['canAttendanceManage'] ?? false))
                                <li class="{{ request()->routeIs('attendance.index') ? 'active' : '' }}"><a href="{{ route('attendance.index') }}">Attendances</a></li>
                            @endif
                            @if($s['canAttendanceApiIntegration'] ?? false)
                                <li class="{{ request()->routeIs('attendance.api-docs') ? 'active' : '' }}"><a href="{{ route('attendance.api-docs') }}">API Integration</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if($s['canAnnouncementMenu'] ?? false)
                    <li id="menu-announcements" data-id="menu-announcements" class="main {{ ($s['isAnnouncements'] ?? false) ? 'active' : '' }}">
                        <a href="{{ route('announcements.index') }}">
                            <i class="icon-bell"></i>
                            <span>Notices & Announcements</span>
                        </a>
                    </li>
                @endif

                @if($showLegacyModuleMenus && (($s['canLeaveView'] ?? false) || ($s['canLeaveManageCategories'] ?? false) || ($s['canLeaveManageQuotas'] ?? false)))
                    <li id="menu-leave" data-id="menu-leave" class="main {{ ($s['isLeave'] ?? false) ? 'active' : '' }}">
                        <a class="has-arrow" href="#" aria-expanded="{{ ($s['isLeave'] ?? false) ? 'true' : 'false' }}">
                            <i class="icon-calendar"></i>
                            <span>Leave Management</span>
                        </a>
                        <ul aria-expanded="{{ ($s['isLeave'] ?? false) ? 'true' : 'false' }}">
                            @if(($s['canLeaveView'] ?? false) || ($s['canLeaveManageQuotas'] ?? false))
                                <li class="{{ request()->routeIs('leave-balances.*') ? 'active' : '' }}"><a href="{{ route('leave-balances.index') }}">Leave Balances</a></li>
                            @endif
                            @if($s['canLeaveApply'] ?? false)
                                <li class="{{ request()->routeIs('leave-applications.*') ? 'active' : '' }}"><a href="{{ route('leave-applications.index') }}">Apply Leave</a></li>
                            @endif
                            @if($s['canLeaveApprove'] ?? false)
                                <li class="{{ request()->routeIs('leave-approvals.*') ? 'active' : '' }}"><a href="{{ route('leave-approvals.index') }}">Leave Approvals</a></li>
                            @endif
                            @if(($s['canLeaveReport'] ?? false) || ($s['canLeaveApprove'] ?? false) || ($s['canLeaveView'] ?? false))
                                <li class="{{ request()->routeIs('leave-reports.*') ? 'active' : '' }}"><a href="{{ route('leave-reports.index') }}">Leave Reports</a></li>
                            @endif
                            @if($s['canLeaveManageCategories'] ?? false)
                                <li class="{{ request()->routeIs('leave-categories.*') ? 'active' : '' }}"><a href="{{ route('leave-categories.index') }}">Leave Categories</a></li>
                            @endif
                            @if($s['canLeaveManageQuotas'] ?? false)
                                <li class="{{ request()->routeIs('leave-policies.*') ? 'active' : '' }}"><a href="{{ route('leave-policies.index') }}">Leave Policies</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if($showLegacyModuleMenus)
                <li id="menu-payroll" data-id="menu-payroll" class="main {{ request()->routeIs('payroll-runs.*', 'salary-templates.*', 'salary-grades.*') ? 'active' : '' }}">
                    <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('payroll-runs.*', 'salary-templates.*', 'salary-grades.*') ? 'true' : 'false' }}">
                        <i class="icon-wallet"></i>
                        <span>Payroll</span>
                    </a>
                    <ul aria-expanded="{{ request()->routeIs('payroll-runs.*', 'salary-templates.*', 'salary-grades.*') ? 'true' : 'false' }}">
                        <li class="{{ request()->routeIs('payroll-runs.index') ? 'active' : '' }}"><a href="{{ route('payroll-runs.index') }}">Payroll List</a></li>
                        <li class="{{ request()->routeIs('payroll-runs.create') ? 'active' : '' }}"><a href="{{ route('payroll-runs.create') }}">Generate Payroll</a></li>
                        <li class="{{ request()->routeIs('salary-grades.*') ? 'active' : '' }}"><a href="{{ route('salary-grades.index') }}">Salary Grades</a></li>
                        <li class="{{ request()->routeIs('salary-templates.*') ? 'active' : '' }}"><a href="{{ route('salary-templates.index') }}">Salary Templates</a></li>
                    </ul>
                </li>
                @endif

                @if($showLegacyModuleMenus)
                <li id="menu-loan" data-id="menu-loan" class="main {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                    <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('loans.*') ? 'true' : 'false' }}">
                        <i class="icon-credit-card"></i>
                        <span>Loans</span>
                    </a>
                    <ul aria-expanded="{{ request()->routeIs('loans.*') ? 'true' : 'false' }}">
                        <li class="{{ request()->routeIs('loans.index') ? 'active' : '' }}"><a href="{{ route('loans.index') }}">Loan List</a></li>
                        <li class="{{ request()->routeIs('loans.create') ? 'active' : '' }}"><a href="{{ route('loans.create') }}">Add Loan</a></li>
                    </ul>
                </li>
                @endif

                @if($showLegacyModuleMenus)
                <li id="menu-expenses" data-id="menu-expenses" class="main {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                    <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('expenses.*') ? 'true' : 'false' }}">
                        <i class="icon-tag"></i>
                        <span>Expenses</span>
                    </a>
                    <ul aria-expanded="{{ request()->routeIs('expenses.*') ? 'true' : 'false' }}">
                        <li class="{{ request()->routeIs('expenses.index') ? 'active' : '' }}"><a href="{{ route('expenses.index') }}">Expense Claims</a></li>
                        <li class="{{ request()->routeIs('expenses.create') ? 'active' : '' }}"><a href="{{ route('expenses.create') }}">Submit Expense</a></li>
                    </ul>
                </li>
                @endif

                @if($showLegacyModuleMenus && (($s['canHolidayView'] ?? false) || ($s['canHolidayCreate'] ?? false) || ($s['canHolidayUpdate'] ?? false)))
                    <li id="menu-holiday" data-id="menu-holiday" class="main {{ ($s['isHoliday'] ?? false) ? 'active' : '' }}">
                        <a class="has-arrow" href="#" aria-expanded="{{ ($s['isHoliday'] ?? false) ? 'true' : 'false' }}">
                            <i class="icon-plane"></i>
                            <span>Holidays</span>
                        </a>
                        <ul aria-expanded="{{ ($s['isHoliday'] ?? false) ? 'true' : 'false' }}">
                            @if($s['canHolidayView'] ?? false)
                                <li class="{{ request()->routeIs('holidays.index') ? 'active' : '' }}"><a href="{{ route('holidays.index') }}">Holiday List</a></li>
                            @endif
                            @if($s['canHolidayCreate'] ?? false)
                                <li class="{{ request()->routeIs('holidays.create') ? 'active' : '' }}"><a href="{{ route('holidays.create') }}">Add Holiday</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if($showLegacyModuleMenus)
                <li id="menu-reports" data-id="menu-reports" class="main {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('reports.*') ? 'true' : 'false' }}">
                        <i class="icon-chart"></i>
                        <span>Reports</span>
                    </a>
                    <ul aria-expanded="{{ request()->routeIs('reports.*') ? 'true' : 'false' }}">
                        <li class="{{ request()->routeIs('reports.attendance') ? 'active' : '' }}"><a href="{{ route('reports.attendance') }}">Attendance Report</a></li>
                        <li class="{{ request()->routeIs('leave-reports.*') ? 'active' : '' }}"><a href="{{ route('leave-reports.index') }}">Leave Report</a></li>
                        <li class="{{ request()->routeIs('reports.payroll') ? 'active' : '' }}"><a href="{{ route('reports.payroll') }}">Payroll Report</a></li>
                        <li class="{{ request()->routeIs('reports.employee') ? 'active' : '' }}"><a href="{{ route('reports.employee') }}">Employee Report</a></li>
                    </ul>
                </li>
                @endif

                @if($s['canUserManagementMenu'] ?? false)
                    <li id="menu-user-management" data-id="menu-user-management" class="main {{ ($s['isUserManagement'] ?? false) ? 'active' : '' }}">
                        <a class="has-arrow" href="#" aria-expanded="{{ ($s['isUserManagement'] ?? false) ? 'true' : 'false' }}">
                            <i class="icon-lock"></i>
                            <span>User Management</span>
                        </a>
                        <ul aria-expanded="{{ ($s['isUserManagement'] ?? false) ? 'true' : 'false' }}">
                            @if($s['canUserList'] ?? false)
                                <li class="{{ request()->routeIs('users.index') || request()->routeIs('users.edit') || request()->routeIs('users.approval') ? 'active' : '' }}"><a href="{{ route('users.index') }}">User List</a></li>
                            @endif
                            @if($s['canUserCreate'] ?? false)
                                <li class="{{ request()->routeIs('users.create') ? 'active' : '' }}"><a href="{{ route('users.create') }}">Add User</a></li>
                            @endif
                            @if(($s['canRoleView'] ?? false) || ($s['canRoleCreate'] ?? false) || ($s['canRoleUpdate'] ?? false) || ($s['canRoleAssign'] ?? false))
                                <li class="{{ request()->routeIs('roles.*') ? 'active' : '' }}"><a href="{{ route('roles.index') }}">Roles</a></li>
                            @endif
                            @if($s['canPermissionsMenu'] ?? false)
                                <li class="{{ request()->routeIs('permissions.*') ? 'active' : '' }}"><a href="{{ route('permissions.index') }}">Permissions</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if($s['canSettingsView'] ?? false)
                    <li id="menu-settings" data-id="menu-settings" class="main {{ ($s['isSettings'] ?? false) ? 'active' : '' }}">
                        <a href="{{ route('settings.edit') }}">
                            <i class="icon-settings"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
